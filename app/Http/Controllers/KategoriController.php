<?php

namespace App\Http\Controllers; // <--- Namespace di luar folder Admin

use App\Http\Controllers\Controller;
use App\Models\Kategori; 
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    // MENAMPILKAN HALAMAN KATEGORI
    public function index()
    {
        // Ambil data kategori terbaru
        $kategoris = Kategori::latest()->get(); 
        
        // Kirim variabel $kategoris ke view
        return view('admin.kategori.index', compact('kategoris'));
    }

    // MENYIMPAN KATEGORI BARU
    public function store(Request $request)
    {
        $request->validate([
            'ket_kategori' => 'required|string|max:50',
            // 'deskripsi' dihapus validasinya kalau di DB gak ada kolomnya, 
            // tapi kalau ada biarkan nullable.
        ]);

        Kategori::create([
            'ket_kategori' => $request->ket_kategori,
            // Jika tabelmu ada kolom deskripsi, uncomment baris bawah:
            // 'deskripsi' => $request->deskripsi, 
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil ditambahkan!');
    }

    // UPDATE KATEGORI
    public function update(Request $request, $id)
    {
        // Pastikan primary key di model Kategori kamu 'id_kategori' atau 'id'
        // Kalau pakai 'id_kategori', gunakan findOrFail($id) biasanya aman jika model sudah diset protected $primaryKey = 'id_kategori';
        $kategori = Kategori::findOrFail($id);
        
        $request->validate([
            'ket_kategori' => 'required|string|max:50',
        ]);

        $kategori->update([
            'ket_kategori' => $request->ket_kategori,
            // 'deskripsi' => $request->deskripsi,
        ]);

        return redirect()->back()->with('success', 'Kategori berhasil diperbarui!');
    }

    // HAPUS KATEGORI
    public function destroy($id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->delete();
        
        return redirect()->back()->with('success', 'Kategori berhasil dihapus!');
    }
}