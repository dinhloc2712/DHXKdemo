<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function profile()
    {
        $studentId = session('student_profile_id');
        if (!$studentId) {
            return redirect()->route('login-student');
        }
        $student = \App\Models\StudentProfile::find($studentId);
        return view('student.profile.index', compact('student'));
    }

    public function profileEdit()
    {
        $studentId = session('student_profile_id');
        if (!$studentId) {
            return redirect()->route('login-student');
        }
        $student = \App\Models\StudentProfile::find($studentId);
        return view('student.profile.edit', compact('student'));
    }

    public function profileUpdate(Request $request)
    {
        $studentId = session('student_profile_id');
        if (!$studentId) {
            return redirect()->route('login-student');
        }
        $student = \App\Models\StudentProfile::find($studentId);

        if (!$student) {
            return back()->with('error', 'Không tìm thấy thông tin hồ sơ.');
        }

        $request->validate([
            'full_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date',
            'student_phone' => 'required|string|max:20',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $updateData = [
            'full_name' => $request->full_name,
            'date_of_birth' => $request->date_of_birth,
            'student_phone' => $request->student_phone,
        ];

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public', $fileName);
            $updateData['avatar'] = $fileName;
        }

        $student->update($updateData);

        return redirect()->route('student.profile')->with('success', 'Cập nhật hồ sơ thành công.');
    }

    public function fees()
    {
        $studentId = session('student_profile_id');
        if (!$studentId) {
            return redirect()->route('login-student');
        }
        $student = \App\Models\StudentProfile::find($studentId);
        $fees = \App\Models\StudentFee::where('student_id', $studentId)->with('transaction')->orderBy('created_at', 'desc')->get();
        return view('student.fees.index', compact('student', 'fees'));
    }

    public function schedule(Request $request)
    {
        $studentId = session('student_profile_id');
        if (!$studentId) {
            return redirect()->route('login-student');
        }
        $student = \App\Models\StudentProfile::find($studentId);

        // Get the student's active classroom
        $classroom = $student->classrooms()->wherePivot('status', 'active')->first();

        if (!$classroom) {
            return view('student.study.schedule', compact('student', 'classroom'));
        }

        // Get current month from request or use current month
        $month = $request->get('month');
        $currentMonth = $month ? \Carbon\Carbon::parse($month . '-01') : \Carbon\Carbon::now()->startOfMonth();

        // Get teaching sessions for the classroom in the current month
        $sessions = \App\Models\TeachingSession::where('classroom_id', $classroom->id)
            ->whereYear('session_date', $currentMonth->year)
            ->whereMonth('session_date', $currentMonth->month)
            ->with('items')
            ->get()
            ->groupBy(fn($session) => $session->session_date->format('Y-m-d'));

        return view('student.study.schedule', compact('student', 'classroom', 'currentMonth', 'sessions'));
    }

    public function grades()
    {
        $studentId = session('student_profile_id');
        if (!$studentId) {
            return redirect()->route('login-student');
        }
        $student = \App\Models\StudentProfile::find($studentId);

        // Get the student's active classroom
        $classroom = $student->classrooms()->wherePivot('status', 'active')->first();

        $grades = collect();
        $finalGrade = null;

        if ($classroom) {
            // Get classroom grades with config
            $grades = \App\Models\ClassroomGrade::where('student_id', $studentId)
                ->where('classroom_id', $classroom->id)
                ->with('config')
                ->orderBy('graded_at', 'desc')
                ->get();

            // Get final grade
            $finalGrade = \App\Models\ClassroomFinalGrade::where('student_id', $studentId)
                ->where('classroom_id', $classroom->id)
                ->first();
        }

        return view('student.study.grades', compact('student', 'classroom', 'grades', 'finalGrade'));
    }

    public function publicProgram()
    {
        $studentId = session('student_profile_id');
        if (!$studentId) {
            return redirect()->route('login-student');
        }
        $student = \App\Models\StudentProfile::find($studentId);

        $studyAbroadCategoryId = \App\Models\SiteSetting::get('labor_study_abroad_category');
        $exportCategoryId = \App\Models\SiteSetting::get('labor_export_category');

        $collectDescendantIds = function (int $parentId) use (&$collectDescendantIds): array {
            $ids = [$parentId];
            $children = \App\Models\PostCategory::where('parent_id', $parentId)->pluck('id');
            foreach ($children as $childId) {
                $ids = array_merge($ids, $collectDescendantIds($childId));
            }
            return $ids;
        };

        // Query Study Abroad posts
        $studyAbroadPosts = collect();
        if ($studyAbroadCategoryId) {
            $studyAbroadIds = $collectDescendantIds((int) $studyAbroadCategoryId);
            $studyAbroadPosts = \App\Models\Post::with('blocks')
                ->where('status', 'published')
                ->whereIn('category_id', $studyAbroadIds)
                ->latest()
                ->get();
        }

        // Query Export posts
        $exportPosts = collect();
        if ($exportCategoryId) {
            $exportIds = $collectDescendantIds((int) $exportCategoryId);
            $exportPosts = \App\Models\Post::with('blocks')
                ->where('status', 'published')
                ->whereIn('category_id', $exportIds)
                ->latest()
                ->get();
        }

        // Get global header/footer settings
        $defaultHeaderContent = [
            'logo' => '',
            'logo_text' => config('app.name', 'KBTECH'),
            'logo_link' => '/',
            'buttons' => [],
            'navsub_buttons' => [],
            'navsub_groups' => [],
            'navsub_bg_color' => '',
            'navsub_height' => '',
            'navsub_font_size' => '',
            'bg_color' => '#ffffff',
            'text_color' => '#000000',
            'font_family' => 'inherit',
            'full_width' => false,
        ];

        $defaultFooterContent = [
            'logo_url' => '',
            'about_text' => config('app.name', 'KBTECH') . ' - Landing page builder',
            'copyright' => 'Copyright © ' . now()->year . ' ' . config('app.name', 'KBTECH'),
            'columns' => [],
            'socials' => [],
            'bg_color' => '#2D3748',
            'text_color' => '#ffffff',
            'full_width' => false,
        ];

        $globalHeaderRaw = \App\Models\SiteSetting::get('global_header_content');
        $globalHeaderContent = is_string($globalHeaderRaw) ? json_decode($globalHeaderRaw, true) : null;
        if (!is_array($globalHeaderContent)) $globalHeaderContent = [];
        $globalHeaderContent = array_merge($defaultHeaderContent, $globalHeaderContent);

        $globalFooterRaw = \App\Models\SiteSetting::get('global_footer_content');
        $globalFooterContent = is_string($globalFooterRaw) ? json_decode($globalFooterRaw, true) : null;
        if (!is_array($globalFooterContent)) $globalFooterContent = [];
        $globalFooterContent = array_merge($defaultFooterContent, $globalFooterContent);

        $marqueeText = \App\Models\SiteSetting::get('labor_program_marquee_text');
        if (is_null($marqueeText)) {
            $marqueeText = 'Chào mừng bạn đến với Cổng thông tin Chương trình của KBTECH! Khám phá ngay các cơ hội du học Nhật Bản, Hàn Quốc, Đài Loan và hàng ngàn vị trí xuất khẩu lao động, kỹ sư chất lượng cao thu nhập hấp dẫn! Chúc bạn tìm được cơ hội phát triển bản thân lý tưởng nhất!';
        }

        return view('student.program', compact(
            'student',
            'studyAbroadPosts',
            'exportPosts',
            'globalHeaderContent',
            'globalFooterContent',
            'marqueeText'
        ));
    }
}
