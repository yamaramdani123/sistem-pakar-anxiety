<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Login') - {{ config('app.name', 'Sistem Pakar Anxiety') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --rs-primary: #0B6E4F;
            --rs-primary-dark: #085A40;
            --rs-accent: #2EC4B6;
            --rs-dark: #0D3B4C;
            --rs-bg: #F0F7F4;
        }
        * { font-family: 'Plus Jakarta Sans', sans-serif; }

        ::selection { background: var(--rs-primary); color: #fff; }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.2); border-radius: 10px; }

        body {
            background: linear-gradient(135deg, #0D3B4C 0%, #0B6E4F 40%, #085A40 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                radial-gradient(ellipse at 20% 80%, rgba(46,196,182,0.1) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 20%, rgba(11,110,79,0.12) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 50%, rgba(0,0,0,0.1) 0%, transparent 50%);
            pointer-events: none;
        }
        html { scroll-behavior: smooth; }
        .auth-wrapper {
            width: 100%;
            max-width: 460px;
            margin: 20px;
            position: relative;
            animation: authFadeIn 0.7s cubic-bezier(0.22, 1, 0.36, 1);
        }
        @keyframes authFadeIn {
            from { opacity: 0; transform: translateY(30px) scale(0.96); }
            to { opacity: 1; transform: translateY(0) scale(1); }
        }
        .auth-brand { text-align: center; margin-bottom: 25px; }
        .auth-brand .brand-icon {
            width: 68px;
            height: 68px;
            background: linear-gradient(135deg, var(--rs-primary), var(--rs-accent));
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 30px rgba(11,110,79,0.4);
            margin-bottom: 15px;
            transition: transform 0.4s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .auth-brand .brand-icon:hover { transform: scale(1.08) rotate(-5deg); box-shadow: 0 12px 40px rgba(11,110,79,0.5); }
        .auth-brand .brand-icon i { font-size: 32px; color: #fff; }
        .auth-brand h3 { color: #fff; font-weight: 800; letter-spacing: -0.5px; margin-bottom: 4px; text-shadow: 0 2px 10px rgba(0,0,0,0.2); }
        .auth-brand p { color: rgba(255,255,255,0.65); font-size: 0.85rem; margin: 0; font-weight: 500; }
        .auth-card {
            background: #fff;
            border-radius: 24px;
            border: none;
            padding: 35px;
            box-shadow: 0 25px 80px rgba(0,0,0,0.25);
            position: relative;
        }
        .auth-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(90deg, var(--rs-primary), var(--rs-accent));
            border-radius: 0 0 4px 4px;
        }
        .auth-title { text-align: center; margin-bottom: 28px; }
        .auth-title h5 { font-weight: 700; color: var(--rs-dark); margin-bottom: 4px; }
        .auth-title p { font-size: 0.85rem; color: #94A3B8; margin: 0; }
        .form-group { margin-bottom: 18px; }
        .form-label { font-weight: 600; font-size: 0.82rem; color: var(--rs-dark); margin-bottom: 6px; display: flex; align-items: center; gap: 5px; }
        .form-label i { color: var(--rs-primary); font-size: 0.75rem; }
        .input-group {
            border-radius: 14px;
            overflow: hidden;
            border: 2px solid #E8EDF2;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .input-group:focus-within {
            border-color: var(--rs-primary);
            box-shadow: 0 0 0 4px rgba(11,110,79,0.1);
        }
        .input-group .input-group-text {
            border: none;
            background: #F8FAFC;
            padding: 12px 14px;
            color: var(--rs-primary);
            font-size: 1rem;
            border-radius: 0;
        }
        .input-group .form-control {
            border: none;
            padding: 12px 14px;
            font-size: 0.9rem;
            background: #F8FAFC;
            border-radius: 0;
            box-shadow: none;
        }
        .input-group .form-control:focus { box-shadow: none; }
        .input-group .form-control.is-invalid { box-shadow: none; }
        .input-group.is-invalid { border-color: #dc3545; }
        .input-group.is-invalid:focus-within { box-shadow: 0 0 0 4px rgba(220,53,69,0.1); }
        .invalid-feedback { font-size: 0.78rem; margin-top: 4px; }
        .btn-auth {
            background: linear-gradient(135deg, var(--rs-primary), var(--rs-primary-dark));
            border: none;
            border-radius: 14px;
            font-weight: 700;
            padding: 13px 24px;
            transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
            color: #fff;
            width: 100%;
            position: relative;
            overflow: hidden;
        }
        .btn-auth::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.12) 0%, transparent 50%);
            opacity: 0;
            transition: opacity 0.25s;
        }
        .btn-auth:hover::before { opacity: 1; }
        .btn-auth:hover { transform: translateY(-3px); box-shadow: 0 12px 30px rgba(11,110,79,0.35); color: #fff; }
        .btn-auth:active { transform: translateY(-1px) scale(0.98); }
        .btn-auth i { transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1); }
        .btn-auth:hover i { transform: translateX(4px); }
        .auth-divider { text-align: center; margin: 20px 0; position: relative; }
        .auth-divider::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: #E8EDF2;
        }
        .auth-divider span {
            background: #fff;
            padding: 0 12px;
            color: #94A3B8;
            font-size: 0.8rem;
            position: relative;
        }
        .auth-link { color: var(--rs-primary); font-weight: 600; text-decoration: none; transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1); }
        .auth-link:hover { color: var(--rs-primary-dark); text-decoration: underline; letter-spacing: 0.3px; }
        .form-check-input:checked { background-color: var(--rs-primary); border-color: var(--rs-primary); }
        .form-check-label { font-size: 0.85rem; color: #64748B; }
        .forgot-link { font-size: 0.82rem; }
        .alert-custom { border-radius: 14px; border: none; padding: 10px 14px; font-size: 0.82rem; backdrop-filter: blur(10px); }

        @media (max-width: 480px) {
            .auth-wrapper { margin: 10px; }
            .auth-card { padding: 24px; }
        }
    </style>
</head>
<body>
    <div class="auth-wrapper">
        <div class="auth-brand">
            <div class="brand-icon">
                <i class="bi bi-heart-pulse-fill"></i>
            </div>
            <h3>The Boys Care</h3>
            <p>Sistem Pakar Diagnosis Anxiety</p>
        </div>
        <div class="auth-card">
            <div class="auth-title">
                <h5>@yield('title', 'Selamat Datang')</h5>
                <p>@yield('subtitle', 'Silakan masuk ke akun Anda')</p>
            </div>
            @if(session('status'))
                <div class="alert alert-success alert-custom alert-dismissible fade show d-flex align-items-center gap-2">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('status') }}
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" style="font-size:12px"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </div>
</body>
</html>