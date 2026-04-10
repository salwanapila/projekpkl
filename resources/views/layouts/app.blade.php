<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Arsip Pengaliran') - PDAM Tirta Pakuan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --pdam-primary: #005B96;
            --pdam-primary-dark: #004a78;
            --pdam-secondary: #F7B801;
            --pdam-bg: #F0F4F8;
            --radius-sm: 8px;
            --radius-md: 10px;
            --radius-lg: 16px;
            --radius-xl: 20px;
            --shadow-sm: 0 1px 3px rgba(0,0,0,0.06);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
            --shadow-lg: 0 8px 24px rgba(0,0,0,0.1);
            --transition: 0.2s ease;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--pdam-bg);
            min-height: 100vh;
            color: #1e293b;
            letter-spacing: 0.01em;
        }
        /* Navbar modern */
        .navbar-pdam {
            background: linear-gradient(135deg, var(--pdam-primary) 0%, var(--pdam-primary-dark) 100%) !important;
            box-shadow: 0 4px 20px rgba(0,91,150,0.2);
            padding: 0.6rem 0;
        }
        .navbar-pdam .navbar-brand,
        .navbar-pdam .nav-link {
            color: #fff !important;
            font-weight: 500;
            transition: color var(--transition);
        }
        .navbar-pdam .nav-link {
            position: relative;
            padding: 0.5rem 0.75rem !important;
            border-radius: var(--radius-sm);
        }
        .navbar-pdam .nav-link:hover {
            color: var(--pdam-secondary) !important;
        }
        .navbar-pdam .nav-link.active {
            color: #fff !important;
            font-weight: 600;
            background: rgba(255,255,255,0.12);
            box-shadow: 0 0 0 2px rgba(247,184,1,0.5);
        }
        .navbar-pdam .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0.75rem;
            right: 0.75rem;
            height: 2px;
            background: var(--pdam-secondary);
            border-radius: 1px;
        }
        .navbar-logo {
            object-fit: contain;
            border-radius: var(--radius-sm);
        }
        /* Tombol modern */
        .btn-pdam {
            background: linear-gradient(180deg, var(--pdam-primary) 0%, var(--pdam-primary-dark) 100%);
            color: #fff;
            border: none;
            border-radius: var(--radius-lg);
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(0,91,150,0.25);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }
        .btn-pdam::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        .btn-pdam:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,91,150,0.35);
        }
        .btn-pdam:hover::before {
            left: 100%;
        }
        .btn-pdam-outline {
            border: 2px solid var(--pdam-primary);
            color: var(--pdam-primary);
            background: rgba(255, 255, 255, 0.9);
            border-radius: var(--radius-lg);
            font-weight: 600;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
        }
        .btn-pdam-outline:hover {
            background: linear-gradient(180deg, var(--pdam-primary) 0%, var(--pdam-primary-dark) 100%);
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0,91,150,0.25);
        }
        .btn-outline-secondary {
            border-radius: var(--radius-md);
            transition: all var(--transition);
        }
        .btn-outline-danger {
            border-radius: var(--radius-md);
            transition: all var(--transition);
        }
        /* Card modern */
        .card {
            border: none;
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-md);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 12px 32px rgba(0,91,150,0.15);
        }
        .card-header-pdam {
            background: linear-gradient(135deg, var(--pdam-primary) 0%, var(--pdam-primary-dark) 100%);
            color: #fff;
            font-weight: 600;
            font-size: 0.95rem;
            border-radius: var(--radius-xl) var(--radius-xl) 0 0;
            padding: 1rem 1.5rem;
            border: none;
            position: relative;
            overflow: hidden;
        }
        .card-header-pdam::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transition: left 0.5s;
        }
        .card:hover .card-header-pdam::before {
            left: 100%;
        }
        /* Form kontrol modern */
        .form-control, .form-select {
            border-radius: var(--radius-sm);
            border: 1px solid #e2e8f0;
            transition: border-color var(--transition), box-shadow var(--transition);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--pdam-primary);
            box-shadow: 0 0 0 3px rgba(0,91,150,0.15);
        }
        .form-control::placeholder {
            color: #94a3b8;
        }
        .form-label {
            font-weight: 500;
            color: #475569;
        }
        /* Tabel modern */
        .table-pdam {
            border-collapse: separate;
            border-spacing: 0;
        }
        .table-pdam thead th {
            background: linear-gradient(180deg, var(--pdam-primary) 0%, var(--pdam-primary-dark) 100%);
            color: #fff;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
            padding: 0.85rem 0.75rem;
            border: none;
            white-space: nowrap;
        }
        .table-pdam thead th:first-child {
            border-radius: 0;
        }
        .table-pdam thead.sticky-top th {
            background: linear-gradient(180deg, var(--pdam-primary) 0%, var(--pdam-primary-dark) 100%);
        }
        .table-pdam tbody tr {
            transition: background-color var(--transition);
        }
        .table-pdam tbody tr:hover {
            background-color: rgba(0,91,150,0.04);
        }
        .table-pdam tbody td {
            padding: 0.75rem;
            vertical-align: middle;
            border-color: #f1f5f9;
        }
        .table-responsive-custom {
            max-height: 70vh;
            overflow-y: auto;
        }
        .table-wrapper-modern {
            border-radius: 0 0 var(--radius-lg) var(--radius-lg);
            overflow: hidden;
        }
        /* Alert modern */
        .alert {
            border-radius: var(--radius-md);
            border: none;
            box-shadow: var(--shadow-sm);
        }
        .alert-success {
            background: #f0fdf4;
            color: #166534;
        }
        .alert-danger {
            background: #fef2f2;
            color: #b91c1c;
        }
        main {
            padding: 1.5rem 0 2rem;
        }
        .page-title {
            color: var(--pdam-primary);
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        /* Modern stat card */
        .modern-stat-card {
            position: relative;
            overflow: hidden;
        }
        .modern-stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--pdam-primary) 0%, var(--pdam-primary-dark) 100%);
            opacity: 0.05;
            border-radius: 50%;
            transform: translate(30%, -30%);
        }
        .stat-icon {
            width: 60px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }
        .modern-action-card .card-body {
            padding: 1.5rem;
        }
        .modern-action-card .btn {
            min-height: 100px;
            border-radius: var(--radius-lg);
            text-decoration: none;
            font-weight: 500;
        }
        .modern-action-card .btn i {
            font-size: 2rem;
            opacity: 0.8;
            transition: all 0.3s ease;
        }
        .modern-action-card .btn:hover i {
            opacity: 1;
            transform: scale(1.1);
        }
        /* Enhanced animations */
        @keyframes slideInFromTop {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .card {
            animation: slideInFromTop 0.6s ease-out;
        }
        .card:nth-child(2) {
            animation-delay: 0.1s;
        }
        .card:nth-child(3) {
            animation-delay: 0.2s;
        }
        .modern-action-card {
            animation-delay: 0.3s;
        }
        nav.d-flex.justify-items-center { align-items: center; gap: 0.5rem; flex-wrap: wrap; }
        nav.d-flex.justify-items-center .small,
        nav.d-flex.justify-items-center p.small { font-size: 0.75rem !important; margin: 0 !important; }
        .pagination { font-size: 0.8rem; margin: 0; gap: 0.15rem; }
        .pagination .page-link {
            padding: 0.3rem 0.5rem;
            font-size: 0.8rem;
            border-radius: var(--radius-sm) !important;
        }
        .pagination .page-item:first-child .page-link,
        .pagination .page-item:last-child .page-link {
            font-size: 0.8rem;
            padding: 0.3rem 0.5rem;
            min-width: 2.25rem;
            text-align: center;
        }
        .pagination.d-flex .page-item .page-link { text-decoration: none; }
        @media (max-width: 575.98px) {
            nav.d-flex.justify-items-center > .d-sm-none .pagination { font-size: 0.8rem; }
            nav.d-flex.justify-items-center > .d-sm-none .page-link { padding: 0.35rem 0.6rem; font-size: 0.8rem; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark navbar-pdam">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ url('/') }}">
                <img src="{{ asset('images/logo-pdam.png') }}" alt="PDAM Tirta Pakuan" class="navbar-logo" height="40" width="40">
                <span>PDAM Tirta Pakuan</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pengaliran.*') && !request()->routeIs('pengaliran.pdf*') ? 'active' : '' }}" href="{{ route('pengaliran.index') }}">Arsip Pengaliran</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pengaliran.pdf-page') ? 'active' : '' }}" href="{{ route('pengaliran.pdf-page') }}">Cetak PDF</a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link border-0 bg-transparent text-white px-3 py-2" style="cursor: pointer; font-weight: 500;">Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
