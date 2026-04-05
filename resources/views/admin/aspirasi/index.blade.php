@section('title', 'Data Aspirasi')
@extends('layouts.admin')

@section('content_admin')

{{-- ALERT SUKSES --}}
@if(session('success'))
<div id="success-alert" class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-2" role="alert" data-aos="fade-down">
    <i class="bi bi-check-circle-fill text-success fs-5"></i>
    <span class="fw-bold small">{{ session('success') }}</span>
</div>
@endif

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3" data-aos="fade-down">
    <div>
        <h5 class="fw-800 text-dark mb-1">Daftar Aspirasi Masuk</h5>
        <p class="text-muted mb-0" style="font-size: 12px; font-weight: 600;">
            Pantau laporan siswa dan berikan tindak lanjut.
        </p>
    </div>
</div>

<div class="card border-0 shadow-sm" style="border-radius: 20px;" data-aos="fade-up">
    <div class="table-responsive p-0">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr class="text-muted fw-800" style="font-size: 10px; letter-spacing: 0.8px;">
                    <th class="ps-4 py-3" style="width: 50px;">NO</th>
                    <th style="min-width: 200px;">PELAPOR</th>
                    <th class="text-center" style="min-width: 130px;">KATEGORI</th>
                    <th class="text-center" style="min-width: 120px;">TANGGAL MASUK</th>
                    <th style="min-width: 250px;">ISI LAPORAN</th>
                    <th class="text-center" style="width: 80px;">BUKTI</th>
                    <th class="text-center" style="min-width: 110px;">STATUS</th>
                    <th class="text-center pe-4" style="width: 120px;">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($aspirasis as $index => $aspirasi)
                <tr>
                    <td class="ps-4">
                        <span class="fw-bold text-muted small">{{ $aspirasis->firstItem() + $index }}</span>
                    </td>
                    
                    <td>
                        <div class="d-flex flex-column justify-content-center py-1">
                            <div class="fw-800 text-dark mb-0 text-truncate" style="font-size: 13px;">
                                {{ $aspirasi->siswa->nama_lengkap ?? 'Siswa Tidak Dikenal' }}
                            </div>
                            <div class="text-muted fw-700" style="font-size: 10px;">
                                NISN: {{ $aspirasi->nisn ?? '-' }} • {{ $aspirasi->siswa->kelas ?? '' }}
                            </div>
                        </div>
                    </td>

                    {{-- PERBAIKAN: Menambahkan line-height: 1.5 agar teks tidak nempel --}}
                    <td class="text-center">
                        <span class="badge rounded-pill px-3 py-2 fw-800 shadow-none text-wrap" 
                              style="background: #e0f2fe; color: #0369a1; font-size: 9px; line-height: 1.6;">
                            {{ strtoupper($aspirasi->kategori->ket_kategori ?? 'UMUM') }}
                        </span>
                    </td>

                    <td class="text-center">
                        <div class="d-flex flex-column align-items-center">
                            <span class="fw-bold text-dark" style="font-size: 11px;">
                                {{ \Carbon\Carbon::parse($aspirasi->created_at)->timezone('Asia/Jakarta')->isoFormat('D MMM Y') }}
                            </span>
                            <span class="text-muted fw-600" style="font-size: 10px;">
                                {{ \Carbon\Carbon::parse($aspirasi->created_at)->timezone('Asia/Jakarta')->format('H:i') }} WIB
                            </span>
                        </div>
                    </td>

                    <td>
                        <div class="pe-3 py-2">
                            <div class="fw-800 text-dark mb-1 text-truncate" style="font-size: 12px;">
                                {{ Str::limit($aspirasi->lokasi, 30) }}
                            </div>
                            <p class="text-muted fw-600 mb-0 text-truncate-2" style="font-size: 11px; line-height: 1.4;">
                                {{ $aspirasi->ket }}
                            </p>
                        </div>
                    </td>

                    <td class="text-center">
                        @if($aspirasi->foto)
                            <a href="{{ asset('storage/' . $aspirasi->foto) }}" target="_blank" 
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
                        @php
                            $statusConfig = [
                                'Menunggu' => ['bg' => '#fffbeb', 'text' => '#d97706'],
                                'Proses'   => ['bg' => '#eff6ff', 'text' => '#2563eb'],
                                'Selesai'  => ['bg' => '#f0fdf4', 'text' => '#16a34a']
                            ];
                            $currentStatus = $statusConfig[$aspirasi->status] ?? ['bg' => '#f1f5f9', 'text' => '#64748b'];
                        @endphp
                        
                        <span class="badge rounded-pill px-3 py-2 fw-800 shadow-none" 
                              style="background: {{ $currentStatus['bg'] }}; color: {{ $currentStatus['text'] }}; font-size: 10px; text-transform: uppercase;">
                            {{ $aspirasi->status }}
                        </span>
                    </td>

                    <td class="text-center pe-4">
                        <button type="button" 
                                class="btn btn-primary-soft btn-sm rounded-3 px-3 py-1 fw-bold shadow-sm transition-all btn-tanggapi" 
                                style="font-size: 11px; border-radius: 8px !important;"
                                data-bs-toggle="modal" 
                                data-bs-target="#modalTanggapi"
                                data-id="{{ $aspirasi->id_pelaporan }}"
                                data-status="{{ $aspirasi->status }}"
                                data-feedback="{{ $aspirasi->aspirasi->feedback ?? '' }}">
                            <i class="bi bi-reply-fill me-1"></i> Tanggapi
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-5">
                        <div class="d-flex flex-column align-items-center justify-content-center opacity-50">
                            <i class="bi bi-inbox-fill fs-1 mb-2"></i>
                            <p class="small fw-bold mb-0">Belum ada aspirasi masuk.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center mt-3 px-2">
    <div class="text-muted small fw-bold" style="font-size: 11px;">
        Halaman {{ $aspirasis->currentPage() }} dari {{ $aspirasis->lastPage() }}
    </div>
    <div class="paginate-mini">
        {{ $aspirasis->links('pagination::bootstrap-4') }}
    </div>
</div>

{{-- MODAL TANGGAPI --}}
<div class="modal fade" id="modalTanggapi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header border-bottom-0 p-4 pb-0">
                <div>
                    <h6 class="fw-800 text-dark mb-1">Berikan Tanggapan</h6>
                    <p class="text-muted small mb-0">Update status dan berikan pesan balasan.</p>
                </div>
                <button type="button" class="btn-close small" data-bs-dismiss="modal"></button>
            </div>
            
            <form action="{{ route('admin.aspirasi.tanggapi') }}" method="POST">
                @csrf
                <input type="hidden" name="id_pelaporan" id="modal_id_pelaporan">
                
                <div class="modal-body p-4 pt-3">
                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-1">UPDATE STATUS</label>
                        <select name="status" id="modal_status" class="form-select form-control-custom fw-bold text-dark" style="font-size: 13px;">
                            <option value="Menunggu">Menunggu</option>
                            <option value="Proses">Proses</option>
                            <option value="Selesai">Selesai</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label class="small fw-bold text-muted mb-1">PESAN TANGGAPAN (FEEDBACK)</label>
                        <textarea name="feedback" id="modal_feedback" class="form-control form-control-custom" rows="4" 
                                  placeholder="Tuliskan solusi atau tanggapan untuk siswa..." style="font-size: 13px;" required></textarea>
                    </div>
                </div>

                <div class="modal-footer border-top-0 p-4 pt-0">
                    <button type="button" class="btn btn-light rounded-3 px-4 fw-bold" data-bs-dismiss="modal" style="font-size: 12px;">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3 px-4 fw-bold shadow-sm" style="font-size: 12px; background: var(--brand-navy); border: none;">
                        <i class="bi bi-send-fill me-2"></i> Kirim Tanggapan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Modal Logic
        var modalTanggapi = document.getElementById('modalTanggapi');
        modalTanggapi.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;
            var id = button.getAttribute('data-id');
            var status = button.getAttribute('data-status');
            var feedback = button.getAttribute('data-feedback');

            document.getElementById('modal_id_pelaporan').value = id;
            document.getElementById('modal_status').value = status;
            document.getElementById('modal_feedback').value = feedback;
        });

        // Auto Hide Alert
        var successAlert = document.getElementById('success-alert');
        if (successAlert) {
            setTimeout(function() {
                successAlert.style.transition = "opacity 0.5s ease";
                successAlert.style.opacity = "0";
                setTimeout(function() { successAlert.remove(); }, 500); 
            }, 3000);
        }
    });
</script>

<style>
    :root { --brand-navy: #1e3a8a; }
    .fw-800 { font-weight: 800; }
    .fw-700 { font-weight: 700; }
    .fw-600 { font-weight: 600; }
    
    .text-truncate-2 { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; word-break: break-word; }
    .table thead th { vertical-align: middle; border-bottom: 1px solid #f1f5f9; background-color: #fcfdfe; text-transform: uppercase; }
    
    .btn-primary-soft { background-color: #f0f3ff; color: var(--brand-navy); border: 1px solid rgba(30, 58, 138, 0.15); }
    .btn-primary-soft:hover { background-color: var(--brand-navy); color: white; transform: translateY(-2px); }

    .form-control-custom { background: #f8fafc; border: 1.5px solid #f1f5f9; border-radius: 10px; padding: 10px 15px; }
    .form-control-custom:focus { background: #fff; border-color: var(--brand-navy); box-shadow: 0 0 0 3px rgba(30, 58, 138, 0.1); outline: none; }

    .transition-all { transition: all 0.2s ease; }
    .paginate-mini .page-link { border: none !important; border-radius: 8px !important; color: #64748b !important; font-weight: 700; font-size: 12px; padding: 6px 12px; }
    .paginate-mini .page-item.active .page-link { background-color: var(--brand-navy) !important; color: white !important; box-shadow: 0 4px 10px rgba(30, 58, 138, 0.3); }
</style>
@endsection