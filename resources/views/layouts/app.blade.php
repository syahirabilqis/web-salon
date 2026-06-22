<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Salon - Salon kecantikan profesional dengan pelayanan terbaik untuk rambut, wajah, kuku, dan makeup di Cianjur, Jawa Barat.">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Salon') | Salon Kecantikan Profesional</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- GLightbox -->
    <link href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" rel="stylesheet">

    <style>
        :root {
            --white: #FFFFFF;
            --lavender-soft: #DCC6E0;
            --soft-purple: #C8B6E2;
            --light-lilac: #EEE7F7;
            --deep-purple: #9B72CF;
            --dark-text: #2D2D2D;
            --gray-text: #6B7280;
            --shadow-sm: 0 2px 15px rgba(200,182,226,0.25);
            --shadow-md: 0 8px 30px rgba(200,182,226,0.35);
            --shadow-lg: 0 20px 60px rgba(200,182,226,0.45);
            --radius: 16px;
            --radius-sm: 10px;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--dark-text);
            background: var(--white);
            overflow-x: hidden;
        }

        h1, h2, h3, h4 { font-family: 'Playfair Display', serif; }

        /* ===== LOADING SCREEN ===== */
        #loading-screen {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, var(--light-lilac), var(--lavender-soft));
            display: flex; align-items: center; justify-content: center;
            z-index: 9999; transition: opacity 0.5s ease;
        }
        .loader-logo { text-align: center; }
        .loader-logo h2 { font-family: 'Playfair Display', serif; color: var(--deep-purple); font-size: 2rem; }
        .loader-spinner {
            width: 50px; height: 50px; border: 4px solid rgba(155,114,207,0.2);
            border-top: 4px solid var(--deep-purple); border-radius: 50%;
            animation: spin 1s linear infinite; margin: 15px auto;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ===== NAVBAR ===== */
        .navbar {
            background: rgba(255,255,255,0.95) !important;
            backdrop-filter: blur(20px);
            box-shadow: var(--shadow-sm);
            padding: 12px 0;
            transition: all 0.3s ease;
        }
        .navbar.scrolled { box-shadow: var(--shadow-md); }
        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--deep-purple) !important;
            letter-spacing: -0.5px;
        }
        .navbar-brand span { color: var(--lavender-soft); }
        .nav-link {
            font-weight: 500; font-size: 0.9rem; color: var(--dark-text) !important;
            padding: 8px 16px !important; border-radius: var(--radius-sm);
            transition: all 0.3s ease; letter-spacing: 0.3px;
        }
        .nav-link:hover, .nav-link.active {
            color: var(--deep-purple) !important;
            background: var(--light-lilac);
        }
        .btn-booking-nav {
            background: linear-gradient(135deg, var(--soft-purple), var(--deep-purple));
            color: white !important; border-radius: 50px;
            padding: 8px 24px !important; font-weight: 600;
            box-shadow: 0 4px 15px rgba(155,114,207,0.4);
            transition: all 0.3s ease;
        }
        .btn-booking-nav:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(155,114,207,0.5);
            color: white !important;
        }

        /* ===== SECTION STYLES ===== */
        .section-title {
            font-size: 2.5rem; color: var(--dark-text); margin-bottom: 10px;
        }
        .section-subtitle {
            color: var(--gray-text); font-size: 1rem; max-width: 500px; margin: 0 auto;
        }
        .section-divider {
            width: 60px; height: 4px;
            background: linear-gradient(135deg, var(--soft-purple), var(--deep-purple));
            border-radius: 2px; margin: 15px auto;
        }

        /* ===== BUTTONS ===== */
        .btn-primary-salon {
            background: linear-gradient(135deg, var(--soft-purple), var(--deep-purple));
            color: white; border: none; border-radius: 50px;
            padding: 12px 32px; font-weight: 600; font-size: 0.95rem;
            box-shadow: 0 4px 20px rgba(155,114,207,0.4);
            transition: all 0.3s ease; text-decoration: none; display: inline-block;
        }
        .btn-primary-salon:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(155,114,207,0.5);
            color: white;
        }
        .btn-outline-salon {
            background: transparent; color: var(--deep-purple);
            border: 2px solid var(--soft-purple); border-radius: 50px;
            padding: 11px 32px; font-weight: 600; font-size: 0.95rem;
            transition: all 0.3s ease; text-decoration: none; display: inline-block;
        }
        .btn-outline-salon:hover {
            background: linear-gradient(135deg, var(--soft-purple), var(--deep-purple));
            color: white; transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(155,114,207,0.4);
        }

        /* ===== CARDS ===== */
        .card-salon {
            background: white; border: none; border-radius: var(--radius);
            box-shadow: var(--shadow-sm); overflow: hidden;
            transition: all 0.4s ease; height: 100%;
        }
        .card-salon:hover {
            transform: translateY(-8px);
            box-shadow: var(--shadow-lg);
        }
        .card-salon .card-img-top {
            height: 220px; object-fit: cover;
            transition: transform 0.5s ease;
        }
        .card-salon:hover .card-img-top { transform: scale(1.08); }
        .card-salon .img-wrap { overflow: hidden; }

        /* ===== HERO ===== */
        .hero-section {
            min-height: 100vh;
            background: linear-gradient(135deg, var(--light-lilac) 0%, var(--lavender-soft) 50%, var(--soft-purple) 100%);
            display: flex; align-items: center; position: relative; overflow: hidden;
        }
        .hero-section::before {
            content: ''; position: absolute; top: -50%; right: -20%;
            width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(155,114,207,0.2), transparent 70%);
            border-radius: 50%;
        }
        .hero-section::after {
            content: ''; position: absolute; bottom: -30%; left: -10%;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(220,198,224,0.3), transparent 70%);
            border-radius: 50%;
        }

        /* ===== FOOTER ===== */
        footer {
            background: linear-gradient(135deg, #2D2D2D, #1a1a2e);
            color: rgba(255,255,255,0.8);
        }
        footer h5 { color: var(--lavender-soft); font-family: 'Playfair Display', serif; }
        footer a { color: rgba(255,255,255,0.7); text-decoration: none; transition: color 0.3s; }
        footer a:hover { color: var(--lavender-soft); }
        .footer-divider { border-color: rgba(255,255,255,0.1); }
        .social-icon {
            width: 40px; height: 40px; border-radius: 50%;
            background: rgba(220,198,224,0.15);
            display: inline-flex; align-items: center; justify-content: center;
            color: var(--lavender-soft); transition: all 0.3s ease;
            text-decoration: none; font-size: 1rem;
        }
        .social-icon:hover {
            background: var(--deep-purple); color: white; transform: translateY(-3px);
        }

        /* ===== BADGE ===== */
        .badge-salon {
            background: var(--light-lilac); color: var(--deep-purple);
            border-radius: 50px; padding: 6px 16px; font-size: 0.8rem; font-weight: 600;
        }

        /* ===== PRICE TAG ===== */
        .price-tag {
            font-size: 1.3rem; font-weight: 700;
            color: var(--deep-purple);
        }

        /* ===== FLOATING SHAPES ===== */
        .shape-blob {
            position: absolute; border-radius: 50%;
            background: rgba(200,182,226,0.15); animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        /* ===== SCROLL TO TOP ===== */
        #scrollTop {
            position: fixed; bottom: 30px; right: 30px;
            width: 50px; height: 50px; border-radius: 50%;
            background: linear-gradient(135deg, var(--soft-purple), var(--deep-purple));
            color: white; border: none; cursor: pointer;
            box-shadow: var(--shadow-md); display: none;
            align-items: center; justify-content: center; font-size: 1.2rem;
            z-index: 1000; transition: all 0.3s ease;
        }
        #scrollTop:hover { transform: translateY(-3px); box-shadow: var(--shadow-lg); }
        #scrollTop.show { display: flex; }

        /* ===== WHATSAPP FLOAT ===== */
        .wa-float {
            position: fixed; bottom: 90px; right: 30px;
            background: #25D366; color: white;
            width: 55px; height: 55px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.6rem; text-decoration: none;
            box-shadow: 0 4px 20px rgba(37,211,102,0.4);
            z-index: 1000; transition: all 0.3s ease;
        }
        .wa-float:hover { transform: scale(1.1); color: white; box-shadow: 0 8px 30px rgba(37,211,102,0.5); }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .section-title { font-size: 1.8rem; }
            .hero-title { font-size: 2.2rem !important; }
        }
    </style>

    @yield('styles')
</head>
<body>

<!-- Loading Screen -->
<div id="loading-screen">
    <div class="loader-logo">
        <div class="loader-spinner"></div>
        <h2>Salon</h2>
        <p style="color: #9B72CF; font-size: 0.9rem;">Memuat halaman...</p>
    </div>
</div>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top" id="mainNavbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">
            Salon
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-center gap-1">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('services') ? 'active' : '' }}" href="{{ route('services') }}">Layanan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('gallery') ? 'active' : '' }}" href="{{ route('gallery') }}">Galeri</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('promotions') ? 'active' : '' }}" href="{{ route('promotions') }}">Promo</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a></li>
                <li class="nav-item ms-2">
                    <a class="nav-link btn-booking-nav" href="{{ route('booking') }}">
                        <i class="bi bi-calendar-check me-1"></i>Booking
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Main Content -->
@yield('content')

<!-- WhatsApp Float -->
<a href="https://wa.me/{{ !empty($settings['whatsapp']) ? $settings['whatsapp'] : '62895626950607' }}" target="_blank" class="wa-float" title="Chat WhatsApp">
    <i class="bi bi-whatsapp"></i>
</a>

<!-- Scroll to Top -->
<button id="scrollTop" onclick="window.scrollTo({top:0,behavior:'smooth'})">
    <i class="bi bi-chevron-up"></i>
</button>

<!-- Footer -->
<footer class="pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="fw-bold mb-3">Salon</h5>
                <p style="font-size:0.9rem; line-height:1.8;">Salon kecantikan profesional dengan pelayanan terbaik untuk rambut, wajah, kuku, dan makeup. Percantik dirimu bersama kami.</p>
                <div class="d-flex gap-2 mt-3">
                    <a href="https://www.instagram.com/namasalonofficial" target="_blank" class="social-icon" title="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="https://www.tiktok.com/@namasalonofficial" target="_blank" class="social-icon" title="TikTok"><i class="bi bi-tiktok"></i></a>
                    <a href="https://www.facebook.com/namasalonofficial" target="_blank" class="social-icon" title="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="https://wa.me/{{ !empty($settings['whatsapp']) ? $settings['whatsapp'] : '62895626950607' }}" target="_blank" class="social-icon" title="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    <a href="mailto:info@namasalon.com" class="social-icon" title="Email"><i class="bi bi-envelope-fill"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-6">
                <h5 class="fw-bold mb-3" style="font-size:1rem;">Menu</h5>
                <ul class="list-unstyled" style="font-size:0.9rem; line-height:2.2;">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('services') }}">Layanan</a></li>
                    <li><a href="{{ route('gallery') }}">Galeri</a></li>
                    <li><a href="{{ route('promotions') }}">Promo</a></li>
                    <li><a href="{{ route('booking') }}">Booking</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-6">
                <h5 class="fw-bold mb-3" style="font-size:1rem;">Layanan</h5>
                <ul class="list-unstyled" style="font-size:0.9rem; line-height:2.2;">
                    <li>Hair Spa & Creambath</li>
                    <li>Hair Coloring</li>
                    <li>Smoothing & Rebonding</li>
                    <li>Facial & Makeup</li>
                    <li>Nail Art & Manicure</li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h5 class="fw-bold mb-3" style="font-size:1rem;">Kontak</h5>
                <ul class="list-unstyled" style="font-size:0.9rem; line-height:2.5;">
                    @if(!empty($settings['address']))
                    <li><i class="bi bi-geo-alt me-2" style="color:var(--lavender-soft)"></i>{{ $settings['address'] }}</li>
                    @endif
                    <li>
                        <i class="bi bi-whatsapp me-2" style="color:var(--lavender-soft)"></i>
                        <a href="https://wa.me/{{ !empty($settings['whatsapp']) ? $settings['whatsapp'] : '62895626950607' }}" target="_blank" style="color:rgba(255,255,255,0.7);text-decoration:none;">
                            +{{ !empty($settings['whatsapp']) ? $settings['whatsapp'] : '62 895-6269-50607' }}
                        </a>
                    </li>
                    <li><i class="bi bi-envelope me-2" style="color:var(--lavender-soft)"></i><a href="mailto:{{ !empty($settings['email']) ? $settings['email'] : 'info@namasalon.com' }}" style="color:rgba(255,255,255,0.7);text-decoration:none;">{{ !empty($settings['email']) ? $settings['email'] : 'info@namasalon.com' }}</a></li>
                    @if(!empty($settings['opening_hours']))
                    <li><i class="bi bi-clock me-2" style="color:var(--lavender-soft)"></i>{{ $settings['opening_hours'] }}</li>
                    @endif
                </ul>
            </div>
        </div>
        <hr class="footer-divider mt-4 mb-3">
        <div class="text-center" style="font-size:0.85rem; color:rgba(255,255,255,0.5);">
            &copy; {{ date('Y') }} Salon. All rights reserved. Made with <i class="bi bi-heart-fill" style="color:#DCC6E0"></i>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

<script>
    // Loading Screen
    window.addEventListener('load', () => {
        setTimeout(() => {
            const ls = document.getElementById('loading-screen');
            ls.style.opacity = '0';
            setTimeout(() => ls.style.display = 'none', 500);
        }, 800);
    });

    // AOS Init
    AOS.init({ duration: 800, once: true, easing: 'ease-out-cubic' });

    // Navbar scroll effect
    window.addEventListener('scroll', () => {
        const nb = document.getElementById('mainNavbar');
        const st = document.getElementById('scrollTop');
        if (window.scrollY > 50) {
            nb.classList.add('scrolled');
            st.classList.add('show');
        } else {
            nb.classList.remove('scrolled');
            st.classList.remove('show');
        }
    });

    // GLightbox
    const lightbox = GLightbox({ selector: '.glightbox' });

    // Flash Messages
    @if(session('success'))
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session("success") }}', confirmButtonColor: '#9B72CF', timer: 3000, timerProgressBar: true });
    @endif
    @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Gagal!', text: '{{ session("error") }}', confirmButtonColor: '#9B72CF' });
    @endif
</script>

@yield('scripts')
@stack('scripts')
</body>
</html>
