<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required'],
        ]);

        // Determine if input is email or phone
        $loginField = filter_var($request->email, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        
        $credentials = [
            $loginField => $request->email,
            'password' => $request->password
        ];

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('admin.profile.show'));
        }

        return back()->withErrors([
            'email' => 'Thông tin đăng nhập không chính xác.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function studentLogout(Request $request)
    {
        $request->session()->forget('student_profile_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login-student');
    }

    public function laborLogout(Request $request)
    {
        $request->session()->forget('labor_worker_id');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login-labor');
    }

    public function showStudentLogin()
    {
        if (session('student_profile_id')) {
            return redirect()->route('student.program');
        }
        return view('auth.login-student');
    }

    public function studentLogin(Request $request)
    {
        $request->validate([
            'student_code' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $student = \App\Models\StudentProfile::where('student_code', $request->student_code)->first();

        if (!$student) {
            return back()->withErrors([
                'student_code' => 'Mã học viên không tồn tại.',
            ])->onlyInput('student_code');
        }

        // Check password directly in student_profiles table using student_phone (plain text comparison)
        if (!$student->student_phone || $request->password !== $student->student_phone) {
            return back()->withErrors([
                'student_code' => 'Thông tin đăng nhập không chính xác.',
            ])->onlyInput('student_code');
        }

        // Login the student (create a session without using users table)
        $request->session()->put('student_profile_id', $student->id);
        $request->session()->regenerate();

        return redirect()->route('student.program');
    }

    public function showLaborLogin()
    {
        if (session('labor_worker_id')) {
            return redirect()->route('labor.program');
        }
        return view('auth.login-labor');
    }

    public function laborLogin(Request $request)
    {
        $request->validate([
            'cccd' => ['required', 'string'],
            'password' => ['required'],
        ]);

        $worker = \App\Models\Worker::where('id_card', $request->cccd)->first();

        if (!$worker) {
            return back()->withErrors([
                'cccd' => 'Số CCCD không tồn tại.',
            ])->onlyInput('cccd');
        }

        // Check password directly in workers table
        if (!$worker->password || !\Hash::check($request->password, $worker->password)) {
            return back()->withErrors([
                'cccd' => 'Thông tin đăng nhập không chính xác.',
            ])->onlyInput('cccd');
        }

        // Login the worker (create a session without using users table)
        $request->session()->put('labor_worker_id', $worker->id);
        $request->session()->regenerate();

        return redirect()->route('labor.program');
    }
}
