@extends('layouts.admin')
@section('title', 'Detail Booking')
@section('page-title', 'Detail Booking')

@section('content')
<div class="row g-4">

    {{-- ===== INFO BOOKING ===== --}}
    <div class="col-lg-8">
        <div class="content-card">
            <div class="content-card-header">
                <span class="content-card-title">
                    <i class="bi bi-calendar-check me-2" style="color:#9B72CF;"></i>Detail Booking #{{ $booking->id }}
                </span>
                <a href="{{ route('admin.bookings.index') }}" class="btn-salon-info">
                    <i class="bi bi-arrow-left me-1"></i>Kembali
                </a>
            </div>

            <div class="row g-4">
                {{-- Pelanggan --}}
                <div class="col-md-6">
                    <div style="background:#F8F5FC;border-radius:14px;padding:18px;">
                        <div style="font-size:0.75rem;color:#9B72CF;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px;">Nama Pelanggan</div>
                        <div style="font-weight:700;font-size:1rem;color:#2D2D2D;">{{ $booking->customer_name ?? '-' }}</div>
                    </div>
                </div>
                {{-- WhatsApp --}}
                <div class="col-md-6">
                    <div style="background:#F8F5FC;border-radius:14px;padding:18px;">
                        <div style="font-size:0.75rem;color:#9B72CF;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px;">Nomor WhatsApp</div>
                        <div style="font-weight:700;font-size:1rem;color:#2D2D2D;">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->whatsapp ?? '') }}"
                                target="_blank" style="color:#25D366;text-decoration:none;">
                                <i class="bi bi-whatsapp me-1"></i>{{ $booking->whatsapp ?? '-' }}
                            </a>
                        </div>
                    </div>
                </div>
                {{-- Layanan --}}
                <div class="col-md-6">
                    <div style="background:#F8F5FC;border-radius:14px;padding:18px;">
                        <div style="font-size:0.75rem;color:#9B72CF;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px;">Layanan</div>
                        <div style="font-weight:700;font-size:1rem;color:#2D2D2D;">{{ $booking->service->name ?? 'Layanan tidak tersedia' }}</div>
                        @if($booking->service)
                        <div style="font-size:0.8rem;color:#9B72CF;margin-top:2px;">{{ $booking->service->formatted_price }}</div>
                        @endif
                    </div>
                </div>
                {{-- Status --}}
                <div class="col-md-6">
                    <div style="background:#F8F5FC;border-radius:14px;padding:18px;">
                        <div style="font-size:0.75rem;color:#9B72CF;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;">Status</div>
                        {!! $booking->status_badge !!}
                    </div>
                </div>
                {{-- Tanggal --}}
                <div class="col-md-6">
                    <div style="background:#F8F5FC;border-radius:14px;padding:18px;">
                        <div style="font-size:0.75rem;color:#9B72CF;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px;">Tanggal Booking</div>
                        <div style="font-weight:700;font-size:1rem;color:#2D2D2D;">
                            <i class="bi bi-calendar3 me-1" style="color:#9B72CF;"></i>
                            {{ $booking->booking_date ? $booking->booking_date->format('d F Y') : '-' }}
                        </div>
                    </div>
                </div>
                {{-- Jam --}}
                <div class="col-md-6">
                    <div style="background:#F8F5FC;border-radius:14px;padding:18px;">
                        <div style="font-size:0.75rem;color:#9B72CF;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px;">Jam Booking</div>
                        <div style="font-weight:700;font-size:1rem;color:#2D2D2D;">
                            <i class="bi bi-clock me-1" style="color:#9B72CF;"></i>
                            {{ $booking->booking_time ?? '-' }} WIB
                        </div>
                    </div>
                </div>
                {{-- Catatan --}}
                <div class="col-12">
                    <div style="background:#F8F5FC;border-radius:14px;padding:18px;">
                        <div style="font-size:0.75rem;color:#9B72CF;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px;">Catatan Pelanggan</div>
                        <div style="font-size:0.9rem;color:#4B5563;line-height:1.7;">
                            {{ $booking->notes ?? '<span style="color:#9CA3AF;font-style:italic;">Tidak ada catatan</span>' }}
                        </div>
                    </div>
                </div>
                {{-- Foto Referensi --}}
                @if($booking->reference_image)
                <div class="col-12">
                    <div style="background:#F8F5FC;border-radius:14px;padding:18px;">
                        <div style="font-size:0.75rem;color:#9B72CF;font-weight:600;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:12px;">Foto Referensi</div>
                        @if(file_exists(public_path('storage/'.$booking->reference_image)))
                            <img src="{{ asset('storage/'.$booking->reference_image) }}"
                                style="max-width:300px;max-height:220px;object-fit:cover;border-radius:12px;box-shadow:0 4px 15px rgba(200,182,226,0.3);"
                                alt="Foto referensi">
                        @else
                            <span style="color:#9CA3AF;font-style:italic;font-size:0.875rem;">File tidak ditemukan</span>
                        @endif
                    </div>
                </div>
                @endif
                {{-- Tanggal dibuat --}}
                <div class="col-12">
                    <div style="font-size:0.8rem;color:#9CA3AF;padding:0 4px;">
                        <i class="bi bi-clock-history me-1"></i>Dibuat pada: {{ $booking->created_at ? $booking->created_at->format('d F Y, H:i') : '-' }} WIB
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== SIDEBAR AKSI ===== --}}
    <div class="col-lg-4">

        {{-- Update Status --}}
        <div class="content-card mb-4">
            <div class="content-card-header">
                <span class="content-card-title">
                    <i class="bi bi-arrow-repeat me-2" style="color:#9B72CF;"></i>Update Status
                </span>
            </div>
            <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}" method="POST">
                @csrf @method('PATCH')
                <div class="mb-3">
                    <label class="form-label">Status Booking</label>
                    <select name="status" class="form-control form-control-salon">
                        <option value="pending"   {{ $booking->status === 'pending'   ? 'selected' : '' }}>Pending</option>
                        <option value="confirmed" {{ $booking->status === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                        <option value="completed" {{ $booking->status === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $booking->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <button type="submit" class="btn-salon-primary w-100">
                    <i class="bi bi-check-lg me-1"></i>Simpan Status
                </button>
            </form>
        </div>

        {{-- Tombol Chat WA --}}
        <div class="content-card mb-4">
            <div class="content-card-header">
                <span class="content-card-title">
                    <i class="bi bi-chat me-2" style="color:#25D366;"></i>Hubungi Pelanggan
                </span>
            </div>
            @php
                $waCustomer = preg_replace('/[^0-9]/', '', $booking->whatsapp ?? '');
                if ($waCustomer && substr($waCustomer, 0, 1) === '0') {
                    $waCustomer = '62' . substr($waCustomer, 1);
                }
                $svcName = $booking->service->name ?? 'layanan';
                $bookDate = $booking->booking_date ? $booking->booking_date->format('d F Y') : '-';
                $waMsg = "Halo {$booking->customer_name}, kami dari Salon ingin mengkonfirmasi booking {$svcName} Anda pada {$bookDate} pukul {$booking->booking_time}.";
            @endphp
            <a href="https://wa.me/{{ $waCustomer }}?text={{ urlencode($waMsg) }}"
                target="_blank"
                style="display:flex;align-items:center;justify-content:center;gap:10px;background:#25D366;color:white;border-radius:12px;padding:12px 20px;text-decoration:none;font-weight:600;font-size:0.9rem;transition:all 0.3s;width:100%;"
                onmouseover="this.style.background='#1da851'" onmouseout="this.style.background='#25D366'">
                <i class="bi bi-whatsapp" style="font-size:1.2rem;"></i>Chat Pelanggan
            </a>
            <hr style="border-color:rgba(155,114,207,0.15);margin:14px 0;">
            <div style="font-size:0.8rem;color:#6B7280;text-align:center;margin-bottom:10px;">Telepon Salon</div>
            <a href="https://wa.me/62895626950607"
                target="_blank"
                style="display:flex;align-items:center;justify-content:center;gap:10px;background:linear-gradient(135deg,#9B72CF,#C8B6E2);color:white;border-radius:12px;padding:12px 20px;text-decoration:none;font-weight:600;font-size:0.9rem;transition:all 0.3s;width:100%;"
                onmouseover="this.style.opacity='0.9'" onmouseout="this.style.opacity='1'">
                <i class="bi bi-whatsapp" style="font-size:1.2rem;"></i>+62 895-6269-50607
            </a>
        </div>

        {{-- Hapus Booking --}}
        <div class="content-card">
            <div class="content-card-header">
                <span class="content-card-title" style="color:#e05c7d;">
                    <i class="bi bi-trash me-2"></i>Hapus Booking
                </span>
            </div>
            <p style="font-size:0.85rem;color:#6B7280;margin-bottom:14px;">
                Data yang dihapus tidak dapat dikembalikan.
            </p>
            <form id="del-booking-{{ $booking->id }}" method="POST"
                action="{{ route('admin.bookings.destroy', $booking->id) }}">
                @csrf @method('DELETE')
            </form>
            <button type="button" class="btn-salon-danger w-100"
                style="padding:10px;font-size:0.875rem;"
                onclick="confirmDelete('del-booking-{{ $booking->id }}')">
                <i class="bi bi-trash me-1"></i>Hapus Booking Ini
            </button>
        </div>

    </div>
</div>
@endsection
