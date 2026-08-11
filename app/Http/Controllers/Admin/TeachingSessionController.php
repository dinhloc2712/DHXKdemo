<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\TeachingSession;
use App\Models\TeachingProgress;
use App\Models\TeachingProgressSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class TeachingSessionController extends Controller
{
    /**
     * Lịch giảng dạy của 1 lớp học (calendar view)
     */
    public function index(Classroom $classroom, Request $request)
    {
        $this->authorize('view_classroom');

        $monthStr = $request->input('month', now()->format('Y-m'));
        try {
            $currentMonth = Carbon::createFromFormat('Y-m', $monthStr)->startOfMonth();
        } catch (\Exception $e) {
            $currentMonth = now()->startOfMonth();
        }

        /** Lấy tất cả buổi dạy trong tháng, group theo ngày */
        $sessions = TeachingSession::where('classroom_id', $classroom->id)
            ->whereBetween('session_date', [
                $currentMonth->copy()->startOfMonth(),
                $currentMonth->copy()->endOfMonth(),
            ])
            ->with(['recorder'])
            ->orderBy('session_date')
            ->get()
            ->groupBy(fn($s) => $s->session_date->format('Y-m-d'));

        // Lấy danh sách tiến độ để hiển thị trong dropdown
        $progresses = TeachingProgress::withCount('sessions')->orderBy('content')->get();

        return view('admin.classrooms.teaching', compact('classroom', 'sessions', 'currentMonth', 'progresses'));
    }

    /**
     * Lưu buổi dạy mới (Session Container)
     */
    public function store(Classroom $classroom, Request $request)
    {
        $this->authorize('view_classroom');

        $data = $request->validate([
            'session_date' => 'required|date',
            'session_name' => 'nullable|string|max:255',
            'title'        => 'required|string|max:255',
            'progress_content' => 'nullable|string',
            'practice_exercises' => 'nullable|string',
            'performer'    => 'nullable|string|max:255',
            'sort_order'   => 'nullable|integer',
        ]);

        $session = TeachingSession::create([
            'classroom_id' => $classroom->id,
            'recorded_by'  => auth()->id(),
            'session_date' => $data['session_date'],
            'session_name' => $data['session_name'] ?? null,
            'title'        => $data['title'],
            'progress_content' => $data['progress_content'] ?? null,
            'practice_exercises' => $data['practice_exercises'] ?? null,
            'performer'    => $data['performer'] ?? null,
            'sort_order'   => $data['sort_order'] ?? null,
        ]);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'session' => $session]);
        }

        return back()->with('success', 'Đã thêm buổi dạy.');
    }

    /**
     * Cập nhật thông tin buổi dạy (container)
     */
    public function update(Classroom $classroom, TeachingSession $session, Request $request)
    {
        $this->authorize('view_classroom');
        if ($session->classroom_id !== $classroom->id) abort(403);

        $data = $request->validate([
            'session_date' => 'required|date',
            'session_name' => 'nullable|string|max:255',
            'title'        => 'required|string|max:255',
            'progress_content' => 'nullable|string',
            'practice_exercises' => 'nullable|string',
            'performer'    => 'nullable|string|max:255',
            'sort_order'   => 'nullable|integer',
        ]);

        $session->update($data);

        return response()->json(['success' => true]);
    }

    /**
     * Xoá buổi dạy
     */
    public function destroy(Classroom $classroom, TeachingSession $session)
    {
        $this->authorize('view_classroom');
        if ($session->classroom_id !== $classroom->id) abort(403);

        $session->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Xoá toàn bộ lịch giảng dạy của lớp
     */
    public function destroyAll(Classroom $classroom)
    {
        $this->authorize('view_classroom');

        $count = TeachingSession::where('classroom_id', $classroom->id)->delete();

        return response()->json([
            'success' => true,
            'message' => "Đã xoá {$count} buổi dạy."
        ]);
    }

    /**
     * Áp dụng tiến độ giảng dạy vào lớp học
     */
    public function applyProgress(Classroom $classroom, Request $request)
    {
        $this->authorize('view_classroom');

        $data = $request->validate([
            'progress_id'  => 'required|exists:teaching_progress,id',
            'start_date'   => 'required|date',
            'sessions_per_day' => 'required|integer|in:1,2',
            'overwrite'    => 'nullable|boolean',
        ]);

        $progress  = TeachingProgress::with(['sessions'])->findOrFail($data['progress_id']);
        $baseDate  = Carbon::parse($data['start_date']);
        $sessionsPerDay = (int) $data['sessions_per_day'];
        $overwrite = $request->boolean('overwrite', false);

        $sessionsCreated = 0;
        $skipped = 0;

        // Filter sessions to only include those that can be scheduled on weekdays (Mon-Fri)
        $progressSessions = $progress->sessions->sortBy('sort_order')->values();
        
        $sessionIndex = 0;
        $totalSessions = $progressSessions->count();

        while ($sessionIndex < $totalSessions) {
            // Find the next weekday (Mon-Fri) starting from baseDate
            // Skip weekends (Saturday=6, Sunday=0)
            while ($baseDate->dayOfWeek === 0 || $baseDate->dayOfWeek === 6) {
                $baseDate->addDay();
            }

            $sessionDate = $baseDate->copy();

            // Assign sessions to this day based on sessions_per_day
            $sessionsForDay = min($sessionsPerDay, $totalSessions - $sessionIndex);
            
            for ($i = 0; $i < $sessionsForDay; $i++) {
                $progressSession = $progressSessions[$sessionIndex];
                
                // When sessions_per_day > 1, always create new session for each
                // When sessions_per_day = 1, check if session exists
                if ($sessionsPerDay === 1) {
                    $session = TeachingSession::where('classroom_id', $classroom->id)
                        ->where('session_date', $sessionDate->toDateString())
                        ->first();

                    if ($session && !$overwrite) {
                        $skipped++;
                        $sessionIndex++;
                        continue;
                    }
                }

                // Create or update session
                if (!isset($session) || !$session) {
                    $session = TeachingSession::create([
                        'classroom_id' => $classroom->id,
                        'session_date' => $sessionDate->toDateString(),
                        'recorded_by' => auth()->id(),
                        'title' => $progressSession->title,
                    ]);
                    $sessionsCreated++;
                }

                $session->update([
                    'session_name' => $progressSession->session_name,
                    'title' => $progressSession->title,
                    'progress_content' => $progressSession->progress_content,
                    'practice_exercises' => $progressSession->practice_exercises,
                    'performer' => $progressSession->performer,
                    'sort_order' => $progressSession->sort_order,
                ]);
                
                // Reset session for next iteration when sessions_per_day > 1
                if ($sessionsPerDay > 1) {
                    $session = null;
                }
                
                $sessionIndex++;
            }

            // Move to next day after assigning sessions for current day
            $baseDate->addDay();
        }

        return response()->json([
            'success' => true,
            'message' => "Đã tạo {$sessionsCreated} buổi dạy, bỏ qua {$skipped} buổi đã tồn tại."
        ]);
    }
}
