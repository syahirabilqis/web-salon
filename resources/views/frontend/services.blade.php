@extends('layouts.app')
@section('title', 'Layanan')

@section('content')
<section class="py-5 mt-4">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-salon mb-3 d-inline-block">Semua Layanan</span>
            <h1 class="section-title">Layanan <span style="color:#9B72CF;">Kecantikan</span> Kami</h1>
            <div class="section-divider"></div>
            <p class="section-subtitle mt-2">Pilih layanan yang sesuai kebutuhanmu dan booking sekarang</p>
        </div>
        <div class="row g-4">
            @forelse($services as $service)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 100 }}">
                <div class="card-salon h-100">
                    <div class="img-wrap">
                        @if($service->image && file_exists(public_path('storage/'.$service->image)))
                            <img src="{{ asset('storage/'.$service->image) }}" alt="{{ $service->name }}" class="card-img-top">
                        @else
                            <div style="height:220px;background:linear-gradient(135deg,#EEE7F7,#DCC6E0);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-scissors" style="font-size:3rem;color:#C8B6E2;"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-4 d-flex flex-column">
                        <h5 style="font-family:'Playfair Display',serif;font-weight:600;margin-bottom:10px;">{{ $service->name }}</h5>
                        <p style="color:#6B7280;font-size:0.875rem;line-height:1.7;flex-grow:1;">{{ $service->description }}</p>
                        <div class="d-flex align-items-center justify-content-between mt-3 pt-3" style="border-top:1px solid #EEE7F7;">
                            <span class="price-tag">{{ $service->formatted_price }}</span>
                            <a href="{{ route('booking') }}?service={{ $service->id }}" class="btn-primary-salon" style="padding:8px 20px;font-size:0.85rem;">
                                <i class="bi bi-calendar-check me-1"></i>Booking
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-scissors" style="font-size:4rem;color:#DCC6E0;"></i>
                <h5 class="mt-3 text-muted">Layanan segera hadir</h5>
            </div>
            @endforelse
        </div>

        <!-- CTA -->
        <div class="text-center mt-5 py-4" data-aos="fade-up" style="background:linear-gradient(135deg,#EEE7F7,#DCC6E0);border-radius:20px;">
            <h4 style="font-family:'Playfair Display',serif;">Tidak menemukan yang kamu cari?</h4>
            <p class="text-muted mb-3">Hubungi kami via WhatsApp untuk konsultasi gratis</p>
            <a href="https://wa.me/{{ $settings['whatsapp'] }}" class="btn-primary-salon" target="_blank">
                <i class="bi bi-whatsapp me-2"></i>Chat WhatsApp
            </a>
        </div>
    </div>
</section>
@endsection
