@section('title', 'Manajemen Data Siswa')
@extends('layouts.admin')

@section('content_admin')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    /* 1. CONTAINER POPUP MINI */
    div.swal2-popup.swal-mini { 
        width: 300px !important; 
        padding: 20px 10px !important; /* Padding atas-bawah agak lega biar icon ga kepotong */
        border-radius: 15px !important;
    }

    /* 2. JUDUL */
    h2.swal2-title.swal-title-mini { 
        font-size: 18px !important; 
        font-weight: 700 !important; 
        margin: 5px 0 !important;
        color: #334155 !important;
    }

    /* 3. TEKS */
    div.swal2-html-container.swal-text-mini { 
        font-size: 12px !important; 
        margin: 5px 0 15px 0 !important;
        color: #64748b !important;
        line-height: 1.4 !important;
    }

    /* 4. ICON FIX (MENGGUNAKAN SCALE AGAR TIDAK PENYOK) */
    div.swal2-icon {
        transform: scale(0.65) !important; /* Kecilkan 65% dari ukuran asli */
        margin-top: 5px !important;
        margin-bottom: 0 !important;
        /* Hapus override manual width/height/border sebelumnya yang bikin aneh */
    }

    /* 5. TOMBOL */
    div.swal2-actions { 
        margin: 5px 0 0 0 !important; 
        gap: 8px !important; 
    }
    button.swal2-confirm, button.swal2-cancel {
        font-size: 12px !important; 
        padding: 8px 20px !important; 
        border-radius: 8px !important; 
        box-shadow: none !important;
    }
    
    .btn-confirm-delete { background-color: #ef4444 !important; }
    .btn-cancel-delete { background-color: #f1f5f9 !important; color: #64748b !important; }
    .btn-confirm-ok { background-color: #1e3a8a !important; }

    /* STYLE LAIN (Layout & Tabel) */
    :root { --brand-navy: #1e3a8a; --brand-blue: #3b82f6; }
    .fw-800 { font-weight: 800; }
    .btn-primary-custom { background-color: var(--brand-navy) !important; color: white !important; border: none; }
    .btn-primary-custom:hover { background-color: var(--brand-blue) !important; transform: translateY(-1px); }
    .btn-warning-soft { background: #fffcf0; color: #b45309; border: 1px solid #fef3c7; }
    .btn-danger-soft { background: #fff5f5; color: #e53e3e; border: 1px solid #fed7d7; }
    .form-control-custom { background: #f8fafc; border: 1.5px solid #f1f5f9; border-radius: 10px; padding: 8px 12px; font-weight: 600; font-size: 13px; width: 100%; transition: 0.2s; }
    .form-control-custom:focus { background: #fff; border-color: var(--brand-blue); box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.05); outline: none; }
    .table thead th { vertical-align: middle; border-bottom: 1.5px solid #f1f5f9; background-color: #fcfdfe; }
    input[type=number]::-webkit-inner-spin-button, input[type=number]::-webkit-outer-spin-button { -webkit-appearance: none; margin: 0; }
    .paginate-mini .pagination { margin-bottom: 0; gap: 5px; }
    .paginate-mini .page-link { border: none !important; border-radius: 8px !important; color: #64748b !important; font-weight: 700; font-size: 12px; padding: 6px 12px; }
    .paginate-mini .page-item.active .page-link { background-color: var(--brand-navy) !important; color: white !important; box-shadow: 0 4px 10px rgba(30, 58, 138, 0.3); }
    .paginate-mini .page-item.disabled .page-link { opacity: 0.5; }
</style>

@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({ 
                title: 'Berhasil!', 
                text: "{{ session('success') }}", 
                icon: 'success', 
                timer: 1500, 
                showConfirmButton: false, 
                customClass: { popup: 'swal-mini', title: 'swal-title-mini', htmlContainer: 'swal-text-mini' }
            });
        });
    </script>
@endif

@if(session('error'))
    <div class="alert alert-danger shadow-sm border-0 mb-4 rounded-3 small fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}</div>
@endif

@if($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({ 
                title: 'Gagal!', 
                html: "{!! implode('<br>', $errors->all()) !!}", 
                icon: 'error', 
                customClass: { popup: 'swal-mini', title: 'swal-title-mini', htmlContainer: 'swal-text-mini', confirmButton: 'btn-confirm-ok' } 
            });
        });
    </script>
@endif

<div class="mb-4" data-aos="fade-down">
    <h5 class="fw-800 text-dark mb-1">Manajemen Siswa</h5>
    <p class="text-muted mb-0" style="font-size: 12px; font-weight: 600;">Total Terdaftar: <span class="badge rounded-pill ms-1 px-2 py-1 bg-primary-soft text-primary" style="font-size: 10px;">{{ $siswas->total() }} Siswa</span></p>
</div>

<div class="d-flex justify-content-between align-items-center mb-3" data-aos="fade-up">
    <div class="position-relative" style="width: 300px;">
        <input type="text" id="searchInput" class="form-control border-0 shadow-sm ps-5 rounded-4" placeholder="Cari Nama / NISN" value="{{ request('search') }}" style="font-size: 13px; height: 38px; background: #fff;">
        <i class="bi bi-search position-absolute text-muted" style="top: 50%; left: 18px; transform: translateY(-50%); font-size: 14px;"></i>
    </div>
    <div>
        <button class="btn btn-primary-custom rounded-pill px-3 fw-bold shadow-sm transition-all d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahSiswa" style="font-size: 12px; height: 38px;">
            <i class="bi bi-person-plus-fill"></i> <span>Tambah Siswa</span>
        </button>
    </div>
</div>

<div id="dataContainer">
    <div class="card border-0 shadow-sm mb-3" style="border-radius: 20px;" data-aos="fade-up">
        <div class="table-responsive p-0">
            <table class="table table-hover align-middle mb-0" style="table-layout: fixed;">
                <thead class="bg-light">
                    <tr class="text-muted fw-800" style="font-size: 10px; letter-spacing: 0.8px;">
                        <th class="ps-4 py-3" style="width: 50px;">NO</th>
                        <th style="width: 280px;">NAMA LENGKAP</th>
                        <th style="width: 120px;">NISN</th>
                        <th style="width: 180px;">KELAS</th>
                        <th class="text-center pe-4" style="width: 100px;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siswas as $index => $s)
                    <tr>
                        <td class="ps-4"><span class="fw-800 text-muted" style="font-size: 12px;">{{ $siswas->firstItem() + $index }}</span></td>
                        <td><div class="fw-800 text-dark text-truncate" style="font-size: 13px;">{{ $s->nama_lengkap }}</div></td>
                        <td><span class="fw-700 text-dark" style="font-size: 12px;">{{ $s->nisn }}</span></td>
                        <td><div class="fw-700 text-muted text-uppercase" style="font-size: 11px;">{{ $s->kelas }}</div></td>
                        <td class="text-center pe-4">
                            <div class="d-flex justify-content-center gap-2">
                                <button class="btn btn-warning-soft rounded-3 shadow-none transition-all" style="width: 30px; height: 30px; padding: 0;" data-bs-toggle="modal" data-bs-target="#modalEditSiswa{{ $s->nisn }}"><i class="bi bi-pencil-square" style="font-size: 13px;"></i></button>
                                <button type="button" class="btn btn-danger-soft rounded-3 shadow-none transition-all" style="width: 30px; height: 30px; padding: 0;" onclick="handleDelete('{{ $s->nisn }}', '{{ $s->nama_lengkap }}')"><i class="bi bi-trash3-fill" style="font-size: 13px;"></i></button>
                                <form id="delete-form-{{ $s->nisn }}" action="{{ route('admin.siswa.destroy', $s->nisn) }}" method="POST" style="display: none;">@csrf @method('DELETE')</form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center py-5"><p class="text-muted small fw-bold">Data siswa tidak ditemukan.</p></td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="d-flex justify-content-between align-items-center mt-3 px-2 mb-5">
        <div class="text-muted small fw-bold" style="font-size: 11px;">Halaman {{ $siswas->currentPage() }} dari {{ $siswas->lastPage() }}</div>
        <div class="paginate-mini">{{ $siswas->links('pagination::bootstrap-4') }}</div>
    </div>

    @foreach($siswas as $s)
    <div class="modal fade" id="modalEditSiswa{{ $s->nisn }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" style="max-width: 420px; margin: auto;">
                <div class="modal-header border-0 p-4 pb-0"><h6 class="fw-800 text-dark mb-0">Ubah Data Siswa</h6><button type="button" class="btn-close small" data-bs-dismiss="modal"></button></div>
                <form action="{{ route('admin.siswa.update', $s->nisn) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="modal-body p-4">
                        <div class="mb-3"><label class="small fw-800 text-muted mb-1" style="font-size: 10px;">NAMA LENGKAP</label><input type="text" name="nama_lengkap" class="form-control-custom" value="{{ $s->nama_lengkap }}" required></div>
                        <div class="row">
                            <div class="col-6 mb-3"><label class="small fw-800 text-muted mb-1" style="font-size: 10px;">NISN</label><input type="number" name="nisn" class="form-control-custom" value="{{ $s->nisn }}" required></div>
                            <div class="col-6 mb-3"><label class="small fw-800 text-muted mb-1" style="font-size: 10px;">KELAS</label><input type="text" name="kelas" class="form-control-custom" value="{{ $s->kelas }}" required></div>
                        </div>
                        <div class="mb-0"><label class="small fw-800 text-muted mb-1" style="font-size: 10px;">PASSWORD (OPSIONAL)</label><input type="text" name="password" class="form-control-custom" placeholder="Isi untuk ganti"></div>
                    </div>
                    <div class="modal-footer border-0 p-4 pt-0"><button type="submit" class="btn btn-primary-custom w-100 rounded-3 py-2 fw-800 shadow-sm" style="font-size: 13px;">Simpan Perubahan</button></div>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="modal fade" id="modalTambahSiswa" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" style="max-width: 420px; margin: auto;">
            <div class="modal-header border-0 p-4 pb-0"><h6 class="fw-800 text-dark mb-0">Tambah Siswa Baru</h6><button type="button" class="btn-close small" data-bs-dismiss="modal"></button></div>
            <form action="{{ route('admin.siswa.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-3"><label class="small fw-800 text-muted mb-1" style="font-size: 10px;">NAMA LENGKAP</label><input type="text" name="nama_lengkap" class="form-control-custom" required></div>
                    <div class="row">
                        <div class="col-6 mb-3"><label class="small fw-800 text-muted mb-1" style="font-size: 10px;">NISN</label><input type="number" name="nisn" class="form-control-custom" required></div>
                        <div class="col-6 mb-3"><label class="small fw-800 text-muted mb-1" style="font-size: 10px;">KELAS</label><input type="text" name="kelas" class="form-control-custom" required></div>
                    </div>
                    <div class="mb-0"><label class="small fw-800 text-muted mb-1" style="font-size: 10px;">PASSWORD</label><input type="text" name="password" class="form-control-custom" required></div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0"><button type="submit" class="btn btn-primary-custom w-100 rounded-3 py-2 fw-800 shadow-sm" style="font-size: 13px;">Simpan Data</button></div>
            </form>
        </div>
    </div>
</div>

<script>
    function handleDelete(nisn, nama) {
        Swal.fire({
            title: 'Hapus Data?',
            html: `Yakin ingin menghapus <b>${nama}</b>?<br><span class="text-muted small">Data akan dihapus permanen.</span>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            reverseButtons: true,
            customClass: { popup: 'swal-mini', title: 'swal-title-mini', htmlContainer: 'swal-text-mini', confirmButton: 'btn-confirm-delete', cancelButton: 'btn-cancel-delete' },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) { document.getElementById('delete-form-' + nisn).submit(); }
        })
    }

    let typingTimer;
    const doneTypingInterval = 500; 
    const searchInput = document.getElementById('searchInput');
    const dataContainer = document.getElementById('dataContainer');

    searchInput.addEventListener('keyup', () => {
        clearTimeout(typingTimer);
        if (searchInput.value) { typingTimer = setTimeout(performSearch, doneTypingInterval); } 
        else { performSearch(); }
    });

    function performSearch() {
        let query = searchInput.value;
        let url = "{{ route('admin.siswa') }}";
        fetch(`${url}?search=${query}`, { headers: { "X-Requested-With": "XMLHttpRequest" } })
        .then(response => response.text())
        .then(html => {
            const parser = new DOMParser();
            const doc = parser.parseFromString(html, 'text/html');
            dataContainer.innerHTML = doc.getElementById('dataContainer').innerHTML;
        })
        .catch(error => console.error('Error:', error));
    }
</script>
@endsection