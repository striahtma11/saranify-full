@section('title', 'Kategori Pengaduan')
@extends('layouts.admin')

@section('content_admin')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* 1. CONTAINER POPUP (KECIL TAPI RAPI) */
    div.swal2-popup.swal-mini { 
        width: 320px !important; 
        padding: 20px !important; 
        border-radius: 16px !important;
    }

    /* 2. JUDUL */
    h2.swal2-title.swal-title-mini { 
        font-size: 18px !important; 
        font-weight: 700 !important; 
        margin: 15px 0 5px 0 !important;
        color: #1e293b !important;
    }

    /* 3. TEKS */
    div.swal2-html-container.swal-text-mini { 
        font-size: 13px !important; 
        margin: 5px 0 15px 0 !important;
        color: #64748b !important;
    }

    /* 4. ICON FIX - RAHASIA AGAR TIDAK GEPENG */
    div.swal2-icon {
        transform: scale(0.65) !important; 
        margin-top: 5px !important;
        margin-bottom: 0 !important;
    }

    /* 5. TOMBOL */
    div.swal2-actions { 
        margin-top: 10px !important; 
        gap: 8px !important; 
    }
    button.swal2-confirm, button.swal2-cancel {
        font-size: 12px !important; 
        padding: 8px 24px !important; 
        border-radius: 8px !important; 
        box-shadow: none !important;
        font-weight: 600 !important;
    }
    
    .btn-confirm-delete { background-color: #ef4444 !important; }
    .btn-cancel-delete { background-color: #f1f5f9 !important; color: #64748b !important; }
    .btn-confirm-ok { background-color: #1e3a8a !important; }

    /* CSS LAINNYA (CARD & LAYOUT) */
    .fw-800 { font-weight: 800; }
    .btn-primary-custom { background: var(--brand-navy); color: white; border: none; }
    .btn-primary-custom:hover { background: var(--brand-blue); transform: translateY(-2px); }
    
    /* PERBAIKAN DROPDOWN KETIMPA */
    .category-card-mini { 
        transition: all 0.2s ease; 
        border: 1px solid transparent !important; 
        position: relative; /* Penting */
        z-index: 1; 
        overflow: visible !important; /* Agar dropdown bisa keluar dari kotak */
    }
    .category-card-mini:hover { 
        transform: translateY(-5px); 
        box-shadow: 0 15px 30px rgba(30, 58, 138, 0.08) !important; 
        border-color: #f1f5f9 !important; 
        z-index: 100; /* Naikkan layer saat di-hover agar dropdown di atas elemen lain */
    }

    .icon-shape-mini { width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; border-radius: 12px; }
    .bg-primary-soft { background-color: #e0f2fe; color: #0369a1; }
    .form-control-custom-mini { background: #f8fafc; border: 1.5px solid #f1f5f9; border-radius: 10px; padding: 10px 12px; font-weight: 600; font-size: 13px; width: 100%; transition: 0.2s; }
    .form-control-custom-mini:focus { background: #fff; border-color: var(--brand-blue); box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.05); outline: none; }
    :root { --brand-navy: #1e3a8a; --brand-blue: #3b82f6; }
</style>

@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({ 
            title: 'Berhasil!', 
            text: "{{ session('success') }}", 
            icon: 'success', 
            showConfirmButton: true, // Ada tombol OK
            confirmButtonText: 'Oke',
            customClass: { popup: 'swal-mini', title: 'swal-title-mini', htmlContainer: 'swal-text-mini', confirmButton: 'btn-confirm-ok' } 
        });
    });
</script>
@endif

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({ 
            title: 'Gagal!', 
            html: "{!! implode('<br>', $errors->all()) !!}", 
            icon: 'error', 
            showConfirmButton: true,
            confirmButtonText: 'Tutup',
            customClass: { popup: 'swal-mini', title: 'swal-title-mini', htmlContainer: 'swal-text-mini', confirmButton: 'btn-confirm-delete' } 
        });
    });
</script>
@endif

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3" data-aos="fade-down">
    <div>
        <h5 class="fw-800 text-dark mb-1">Kategori Pengaduan</h5>
        <p class="text-muted mb-0" style="font-size: 12px; font-weight: 600;">
            Kelola klasifikasi laporan sarana prasarana sekolah.
        </p>
    </div>
    <button class="btn btn-primary-custom rounded-pill px-4 py-2 fw-800 shadow-sm transition-all" data-bs-toggle="modal" data-bs-target="#modalTambahKategori" style="font-size: 12px;">
        <i class="bi bi-plus-lg me-2"></i> Tambah Kategori
    </button>
</div>

<div class="row g-3">
    @forelse($kategoris as $k) 
    <div class="col-md-4" data-aos="fade-up">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100 category-card-mini">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="icon-shape-mini bg-primary-soft text-primary">
                    <i class="bi bi-tag-fill fs-5"></i>
                </div>
                
                <div class="dropdown">
                    <button class="btn btn-action-dot-mini" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 p-2 animate slideIn" style="z-index: 1055;">
                        <li>
                            <button class="dropdown-item rounded-2 fw-700 small" data-bs-toggle="modal" data-bs-target="#modalEditKategori{{ $k->id_kategori }}">
                                <i class="bi bi-pencil-square me-2 text-warning"></i> Edit
                            </button>
                        </li>
                        <li>
                            <button class="dropdown-item rounded-2 fw-700 small text-danger" onclick="handleDelete({{ $k->id_kategori }}, '{{ $k->ket_kategori }}')">
                                <i class="bi bi-trash3-fill me-2"></i> Hapus
                            </button>
                            <form id="delete-form-{{ $k->id_kategori }}" action="{{ route('admin.kategori.destroy', $k->id_kategori) }}" method="POST" style="display: none;">
                                @csrf @method('DELETE')
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
            <h6 class="fw-800 text-dark mb-2" style="font-size: 14px;">{{ $k->ket_kategori }}</h6>
            <p class="text-muted fw-600 mb-0" style="font-size: 11px; line-height: 1.5;">
                {{ $k->deskripsi ?? 'Kategori Laporan' }}
            </p>
        </div>
    </div>

    <div class="modal fade" id="modalEditKategori{{ $k->id_kategori }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" style="max-width: 400px; margin: auto;">
                <div class="modal-header border-0 p-4 pb-0"><h6 class="fw-800 text-dark mb-0">Edit Kategori</h6><button type="button" class="btn-close small" data-bs-dismiss="modal"></button></div>
                <form action="{{ route('admin.kategori.update', $k->id_kategori) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label small fw-800 text-muted text-uppercase">Nama Kategori</label>
                            <input type="text" name="ket_kategori" class="form-control-custom-mini" value="{{ $k->ket_kategori }}" required>
                        </div>
                        <div class="mb-0">
                            <label class="form-label small fw-800 text-muted text-uppercase">Deskripsi (Opsional)</label>
                            <textarea name="deskripsi" class="form-control-custom-mini" rows="3">{{ $k->deskripsi ?? '' }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0"><button type="submit" class="btn btn-primary-custom w-100 rounded-3 py-2 fw-800 shadow-sm" style="font-size: 13px;">Simpan Perubahan</button></div>
                </form>
            </div>
        </div>
    </div>

    @empty
    <div class="col-12 text-center py-5">
        <div class="text-muted small fw-600">Belum ada kategori yang dibuat.</div>
    </div>
    @endforelse
</div>

<div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" style="max-width: 400px; margin: auto;">
            <div class="modal-header border-0 p-4 pb-0"><h6 class="fw-800 text-dark mb-0">Buat Kategori Baru</h6><button type="button" class="btn-close small" data-bs-dismiss="modal"></button></div>
            <form action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-800 text-muted text-uppercase">Nama Kategori</label>
                        <input type="text" name="ket_kategori" class="form-control-custom-mini" placeholder="Contoh: Sarana Olahraga" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-800 text-muted text-uppercase">Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" class="form-control-custom-mini" rows="3" placeholder="Penjelasan singkat..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0"><button type="submit" class="btn btn-primary-custom w-100 rounded-3 py-2 fw-800 shadow-sm" style="font-size: 13px;">Simpan Kategori</button></div>
            </form>
        </div>
    </div>
</div>

<script>
    function handleDelete(id, nama) {
        Swal.fire({
            title: 'Hapus Kategori?',
            html: `Hapus <b>${nama}</b> secara permanen?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            // Class custom super mini (SAMA DENGAN SISWA)
            customClass: { 
                popup: 'swal-mini', 
                title: 'swal-title-mini', 
                htmlContainer: 'swal-text-mini', 
                confirmButton: 'btn-confirm-delete', 
                cancelButton: 'btn-cancel-delete' 
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) { document.getElementById('delete-form-' + id).submit(); }
        })
    }
</script>
@endsection