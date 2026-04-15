<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    // 1. Tampilkan Dashboard
    public function index()
    {
        $student = Auth::guard('student')->user();

        // Ambil data transaction student ini
        $transactions = Transaction::where('student_id', $student->id)
            ->orderByDesc('created_at')
            ->get();
            
        // Status pembayaran terakhir
        $lastTransaction = $transactions->first();

        // Hitung total tagihan pending
        $totalUnpaid = Transaction::where('student_id', $student->id)
            ->where('status', 'pending')
            ->sum('amount');

        return view('student.dashboard', compact('student', 'lastTransaction', 'totalUnpaid', 'transactions'));
    }

    // 2. Proses Upload Bukti Bayar
    public function pay(Request $request)
    {
        $student = Auth::guard('student')->user();

        // Validasi input
        $request->validate([
            'payment_method' => 'required|in:transfer,cash,ewallet',
            'amount' => 'required|numeric|min:0',
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'notes' => 'nullable|string|max:255',
        ]);

        // Simpan bukti bayar
        $path = $request->file('payment_proof')->store('bukti_bayar', 'public');

        // Dapatkan department student (untuk relasi)
        // Jika student belum punya department, kita set null atau default (opsional)
        $departmentId = $student->department_id; 

        // Buat Transaksi Baru
        Transaction::create([
            'student_id' => $student->id,
            'department_id' => $departmentId,
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'payment_proof' => $path,
            'status' => 'pending', // Otomatis pending menunggu admin approve
            'notes' => $request->notes,
        ]);

        return redirect()->back()->with('success', 'Bukti pembayaran berhasil dikirim! Menunggu verifikasi Admin.');
    }

    /**
     * Tampilkan halaman edit biodata
     */
    public function editProfile()
    {
        $student = Auth::guard('student')->user();
        return view('student.profile', compact('student'));
    }

    /**
     * Proses update biodata
     */
    public function updateProfile(Request $request)
    {
        $student = Auth::guard('student')->user();

        // Validasi
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email,' . $student->id,
            'phone' => 'required|string|max:20',
            'password' => 'nullable|min:6|confirmed',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'scanijazah' => 'nullable|mimes:pdf,jpeg,png|max:2048',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ];

        // Update password hanya jika diisi
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Handle upload foto profil baru
        if ($request->hasFile('image')) {
            if ($student->image) Storage::disk('public')->delete($student->image);
            $data['image'] = $request->file('image')->store('students/profile', 'public');
        }

        // Handle upload scan ijazah baru
        if ($request->hasFile('scanijazah')) {
            if ($student->scanijazah) Storage::disk('public')->delete($student->scanijazah);
            $data['scanijazah'] = $request->file('scanijazah')->store('students/ijazah', 'public');
        }

        // Simpan ke database
        $student->update($data);

        return redirect()->back()->with('success', 'Biodata berhasil diperbarui!');
    }
}