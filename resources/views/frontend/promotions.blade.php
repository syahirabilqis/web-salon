@extends('layouts.app')
@section('title', 'Promo')

@section('content')
<section class="py-5 mt-4">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-salon mb-3 d-inline-block">Penawaran Terbaik</span>
            <h1 class="section-title">Promo <span style="color:#9B72CF;">Spesial</span> Salon</h1>
            <div class="section-divider"></div>
            <p class="section-subtitle mt-2">Jangan lewatkan penawaran menarik dari kami</p>
        </div>

        @forelse($promotions as $promo)
        <div class="mb-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
            <div style="background:white;border-radius:24px;overflow:hidden;box-shadow:0 8px 30px rgba(200,182,226,0.3);display:flex;flex-wrap:wrap;">
                @if($promo->banner && file_exists(public_path('storage/'.$promo->banner)))
                <div style="flex:0 0 300px;max-width:300px;">
                    <img src="{{ asset('storage/'.$promo->banner) }}" style="width:100%;height:100%;object-fit:cover;" alt="{{ $promo->title }}">
                </div>
                @else
                <div style="flex:0 0 300px;max-width:300px;background:linear-gradient(135deg,#9B72CF,#DCC6E0);display:flex;align-items:center;justify-content:center;">
                    <div style="text-align:center;color:white;">
                        <i class="bi bi-tag-fill" style="font-size:4rem;opacity:0.6;"></i>
                        <div style="font-size:3rem;font-weight:700;margin-top:10px;">{{ $promo->discount }}%</div>
                        <div>DISKON</div>
                    </div>
                </div>
                @endif
                <div style="flex:1;padding:35px;min-width:0;">
                    <div class="d-flex align-items-start justify-content-between flex-wrap gap-3">
                        <div>
                            <span style="background:linear-gradient(135deg,#e05c7d,#f9a8d4);color:white;border-radius:50px;padding:5px 18px;font-size:0.8rem;font-weight:700;">
                                DISKON {{ $promo->discount }}%
                            </span>
                            <h3 style="font-family:'Playfair Display',serif;margin-top:15px;margin-bottom:10px;">{{ $promo->title }}</h3>
                            <p style="color:#6B7280;line-height:1.8;margin-bottom:20px;">{{ $promo->description }}</p>
                        </div>
                    </div>
                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        <div style="background:#EEE7F7;border-radius:10px;padding:10px 18px;font-size:0.85rem;">
                            <i class="bi bi-calendar3 me-2" style="color:#9B72CF;"></i>
                            <strong>Mulai:</strong> {{ $promo->start_date->format('d M Y') }}
                        </div>
                        <div style="background:#EEE7F7;border-radius:10px;padding:10px 18px;font-size:0.85rem;">
                            <i class="bi bi-calendar-x me-2" style="color:#e05c7d;"></i>
                            <strong>Hingga:</strong> {{ $promo->end_date->format('d M Y') }}
                        </div>
                        <a href="{{ route('booking') }}" class="btn-primary-salon ms-auto">
                            <i class="bi bi-calendar-check me-2"></i>Gunakan Promo
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-5" data-aos="fade-up">
            <i class="bi bi-tag" style="font-size:5rem;color:#DCC6E0;"></i>
            <h4 class="mt-3 text-muted">Tidak ada promo aktif saat ini</h4>
            <p class="text-muted">Pantau terus halaman ini untuk mendapatkan penawaran terbaru</p>
            <a href="{{ route('home') }}" class="btn-primary-salon mt-3">Kembali ke Beranda</a>
        </div>
        @endforelse
    </div>
</section>
@endsection
