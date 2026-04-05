@section('title', 'Dazshboard')
@extends('layouts.admin')

@section('content_admin')
<div class="mb-4" data-aos="fade-down">
    <h5 class="fw-800 text-dark mb-1">Ringkasan Statistik</h5>
    <p class="text-muted mb-0" style="font-size: 12px; font-weight: 600;">Pantau perkembangan aspirasi siswa SMKN 4 Tangerang hari ini.</p>
</div>

{{-- KARTU STATISTIK --}}
<div class="row g-3 mb-5">
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card border-0 shadow-sm p-4 h-100 stat-card" style="border-radius: 20px; background: #f0f3ff;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="fw-800 text-primary mb-1" style="font-size: 10px; letter-spacing: 0.5px; text-transform: uppercase;">Total Aspirasi</div>
                    <h3 class="fw-900 text-dark mb-0">{{ $total_laporan ?? 0 }}</h3>
                </div>
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm icon-box" style="width: 48px; height: 48px;">
                    <i class="bi bi-chat-left-text-fill text-primary fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card border-0 shadow-sm p-4 h-100 stat-card" style="border-radius: 20px; background: #fff8eb;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="fw-800 text-warning mb-1" style="font-size: 10px; letter-spacing: 0.5px; text-transform: uppercase;">Menunggu</div>
                    <h3 class="fw-900 text-dark mb-0">{{ $total_menunggu ?? 0 }}</h3>
                </div>
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm icon-box" style="width: 48px; height: 48px;">
                    <i class="bi bi-hourglass-split text-warning fs-5"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card border-0 shadow-sm p-4 h-100 stat-card" style="border-radius: 20px; background: #e6fffa;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="fw-800 text-success mb-1" style="font-size: 10px; letter-spacing: 0.5px; text-transform: uppercase;">Selesai</div>
                    <h3 class="fw-900 text-dark mb-0">{{ $total_selesai ?? 0 }}</h3>
                </div>
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow-sm icon-box" style="width: 48px; height: 48px;">
                    <i class="bi bi-check-circle-fill text-success fs-5"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- TABEL LAPORAN TERBARU --}}
<div class="card border-0 shadow-sm" style="border-radius: 20px;" data-aos="fade-up" data-aos-delay="400">
    <div class="p-4 border-bottom d-flex justify-content-between align-items-center bg-white" style="border-radius: 20px 20px 0 0;">
        <div>
            <h6 class="fw-800 text-dark mb-0">Laporan Terbaru</h6>
            <small class="text-muted fw-600" style="font-size: 11px;">5 Aspirasi terakhir yang masuk</small>
        </div>
        <a href="{{ route('admin.aspirasi.index') }}" class="btn btn-outline-primary rounded-pill px-3 py-1 fw-800 transition-all" style="font-size: 11px;">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    
    <div class="table-responsive p-0">
        <table class="table table-hover align-middle mb-0" style="table-layout: fixed;">
            <thead class="bg-light">
                <tr class="text-muted fw-800" style="font-size: 10px; letter-spacing: 0.5px;">
                    <th class="ps-4 py-3" style="width: 250px;">PENGADU</th>
                    <th style="width: 180px;">KATEGORI</th>
                    <th style="width: 150px;">STATUS</th>
                    <th class="text-end pe-4" style="width: 150px;">TANGGAL & WAKTU</th>
                </tr>
            </thead>
            <tbody>
                @forelse($laporan_terbaru as $l)
                <tr>
                    <td class="ps-4 py-3">
                        <div class="d-flex align-items-center">
                            <div class="avatar-sm text-white rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold shadow-sm" 
                                 style="width: 34px; height: 34px; background: var(--brand-navy); font-size: 11px; flex-shrink: 0;">
                                {{ strtoupper(substr($l->siswa->nama_lengkap ?? 'X', 0, 1)) }}
                            </div>
                            <div style="overflow: hidden;">
                                <div class="fw-800 text-dark mb-0 text-truncate" style="font-size: 13px;">
                                    {{ $l->siswa->nama_lengkap ?? 'Siswa Terhapus' }}
                                </div>
                                <div class="text-muted fw-700" style="font-size: 10px;">
                                    NISN: {{ $l->siswa->nisn ?? '-' }}
                                </div>
                            </div>
                        </div>
                    </td>

                    <td>
                        <span class="badge bg-light text-primary border border-light-subtle px-3 py-2 rounded-pill fw-800" style="font-size: 9px;">
                            <i class=""></i> {{ strtoupper($l->kategori->ket_kategori ?? 'UMUM') }}
                        </span>
                    </td>

                    <td>
                        {{-- STATUS TANPA ICON (Hanya Teks) --}}
                        @if($l->status == 'Selesai')
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-800" style="font-size: 9px;">
                                SELESAI
                            </span>
                        @elseif($l->status == 'Proses')
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-2 fw-800" style="font-size: 9px;">
                                PROSES
                            </span>
                        @else
                            <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2 fw-800" style="font-size: 9px;">
                                MENUNGGU
                            </span>
                        @endif
                    </td>

                    {{-- KOLOM WAKTU YANG DIPERBAIKI (STACKED) --}}
                    <td class="text-end pe-4">
                        <div class="d-flex flex-column align-items-end">
                            {{-- TANGGAL (BOLD) --}}
                            <span class="fw-800 text-dark" style="font-size: 11px;">
                                {{ $l->created_at->locale('id')->isoFormat('D MMM Y') }}
                            </span>
                            {{-- WAKTU RELATIF (KECIL) --}}
                            <span class="text-muted fw-600" style="font-size: 10px;">
                                {{ $l->created_at->locale('id')->diffForHumans() }}
                            </span>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <div class="d-flex flex-column align-items-center justify-content-center">
                            <i class="bi bi-inbox text-muted opacity-25 mb-3" style="font-size: 3rem;"></i>
                            <div class="text-muted fw-800" style="font-size: 13px;">Belum ada laporan masuk hari ini.</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    /* Variabel Warna */
    :root { --brand-navy: #1e3a8a; --brand-blue: #3b82f6; }

    /* Font Weights */
    .fw-800 { font-weight: 800; }
    .fw-900 { font-weight: 900; }
    .fw-700 { font-weight: 700; }
    .fw-600 { font-weight: 600; }

    /* Tabel Styling */
    .table thead th { 
        vertical-align: middle; 
        border-bottom: 1px solid #f1f5f9; 
        text-transform: uppercase; 
        background-color: #fcfdfe;
    }
    .table tbody tr:hover { background-color: #fafbfc; }

    /* Efek Hover Kartu Statistik */
    .stat-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.05) !important;
    }
    
    /* Tombol Transisi */
    .transition-all { transition: all 0.2s ease; }
    .btn-outline-primary:hover { transform: translateX(3px); }
</style>
@endsection