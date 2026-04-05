@section('title', 'Dashboard')
@extends('layouts.siswa')

@section('content_siswa')
<div class="mb-4" data-aos="fade-down">
    <div class="card border-0 shadow-sm rounded-4 p-4 bg-white">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold text-dark mb-1">Dashboard Siswa</h5>
                <p class="text-muted mb-0 small">Selamat datang, <strong>{{ Auth::guard('siswa')->user()->nama_lengkap }}</strong>!</p>
            </div>
            <div class="d-none d-md-block">
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill fw-bold" style="font-size: 11px;">
                    <i class="bi bi-calendar-event me-1"></i> {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
                </span>
            </div>
        </div>
    </div>
</div>

{{-- STATS CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100" style="background: #e0f2fe;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="small fw-bold text-primary mb-1" style="font-size: 10px; letter-spacing: 0.5px;">TOTAL ASPIRASI</div>
                    <h2 class="fw-bold mb-0 text-dark">{{ $total ?? 0 }}</h2>
                </div>
                <div class="bg-white p-3 rounded-circle text-primary shadow-sm" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-send-fill fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100" style="background: #fffbeb;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="small fw-bold text-warning mb-1" style="font-size: 10px; letter-spacing: 0.5px;">SEDANG DIPROSES</div>
                    <h2 class="fw-bold mb-0 text-dark">{{ $proses ?? 0 }}</h2>
                </div>
                <div class="bg-white p-3 rounded-circle text-warning shadow-sm" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-arrow-repeat fs-5"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <div class="card border-0 shadow-sm rounded-4 p-3 h-100" style="background: #dcfce7;">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="small fw-bold text-success mb-1" style="font-size: 10px; letter-spacing: 0.5px;">SELESAI</div>
                    <h2 class="fw-bold mb-0 text-dark">{{ $selesai ?? 0 }}</h2>
                </div>
                <div class="bg-white p-3 rounded-circle text-success shadow-sm" style="width: 50px; height: 50px; display: flex; align-items: center; justify-content: center;">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- AKTIVITAS TERBARU --}}
<div class="card border-0 shadow-sm rounded-4 overflow-hidden" data-aos="fade-up" data-aos-delay="400">
    <div class="card-header bg-white border-0 p-4 d-flex justify-content-between align-items-center">
        <div>
            <h6 class="fw-bold text-dark mb-0">Aktivitas Terbaru</h6>
            <small class="text-muted" style="font-size: 11px;">5 Laporan terakhir yang kamu kirim</small>
        </div>
        
        <a href="{{ route('siswa.aspirasi.index') }}" class="btn btn-sm btn-light text-primary fw-bold rounded-pill px-3 py-1 border transition-all" style="font-size: 11px;">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="bg-light">
                <tr>
                    <th class="ps-4 py-3" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 800;">Kategori</th>
                    <th style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 800;">Keterangan</th>
                    <th class="text-center" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 800;">Status</th>
                    <th class="text-end pe-4" style="font-size: 10px; text-transform: uppercase; letter-spacing: 0.5px; color: #64748b; font-weight: 800;">Tanggal & Waktu</th>
                </tr>
            </thead>
            <tbody>
                @forelse($terbaru as $item)
                <tr>
                    <td class="ps-4">
                        <span class="badge bg-white text-dark border px-2 py-1 rounded-pill fw-bold" style="font-size: 10px;">
                            {{ strtoupper($item->kategori->ket_kategori ?? 'UMUM') }}
                        </span>
                    </td>
                    <td>
                        <div class="text-truncate text-dark fw-bold" style="max-width: 250px; font-size: 12px;">
                            {{ $item->lokasi }}
                        </div>
                        <div class="text-truncate text-muted small" style="max-width: 250px; font-size: 11px;">
                            {{ $item->ket }}
                        </div>
                    </td>
                    <td class="text-center">
                        @if($item->status == 'Selesai')
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fw-bold" style="font-size: 9px;">SELESAI</span>
                        @elseif($item->status == 'Proses')
                            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 fw-bold" style="font-size: 9px;">PROSES</span>
                        @else
                            <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-1 fw-bold" style="font-size: 9px;">MENUNGGU</span>
                        @endif
                    </td>
                    
                    {{-- UPDATE KOLOM WAKTU AGAR LEBIH RAPI & JELAS --}}
                    <td class="text-end pe-4">
                        <div class="d-flex flex-column align-items-end">
                            <span class="fw-bold text-dark" style="font-size: 11px;">
                                {{ $item->created_at->locale('id')->isoFormat('D MMM Y') }}
                            </span>
                            <span class="text-muted small" style="font-size: 9px;">
                                {{ $item->created_at->locale('id')->diffForHumans() }}
                            </span>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <div class="d-flex flex-column align-items-center justify-content-center opacity-50">
                            <i class="bi bi-inbox fs-1 mb-2"></i>
                            <span class="text-muted small fw-bold">Belum ada aktivitas laporan.</span>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
    .transition-all { transition: all 0.2s ease; }
    .btn-light:hover { background-color: #e2e8f0; transform: translateX(3px); }
</style>
@endsection