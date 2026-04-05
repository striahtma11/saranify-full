<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Siswa;          // Model Siswa
use App\Models\InputAspirasi;  // WAJIB ADA: Untuk hitung data aspirasi di dashboard admin

class AuthController extends Controller
{
    // --- 1. HALAMAN LOGIN ---
    public function showLogin()
    {
        return view('auth.login');
    }

    // --- 2. PROSES LOGIN ---
    public function login(Request $request)
    {
        $request->validate([
            'nisn'     => 'required_without:username',
            'username' => 'required_without:nisn',
            'password' => 'required',
        ]);

        // Login Admin (Pakai Username)
        if ($request->filled('username')) {
            if (Auth::guard('admin')->attempt(['username' => $request->username, 'password' => $request->password])) {
                return redirect()->route('admin.dashboard');
            }
        }

        // Login Siswa (Pakai NISN)
        if ($request->filled('nisn')) {
            if (Auth::guard('siswa')->attempt(['nisn' => $request->nisn, 'password' => $request->password])) {
                return redirect()->route('siswa.dashboard');
            }
        }

        return back()->with('error', 'Login Gagal! Cek NISN/Username dan Password.');
    }

    // --- 3. PROSES LOGOUT ---
    public function logout()
    {
        if (Auth::guard('admin')->check()) {
            Auth::guard('admin')->logout();
        } elseif (Auth::guard('siswa')->check()) {
            Auth::guard('siswa')->logout();
        }
        return redirect('/');
    }

    // --- 4. API UNTUK AUTOFILL DATA SISWA (Jangan Dihapus) ---
    public function getSiswaByNisn($nisn)
    {
        $siswa = Siswa::where('nisn', $nisn)->first();

        if ($siswa) {
            return response()->json([
                'status' => 'success',
                'data'   => $siswa
            ]);
        } else {
            return response()->json(['status' => 'error'], 404);
        }
    }
    
    // --- 5. DASHBOARD ADMIN (PERBAIKAN UTAMA DISINI) ---
    public function adminDashboard() 
    { 
        // Hitung Statistik untuk Kartu Atas
        $total_laporan  = InputAspirasi::count();
        $total_menunggu = InputAspirasi::where('status', 'Menunggu')->count();
        $total_selesai  = InputAspirasi::where('status', 'Selesai')->count();

        // Ambil 5 Data Terbaru untuk Tabel Bawah
        // Menggunakan 'with' agar bisa ambil nama siswa & kategori (Relasi)
        $laporan_terbaru = InputAspirasi::with(['siswa', 'kategori'])
                            ->latest() // Urutkan dari yang terbaru
                            ->limit(5) // Cuma ambil 5
                            ->get();

        // Kirim semua variabel ke view admin.dashboard
        return view('admin.dashboard', compact(
            'total_laporan', 
            'total_menunggu', 
            'total_selesai',
            'laporan_terbaru'
        )); 
    }
}