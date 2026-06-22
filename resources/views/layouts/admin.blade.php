<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | Admin Salon</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-bg: linear-gradient(180deg, #2d1b69 0%, #1a0f40 100%);
            --sidebar-width: 260px;
            --lavender: #DCC6E0;
            --soft-purple: #C8B6E2;
            --light-lilac: #EEE7F7;
            --deep-purple: #9B72CF;
            --white: #FFFFFF;
            --body-bg: #F8F5FC;
            --card-shadow: 0 4px 20px rgba(155,114,207,0.12);
        }

        body { font-family: 'Poppins', sans-serif; background: var(--body-bg); margin: 0; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-width); height: 100vh; position: fixed; top: 0; left: 0;
            background: var(--sidebar-bg); z-index: 1000;
            overflow-y: auto; transition: transform 0.3s ease;
            box-shadow: 4px 0 20px rgba(0,0,0,0.15);
        }
        .sidebar-brand {
            padding: 25px 20px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar-brand h4 {
            font-family: 'Playfair Display', serif;
            color: var(--lavender); margin: 0; font-size: 1.3rem;
        }
        .sidebar-brand small { color: rgba(255,255,255,0.5); font-size: 0.75rem; }
        .sidebar-nav { padding: 15px 0; }
        .sidebar-label {
            padding: 10px 20px 5px;
            font-size: 0.7rem; font-weight: 600; letter-spacing: 1.5px;
            color: rgba(255,255,255,0.35); text-transform: uppercase;
        }
        .sidebar-link {
            display: flex; align-items: center; gap: 12px;
            padding: 11px 20px; color: rgba(255,255,255,0.7);
            text-decoration: none; font-size: 0.875rem; font-weight: 500;
            transition: all 0.3s ease; border-left: 3px solid transparent;
            margin: 2px 10px; border-radius: 10px;
        }
        .sidebar-link:hover {
            background: rgba(220,198,224,0.15);
            color: var(--lavender);
            border-left-color: var(--lavender);
        }
        .sidebar-link.active {
            background: rgba(155,114,207,0.25);
            color: white;
            border-left-color: var(--soft-purple);
        }
        .sidebar-link i { font-size: 1.1rem; width: 20px; }
        .sidebar-link .badge-count {
            margin-left: auto; background: var(--deep-purple);
            color: white; border-radius: 50px; padding: 2px 8px; font-size: 0.7rem;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin 0.3s ease;
        }

        /* ===== TOP BAR ===== */
        .topbar {
            background: white; padding: 15px 25px;
            box-shadow: 0 2px 15px rgba(155,114,207,0.1);
            display: flex; align-items: center; justify-content: space-between;
            position: sticky; top: 0; z-index: 100;
        }
        .topbar-title { font-weight: 600; font-size: 1.1rem; color: #2d2d2d; }
        .topbar-user {
            display: flex; align-items: center; gap: 10px;
        }
        .user-avatar {
            width: 40px; height: 40px; border-radius: 50%;
            background: linear-gradient(135deg, var(--soft-purple), var(--deep-purple));
            display: flex; align-items: center; justify-content: center;
            color: white; font-weight: 700; font-size: 1rem;
        }

        /* ===== STAT CARDS ===== */
        .stat-card {
            background: white; border-radius: 16px;
            box-shadow: var(--card-shadow); padding: 24px;
            border: 1px solid rgba(220,198,224,0.3);
            transition: all 0.3s ease;
        }
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 12px 40px rgba(155,114,207,0.2); }
        .stat-icon {
            width: 56px; height: 56px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.5rem;
        }
        .stat-icon.purple { background: linear-gradient(135deg, var(--soft-purple), var(--deep-purple)); color: white; }
        .stat-icon.lavender { background: linear-gradient(135deg, var(--lavender), var(--soft-purple)); color: white; }
        .stat-icon.lilac { background: linear-gradient(135deg, var(--light-lilac), var(--lavender)); color: var(--deep-purple); }
        .stat-icon.pink { background: linear-gradient(135deg, #f9c6d0, #e8a0b0); color: white; }
        .stat-number { font-size: 2rem; font-weight: 700; color: #2d2d2d; line-height: 1; }
        .stat-label { color: #6B7280; font-size: 0.85rem; margin-top: 4px; }

        /* ===== CONTENT CARD ===== */
        .content-card {
            background: white; border-radius: 16px;
            box-shadow: var(--card-shadow); padding: 24px;
            border: 1px solid rgba(220,198,224,0.2);
        }
        .content-card-header {
            display: flex; align-items: center; justify-content: space-between;
            margin-bottom: 20px; padding-bottom: 15px;
            border-bottom: 2px solid var(--light-lilac);
        }
        .content-card-title { font-weight: 600; font-size: 1rem; color: #2d2d2d; }

        /* ===== TABLE ===== */
        .table-salon th {
            background: var(--light-lilac); color: var(--deep-purple);
            font-weight: 600; font-size: 0.8rem; text-transform: uppercase;
            letter-spacing: 0.5px; border: none; padding: 12px 15px;
        }
        .table-salon td { padding: 12px 15px; vertical-align: middle; border-color: rgba(220,198,224,0.2); font-size: 0.875rem; }
        .table-salon tbody tr:hover { background: rgba(238,231,247,0.4); }

        /* ===== BUTTONS ===== */
        .btn-salon-primary {
            background: linear-gradient(135deg, var(--soft-purple), var(--deep-purple));
            color: white; border: none; border-radius: 10px;
            padding: 9px 20px; font-weight: 600; font-size: 0.875rem;
            transition: all 0.3s ease;
        }
        .btn-salon-primary:hover { transform: translateY(-2px); color: white; box-shadow: 0 6px 20px rgba(155,114,207,0.4); }
        .btn-salon-danger { background: linear-gradient(135deg, #f9c6d0, #e05c7d); color: white; border: none; border-radius: 10px; padding: 6px 14px; font-size: 0.8rem; }
        .btn-salon-warning { background: linear-gradient(135deg, #fde68a, #f59e0b); color: white; border: none; border-radius: 10px; padding: 6px 14px; font-size: 0.8rem; }
        .btn-salon-info { background: linear-gradient(135deg, var(--light-lilac), var(--soft-purple)); color: var(--deep-purple); border: none; border-radius: 10px; padding: 6px 14px; font-size: 0.8rem; }

        /* ===== FORM ===== */
        .form-control-salon {
            border: 2px solid rgba(220,198,224,0.4); border-radius: 10px;
            padding: 10px 15px; font-size: 0.9rem;
            transition: all 0.3s ease;
        }
        .form-control-salon:focus {
            border-color: var(--soft-purple);
            box-shadow: 0 0 0 3px rgba(200,182,226,0.2);
        }
        .form-label { font-weight: 500; font-size: 0.875rem; color: #4B5563; margin-bottom: 6px; }

        /* ===== BADGE STATUS ===== */
        .badge-pending { background: #FEF3C7; color: #D97706; }
        .badge-confirmed { background: #DBEAFE; color: #1D4ED8; }
        .badge-completed { background: #D1FAE5; color: #065F46; }
        .badge-cancelled { background: #FEE2E2; color: #991B1B; }

        /* ===== IMAGE PREVIEW ===== */
        .img-preview { max-width: 120px; max-height: 80px; object-fit: cover; border-radius: 8px; }

        /* ===== MOBILE ===== */
        @media (max-width: 991px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); }
            .main-content { margin-left: 0; }
        }
    </style>
    @yield('styles')
</head>
<body>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <h4>Salon</h4>
        <small>Admin Dashboard</small>
    </div>
    <nav class="sidebar-nav">
        <div class="sidebar-label">Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>

        <div class="sidebar-label mt-2">Kelola Konten</div>
        <a href="{{ route('admin.services.index') }}" class="sidebar-link {{ request()->routeIs('admin.services*') ? 'active' : '' }}">
            <i class="bi bi-scissors"></i> Layanan
        </a>
        <a href="{{ route('admin.galleries.index') }}" class="sidebar-link {{ request()->routeIs('admin.galleries*') ? 'active' : '' }}">
            <i class="bi bi-images"></i> Galeri
        </a>
        <a href="{{ route('admin.promotions.index') }}" class="sidebar-link {{ request()->routeIs('admin.promotions*') ? 'active' : '' }}">
            <i class="bi bi-tag"></i> Promo
        </a>

        <div class="sidebar-label mt-2">Booking</div>
        <a href="{{ route('admin.bookings.index') }}" class="sidebar-link {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i> Booking
            @php $pending = \App\Models\Booking::where('status','pending')->count(); @endphp
            @if($pending > 0) <span class="badge-count">{{ $pending }}</span> @endif
        </a>

        <div class="sidebar-label mt-2">Pengaturan</div>
        <a href="{{ route('admin.settings.index') }}" class="sidebar-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i> Pengaturan Website
        </a>

        <div class="sidebar-label mt-2">Akun</div>
        <a href="{{ route('home') }}" class="sidebar-link" target="_blank">
            <i class="bi bi-globe"></i> Lihat Website
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-link w-100 border-0 text-start" style="background:none; cursor:pointer;">
                <i class="bi bi-box-arrow-right"></i> Logout
            </button>
        </form>
    </nav>
</div>

<!-- Main Content -->
<div class="main-content">
    <!-- Topbar -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-3">
            <button class="btn border-0 d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('show')">
                <i class="bi bi-list fs-4"></i>
            </button>
            <span class="topbar-title">@yield('page-title', 'Dashboard')</span>
        </div>
        <div class="topbar-user">
            <div class="user-avatar">{{ substr(auth()->user()->name, 0, 1) }}</div>
            <div class="d-none d-sm-block">
                <div style="font-size:0.85rem; font-weight:600;">{{ auth()->user()->name }}</div>
                <div style="font-size:0.75rem; color:#6B7280;">Administrator</div>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div class="p-4">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Flash messages
    @if(session('success'))
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: '{{ session("success") }}', confirmButtonColor: '#9B72CF', timer: 3000, timerProgressBar: true });
    @endif
    @if(session('error'))
        Swal.fire({ icon: 'error', title: 'Gagal!', text: '{{ session("error") }}', confirmButtonColor: '#9B72CF' });
    @endif

    // Delete confirmation
    function confirmDelete(formId) {
        Swal.fire({
            title: 'Yakin ingin menghapus?',
            text: 'Data yang dihapus tidak dapat dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e05c7d',
            cancelButtonColor: '#9B72CF',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById(formId).submit();
            }
        });
    }
</script>
@yield('scripts')
</body>
</html>
