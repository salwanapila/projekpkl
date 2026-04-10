<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Login') - PDAM Tirta Pakuan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --pdam-primary: #005B96;
            --pdam-primary-dark: #004a78;
            --pdam-secondary: #F7B801;
            --pdam-bg: #F0F4F8;
            --radius-md: 10px;
            --radius-lg: 16px;
            --shadow-md: 0 4px 12px rgba(0,0,0,0.08);
            --shadow-lg: 0 8px 24px rgba(0,0,0,0.1);
            --transition: 0.2s ease;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            /* Foto PDAM full screen tanpa overlay putih */
            background: url('{{ asset('images/pdam.jpg') }}') center center / cover no-repeat fixed;
            min-height: 100vh;
            color: #1e293b;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: var(--radius-xl);
            box-shadow: 0 20px 60px rgba(0,91,150,0.15);
            max-width: 420px;
            width: 100%;
            border: 1px solid rgba(255,255,255,0.2);
            overflow: hidden;
            animation: slideInFromTop 0.8s ease-out;
        }
        .login-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--pdam-primary), var(--pdam-secondary), var(--pdam-primary));
            background-size: 200% 100%;
            animation: shimmer 3s infinite;
        }
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        .login-header {
            background: linear-gradient(135deg, var(--pdam-primary) 0%, var(--pdam-primary-dark) 100%);
            color: #fff;
            padding: 2rem;
            border-radius: var(--radius-xl) var(--radius-xl) 0 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: pulse 4s ease-in-out infinite;
        }
        @keyframes pulse {
            0%, 100% { transform: scale(1); opacity: 0.5; }
            50% { transform: scale(1.1); opacity: 0.8; }
        }
        .login-header .navbar-logo {
            width: 48px;
            height: 48px;
            object-fit: contain;
            border-radius: 8px;
        }
        .form-control {
            border-radius: var(--radius-lg);
            border: 2px solid #e2e8f0;
            background: rgba(255,255,255,0.8);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            padding: 0.75rem 1rem;
        }
        .form-control:focus {
            border-color: var(--pdam-primary);
            box-shadow: 0 0 0 4px rgba(0,91,150,0.1);
            background: rgba(255,255,255,0.95);
            transform: translateY(-1px);
        }
        .btn-pdam {
            background: linear-gradient(180deg, var(--pdam-primary) 0%, var(--pdam-primary-dark) 100%);
            color: #fff;
            border: none;
            border-radius: var(--radius-md);
            font-weight: 600;
            padding: 0.6rem 1.25rem;
            transition: transform var(--transition), box-shadow var(--transition);
        }
        .btn-pdam:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,91,150,0.3);
        }
    </style>
</head>
<body>
    @yield('content')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
