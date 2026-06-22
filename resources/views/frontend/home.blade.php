@extends('layouts.app')
@section('title', 'Beranda')

@section('content')

<!-- HERO SECTION -->
<section class="hero-section">
    <div class="container position-relative" style="z-index:2;">
        <div class="row align-items-center min-vh-100 py-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="badge-salon mb-3 d-inline-block">
                    <i class="bi bi-stars me-1"></i>Salon Kecantikan Profesional
                </span>
                <h1 class="hero-title fw-bold mb-4" style="font-size:3rem; line-height:1.2; color:#2D2D2D;">
                    Percantik Dirimu<br>Bersama <span style="background:linear-gradient(135deg,#9B72CF,#C8B6E2);-webkit-background-clip:text;-webkit-text-fill-color:transparent;">Salon</span>
                </h1>
                <p class="mb-4" style="font-size:1.1rem; color:#6B7280; line-height:1.8;">
                    Salon kecantikan profesional dengan pelayanan terbaik untuk rambut, wajah, kuku, dan makeup. Tampil cantik dan percaya diri setiap hari.
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('booking') }}" class="btn-primary-salon">
                        <i class="bi bi-calendar-check me-2"></i>Booking Sekarang
                    </a>
                    <a href="{{ route('services') }}" class="btn-outline-salon">
                        <i class="bi bi-scissors me-2"></i>Lihat Layanan
                    </a>
                </div>
                <div class="d-flex gap-4 mt-5">
                    <div class="text-center">
                        <div style="font-size:1.8rem;font-weight:700;color:#9B72CF;">500+</div>
                        <div style="font-size:0.8rem;color:#6B7280;">Pelanggan Puas</div>
                    </div>
                    <div style="width:1px;background:rgba(155,114,207,0.2);"></div>
                    <div class="text-center">
                        <div style="font-size:1.8rem;font-weight:700;color:#9B72CF;">10+</div>
                        <div style="font-size:0.8rem;color:#6B7280;">Layanan Lengkap</div>
                    </div>
                    <div style="width:1px;background:rgba(155,114,207,0.2);"></div>
                    <div class="text-center">
                        <div style="font-size:1.8rem;font-weight:700;color:#9B72CF;">5★</div>
                        <div style="font-size:0.8rem;color:#6B7280;">Rating Terbaik</div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mt-5 mt-lg-0" data-aos="fade-left" data-aos-delay="200">
                <div class="position-relative">
                    <div style="background:linear-gradient(135deg,rgba(200,182,226,0.4),rgba(238,231,247,0.6));border-radius:30px;padding:30px;backdrop-filter:blur(10px);">
                        <div class="row g-3">
                            <div class="col-6">
                                <div style="background:white;border-radius:20px;padding:20px;box-shadow:0 8px 30px rgba(200,182,226,0.3);text-align:center;">
                                    <div style="font-size:2rem;color:#9B72CF;"><i class="bi bi-droplet-half"></i></div>
                                    <div style="font-weight:600;font-size:0.9rem;margin-top:8px;color:#2D2D2D;">Hair Spa</div>
                                    <div style="font-size:0.75rem;color:#9B72CF;">Mulai Rp75.000</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div style="background:linear-gradient(135deg,#9B72CF,#C8B6E2);border-radius:20px;padding:20px;text-align:center;color:white;margin-top:20px;">
                                    <div style="font-size:2rem;"><i class="bi bi-brush"></i></div>
                                    <div style="font-weight:600;font-size:0.9rem;margin-top:8px;">Nail Art</div>
                                    <div style="font-size:0.75rem;opacity:0.9;">Mulai Rp80.000</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div style="background:linear-gradient(135deg,#DCC6E0,#EEE7F7);border-radius:20px;padding:20px;text-align:center;margin-top:-10px;">
                                    <div style="font-size:2rem;color:#9B72CF;"><i class="bi bi-palette"></i></div>
                                    <div style="font-weight:600;font-size:0.9rem;margin-top:8px;color:#2D2D2D;">Makeup</div>
                                    <div style="font-size:0.75rem;color:#9B72CF;">Mulai Rp200.000</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div style="background:white;border-radius:20px;padding:20px;box-shadow:0 8px 30px rgba(200,182,226,0.3);text-align:center;">
                                    <div style="font-size:2rem;color:#9B72CF;"><i class="bi bi-stars"></i></div>
                                    <div style="font-weight:600;font-size:0.9rem;margin-top:8px;color:#2D2D2D;">Facial</div>
                                    <div style="font-size:0.75rem;color:#9B72CF;">Mulai Rp100.000</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- TENTANG KAMI -->
<section class="py-5 mt-4" id="tentang">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div style="background:linear-gradient(135deg,#EEE7F7,#DCC6E0);border-radius:24px;padding:40px;position:relative;">
                    <div style="position:absolute;top:-15px;left:30px;background:linear-gradient(135deg,#9B72CF,#C8B6E2);color:white;border-radius:50px;padding:8px 20px;font-size:0.85rem;font-weight:600;">
                        Tentang Kami
                    </div>
                    <div class="row g-3 mt-2">
                        <div class="col-6">
                            <div style="background:white;border-radius:16px;padding:20px;text-align:center;box-shadow:0 4px 20px rgba(200,182,226,0.25);">
                                <i class="bi bi-award" style="font-size:2rem;color:#9B72CF;"></i>
                                <div style="font-weight:600;margin-top:8px;font-size:0.9rem;">Profesional</div>
                                <div style="font-size:0.75rem;color:#6B7280;">Tim terlatih & berpengalaman</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div style="background:white;border-radius:16px;padding:20px;text-align:center;box-shadow:0 4px 20px rgba(200,182,226,0.25);">
                                <i class="bi bi-heart" style="font-size:2rem;color:#e05c7d;"></i>
                                <div style="font-weight:600;margin-top:8px;font-size:0.9rem;">Nyaman</div>
                                <div style="font-size:0.75rem;color:#6B7280;">Suasana rileks & premium</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div style="background:white;border-radius:16px;padding:20px;text-align:center;box-shadow:0 4px 20px rgba(200,182,226,0.25);">
                                <i class="bi bi-droplet" style="font-size:2rem;color:#9B72CF;"></i>
                                <div style="font-weight:600;margin-top:8px;font-size:0.9rem;">Produk Premium</div>
                                <div style="font-size:0.75rem;color:#6B7280;">Bahan berkualitas tinggi</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div style="background:white;border-radius:16px;padding:20px;text-align:center;box-shadow:0 4px 20px rgba(200,182,226,0.25);">
                                <i class="bi bi-clock" style="font-size:2rem;color:#9B72CF;"></i>
                                <div style="font-weight:600;margin-top:8px;font-size:0.9rem;">Tepat Waktu</div>
                                <div style="font-size:0.75rem;color:#6B7280;">Jadwal teratur & efisien</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="badge-salon mb-3 d-inline-block">Tentang Salon kami</span>
                <h2 class="section-title mb-3">Keindahan adalah <span style="color:#9B72CF;">Prioritas Kami</span></h2>
                <p style="color:#6B7280;line-height:1.9;margin-bottom:20px;">
                    Salon ini hadir sebagai destinasi kecantikan terpercaya yang menghadirkan layanan premium dengan sentuhan hangat dan profesional. Kami percaya bahwa setiap wanita berhak tampil cantik dan percaya diri.
                </p>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex gap-3 align-items-start">
                        <div style="width:40px;height:40px;border-radius:50%;background:var(--light-lilac);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-check2" style="color:#9B72CF;font-weight:700;"></i>
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:0.95rem;">Visi Kami</div>
                            <div style="color:#6B7280;font-size:0.875rem;">Menjadi salon kecantikan terbaik dan terpercaya yang memberikan pengalaman cantik tak terlupakan.</div>
                        </div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <div style="width:40px;height:40px;border-radius:50%;background:var(--light-lilac);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-check2" style="color:#9B72CF;font-weight:700;"></i>
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:0.95rem;">Misi Kami</div>
                            <div style="color:#6B7280;font-size:0.875rem;">Memberikan pelayanan kecantikan berkualitas dengan produk terbaik dan tenaga ahli profesional.</div>
                        </div>
                    </div>
                    <div class="d-flex gap-3 align-items-start">
                        <div style="width:40px;height:40px;border-radius:50%;background:var(--light-lilac);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-check2" style="color:#9B72CF;font-weight:700;"></i>
                        </div>
                        <div>
                            <div style="font-weight:600;font-size:0.95rem;">Komitmen Kami</div>
                            <div style="color:#6B7280;font-size:0.875rem;">Kepuasan pelanggan adalah yang utama. Kami berkomitmen memberikan hasil terbaik setiap kunjungan.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- LAYANAN -->
<section class="py-5" style="background:linear-gradient(135deg,#F8F5FC,#EEE7F7);" id="layanan">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-salon mb-3 d-inline-block">Layanan Kami</span>
            <h2 class="section-title">Layanan <span style="color:#9B72CF;">Premium</span></h2>
            <div class="section-divider"></div>
            <p class="section-subtitle mt-2">Kami menyediakan berbagai layanan kecantikan profesional untuk merawat & mempercantik dirimu</p>
        </div>
        <div class="row g-4">
            @forelse($services as $service)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="card-salon">
                    <div class="img-wrap">
                        @if($service->image && file_exists(public_path('storage/'.$service->image)))
                            <img src="{{ asset('storage/'.$service->image) }}" alt="{{ $service->name }}" class="card-img-top">
                        @else
                            <div style="height:220px;background:linear-gradient(135deg,#EEE7F7,#DCC6E0);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-scissors" style="font-size:3rem;color:#C8B6E2;"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h5 style="font-family:'Playfair Display',serif;font-weight:600;margin-bottom:8px;">{{ $service->name }}</h5>
                        <p style="color:#6B7280;font-size:0.875rem;line-height:1.7;margin-bottom:15px;">{{ Str::limit($service->description, 80) }}</p>
                        <div class="d-flex align-items-center justify-content-between">
                            <span class="price-tag">{{ $service->formatted_price }}</span>
                            <a href="{{ route('booking') }}" class="btn-primary-salon" style="padding:8px 18px;font-size:0.8rem;">
                                Booking
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-scissors" style="font-size:3rem;color:#DCC6E0;"></i>
                <p class="mt-2 text-muted">Layanan segera hadir</p>
            </div>
            @endforelse
        </div>
        @if($services->count() >= 6)
        <div class="text-center mt-5" data-aos="fade-up">
            <a href="{{ route('services') }}" class="btn-outline-salon">
                <i class="bi bi-arrow-right me-2"></i>Lihat Semua Layanan
            </a>
        </div>
        @endif
    </div>
</section>

<!-- PROMO -->
@if($promotions->count() > 0)
<section class="py-5" id="promo">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-salon mb-3 d-inline-block">Penawaran Spesial</span>
            <h2 class="section-title">Promo <span style="color:#9B72CF;">Terkini</span></h2>
            <div class="section-divider"></div>
        </div>
        <div class="row g-4">
            @foreach($promotions as $promo)
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 150 }}">
                <div class="card-salon position-relative overflow-hidden">
                    <div style="position:absolute;top:15px;right:15px;z-index:2;">
                        <div style="background:linear-gradient(135deg,#e05c7d,#f9a8d4);color:white;border-radius:50%;width:60px;height:60px;display:flex;align-items:center;justify-content:center;text-align:center;box-shadow:0 4px 15px rgba(224,92,125,0.4);">
                            <div><div style="font-size:0.75rem;line-height:1;">DISKON</div><div style="font-weight:700;font-size:1.1rem;">{{ $promo->discount }}%</div></div>
                        </div>
                    </div>
                    @if($promo->banner && file_exists(public_path('storage/'.$promo->banner)))
                        <div class="img-wrap"><img src="{{ asset('storage/'.$promo->banner) }}" alt="{{ $promo->title }}" class="card-img-top"></div>
                    @else
                        <div style="height:180px;background:linear-gradient(135deg,#9B72CF,#DCC6E0);display:flex;align-items:center;justify-content:center;">
                            <i class="bi bi-tag-fill" style="font-size:3rem;color:rgba(255,255,255,0.6);"></i>
                        </div>
                    @endif
                    <div class="p-4">
                        <h5 style="font-family:'Playfair Display',serif;font-weight:600;">{{ $promo->title }}</h5>
                        <p style="color:#6B7280;font-size:0.875rem;line-height:1.7;">{{ Str::limit($promo->description, 80) }}</p>
                        <div style="background:#EEE7F7;border-radius:8px;padding:10px;font-size:0.8rem;color:#6B7280;">
                            <i class="bi bi-calendar3 me-1" style="color:#9B72CF;"></i>
                            Berlaku s.d. {{ $promo->end_date->format('d M Y') }}
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4" data-aos="fade-up">
            <a href="{{ route('promotions') }}" class="btn-outline-salon">Lihat Semua Promo</a>
        </div>
    </div>
</section>
@endif

<!-- GALERI -->
<section class="py-5" style="background:linear-gradient(135deg,#F8F5FC,#EEE7F7);" id="galeri">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-salon mb-3 d-inline-block">Portofolio</span>
            <h2 class="section-title">Galeri <span style="color:#9B72CF;">Karya Kami</span></h2>
            <div class="section-divider"></div>
        </div>
        <div class="row g-3">
            @forelse($galleries->take(6) as $photo)
            <div class="col-lg-4 col-md-6 col-6" data-aos="zoom-in" data-aos-delay="{{ $loop->index * 80 }}">
                <a href="{{ asset('storage/'.$photo->image) }}" class="glightbox" data-gallery="home-gallery">
                    <div style="border-radius:16px;overflow:hidden;position:relative;aspect-ratio:1;box-shadow:0 4px 20px rgba(200,182,226,0.25);">
                        @if(file_exists(public_path('storage/'.$photo->image)))
                            <img src="{{ asset('storage/'.$photo->image) }}" style="width:100%;height:100%;object-fit:cover;transition:transform 0.5s ease;" alt="{{ $photo->category }}"
                                onmouseover="this.style.transform='scale(1.1)'" onmouseout="this.style.transform='scale(1)'">
                        @else
                            <div style="width:100%;height:100%;background:linear-gradient(135deg,#DCC6E0,#C8B6E2);display:flex;align-items:center;justify-content:center;">
                                <i class="bi bi-image" style="font-size:2rem;color:white;"></i>
                            </div>
                        @endif
                        <div style="position:absolute;bottom:0;left:0;right:0;background:linear-gradient(transparent,rgba(45,27,105,0.7));padding:15px 12px 12px;color:white;font-size:0.8rem;font-weight:500;">
                            {{ $photo->category }}
                        </div>
                    </div>
                </a>
            </div>
            @empty
            <div class="col-12 text-center py-5">
                <i class="bi bi-images" style="font-size:3rem;color:#DCC6E0;"></i>
                <p class="mt-2 text-muted">Foto galeri segera hadir</p>
            </div>
            @endforelse
        </div>
        @if($galleries->count() > 0)
        <div class="text-center mt-4" data-aos="fade-up">
            <a href="{{ route('gallery') }}" class="btn-primary-salon">Lihat Galeri Lengkap</a>
        </div>
        @endif
    </div>
</section>

<!-- TESTIMONI -->
<section class="py-5" id="testimoni">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-salon mb-3 d-inline-block">Testimoni</span>
            <h2 class="section-title">Kata <span style="color:#9B72CF;">Pelanggan Kami</span></h2>
            <div class="section-divider"></div>
            <p class="section-subtitle mt-2">Pengalaman nyata dari pelanggan setia Salon kami</p>
        </div>

        <!-- Daftar Testimoni (dari localStorage) -->
        <div class="row g-4 mb-5" id="testimoniList">
            <!-- Diisi otomatis oleh JavaScript -->
        </div>

        <!-- Form Tambah Testimoni -->
        <div class="row justify-content-center" data-aos="fade-up">
            <div class="col-lg-8">
                <div style="background:linear-gradient(135deg,#EEE7F7,#DCC6E0);border-radius:24px;padding:40px;position:relative;">
                    <div style="position:absolute;top:20px;left:35px;font-size:5rem;color:rgba(155,114,207,0.08);font-family:Georgia,serif;line-height:1;">&ldquo;</div>
                    <h4 style="font-family:'Playfair Display',serif;font-weight:700;color:#2D2D2D;margin-bottom:6px;text-align:center;">Bagikan Pengalamanmu</h4>
                    <p style="text-align:center;color:#6B7280;font-size:0.875rem;margin-bottom:28px;">Ceritakan pengalamanmu bersama Salon kami</p>

                    <form id="testimoniForm" novalidate>
                        <!-- Nama -->
                        <div class="mb-4">
                            <label for="testimoniName" style="font-weight:600;font-size:0.875rem;color:#4B5563;display:block;margin-bottom:8px;">
                                <i class="bi bi-person me-1" style="color:#9B72CF;"></i>Nama Lengkap
                            </label>
                            <input type="text" id="testimoniName" autocomplete="name"
                                placeholder="Masukkan nama kamu..."
                                style="width:100%;padding:12px 18px;border:2px solid rgba(155,114,207,0.3);border-radius:12px;font-size:0.9rem;outline:none;transition:border-color 0.3s;font-family:'Poppins',sans-serif;background:white;"
                                onfocus="this.style.borderColor='#9B72CF'" onblur="this.style.borderColor='rgba(155,114,207,0.3)'">
                            <div id="nameError" style="color:#e05c7d;font-size:0.8rem;margin-top:5px;display:none;">
                                <i class="bi bi-exclamation-circle me-1"></i>Nama tidak boleh kosong
                            </div>
                        </div>

                        <!-- Rating Bintang -->
                        <div class="mb-4">
                            <label style="font-weight:600;font-size:0.875rem;color:#4B5563;display:block;margin-bottom:10px;">
                                <i class="bi bi-star me-1" style="color:#9B72CF;"></i>Rating Pelayanan
                            </label>
                            <div id="starRating" style="display:flex;gap:10px;">
                                <i class="bi bi-star-fill star-btn" data-val="1" title="1 - Kurang"
                                    style="font-size:2rem;color:#E5E7EB;cursor:pointer;transition:color 0.2s,transform 0.2s;"></i>
                                <i class="bi bi-star-fill star-btn" data-val="2" title="2 - Cukup"
                                    style="font-size:2rem;color:#E5E7EB;cursor:pointer;transition:color 0.2s,transform 0.2s;"></i>
                                <i class="bi bi-star-fill star-btn" data-val="3" title="3 - Baik"
                                    style="font-size:2rem;color:#E5E7EB;cursor:pointer;transition:color 0.2s,transform 0.2s;"></i>
                                <i class="bi bi-star-fill star-btn" data-val="4" title="4 - Sangat Baik"
                                    style="font-size:2rem;color:#E5E7EB;cursor:pointer;transition:color 0.2s,transform 0.2s;"></i>
                                <i class="bi bi-star-fill star-btn" data-val="5" title="5 - Luar Biasa"
                                    style="font-size:2rem;color:#E5E7EB;cursor:pointer;transition:color 0.2s,transform 0.2s;"></i>
                            </div>
                            <div id="ratingError" style="color:#e05c7d;font-size:0.8rem;margin-top:5px;display:none;">
                                <i class="bi bi-exclamation-circle me-1"></i>Pilih rating 1 hingga 5 bintang
                            </div>
                        </div>

                        <!-- Isi Testimoni -->
                        <div class="mb-4">
                            <label for="testimoniText" style="font-weight:600;font-size:0.875rem;color:#4B5563;display:block;margin-bottom:8px;">
                                <i class="bi bi-chat-quote me-1" style="color:#9B72CF;"></i>Isi Testimoni
                            </label>
                            <textarea id="testimoniText" rows="4"
                                placeholder="Ceritakan pengalamanmu di Salon kami..."
                                style="width:100%;padding:12px 18px;border:2px solid rgba(155,114,207,0.3);border-radius:12px;font-size:0.9rem;outline:none;transition:border-color 0.3s;resize:vertical;font-family:'Poppins',sans-serif;background:white;"
                                onfocus="this.style.borderColor='#9B72CF'" onblur="this.style.borderColor='rgba(155,114,207,0.3)'"></textarea>
                            <div id="textError" style="color:#e05c7d;font-size:0.8rem;margin-top:5px;display:none;">
                                <i class="bi bi-exclamation-circle me-1"></i>Testimoni tidak boleh kosong
                            </div>
                        </div>

                        <div class="text-center">
                            <button type="submit" id="submitTestimoni" class="btn-primary-salon" style="min-width:200px;">
                                <i class="bi bi-send me-2"></i>Kirim Testimoni
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
(function () {
    'use strict';
    var selectedRating = 0;
    var STORAGE_KEY = 'testimoni_salon';

    /* ---- helpers ---- */
    function loadData() {
        try {
            var raw = localStorage.getItem(STORAGE_KEY);
            var parsed = raw ? JSON.parse(raw) : [];
            return Array.isArray(parsed) ? parsed : [];
        } catch (e) {
            return [];
        }
    }

    function saveData(arr) {
        try {
            if (!Array.isArray(arr)) arr = [];
            localStorage.setItem(STORAGE_KEY, JSON.stringify(arr));
        } catch (e) { /* quota exceeded — silent fail */ }
    }

    function escapeHtml(str) {
        var d = document.createElement('div');
        d.appendChild(document.createTextNode(String(str || '')));
        return d.innerHTML;
    }

    function renderStarIcons(rating, size) {
        size = size || '0.9rem';
        var html = '';
        for (var i = 0; i < 5; i++) {
            html += '<i class="bi bi-star-fill" style="color:' + (i < rating ? '#F59E0B' : '#E5E7EB') + ';font-size:' + size + ';"></i>';
        }
        return html;
    }

    /* ---- render list ---- */
    function renderList() {
        var container = document.getElementById('testimoniList');
        if (!container) return;
        var data = loadData();

        if (data.length === 0) {
            container.innerHTML =
                '<div class="col-12 text-center py-5">' +
                '<i class="bi bi-chat-heart" style="font-size:3rem;color:#DCC6E0;"></i>' +
                '<p class="mt-3" style="color:#6B7280;">Belum ada testimoni. Jadilah yang pertama!</p>' +
                '</div>';
            return;
        }

        var reversed = data.slice().reverse();
        var html = '';
        reversed.forEach(function (t) {
            if (!t || typeof t !== 'object') return;
            var name    = escapeHtml(t.name    || 'Anonim');
            var text    = escapeHtml(t.text    || '');
            var date    = escapeHtml(t.date    || '');
            var rating  = parseInt(t.rating)   || 0;

            html +=
                '<div class="col-lg-4 col-md-6">' +
                '<div style="background:white;border-radius:20px;padding:28px;box-shadow:0 4px 20px rgba(200,182,226,0.25);height:100%;display:flex;flex-direction:column;">' +
                '<div style="display:flex;gap:3px;margin-bottom:14px;">' + renderStarIcons(rating) + '</div>' +
                '<p style="color:#4B5563;font-size:0.9rem;line-height:1.8;font-style:italic;flex:1;margin-bottom:18px;">&ldquo;' + text + '&rdquo;</p>' +
                '<div style="border-top:1px solid #EEE7F7;padding-top:14px;">' +
                '<div style="font-weight:700;color:#2D2D2D;font-family:&apos;Playfair Display&apos;,serif;">' + name + '</div>' +
                '<div style="color:#9B72CF;font-size:0.78rem;margin-top:2px;">' + date + '</div>' +
                '</div></div></div>';
        });
        container.innerHTML = html;
    }

    /* ---- star rating UI ---- */
    function initStars() {
        var stars = document.querySelectorAll('.star-btn');
        if (!stars.length) return;

        function paint(hoverVal) {
            stars.forEach(function (s, i) {
                var active = i < (hoverVal !== undefined ? hoverVal : selectedRating);
                s.style.color     = active ? '#F59E0B' : '#E5E7EB';
                s.style.transform = active ? 'scale(1.15)' : 'scale(1)';
            });
        }

        stars.forEach(function (star) {
            star.addEventListener('mouseover', function () {
                paint(parseInt(this.getAttribute('data-val')));
            });
            star.addEventListener('mouseout', function () {
                paint();
            });
            star.addEventListener('click', function () {
                selectedRating = parseInt(this.getAttribute('data-val'));
                paint();
                document.getElementById('ratingError').style.display = 'none';
            });
        });
    }

    /* ---- form submit ---- */
    function initForm() {
        var form = document.getElementById('testimoniForm');
        if (!form) return;

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            var nameEl = document.getElementById('testimoniName');
            var textEl = document.getElementById('testimoniText');
            var name   = nameEl ? (nameEl.value || '').trim() : '';
            var text   = textEl ? (textEl.value || '').trim() : '';
            var valid  = true;

            /* validate */
            var nameErr   = document.getElementById('nameError');
            var ratingErr = document.getElementById('ratingError');
            var textErr   = document.getElementById('textError');

            if (nameErr)   nameErr.style.display   = name            ? 'none' : 'block';
            if (ratingErr) ratingErr.style.display = selectedRating  ? 'none' : 'block';
            if (textErr)   textErr.style.display   = text            ? 'none' : 'block';

            if (!name || !selectedRating || !text) return;

            /* save */
            var data = loadData();
            var now  = new Date();
            var dateStr = now.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            data.push({ name: name, rating: selectedRating, text: text, date: dateStr });
            saveData(data);

            /* reset form */
            if (nameEl) nameEl.value = '';
            if (textEl) textEl.value = '';
            selectedRating = 0;
            document.querySelectorAll('.star-btn').forEach(function (s) {
                s.style.color     = '#E5E7EB';
                s.style.transform = 'scale(1)';
            });

            renderList();

            /* success alert */
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Terima kasih!',
                    text: 'Testimonimu berhasil ditambahkan.',
                    confirmButtonColor: '#9B72CF',
                    timer: 2500,
                    timerProgressBar: true,
                    showConfirmButton: false
                });
            }
        });
    }

    /* ---- init ---- */
    document.addEventListener('DOMContentLoaded', function () {
        renderList();
        initStars();
        initForm();
    });
}());
</script>
@endpush

<!-- FAQ -->
<section class="py-5" style="background:linear-gradient(135deg,#F8F5FC,#EEE7F7);" id="faq">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-salon mb-3 d-inline-block">FAQ</span>
            <h2 class="section-title">Pertanyaan yang <span style="color:#9B72CF;">Sering Ditanya</span></h2>
            <div class="section-divider"></div>
        </div>
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="accordion" id="faqAccordion">
                    @php
                    $faqs = [
                        ['q'=>'Apakah harus booking terlebih dahulu?','a'=>'Disarankan untuk booking terlebih dahulu agar tidak menunggu antrian. Booking bisa dilakukan melalui website atau WhatsApp kami. Namun kami juga menerima walk-in tergantung ketersediaan.'],
                        ['q'=>'Apakah menerima layanan hair coloring?','a'=>'Ya, kami menyediakan layanan hair coloring profesional dengan berbagai pilihan warna. Proses menggunakan cat rambut berkualitas tinggi yang aman dan tahan lama.'],
                        ['q'=>'Apakah menerima nail art custom?','a'=>'Ya! Kami menerima nail art custom sesuai referensi yang Anda inginkan. Anda bisa upload foto referensi saat melakukan booking online.'],
                        ['q'=>'Apakah menerima makeup wedding?','a'=>'Tentu! Kami menyediakan layanan makeup wedding yang profesional. Disarankan untuk booking minimal 2 minggu sebelum hari pernikahan.'],
                        ['q'=>'Metode pembayaran apa saja yang diterima?','a'=>'Kami menerima pembayaran tunai (cash), transfer bank, QRIS, dan e-wallet seperti GoPay, OVO, dan Dana.'],
                    ];
                    @endphp
                    @foreach($faqs as $i => $faq)
                    <div class="accordion-item border-0 mb-3" style="border-radius:16px !important;overflow:hidden;box-shadow:0 4px 20px rgba(200,182,226,0.2);">
                        <h2 class="accordion-header">
                            <button class="accordion-button {{ $i > 0 ? 'collapsed' : '' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}"
                                style="font-weight:600;font-size:0.95rem;border-radius:16px !important;background:white;color:#2D2D2D;">
                                <i class="bi bi-question-circle me-2" style="color:#9B72CF;"></i>{{ $faq['q'] }}
                            </button>
                        </h2>
                        <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                            <div class="accordion-body" style="background:#F8F5FC;color:#4B5563;line-height:1.8;font-size:0.9rem;">
                                {{ $faq['a'] }}
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<!-- LOKASI SALON -->
<section class="py-5" id="lokasi" style="background:linear-gradient(135deg,#F8F5FC,#EEE7F7);">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-salon mb-3 d-inline-block">Lokasi</span>
            <h2 class="section-title">Lokasi <span style="color:#9B72CF;">Salon</span></h2>
            <div class="section-divider"></div>
            <p class="section-subtitle mt-2">Temukan kami dengan mudah menggunakan Google Maps</p>
        </div>
        <div data-aos="fade-up" style="border-radius:24px;overflow:hidden;box-shadow:0 10px 40px rgba(200,182,226,0.35);position:relative;">
            <div style="position:absolute;top:0;left:0;right:0;bottom:0;pointer-events:none;border-radius:24px;box-shadow:inset 0 0 0 3px rgba(155,114,207,0.2);z-index:1;"></div>
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.1234567890!2d107.14399999999999!3d-6.8209!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68542c1234abcd%3A0xabcd1234!2sJl.+Pangeran+Hidayatullah+No.+8%2C+Sawah+Gede%2C+Cianjur!5e0!3m2!1sid!2sid!4v1234567890000!5m2!1sid!2sid"
                width="100%"
                height="420"
                style="border:0;display:block;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Lokasi Salon di Google Maps">
            </iframe>
        </div>
        <div class="row g-3 mt-4 justify-content-center">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div style="background:white;border-radius:16px;padding:20px 24px;box-shadow:0 4px 20px rgba(200,182,226,0.2);display:flex;gap:16px;align-items:center;">
                    <div style="width:46px;height:46px;border-radius:12px;background:linear-gradient(135deg,#EEE7F7,#DCC6E0);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-geo-alt-fill" style="color:#9B72CF;font-size:1.2rem;"></i>
                    </div>
                    <div>
                        <div style="font-weight:600;font-size:0.85rem;color:#2D2D2D;">Alamat</div>
                        <div style="color:#6B7280;font-size:0.8rem;line-height:1.5;">Jl. Pangeran Hidayatullah No. 8, Sawah Gede, Cianjur</div>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div style="background:white;border-radius:16px;padding:20px 24px;box-shadow:0 4px 20px rgba(200,182,226,0.2);display:flex;gap:16px;align-items:center;">
                    <div style="width:46px;height:46px;border-radius:12px;background:linear-gradient(135deg,#dcfce7,#bbf7d0);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-whatsapp" style="color:#16a34a;font-size:1.2rem;"></i>
                    </div>
                    <div>
                        <div style="font-weight:600;font-size:0.85rem;color:#2D2D2D;">WhatsApp</div>
                        <a href="https://wa.me/62895626950607" target="_blank" style="color:#16a34a;font-size:0.8rem;text-decoration:none;font-weight:500;">+62 895-6269-50607</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div style="background:white;border-radius:16px;padding:20px 24px;box-shadow:0 4px 20px rgba(200,182,226,0.2);display:flex;gap:16px;align-items:center;">
                    <div style="width:46px;height:46px;border-radius:12px;background:linear-gradient(135deg,#EEE7F7,#C8B6E2);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="bi bi-clock-fill" style="color:#9B72CF;font-size:1.2rem;"></i>
                    </div>
                    <div>
                        <div style="font-weight:600;font-size:0.85rem;color:#2D2D2D;">Jam Operasional</div>
                        <div style="color:#6B7280;font-size:0.8rem;">Senin - Minggu, 08.00 - 20.00</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA BOOKING -->
<section class="py-5">
    <div class="container">
        <div data-aos="zoom-in" style="background:linear-gradient(135deg,#9B72CF,#C8B6E2);border-radius:30px;padding:60px 40px;text-align:center;color:white;position:relative;overflow:hidden;">
            <div style="position:absolute;top:-30px;right:-30px;width:150px;height:150px;background:rgba(255,255,255,0.1);border-radius:50%;"></div>
            <div style="position:absolute;bottom:-40px;left:-20px;width:120px;height:120px;background:rgba(255,255,255,0.08);border-radius:50%;"></div>
            <div class="position-relative" style="z-index:1;">
                <h2 style="font-family:'Playfair Display',serif;font-size:2.5rem;margin-bottom:15px;">Siap Tampil Cantik?</h2>
                <p style="opacity:0.9;margin-bottom:30px;font-size:1.1rem;">Booking sekarang dan dapatkan layanan terbaik dari tim profesional Salon kami</p>
                <a href="{{ route('booking') }}" style="background:white;color:#9B72CF;border-radius:50px;padding:14px 40px;font-weight:700;text-decoration:none;display:inline-block;box-shadow:0 8px 30px rgba(0,0,0,0.15);transition:all 0.3s ease;"
                    onmouseover="this.style.transform='translateY(-3px)'" onmouseout="this.style.transform='translateY(0)'">
                    <i class="bi bi-calendar-check me-2"></i>Booking Sekarang
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
