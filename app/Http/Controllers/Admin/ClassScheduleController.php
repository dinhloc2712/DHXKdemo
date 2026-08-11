<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassSchedule;
use App\Models\ClassScheduleItem;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ClassScheduleController extends Controller
{
    public function index(Request $request)
    {
        $query = ClassSchedule::with('creator')->orderBy('created_at', 'desc');

        if (!auth()->user()?->can('view_class_schedule')) {
            $query->where('is_published', true);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('is_published', $request->status === 'published');
        }

        $schedules = $query->paginate($request->get('per_page', 15))->withQueryString();

        return view('admin.class-schedules.index', compact('schedules'));
    }

    public function create()
    {
        $this->authorize('create_class_schedule');
        return view('admin.class-schedules.create');
    }

    public function store(Request $request)
    {
        $this->authorize('create_class_schedule');

        $request->validate([
            'title'       => 'required|string|max:255',
            'week_label'  => 'nullable|string|max:100',
            'week_start'  => 'nullable|date',
            'week_end'    => 'nullable|date|after_or_equal:week_start',
            'notes'       => 'nullable|string',
            'items'       => 'nullable|array',
        ]);

        $schedule = ClassSchedule::create([
            'title'        => $request->title,
            'week_label'   => $request->week_label,
            'week_start'   => $request->week_start,
            'week_end'     => $request->week_end,
            'notes'        => $request->notes,
            'is_published' => $request->boolean('is_published'),
            'created_by'   => auth()->id(),
        ]);

        $this->syncItems($schedule, $request->input('items', []));

        return redirect()->route('admin.class-schedules.show', $schedule)
            ->with('success', 'Đã tạo lịch khai giảng thành công!');
    }

    public function show(ClassSchedule $classSchedule)
    {
        if (!$classSchedule->is_published) {
            $this->authorize('view_class_schedule');
        }
        $classSchedule->load(['items.classroom.teacher', 'creator']);

        // Collect all unique subjects to generate columns
        $subjects = $classSchedule->items->pluck('classroom.subject')->filter()->unique()->values();

        $byDate = [];
        $rawByDate = $classSchedule->items->groupBy(fn($i) => $i->schedule_date->format('Y-m-d'));
        
        foreach ($rawByDate as $date => $items) {
            $sessions = [];
            $rawBySession = $items->groupBy(fn($i) => $i->start_time . '|' . $i->end_time);
            
            foreach ($rawBySession as $key => $sessionItems) {
                $start = $sessionItems->first()->start_time ? \Carbon\Carbon::parse($sessionItems->first()->start_time)->format('H:i') : '';
                $end = $sessionItems->first()->end_time ? \Carbon\Carbon::parse($sessionItems->first()->end_time)->format('H:i') : '';
                
                $sessions[] = [
                    'time_range'       => $start . ($start && $end ? ' - ' : '') . $end,
                    'items_by_subject' => $sessionItems->keyBy(fn($i) => $i->classroom?->subject ?? 'Khác'),
                ];
            }
            
            $byDate[$date] = [
                'date_obj'      => $items->first()->schedule_date,
                'day_of_week'   => $items->first()->day_of_week,
                'total_classes' => $items->pluck('classroom_id')->filter()->unique()->count(),
                'sessions'      => $sessions,
            ];
        }

        return view('admin.class-schedules.show', compact('classSchedule', 'byDate', 'subjects'));
    }

    public function edit(ClassSchedule $classSchedule)
    {
        $this->authorize('update_class_schedule');
        $classSchedule->load('items');
        return view('admin.class-schedules.edit', compact('classSchedule'));
    }

    public function update(Request $request, ClassSchedule $classSchedule)
    {
        $this->authorize('update_class_schedule');

        $request->validate([
            'title'      => 'required|string|max:255',
            'week_label' => 'nullable|string|max:100',
            'week_start' => 'nullable|date',
            'week_end'   => 'nullable|date|after_or_equal:week_start',
            'notes'      => 'nullable|string',
            'items'      => 'nullable|array',
        ]);

        $classSchedule->update([
            'title'        => $request->title,
            'week_label'   => $request->week_label,
            'week_start'   => $request->week_start,
            'week_end'     => $request->week_end,
            'notes'        => $request->notes,
            'is_published' => $request->boolean('is_published'),
        ]);

        $this->syncItems($classSchedule, $request->input('items', []));

        return redirect()->route('admin.class-schedules.show', $classSchedule)
            ->with('success', 'Đã cập nhật lịch khai giảng thành công!');
    }

    public function destroy(ClassSchedule $classSchedule)
    {
        $this->authorize('delete_class_schedule');
        $classSchedule->delete();
        return redirect()->route('admin.class-schedules.index')
            ->with('success', 'Đã xóa lịch khai giảng!');
    }

    public function togglePublish(ClassSchedule $classSchedule)
    {
        $this->authorize('update_class_schedule');
        $classSchedule->is_published = ! $classSchedule->is_published;
        $classSchedule->save();
        $msg = $classSchedule->is_published ? 'Đã công bố lịch!' : 'Đã chuyển về Nháp!';
        return back()->with('success', $msg);
    }

    // ── Private ─────────────────────────────────────────────────

    private function syncItems(ClassSchedule $schedule, array $items): void
    {
        $schedule->items()->delete();

        $order = 0;
        foreach ($items as $item) {
            if (empty($item['schedule_date'])) continue;

            $dateObj = \Carbon\Carbon::parse($item['schedule_date']);
            $dayOfWeek = match($dateObj->dayOfWeek) {
                0 => 'CN',
                1 => 'T2',
                2 => 'T3',
                3 => 'T4',
                4 => 'T5',
                5 => 'T6',
                6 => 'T7',
            };

            $classroomId = $item['classroom_id'] ?? null;
            $classroom = null;
            if ($classroomId !== null && $classroomId !== '') {
                if (is_numeric($classroomId)) {
                    $classroom = \App\Models\Classroom::find($classroomId);
                    if (!$classroom) {
                        $classroomId = $this->getOrCreateClassroomByName($classroomId);
                        $classroom = \App\Models\Classroom::find($classroomId);
                    }
                } else {
                    $classroomId = $this->getOrCreateClassroomByName($classroomId);
                    $classroom = \App\Models\Classroom::find($classroomId);
                }

                if ($classroom) {
                    $teacherId = $item['teacher_id'] ?? null;
                    $classroom->update(['teacher_id' => $teacherId ?: null]);

                    $subjectVal = $item['subject'] ?? null;
                    if ($subjectVal) {
                        $classroom->update(['subject' => $subjectVal]);
                    }
                }
            } else {
                $classroomId = null;
            }

            ClassScheduleItem::create([
                'class_schedule_id' => $schedule->id,
                'classroom_id'      => $classroomId,
                'schedule_date'     => $item['schedule_date'],
                'day_of_week'       => $dayOfWeek,
                'start_time'        => $item['start_time']        ?? null,
                'end_time'          => $item['end_time']          ?? null,
                'note'              => $item['note']              ?? null,
                'sort_order'        => $order++,
            ]);
        }
    }

    private function getOrCreateClassroomByName(string $name): int
    {
        $name = trim($name);
        $existing = \App\Models\Classroom::where('name', $name)->first();
        if ($existing) {
            return $existing->id;
        }

        $lowerName = mb_strtolower($name);
        $subject = 'khác';
        if (str_contains($lowerName, 'nhật') || str_contains($lowerName, 'jp') || preg_match('/\bn[1-5]\b/u', $lowerName)) {
            $subject = 'Tiếng Nhật';
        } elseif (str_contains($lowerName, 'anh') || str_contains($lowerName, 'en') || str_contains($lowerName, 'ielts') || str_contains($lowerName, 'toeic')) {
            $subject = 'Tiếng Anh';
        } elseif (str_contains($lowerName, 'hàn') || str_contains($lowerName, 'kr') || str_contains($lowerName, 'topik')) {
            $subject = 'Tiếng Hàn';
        } elseif (str_contains($lowerName, 'trung') || str_contains($lowerName, 'cn') || str_contains($lowerName, 'hsk')) {
            $subject = 'Tiếng Trung';
        }

        $code = 'AUTO-' . strtoupper(substr(uniqid(), -8));
        while (\App\Models\Classroom::where('code', $code)->exists()) {
            $code = 'AUTO-' . strtoupper(substr(uniqid(), -8));
        }

        $newClassroom = \App\Models\Classroom::create([
            'code' => $code,
            'name' => $name,
            'status' => 'upcoming',
            'subject' => $subject,
        ]);

        return $newClassroom->id;
    }
}
