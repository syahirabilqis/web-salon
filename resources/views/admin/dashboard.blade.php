@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- ===== STAT CARDS ===== --}}
<div class="row g-4 mb-4">

    {{-- Total Booking --}}
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-label">Total Booking</div>
                    <div class="stat-number">{{ $totalBookings }}</div>
                </div>
                <div class="stat-icon purple">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
            @if($pendingBookings > 0)
            <div style="font-size:0.8rem;color:#D97706;background:#FEF3C7;border-radius:8px;padding:5px 10px;display:inline-block;">
                <i class="bi bi-clock me-1"></i>{{ $pendingBookings }} menunggu konfirmasi
            </div>
            @else
            <div style="font-size:0.8rem;color:#065F46;background:#D1FAE5;border-radius:8px;padding:5px 10px;display:inline-block;">
                <i class="bi bi-check-circle me-1"></i>Semua terkonfirmasi
            </div>
            @endif
        </div>
    </div>

    {{-- Total Layanan --}}
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-label">Total Layanan</div>
                    <div class="stat-number">{{ $totalServices }}</div>
                </div>
                <div class="stat-icon lavender">
                    <i class="bi bi-scissors"></i>
                </div>
            </div>
            <div style="font-size:0.8rem;color:#6B7280;">
                <i class="bi bi-arrow-right me-1"></i>
                <a href="{{ route('admin.services.index') }}" style="color:#9B72CF;text-decoration:none;font-weight:500;">Kelola Layanan</a>
            </div>
        </div>
    </div>

    {{-- Promo Aktif --}}
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-label">Promo Aktif</div>
                    <div class="stat-number">{{ $totalPromos }}</div>
                </div>
                <div class="stat-icon pink">
                    <i class="bi bi-tag-fill"></i>
                </div>
            </div>
            <div style="font-size:0.8rem;color:#6B7280;">
                <i class="bi bi-arrow-right me-1"></i>
                <a href="{{ route('admin.promotions.index') }}" style="color:#9B72CF;text-decoration:none;font-weight:500;">Kelola Promo</a>
            </div>
        </div>
    </div>

    {{-- Total Galeri --}}
    <div class="col-xl-3 col-md-6">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <div>
                    <div class="stat-label">Total Galeri</div>
                    <div class="stat-number">{{ $totalGalleries }}</div>
                </div>
                <div class="stat-icon lilac">
                    <i class="bi bi-images"></i>
                </div>
            </div>
            <div style="font-size:0.8rem;color:#6B7280;">
                <i class="bi bi-arrow-right me-1"></i>
                <a href="{{ route('admin.galleries.index') }}" style="color:#9B72CF;text-decoration:none;font-weight:500;">Kelola Galeri</a>
            </div>
        </div>
    </div>

</div>

{{-- ===== RECENT BOOKINGS ===== --}}
<div class="row g-4">
    <div class="col-lg-8">
        <div class="content-card">
            <div class="content-card-header">
                <span class="content-card-title">
                    <i class="bi bi-calendar-check me-2" style="color:#9B72CF;"></i>Booking Terbaru
                </span>
                <a href="{{ route('admin.bookings.index') }}" class="btn-salon-primary" style="font-size:0.8rem;padding:6px 14px;">
                    Lihat Semua
                </a>
            </div>

            @if($recentBookings->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-calendar-x" style="font-size:3rem;color:#DCC6E0;"></i>
                <p class="mt-3 text-muted" style="font-size:0.9rem;">Belum ada booking masuk</p>
            </div>
            @else
            <div class="table-responsive">
                <table class="table table-salon table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentBookings as $booking)
                        <tr>
                            <td>
                                <div style="font-weight:600;font-size:0.875rem;">{{ $booking->customer_name }}</div>
                                <div style="font-size:0.78rem;color:#6B7280;">
                                    <i class="bi bi-whatsapp me-1" style="color:#25D366;"></i>{{ $booking->whatsapp }}
                                </div>
                            </td>
                            <td>
                                <span style="font-size:0.875rem;">
                                    {!! $booking->service ? $booking->service->name : '<span style="color:#9CA3AF;font-style:italic;">-</span>' !!}
                                </span>
                            </td>
                            <td>
                                <div style="font-size:0.875rem;">
                                    {{ $booking->booking_date ? $booking->booking_date->format('d M Y') : '-' }}
                                </div>
                                <div style="font-size:0.78rem;color:#6B7280;">
                                    {{ $booking->booking_time ?? '-' }}
                                </div>
                            </td>
                            <td>{!! $booking->status_badge !!}</td>
                            <td>
                                <a href="{{ route('admin.bookings.show', $booking->id) }}"
                                    class="btn-salon-info" style="font-size:0.75rem;padding:4px 10px;">
                                    <i class="bi bi-eye me-1"></i>Detail
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>

    {{-- ===== QUICK ACTIONS & INFO ===== --}}
    <div class="col-lg-4">

        {{-- Pending Alert --}}
        @if($pendingBookings > 0)
        <div class="content-card mb-4" style="border-left:4px solid #F59E0B;">
            <div class="d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:#FEF3C7;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <i class="bi bi-exclamation-triangle-fill" style="color:#D97706;font-size:1.3rem;"></i>
                </div>
                <div>
                    <div style="font-weight:700;font-size:0.9rem;color:#2D2D2D;">{{ $pendingBookings }} Booking Pending</div>
                    <div style="font-size:0.8rem;color:#6B7280;margin-top:2px;">Segera konfirmasi booking yang masuk</div>
                </div>
            </div>
            <a href="{{ route('admin.bookings.index') }}" class="btn-salon-primary d-block text-center mt-3" style="font-size:0.8rem;">
                <i class="bi bi-arrow-right me-1"></i>Lihat Booking Pending
            </a>
        </div>
        @endif

        {{-- Quick Actions --}}
        <div class="content-card">
            <div class="content-card-header">
                <span class="content-card-title">
                    <i class="bi bi-lightning-charge me-2" style="color:#9B72CF;"></i>Aksi Cepat
                </span>
            </div>
            <div class="d-flex flex-column gap-2">
                <a href="{{ route('admin.services.create') }}"
                    style="display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:12px;background:#F8F5FC;text-decoration:none;transition:all 0.2s;"
                    onmouseover="this.style.background='#EEE7F7'" onmouseout="this.style.background='#F8F5FC'">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#C8B6E2,#9B72CF);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-plus-lg" style="color:white;font-size:0.9rem;"></i>
                    </div>
                    <span style="font-size:0.875rem;font-weight:500;color:#2D2D2D;">Tambah Layanan Baru</span>
                </a>

                <a href="{{ route('admin.galleries.index') }}"
                    style="display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:12px;background:#F8F5FC;text-decoration:none;transition:all 0.2s;"
                    onmouseover="this.style.background='#EEE7F7'" onmouseout="this.style.background='#F8F5FC'">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#DCC6E0,#C8B6E2);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-image" style="color:white;font-size:0.9rem;"></i>
                    </div>
                    <span style="font-size:0.875rem;font-weight:500;color:#2D2D2D;">Upload Foto Galeri</span>
                </a>

                <a href="{{ route('admin.promotions.create') }}"
                    style="display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:12px;background:#F8F5FC;text-decoration:none;transition:all 0.2s;"
                    onmouseover="this.style.background='#EEE7F7'" onmouseout="this.style.background='#F8F5FC'">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#f9c6d0,#e05c7d);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-tag" style="color:white;font-size:0.9rem;"></i>
                    </div>
                    <span style="font-size:0.875rem;font-weight:500;color:#2D2D2D;">Buat Promo Baru</span>
                </a>

                <a href="{{ route('admin.settings.index') }}"
                    style="display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:12px;background:#F8F5FC;text-decoration:none;transition:all 0.2s;"
                    onmouseover="this.style.background='#EEE7F7'" onmouseout="this.style.background='#F8F5FC'">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#a0aec0,#718096);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-gear" style="color:white;font-size:0.9rem;"></i>
                    </div>
                    <span style="font-size:0.875rem;font-weight:500;color:#2D2D2D;">Pengaturan Website</span>
                </a>

                <a href="{{ route('home') }}" target="_blank"
                    style="display:flex;align-items:center;gap:12px;padding:12px 16px;border-radius:12px;background:#F8F5FC;text-decoration:none;transition:all 0.2s;"
                    onmouseover="this.style.background='#EEE7F7'" onmouseout="this.style.background='#F8F5FC'">
                    <div style="width:36px;height:36px;border-radius:10px;background:linear-gradient(135deg,#9B72CF,#7c5cbf);display:flex;align-items:center;justify-content:center;">
                        <i class="bi bi-box-arrow-up-right" style="color:white;font-size:0.9rem;"></i>
                    </div>
                    <span style="font-size:0.875rem;font-weight:500;color:#2D2D2D;">Lihat Website</span>
                </a>
            </div>
        </div>

    </div>
</div>

@endsection
