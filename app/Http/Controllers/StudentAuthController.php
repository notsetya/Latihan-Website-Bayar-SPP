<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class StudentAuthController extends Controller
{
    // Tampilkan halaman Login
    public function showLoginForm()
    {
        return view('auth.student-login');
    }

    // Proses Login
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::guard('student')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/student/dashboard');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // Tampilkan halaman Register
    public function showRegisterForm()
    {
        return view('auth.student-register');
    }

    // Proses Register
    public function register(Request $request)
    {
        // Validasi data
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:students,email',
            'password' => 'required|min:6|confirmed',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'scanijazah' => 'nullable|mimes:pdf,jpeg,png|max:2048', 
        ]);

        // Simpan file
        $imagePath = $request->file('image') ? $request->file('image')->store('students/profile', 'public') : null;
        $scanPath = $request->file('scanijazah') ? $request->file('scanijazah')->store('students/ijazah', 'public') : null;

        // Buat User Student
        Student::create([
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'image' => $imagePath,
            'scanijazah' => $scanPath,
        ]);

        // Login otomatis setelah register
        Auth::guard('student')->attempt($request->only('email', 'password'));

        return redirect()->route('student.dashboard');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::guard('student')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('student.login');
    }
}