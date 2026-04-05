<?php

namespace App\Http\Controllers;

use App\Models\InputAspirasi;
use App\Models\Aspirasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AspirasiController extends Controller
{
    // Menampilkan semua data aspirasi untuk Admin
    public function index()
    {
        // Mengambil data laporan beserta relasi Siswa, Kategori, dan Feedback (Aspirasi)
        // Menggunakan latest() agar yang terbaru muncul di atas
        $aspirasis = InputAspirasi::with(['siswa', 'kategori', 'aspirasi'])
                                  ->latest()
                                  ->paginate(10); 
        
        return view('admin.aspirasi.index', compact('aspirasis'));
    }

    // Fungsi untuk Admin memberikan tanggapan (Store Data)
    public function storeTanggapan(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'id_pelaporan' => 'required|exists:input_aspirasis,id_pelaporan', // Pastikan ID Laporan valid
            'status'       => 'required|in:Menunggu,Proses,Selesai',         // Pastikan status sesuai Enum
            'feedback'     => 'required|string',                              // Feedback wajib diisi
        ]);

        // 2. Update Status di Tabel Laporan Utama (input_aspirasis)
        $laporan = InputAspirasi::findOrFail($request->id_pelaporan);
        $laporan->update([
            'status' => $request->status
        ]);

        // 3. Simpan atau Update Tanggapan di Tabel Feedback (aspirasis)
        // updateOrCreate berguna jika admin ingin mengedit tanggapan yang sudah ada
        Aspirasi::updateOrCreate(
            ['id_pelaporan' => $request->id_pelaporan], // Kunci pencarian (Foreign Key)
            [
                'id_admin'     => Auth::guard('admin')->id(), // Ambil ID Admin yang sedang login
                'status'       => $request->status,           // Simpan status juga di tabel aspirasi (sesuai ERD)
                'feedback'     => $request->feedback,         // Isi pesan tanggapan
                'tgl_aspirasi' => now()                       // Waktu tanggapan
            ]
        );

        // 4. Kembali ke halaman sebelumnya dengan pesan sukses
        return back()->with('success', 'Tanggapan berhasil dikirim dan status diperbarui!');
    }
}