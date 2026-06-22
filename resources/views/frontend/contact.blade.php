@extends('layouts.app')
@section('title', 'Kontak')

@section('content')
<section class="py-5 mt-4">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="badge-salon mb-3 d-inline-block">Hubungi Kami</span>
            <h1 class="section-title">Kontak <span style="color:#9B72CF;">Salon</span></h1>
            <div class="section-divider"></div>
            <p class="section-subtitle mt-2">Kami siap membantu menjawab pertanyaanmu</p>
        </div>

        <div class="row g-4">
            <!-- Info Cards -->
            <div class="col-lg-5" data-aos="fade-right">
                <div class="d-flex flex-column gap-3">
                    @if(!empty($settings['address']))
                    <div style="background:white;border-radius:20px;padding:25px;box-shadow:0 4px 20px rgba(200,182,226,0.25);display:flex;gap:20px;align-items:flex-start;">
                        <div style="width:52px;height:52px;border-radius:16px;background:linear-gradient(135deg,#EEE7F7,#DCC6E0);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-geo-alt-fill" style="color:#9B72CF;font-size:1.3rem;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700;margin-bottom:5px;font-size:0.95rem;">Lokasi Salon</div>
                            <div style="color:#6B7280;font-size:0.875rem;line-height:1.7;">{{ $settings['address'] }}</div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($settings['whatsapp']))
                    <a href="https://wa.me/{{ $settings['whatsapp'] }}" target="_blank" style="text-decoration:none;">
                        <div style="background:white;border-radius:20px;padding:25px;box-shadow:0 4px 20px rgba(200,182,226,0.25);display:flex;gap:20px;align-items:flex-start;transition:all 0.3s;"
                            onmouseover="this.style.transform='translateY(-4px)'" onmouseout="this.style.transform='translateY(0)'">
                            <div style="width:52px;height:52px;border-radius:16px;background:linear-gradient(135deg,#dcfce7,#bbf7d0);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="bi bi-whatsapp" style="color:#16a34a;font-size:1.3rem;"></i>
                            </div>
                            <div>
                                <div style="font-weight:700;margin-bottom:5px;font-size:0.95rem;color:#2D2D2D;">WhatsApp</div>
                                <div style="color:#16a34a;font-size:0.875rem;">+{{ $settings['whatsapp'] }}</div>
                                <div style="color:#6B7280;font-size:0.8rem;">Klik untuk chat langsung</div>
                            </div>
                        </div>
                    </a>
                    @endif

                    @if(!empty($settings['email']))
                    <div style="background:white;border-radius:20px;padding:25px;box-shadow:0 4px 20px rgba(200,182,226,0.25);display:flex;gap:20px;align-items:flex-start;">
                        <div style="width:52px;height:52px;border-radius:16px;background:linear-gradient(135deg,#EEE7F7,#C8B6E2);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-envelope-fill" style="color:#9B72CF;font-size:1.3rem;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700;margin-bottom:5px;font-size:0.95rem;">Email</div>
                            <div style="color:#6B7280;font-size:0.875rem;">{{ $settings['email'] }}</div>
                        </div>
                    </div>
                    @endif

                    @if(!empty($settings['opening_hours']))
                    <div style="background:linear-gradient(135deg,#9B72CF,#C8B6E2);border-radius:20px;padding:25px;color:white;display:flex;gap:20px;align-items:flex-start;">
                        <div style="width:52px;height:52px;border-radius:16px;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                            <i class="bi bi-clock-fill" style="font-size:1.3rem;"></i>
                        </div>
                        <div>
                            <div style="font-weight:700;margin-bottom:5px;font-size:0.95rem;">Jam Operasional</div>
                            <div style="opacity:0.9;font-size:0.875rem;line-height:1.7;">{{ $settings['opening_hours'] }}</div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Maps -->
            <div class="col-lg-7" data-aos="fade-left">
                <div style="border-radius:24px;overflow:hidden;box-shadow:0 10px 40px rgba(200,182,226,0.3);height:450px;">
                    @if(!empty($settings['google_maps']))
                        <iframe src="{{ $settings['google_maps'] }}" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    @else
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d247.59572884671803!2d107.13497462490129!3d-6.826668519202424!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6853e2f2032301%3A0xa8b59ef4175667e1!2sShantty%20Salon!5e0!3m2!1sen!2sid!4v1780016784488!5m2!1sen!2sid" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    @endif
                </div>
                <div class="text-center mt-4">
                    <a href="{{ route('booking') }}" class="btn-primary-salon">
                        <i class="bi bi-calendar-check me-2"></i>Booking Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
