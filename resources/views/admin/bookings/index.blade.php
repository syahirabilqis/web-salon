@extends('layouts.admin')
@section('title', 'Kelola Booking')
@section('page-title', 'Kelola Booking')

@section('content')
<div class="content-card">
    <div class="content-card-header">
        <span class="content-card-title">
            <i class="bi bi-calendar-check me-2" style="color:#9B72CF;"></i>Daftar Booking
        </span>
        {{-- Filter Status --}}
        <form method="GET" action="{{ route('admin.bookings.index') }}" class="d-flex gap-2">
            <select name="status" class="form-control form-control-salon" style="width:160px;padding:7px 12px;">
                <option value="">Semua Status</option>
                <option value="pending"   {{ request('status') === 'pending'   ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ request('status') === 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
            <button type="submit" class="btn-salon-primary" style="padding:7px 16px;font-size:0.85rem;">Filter</button>
            @if(request('status'))
            <a href="{{ route('admin.bookings.index') }}" class="btn-salon-info" style="padding:7px 14px;font-size:0.85rem;">Reset</a>
            @endif
        </form>
    </div>

    @if($bookings->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-calendar-x" style="font-size:3rem;color:#DCC6E0;"></i>
        <p class="mt-3 text-muted">
            {{ request('status') ? 'Tidak ada booking dengan status "'.request('status').'"' : 'Belum ada booking masuk' }}
        </p>
    </div>
    @else
    <div class="table-responsive">
        <table class="table table-salon table-hover mb-0">
            <thead>
                <tr>
                    <th width="40">#</th>
                    <th>Pelanggan</th>
                    <th>Layanan</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Status</th>
                    <th width="130">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bookings as $booking)
                <tr>
                    <td style="color:#9CA3AF;font-size:0.8rem;">{{ $booking->id }}</td>
                    <td>
                        <div style="font-weight:600;font-size:0.875rem;">{{ $booking->customer_name ?? '-' }}</div>
                        <div style="font-size:0.78rem;">
                            <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $booking->whatsapp ?? '') }}"
                                target="_blank" style="color:#25D366;text-decoration:none;">
                                <i class="bi bi-whatsapp me-1"></i>{{ $booking->whatsapp ?? '-' }}
                            </a>
                        </div>
                    </td>
                    <td>
                        <span style="font-size:0.875rem;">{{ $booking->service->name ?? '<span style="color:#9CA3AF;">-</span>' }}</span>
                        @if($booking->service)
                        <div style="font-size:0.75rem;color:#9B72CF;">{{ $booking->service->formatted_price }}</div>
                        @endif
                    </td>
                    <td style="font-size:0.875rem;">
                        {{ $booking->booking_date ? $booking->booking_date->format('d M Y') : '-' }}
                    </td>
                    <td style="font-size:0.875rem;">{{ $booking->booking_time ?? '-' }}</td>
                    <td>{!! $booking->status_badge !!}</td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('admin.bookings.show', $booking->id) }}" class="btn-salon-info">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form id="del-bk-{{ $booking->id }}" method="POST"
                                action="{{ route('admin.bookings.destroy', $booking->id) }}" style="display:inline;">
                                @csrf @method('DELETE')
                            </form>
                            <button type="button" class="btn-salon-danger"
                                onclick="confirmDelete('del-bk-{{ $booking->id }}')">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="d-flex align-items-center justify-content-between mt-3 flex-wrap gap-2">
        <div style="font-size:0.85rem;color:#6B7280;">
            Menampilkan {{ $bookings->firstItem() ?? 0 }}–{{ $bookings->lastItem() ?? 0 }} dari {{ $bookings->total() }} booking
        </div>
        {{ $bookings->appends(request()->query())->links() }}
    </div>

    {{-- Tombol WA Salon --}}
    <div class="mt-4 pt-3" style="border-top:2px solid #EEE7F7;">
        <div style="font-size:0.85rem;color:#6B7280;margin-bottom:10px;">
            <i class="bi bi-info-circle me-1"></i>Butuh bantuan? Hubungi via WhatsApp Salon:
        </div>
        <a href="https://wa.me/62895626950607" target="_blank"
            style="display:inline-flex;align-items:center;gap:8px;background:#25D366;color:white;border-radius:50px;padding:9px 22px;text-decoration:none;font-weight:600;font-size:0.875rem;transition:all 0.3s;"
            onmouseover="this.style.background='#1da851'" onmouseout="this.style.background='#25D366'">
            <i class="bi bi-whatsapp"></i>+62 895-6269-50607
        </a>
    </div>
    @endif
</div>
@endsection
