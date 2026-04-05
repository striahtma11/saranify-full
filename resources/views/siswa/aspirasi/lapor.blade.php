@section('title', 'Daftar Aspirasi')
@extends('layouts.siswa')

@section('content_siswa')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

{{-- STYLE KHUSUS --}}
<style>
    /* POPUP MINI STYLE */
    div.swal2-popup.swal-mini { width: 300px !important; padding: 20px !important; border-radius: 16px !important; }
    h2.swal2-title.swal-title-mini { font-size: 18px !important; font-weight: 700 !important; color: #1e293b !important; }
    div.swal2-html-container.swal-text-mini { font-size: 13px !important; color: #64748b !important; }
    div.swal2-icon { transform: scale(0.65) !important; margin-top: 5px !important; margin-bottom: 0 !important; }
    button.swal2-confirm { background-color: #2563eb !important; font-size: 12px !important; padding: 8px 24px !important; border-radius: 8px !important; }

    /* CARD & TABLE STYLE */
    .btn-primary-custom { background: var(--brand-color); color: white; border: none; }
    .btn-primary-custom:hover { background: #1d4ed8; transform: translateY(-1px); }
    
    .form-control-custom { background: #f8fafc; border: 1.5px solid #f1f5f9; border-radius: 10px; padding: 10px 15px; font-size: 13px; }
    .form-control-custom:focus { background: #fff; border-color: var(--brand-color); box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1); outline: none; }
    
    .table thead th { vertical-align: middle; border-bottom: 1.5px solid #f1f5f9; background-color: #fcfdfe; text-transform: uppercase; font-size: 11px; letter-spacing: 0.5px; color: #64748b; font-weight: 800; }
    .fw-800 { font-weight: 800; }
</style>

{{-- NOTIFIKASI SUKSES --}}
@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({ 
            title: 'Berhasil!', 
            text: "{{ session('success') }}", 
            icon: 'success', 
            showConfirmButton: true,
            confirmButtonText: 'Oke',
            customClass: { popup: 'swal-mini', title: 'swal-title-mini', htmlContainer: 'swal-text-mini' }
        });
    });
</script>
@endif

<div class="container-fluid px-0">
    
    {{-- HEADER & TOMBOL TAMBAH --}}
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h5 class="fw-800 text-dark mb-1">Daftar Aspirasi</h5>
            <p class="text-muted mb-0" style="font-size: 12px; font-weight: 600;">
                Kelola laporan dan pantau tanggapan sekolah di sini.
            </p>
        </div>
        {{-- TOMBOL MEMBUKA MODAL --}}
        <button class="btn btn-primary-custom rounded-pill px-3 py-2 shadow-sm transition-all d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalLapor" style="font-size: 13px; font-weight: 600;">
            <i class="bi bi-plus-lg"></i> <span>Buat Laporan</span>
        </button>
    </div>

    {{-- TABEL DATA (CRUD STYLE) --}}
    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4 py-3" style="width: 50px;">NO</th>
                        <th style="width: 200px;">KATEGORI & TANGGAL</th>
                        <th style="width: 250px;">ISI LAPORAN</th>
                        <th class="text-center" style="width: 100px;">BUKTI</th>
                        <th class="text-center" style="width: 150px;">STATUS</th>
                        <th class="text-center pe-4">FEEDBACK ADMIN</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aspirasis as $index => $row)
                    <tr>
                        <td class="ps-4">
                            <span class="fw-bold text-muted small">{{ $aspirasis->firstItem() + $index }}</span>
                        </td>
                        <td>
                            <div class="fw-800 text-dark" style="font-size: 13px;">{{ $row->kategori->ket_kategori ?? 'Umum' }}</div>
                            <div class="text-muted small" style="font-size: 11px;">
                                <i class="bi bi-calendar3 me-1"></i>{{ \Carbon\Carbon::parse($row->created_at)->format('d M Y') }}
                            </div>
                        </td>
                        <td>
                            <div class="fw-bold text-dark mb-1" style="font-size: 12px;">{{ Str::limit($row->lokasi, 30) }}</div>
                            <p class="text-muted mb-0 text-truncate" style="font-size: 11px; max-width: 280px;">
                                {{ $row->ket }}
                            </p>
                        </td>
                        
                        {{-- KOLOM BUKTI FOTO --}}
                        <td class="text-center">
                            @if($row->foto)
                                <a href="{{ asset('storage/' . $row->foto) }}" target="_blank" 
                                   class="btn btn-light border btn-sm rounded-3 px-2 py-1" 
                                   style="font-size: 10px; color: #475569;"
                                   title="Lihat Bukti Foto">
                                    <i class="bi bi-image text-primary fs-6"></i>
                                </a>
                            @else
                                <span class="text-muted opacity-50" style="font-size: 10px; font-style: italic;">-</span>
                            @endif
                        </td>

                        <td class="text-center">
                            @if($row->status == 'Selesai')
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-800" style="font-size: 9px;">SELESAI</span>
                            @elseif($row->status == 'Proses')
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-800" style="font-size: 9px;">PROSES</span>
                            @else
                                <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2 fw-800" style="font-size: 9px;">MENUNGGU</span>
                            @endif
                        </td>
                        
                        {{-- FEEDBACK ADMIN (LAYOUT DIPERBAIKI) --}}
                        <td class="text-center pe-4">
                            @if($row->aspirasi && $row->aspirasi->feedback)
                                <div class="bg-light p-2 rounded-3 border border-light-subtle text-start">
                                    {{-- HEADER DISATUKAN (Label + Waktu) --}}
                                    <div class="d-flex align-items-center gap-2 mb-1">
                                        <div class="d-flex align-items-center gap-1">
                                            <i class="bi bi-reply-fill text-primary"></i>
                                            <span class="fw-800 text-dark" style="font-size: 10px;">TANGGAPAN</span>
                                        </div>
                                        <span class="text-muted" style="font-size: 9px;">•</span>
                                        <small class="text-muted fw-bold" style="font-size: 9px;">
                                            {{ $row->aspirasi->updated_at->locale('id')->diffForHumans() }}
                                        </small>
                                    </div>
                                    
                                    <p class="mb-0 text-muted" style="font-size: 11px; line-height: 1.3;">
                                        {{ $row->aspirasi->feedback }}
                                    </p>
                                </div>
                            @else
                                <span class="text-muted small fst-italic" style="font-size: 11px;">Belum ada tanggapan</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="d-flex flex-column align-items-center justify-content-center opacity-50">
                                <i class="bi bi-inbox fs-1 mb-2"></i>
                                <p class="small fw-bold mb-0">Belum ada laporan yang kamu kirim.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- PAGINATION --}}
        <div class="p-3 border-top">
            <div class="d-flex justify-content-end">
                {{ $aspirasis->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>

</div>

{{-- MODAL LAPOR (FORM INPUT) --}}
<div class="modal fade" id="modalLapor" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" style="max-width: 480px; margin: auto;"> 
            <div class="modal-header border-0 p-4 pb-0">
                <h6 class="fw-800 text-dark mb-0">Buat Laporan Baru</h6>
                <button type="button" class="btn-close small" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('siswa.aspirasi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    {{-- Kategori --}}
                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-1" style="font-size: 11px;">KATEGORI MASALAH</label>
                        <select name="id_kategori" class="form-select form-control-custom" required>
                            <option value="" disabled selected>Pilih Kategori</option>
                            @foreach($kategori as $k)
                                <option value="{{ $k->id_kategori }}">{{ $k->ket_kategori }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Lokasi --}}
                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-1" style="font-size: 11px;">LOKASI KEJADIAN</label>
                        <input type="text" name="lokasi" class="form-control form-control-custom" placeholder="" required>
                    </div>

                    {{-- Isi Laporan --}}
                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-1" style="font-size: 11px;">DESKRIPSI MASALAH</label>
                        <textarea name="ket" class="form-control form-control-custom" rows="4" placeholder="Jelaskan detail kerusakan atau masalah" required></textarea>
                    </div>

                    {{-- Bukti Foto --}}
                    <div class="mb-2">
                        <label class="small fw-bold text-muted mb-1" style="font-size: 11px;">BUKTI FOTO</label>
                        <input type="file" name="foto" class="form-control form-control-custom" accept="image/*">
                        <div class="form-text small text-muted" style="font-size: 10px;">Maksimal ukuran 2MB.</div>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" class="btn btn-primary-custom w-100 rounded-3 py-2 fw-bold shadow-sm" style="font-size: 13px;">
                        <i class="bi bi-send-fill me-2"></i> Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection