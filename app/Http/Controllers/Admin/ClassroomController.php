<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\ClassroomAttendance;
use App\Models\ClassroomAttendanceStudent;
use App\Models\ClassroomFinalGrade;
use App\Models\ClassroomGrade;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Http\Request;

class ClassroomController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            Classroom::whereIn('status', ['active', 'upcoming'])
                ->whereNotNull('end_date')
                ->where('end_date', '<', \Carbon\Carbon::today()->toDateString())
                ->update(['status' => 'finished']);

            return $next($request);
        });
    }

    public function index(Request $request)
    {
        $this->authorize('view_classroom');
        $today = \Carbon\Carbon::today();
        
        $query = Classroom::with(['teacher', 'activeStudents'])
            ->withCount([
                'activeStudents',
                'teachingSessions as total_sessions',
                'teachingSessions as completed_sessions' => function ($q) {
                    $q->where('session_date', '<=', \Carbon\Carbon::today());
                },
            ])
            ->with(['teachingSessions' => function ($q) use ($today) {
                $q->where('session_date', $today->toDateString());
            }]);

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                    ->orWhere('code', 'like', "%$s%")
                    ->orWhere('subject', 'like', "%$s%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('language')) {
            $lang = $request->language;
            $query->where(function ($q) use ($lang) {
                if ($lang === 'nhat') {
                    $q->where('subject', 'like', '%Nhật%')->orWhere('name', 'like', '%Nhật%')->orWhere('subject', 'like', '%JP%')->orWhere('subject', 'like', '%Nhat%');
                } elseif ($lang === 'han') {
                    $q->where('subject', 'like', '%Hàn%')->orWhere('name', 'like', '%Hàn%')->orWhere('subject', 'like', '%KR%')->orWhere('subject', 'like', '%Han%');
                } elseif ($lang === 'trung') {
                    $q->where('subject', 'like', '%Trung%')->orWhere('name', 'like', '%Trung%')->orWhere('subject', 'like', '%CN%');
                }
            });
        }

        $sortColumn = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $allowedSorts = ['id', 'code', 'name', 'room', 'status', 'start_date', 'created_at'];
        if (in_array($sortColumn, $allowedSorts)) {
            $query->orderBy($sortColumn, $sortOrder);
        } else {
            $query->latest();
        }

        $perPage = in_array((int) $request->per_page, [15, 30, 50]) ? (int) $request->per_page : 15;
        $classrooms = $query->paginate($perPage)->withQueryString();

        $allClassrooms = Classroom::withCount('activeStudents')
            ->where('status', 'active')
            ->get();
        $langStats = [
            'nhat' => ['classes' => 0, 'students' => 0, 'label' => 'Tiếng Nhật', 'flag' => '🇯🇵', 'color' => 'primary'],
            'han'  => ['classes' => 0, 'students' => 0, 'label' => 'Tiếng Hàn', 'flag' => '🇰🇷', 'color' => 'success'],
            'trung' => ['classes' => 0, 'students' => 0, 'label' => 'Tiếng Trung', 'flag' => '🇨🇳', 'color' => 'warning'],
        ];

        foreach ($allClassrooms as $c) {
            $subject = mb_strtolower($c->subject . ' ' . $c->name, 'UTF-8');
            if (str_contains($subject, 'nhật') || str_contains($subject, 'nhat') || str_contains($subject, 'jp')) {
                $langStats['nhat']['classes']++;
                $langStats['nhat']['students'] += $c->active_students_count;
            } elseif (str_contains($subject, 'hàn') || str_contains($subject, 'han') || str_contains($subject, 'kr')) {
                $langStats['han']['classes']++;
                $langStats['han']['students'] += $c->active_students_count;
            } elseif (str_contains($subject, 'trung') || str_contains($subject, 'cn')) {
                $langStats['trung']['classes']++;
                $langStats['trung']['students'] += $c->active_students_count;
            }
        }

        return view('admin.classrooms.index', compact('classrooms', 'sortColumn', 'sortOrder', 'langStats'));
    }

    public function create()
    {
        $this->authorize('create_classroom');
        $users = User::orderBy('name')->get();
        $students = StudentProfile::whereDoesntHave('classrooms')
            ->orderBy('full_name')
            ->get();

        return view('admin.classrooms.create', compact('users', 'students'));
    }

    public function store(Request $request)
    {
        $this->authorize('create_classroom');
        $data = $request->validate([
            'code' => 'required|string|max:20|unique:classrooms,code',
            'name' => 'required|string|max:255',
            'subject' => 'nullable|string|max:255',
            'teacher_id' => 'nullable|exists:users,id',
            'room' => 'nullable|string|max:100',
            'shift' => 'nullable|string|max:50',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'max_students' => 'nullable|integer|min:1',
            'status' => 'required|in:upcoming,active,finished,cancelled',
            'actual_progress' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'student_ids' => 'nullable|array',
            'student_ids.*' => 'exists:student_profiles,id',
        ], [
            'code.required' => 'Mã lớp không được để trống.',
            'code.unique' => 'Mã lớp này đã tồn tại trên hệ thống.',
            'code.max' => 'Mã lớp không vượt quá 20 ký tự.',
            'name.required' => 'Tên lớp không được để trống.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải lớn hơn hoặc bằng ngày khai giảng.',
            'max_students.integer' => 'Sĩ số tối đa phải là số nguyên.',
            'max_students.min' => 'Sĩ số tối đa tối thiểu là 1.',
            'status.required' => 'Trạng thái lớp học không được để trống.',
            'status.in' => 'Trạng thái lớp học không hợp lệ.',
        ]);

        $classroom = Classroom::create($data);

        if (! empty($data['student_ids'])) {
            $sync = [];
            foreach ($data['student_ids'] as $sid) {
                $sync[$sid] = ['enrolled_at' => now()->toDateString(), 'status' => 'active'];
            }
            $classroom->students()->sync($sync);

            if ($classroom->status === 'active') {
                StudentProfile::whereIn('id', $data['student_ids'])->update([
                    'study_status' => 'đang học',
                    'study_status_date' => now()
                ]);
            }

            if ($classroom->teacher_id) {
                $students = StudentProfile::whereIn('id', $data['student_ids'])->get();
                foreach ($students as $student) {
                    \App\Models\News::notifyTeacherNewStudent($classroom, $student);
                }
            }
        }

        return redirect()->route('admin.classrooms.show', $classroom)
            ->with('success', 'Tạo lớp học thành công!');
    }

    public function show(Classroom $classroom)
    {
        $this->authorize('view_classroom');
        $classroom->load(['teacher']);

        // Tất cả học viên (dùng cho modal điểm danh / nhập điểm)
        $allStudents = $classroom->students()->withPivot('enrolled_at', 'status', 'attitude')->get();

        // Học viên phân trang cho bảng hiển thị
        $search = request('search');
        $statusFilter = request('status_filter');
        $sortCol = in_array(request('sort'), ['full_name', 'student_code', 'enrolled_at', 'status']) ? request('sort') : 'full_name';
        $sortOrder = request('order', 'asc') === 'desc' ? 'desc' : 'asc';
        $perPage = in_array((int) request('per_page'), [10, 20, 50]) ? (int) request('per_page') : 15;

        $studentsQuery = $classroom->students()->withPivot('enrolled_at', 'status', 'attitude');

        if ($search) {
            $studentsQuery->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                    ->orWhere('student_code', 'like', "%{$search}%")
                    ->orWhere('student_phone', 'like', "%{$search}%");
            });
        }

        if ($statusFilter) {
            $studentsQuery->wherePivot('status', $statusFilter);
        }

        if (in_array($sortCol, ['enrolled_at', 'status'])) {
            $studentsQuery->orderByPivot($sortCol, $sortOrder);
        } else {
            $studentsQuery->orderBy($sortCol, $sortOrder);
        }

        $students = $studentsQuery->paginate($perPage)->withQueryString();

        // Lấy các buổi điểm danh gần nhất (5 buổi)
        $recentAttendances = $classroom->attendances()
            ->with('attendanceStudents')
            ->latest('date')
            ->take(5)
            ->get();

        // Lấy tất cả điểm danh để tính chuyên cần tổng kết
        $allAttendances = $classroom->attendances()
            ->with('attendanceStudents')
            ->get();

        // Lấy điểm hiện có - Nhóm theo Tên + Ngày để tách biệt các đợt thi trùng tên
        $grades = $classroom->grades()
            ->with('student')
            ->orderBy('graded_at', 'desc')
            ->get()
            ->groupBy(function ($item) {
                return $item->grade_type.' ('.($item->graded_at ? $item->graded_at->format('d/m/Y') : 'Không rõ ngày').')';
            });

        // Lấy cấu trúc điểm
        $gradeConfigs = \App\Models\ClassroomGradesConfig::all();

        // Lấy số liệu buổi dạy
        $totalSessions = \App\Models\TeachingSession::where('classroom_id', $classroom->id)->count();
        $completedSessions = \App\Models\TeachingSession::where('classroom_id', $classroom->id)
            ->where('session_date', '<=', \Carbon\Carbon::today())
            ->count();

        // --- NHÓM DỮ LIỆU ĐỂ TÍNH ĐIỂM TỔNG KẾT ---
        $availableExamColumns = [];
        foreach ($grades as $groupKey => $recs) {
            if (str_contains($groupKey, 'Tổng kết khóa học')) {
                continue;
            }
            foreach ($recs as $r) {
                if ($r->scores) {
                    foreach (array_keys($r->scores) as $col) {
                        $availableExamColumns[$groupKey][] = $col;
                    }
                }
            }
            if (isset($availableExamColumns[$groupKey])) {
                $availableExamColumns[$groupKey] = array_unique($availableExamColumns[$groupKey]);
            }
        }

        $enrolledStudents = $classroom->students()->get();
        $studentFinalData = [];
        foreach ($enrolledStudents as $s) {
            $sData = [
                'id' => $s->id,
                'name' => $s->full_name,
                'code' => $s->student_code,
                'exams' => [],
                'attendance' => 0,
            ];
            foreach ($grades as $groupKey => $recs) {
                $rec = $recs->firstWhere('student_id', $s->id);
                if ($rec && $rec->scores) {
                    foreach ($rec->scores as $col => $val) {
                        $sData['exams'][$groupKey][$col] = [
                            's' => floatval($val['score'] ?? 0),
                            'm' => floatval($val['max_score'] ?? 10),
                        ];
                    }
                }
            }
            $totalAtt = $allAttendances->count();
            if ($totalAtt > 0) {
                $presentCount = 0;
                foreach ($allAttendances as $att) {
                    $st = $att->attendanceStudents->firstWhere('student_id', $s->id);
                    if ($st && ($st->status === 'present' || $st->status === 'late')) {
                        $presentCount++;
                    }
                }
                $sData['attendance'] = ($presentCount / $totalAtt) * 100;
            }
            $studentFinalData[$s->id] = $sData;
        }

        // Lấy điểm tổng kết đã lưu (nếu có)
        $savedFinalGrades = ClassroomFinalGrade::where('classroom_id', $classroom->id)
            ->with(['student', 'recorder'])
            ->get();

        return view('admin.classrooms.show', compact(
            'classroom',
            'allStudents',
            'students',
            'recentAttendances',
            'allAttendances',
            'grades',
            'gradeConfigs',
            'totalSessions',
            'completedSessions',
            'availableExamColumns',
            'studentFinalData',
            'savedFinalGrades',
            'search',
            'statusFilter',
            'sortCol',
            'sortOrder',
            'perPage'
        ));
    }

    public function edit(Classroom $classroom)
    {
        $this->authorize('update_classroom');
        $users = User::orderBy('name')->get();
        $students = StudentProfile::whereDoesntHave('classrooms')
            ->orWhereHas('classrooms', function ($query) {
                $query->where('classrooms.status', 'finished');
            })
            ->orWhereHas('classrooms', function ($query) use ($classroom) {
                $query->where('classrooms.id', $classroom->id);
            })
            ->orderBy('full_name')
            ->get();
        $enrolledIds = $classroom->students()->pluck('student_profiles.id')->toArray();
        $teachingSessions = $classroom->teachingSessions()->orderBy('session_date')->get();

        return view('admin.classrooms.edit', compact('classroom', 'users', 'students', 'enrolledIds', 'teachingSessions'));
    }

    public function update(Request $request, Classroom $classroom)
    {
        $this->authorize('update_classroom');
        $data = $request->validate([
            'code' => 'required|string|max:20|unique:classrooms,code,'.$classroom->id,
            'name' => 'required|string|max:255',
            'subject' => 'nullable|string|max:255',
            'teacher_id' => 'nullable|exists:users,id',
            'room' => 'nullable|string|max:100',
            'shift' => 'nullable|string|max:50',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'max_students' => 'nullable|integer|min:1',
            'status' => 'required|in:upcoming,active,finished,cancelled',
            'actual_progress' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'student_ids' => 'nullable|array',
            'student_ids.*' => 'exists:student_profiles,id',
        ], [
            'code.required' => 'Mã lớp không được để trống.',
            'code.unique' => 'Mã lớp này đã tồn tại trên hệ thống.',
            'code.max' => 'Mã lớp không vượt quá 20 ký tự.',
            'name.required' => 'Tên lớp không được để trống.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải lớn hơn hoặc bằng ngày khai giảng.',
            'max_students.integer' => 'Sĩ số tối đa phải là số nguyên.',
            'max_students.min' => 'Sĩ số tối đa tối thiểu là 1.',
            'status.required' => 'Trạng thái lớp học không được để trống.',
            'status.in' => 'Trạng thái lớp học không hợp lệ.',
        ]);

        $oldStatus = $classroom->status;
        $classroom->update($data);

        $existingStudentIds = $classroom->students()->pluck('student_profiles.id')->toArray();
        $newStudentIds = array_diff($data['student_ids'] ?? [], $existingStudentIds);

        $sync = [];
        foreach ($data['student_ids'] ?? [] as $sid) {
            $existing = $classroom->students()->where('student_profiles.id', $sid)->first();
            $sync[$sid] = [
                'status' => $existing ? ($existing->pivot->status ?? 'active') : 'active',
                'enrolled_at' => $existing ? $existing->pivot->enrolled_at : now()->toDateString(),
            ];
        }
        $classroom->students()->sync($sync);

        if ($classroom->status === 'active') {
            if ($oldStatus !== 'active') {
                StudentProfile::whereIn('id', $classroom->students()->pluck('student_profiles.id'))->update([
                    'study_status' => 'đang học',
                    'study_status_date' => now()
                ]);
            } elseif (!empty($data['student_ids'])) {
                StudentProfile::whereIn('id', $data['student_ids'])->update([
                    'study_status' => 'đang học',
                    'study_status_date' => now()
                ]);
            }
        }

        if ($classroom->teacher_id && !empty($newStudentIds)) {
            $students = StudentProfile::whereIn('id', $newStudentIds)->get();
            foreach ($students as $student) {
                \App\Models\News::notifyTeacherNewStudent($classroom, $student);
            }
        }

        return redirect()->route('admin.classrooms.show', $classroom)
            ->with('success', 'Cập nhật lớp học thành công!');
    }

    public function destroy(Classroom $classroom)
    {
        $this->authorize('delete_classroom');
        $classroom->delete();

        return redirect()->route('admin.classrooms.index')
            ->with('success', 'Đã xóa lớp học.');
    }

    public function removeStudent(Request $request, Classroom $classroom)
    {
        $this->authorize('update_classroom');
        $request->validate([
            'student_id' => 'required|exists:student_profiles,id',
            'study_status' => 'required|string|max:50',
        ], [
            'student_id.required' => 'Vui lòng chọn học viên cần xóa.',
            'student_id.exists' => 'Học viên được chọn không tồn tại trong hệ thống.',
            'study_status.required' => 'Vui lòng chọn trạng thái học tập cập nhật cho học viên.',
        ]);
        
        $classroom->students()->detach($request->student_id);

        $student = \App\Models\StudentProfile::find($request->student_id);
        if ($student) {
            $student->update(['study_status' => $request->study_status]);
        }

        return response()->json(['success' => true]);
    }

    /** AJAX: Lưu điểm danh một buổi */
    public function storeAttendance(Request $request, Classroom $classroom)
    {
        $this->authorize('update_classroom');
        $validated = $request->validate([
            'date' => 'required|date',
            'session' => 'nullable|string|max:50',
            'note' => 'nullable|string|max:255',
            'rows' => 'required|array',
            'rows.*.student_id' => 'required|exists:student_profiles,id',
            'rows.*.status' => 'required|in:present,late,absent',
            'rows.*.note' => 'nullable|string|max:255',
        ], [
            'date.required' => 'Vui lòng chọn ngày điểm danh.',
            'date.date' => 'Ngày điểm danh không hợp lệ.',
            'rows.required' => 'Danh sách học viên điểm danh không được để trống.',
            'rows.*.student_id.required' => 'Mã học viên không được để trống.',
            'rows.*.student_id.exists' => 'Một số học viên được chọn không tồn tại.',
            'rows.*.status.required' => 'Vui lòng chọn trạng thái điểm danh cho tất cả học viên.',
            'rows.*.status.in' => 'Trạng thái điểm danh không hợp lệ.',
        ]);

        // Tạo hoặc cập nhật phiên điểm danh
        $attendance = ClassroomAttendance::updateOrCreate(
            ['classroom_id' => $classroom->id, 'date' => $validated['date'], 'session' => $validated['session'] ?? null],
            ['note' => $validated['note'] ?? null, 'recorded_by' => auth()->id()]
        );

        // Upsert từng học viên
        foreach ($validated['rows'] as $row) {
            ClassroomAttendanceStudent::updateOrCreate(
                ['attendance_id' => $attendance->id, 'student_id' => $row['student_id']],
                ['status' => $row['status'], 'note' => $row['note'] ?? null]
            );
        }

        $attendance->load('attendanceStudents');

        return response()->json([
            'success' => true,
            'message' => 'Đã lưu điểm danh ngày '.\Carbon\Carbon::parse($validated['date'])->format('d/m/Y'),
            'present_count' => $attendance->present_count,
            'absent_count' => $attendance->absent_count,
            'late_count' => $attendance->late_count,
        ]);
    }

    /** AJAX: Lưu điểm */
    public function storeGrades(Request $request, Classroom $classroom)
    {
        $this->authorize('update_classroom');
        $validated = $request->validate([
            'classroom_grades_config_id' => 'required|exists:classroom_grades_configs,id',
            'grade_type' => 'required|string|max:100',
            'graded_at' => 'required|date',
            'rows' => 'required|array',
            'rows.*.student_id' => 'required|exists:student_profiles,id',
            'rows.*.scores' => 'required|array',
            'rows.*.note' => 'nullable|string|max:255',
        ], [
            'classroom_grades_config_id.required' => 'Vui lòng chọn cấu trúc điểm.',
            'classroom_grades_config_id.exists' => 'Cấu trúc điểm được chọn không tồn tại.',
            'grade_type.required' => 'Vui lòng nhập tên bài thi / đợt thi.',
            'graded_at.required' => 'Vui lòng chọn ngày thi.',
            'rows.required' => 'Dữ liệu điểm học viên không được để trống.',
            'rows.*.student_id.exists' => 'Học viên được chọn không tồn tại.',
            'rows.*.scores.required' => 'Điểm số của học viên không được để trống.',
        ]);

        $saved = 0;
        foreach ($validated['rows'] as $row) {
            ClassroomGrade::updateOrCreate([
                'classroom_id' => $classroom->id,
                'student_id' => $row['student_id'],
                'classroom_grades_config_id' => $validated['classroom_grades_config_id'],
                'grade_type' => $validated['grade_type'],
                'graded_at' => $validated['graded_at'],
            ], [
                'scores' => $row['scores'],
                'note' => $row['note'] ?? null,
                'recorded_by' => auth()->id(),
            ]);
            $saved++;
        }

        return response()->json([
            'success' => true,
            'message' => "Đã lưu điểm cho {$saved} học viên.",
        ]);
    }

    /** AJAX: Lưu điểm tổng kết cuối kỳ */
    public function storeFinalGrades(Request $request, Classroom $classroom)
    {
        $this->authorize('update_classroom');
        $validated = $request->validate([
            'config' => 'nullable|array',
            'notes' => 'nullable|string',
            'rows' => 'required|array',
            'rows.*.student_id' => 'required|exists:student_profiles,id',
            'rows.*.score_30' => 'nullable|numeric',
            'rows.*.score_50' => 'nullable|numeric',
            'rows.*.score_20' => 'nullable|numeric',
            'rows.*.total' => 'required|numeric|min:0|max:100',
            'rows.*.details' => 'nullable|array',
        ], [
            'rows.required' => 'Không có danh sách điểm học viên để chốt.',
            'rows.*.student_id.exists' => 'Học viên không tồn tại.',
            'rows.*.total.required' => 'Điểm tổng kết không được để trống.',
            'rows.*.total.numeric' => 'Điểm tổng kết phải là chữ số.',
            'rows.*.total.min' => 'Điểm tổng kết không thể nhỏ hơn 0.',
            'rows.*.total.max' => 'Điểm tổng kết không thể lớn hơn 100.',
        ]);

        foreach ($validated['rows'] as $row) {
            ClassroomFinalGrade::updateOrCreate([
                'classroom_id' => $classroom->id,
                'student_id' => $row['student_id'],
            ], [
                'score_30' => $row['score_30'] ?? 0,
                'score_50' => $row['score_50'] ?? 0,
                'score_20' => $row['score_20'] ?? 0,
                'total_score' => $row['total'] ?? 0,
                'config' => $validated['config'] ?? null,
                'details' => $row['details'] ?? null,
                'note' => $validated['notes'] ?? 'Điểm tổng kết chốt tự động (30-50-20)',
                'recorded_by' => auth()->id(),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Đã lưu điểm tổng kết chính thức thành công!',
        ]);
    }

    /** AJAX: Cập nhật thái độ học tập của học viên */
    public function updateAttitude(Request $request, Classroom $classroom)
    {
        $this->authorize('update_classroom');
        $validated = $request->validate([
            'student_id' => 'required|exists:student_profiles,id',
            'attitude' => 'nullable|integer|between:1,5',
        ], [
            'student_id.required' => 'Vui lòng chọn học viên.',
            'student_id.exists' => 'Học viên được chọn không tồn tại.',
            'attitude.between' => 'Đánh giá thái độ phải từ 1 đến 5 sao.',
        ]);

        $classroom->students()->updateExistingPivot($validated['student_id'], [
            'attitude' => $validated['attitude'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Đã cập nhật thái độ học tập thành công!',
        ]);
    }
}
