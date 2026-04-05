<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\InputAspirasi; 
use App\Models\Kategori;      
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Exception;

class SiswaController extends Controller
{
    // ==========================================
    // BAGIAN ADMIN (CRUD SISWA) - TIDAK ADA PERUBAHAN
    // ==========================================

    public function index(Request $request)
    {
        $query = Siswa::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('nama_lengkap', 'LIKE', "%{$search}%")
                  ->orWhere('nisn', 'LIKE', "%{$search}%")
                  ->orWhere('kelas', 'LIKE', "%{$search}%");
            });
        }

        $siswas = $query->oldest()->paginate(10)->withQueryString(); 
        
        return view('admin.siswa.index', compact('siswas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'nisn'         => 'required|numeric|unique:siswas,nisn',
            'kelas'        => 'required|string',
            'password'     => 'required|min:4',
        ], [
            'nisn.unique'  => 'Gagal! NISN ini sudah terdaftar.',
            'nisn.numeric' => 'NISN harus berupa angka.',
        ]);

        try {
            Siswa::create([
                'nisn'         => $request->nisn,
                'nama_lengkap' => $request->nama_lengkap,
                'kelas'        => $request->kelas,
                'password'     => Hash::make($request->password),
                'telp'         => '-', 
                'alamat'       => '-', 
            ]);
            return redirect()->back()->with('success', 'Siswa berhasil ditambahkan!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $nisn)
    {
        try {
            $siswa = Siswa::where('nisn', $nisn)->firstOrFail();

            $request->validate([
                'nama_lengkap' => 'required|string|max:255',
                'nisn' => [
                    'required', 'numeric', 
                    Rule::unique('siswas', 'nisn')->ignore($siswa->nisn, 'nisn')
                ],
                'kelas' => 'required|string',
            ], [
                'nisn.unique' => 'NISN sudah digunakan siswa lain.',
            ]);

            $data = [
                'nama_lengkap' => $request->nama_lengkap,
                'nisn'         => $request->nisn,
                'kelas'        => $request->kelas,
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            if ($siswa->nisn != $request->nisn) {
                Siswa::where('nisn', $nisn)->update($data);
            } else {
                $siswa->update($data);
            }

            return redirect()->back()->with('success', 'Data berhasil diperbarui!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }

    public function destroy($nisn)
    {
        try {
            Siswa::where('nisn', $nisn)->delete();
            return back()->with('success', 'Data berhasil dihapus!');
        } catch (Exception $e) {
            return back()->with('error', 'Gagal hapus: ' . $e->getMessage());
        }
    }

    // ==========================================
    // BAGIAN SISWA (DASHBOARD & ASPIRASI)
    // ==========================================

    public function dashboardSiswa() {
        $nisn = Auth::guard('siswa')->user()->nisn;
        
        $total = InputAspirasi::where('nisn', $nisn)->count();
        $proses = InputAspirasi::where('nisn', $nisn)->where('status', 'Proses')->count();
        $selesai = InputAspirasi::where('nisn', $nisn)->where('status', 'Selesai')->count();
        
        // Ambil 5 Laporan Terakhir untuk Dashboard
        $terbaru = InputAspirasi::where('nisn', $nisn)
                                ->with('kategori')
                                ->latest()
                                ->limit(5)
                                ->get();

        return view('siswa.dashboard', compact('total', 'proses', 'selesai', 'terbaru'));
    }

    // MENU UTAMA: Menampilkan Halaman List + Modal Create
    public function showLapor() {
        $nisn = Auth::guard('siswa')->user()->nisn;
        
        // Data untuk Dropdown
        $kategori = Kategori::all();
        
        // Data untuk Tabel Riwayat (Pagination 5)
        $aspirasis = InputAspirasi::where('nisn', $nisn)
                                  ->with(['kategori', 'aspirasi']) 
                                  ->latest()
                                  ->paginate(5); 

        return view('siswa.aspirasi.lapor', compact('kategori', 'aspirasis'));
    }

    // PROSES SIMPAN LAPORAN
    public function storeLaporan(Request $request) {
        $request->validate([
            'id_kategori' => 'required',
            'lokasi'      => 'required',
            'ket'         => 'required'
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('bukti_laporan', 'public');
        }

        InputAspirasi::create([
            'nisn'        => Auth::guard('siswa')->user()->nisn,
            'id_kategori' => $request->id_kategori,
            'lokasi'      => $request->lokasi,
            'ket'         => $request->ket,
            'foto'        => $fotoPath,
            'status'      => 'Menunggu', // Default status awal
        ]);

        return redirect()->route('siswa.aspirasi.index')->with('success', 'Laporan berhasil dikirim!');
    }
}