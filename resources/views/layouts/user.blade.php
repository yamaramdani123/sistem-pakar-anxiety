<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Pakar Anxiety') - Sistem Pakar Anxiety</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <style>
        :root {
            --rs-primary: #0B6E4F;
            --rs-primary-dark: #085A40;
            --rs-primary-light: #E8F5F2;
            --rs-accent: #2EC4B6;
            --rs-dark: #0D3B4C;
            --rs-bg: #F4F9F9;
            --rs-card-hover: translateY(-4px);
            --rs-card-bg: #ffffff;
            --rs-text: #1a202c;
            --rs-text-muted: #64748b;
            --rs-border: rgba(0,0,0,0.06);
            --rs-table-stripe: rgba(0,0,0,0.02);
            --rs-shadow: 0 4px 6px -1px rgba(0,0,0,0.06), 0 2px 4px -2px rgba(0,0,0,0.04);
            --rs-shadow-lg: 0 10px 25px -5px rgba(0,0,0,0.08), 0 4px 10px -5px rgba(0,0,0,0.04);
            --rs-glass-bg: rgba(255,255,255,0.7);
            --rs-glass-border: rgba(255,255,255,0.2);
            --rs-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --rs-ease-bounce: cubic-bezier(0.34, 1.56, 0.64, 1);
            --rs-duration-fast: 0.25s;
            --rs-duration-normal: 0.4s;
            --rs-duration-slow: 0.6s;
        }
        [data-theme="dark"] {
            --rs-primary: #34D399;
            --rs-primary-dark: #25A89C;
            --rs-primary-light: #0a2e2a;
            --rs-accent: #2EC4B6;
            --rs-dark: #e2e8f0;
            --rs-bg: #0b1120;
            --rs-card-bg: #151f33;
            --rs-text: #e2e8f0;
            --rs-text-muted: #94a3b8;
            --rs-border: rgba(255,255,255,0.06);
            --rs-table-stripe: rgba(255,255,255,0.03);
            --rs-shadow: 0 4px 6px -1px rgba(0,0,0,0.2), 0 2px 4px -2px rgba(0,0,0,0.1);
            --rs-shadow-lg: 0 10px 25px -5px rgba(0,0,0,0.3), 0 4px 10px -5px rgba(0,0,0,0.2);
            --rs-glass-bg: rgba(21,31,51,0.8);
            --rs-glass-border: rgba(255,255,255,0.08);
        }
        * { font-family: 'Plus Jakarta Sans', 'Inter', sans-serif; }
        html { scroll-behavior: smooth; }
        body {
            background: var(--rs-bg);
            color: var(--rs-text);
            transition: background var(--rs-duration-normal) var(--rs-ease), color var(--rs-duration-normal) var(--rs-ease);
        }

        .page-transition {
            animation: pageEnter 0.5s var(--rs-ease) both;
        }
        @keyframes pageEnter {
            from { opacity: 0; transform: translateY(12px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-16px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInLeft {
            from { opacity: 0; transform: translateX(-24px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes fadeInRight {
            from { opacity: 0; transform: translateX(24px); }
            to { opacity: 1; transform: translateX(0); }
        }
        @keyframes scaleIn {
            from { opacity: 0; transform: scale(0.92); }
            to { opacity: 1; transform: scale(1); }
        }
        @keyframes scaleInBounce {
            from { opacity: 0; transform: scale(0.85); }
            60% { transform: scale(1.03); }
            to { opacity: 1; transform: scale(1); }
        }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(40px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes glowPulse {
            0%, 100% { box-shadow: 0 0 8px rgba(11,110,79,0.15); }
            50% { box-shadow: 0 0 20px rgba(11,110,79,0.3); }
        }
        @keyframes shimmer {
            0% { background-position: -200% 0; }
            100% { background-position: 200% 0; }
        }
        @keyframes floatY {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-8px); }
        }
        @keyframes rotateSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        @keyframes countUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in-up { animation: fadeInUp 0.6s var(--rs-ease) both; }
        .animate-scale-in { animation: scaleIn 0.5s var(--rs-ease) both; }
        .animate-scale-bounce { animation: scaleInBounce 0.6s var(--rs-ease-bounce) both; }
        .animate-slide-up { animation: slideUp 0.7s var(--rs-ease) both; }
        .animate-glow { animation: glowPulse 2.5s ease-in-out infinite; }
        .animate-float { animation: floatY 3s ease-in-out infinite; }
        .animate-shimmer { background: linear-gradient(90deg, transparent, rgba(255,255,255,0.08), transparent); background-size: 200% 100%; animation: shimmer 2s ease-in-out infinite; }
        .animate-spin-slow { animation: rotateSlow 8s linear infinite; }

        .stagger-1 { animation-delay: 0.1s; }
        .stagger-2 { animation-delay: 0.2s; }
        .stagger-3 { animation-delay: 0.3s; }
        .stagger-4 { animation-delay: 0.4s; }
        .stagger-5 { animation-delay: 0.5s; }
        .stagger-6 { animation-delay: 0.6s; }
        .stagger-7 { animation-delay: 0.7s; }
        .stagger-8 { animation-delay: 0.8s; }

        ::selection {
            background: var(--rs-primary);
            color: #fff;
        }

        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: var(--rs-bg); }
        ::-webkit-scrollbar-thumb {
            background: var(--rs-primary);
            border-radius: 10px;
            opacity: 0.6;
        }
        ::-webkit-scrollbar-thumb:hover { background: var(--rs-primary-dark); }

        .navbar {
            background: var(--rs-glass-bg) !important;
            backdrop-filter: blur(20px) saturate(180%);
            -webkit-backdrop-filter: blur(20px) saturate(180%);
            border-bottom: 1px solid var(--rs-glass-border);
            box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            transition: all var(--rs-duration-normal) var(--rs-ease);
        }
        .navbar.scrolled {
            box-shadow: 0 8px 32px rgba(0,0,0,0.08);
            backdrop-filter: blur(24px) saturate(200%);
        }
        .navbar-brand .brand-icon {
            transition: transform var(--rs-duration-normal) var(--rs-ease-bounce);
        }
        .navbar-brand:hover .brand-icon {
            transform: scale(1.1) rotate(-5deg);
        }
        .navbar-brand {
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--rs-dark) !important;
        }
        .navbar .nav-link {
            font-weight: 600;
            padding: 8px 16px !important;
            border-radius: 10px;
            transition: all var(--rs-duration-fast) var(--rs-ease);
            color: var(--rs-text-muted) !important;
            position: relative;
        }
        .navbar .nav-link:hover, .navbar .nav-link.active {
            color: var(--rs-primary) !important;
            background: rgba(11,110,79,0.08);
            transform: translateY(-1px);
        }
        .navbar .nav-link:active {
            transform: translateY(0) scale(0.97);
        }
        [data-theme="dark"] .navbar .nav-link:hover,
        [data-theme="dark"] .navbar .nav-link.active {
            background: rgba(52,211,153,0.1);
        }
        .navbar .nav-link::after {
            content: '';
            position: absolute;
            bottom: 2px;
            left: 50%;
            transform: translateX(-50%) scaleX(0);
            width: 20px;
            height: 3px;
            background: var(--rs-primary);
            border-radius: 2px;
            transition: transform var(--rs-duration-fast) var(--rs-ease);
        }
        .navbar .nav-link.active::after { transform: translateX(-50%) scaleX(1); }

        .hero-section {
            background: linear-gradient(135deg, #0D3B4C 0%, #0B6E4F 40%, #0A8F7C 100%);
            position: relative;
            overflow: hidden;
            min-height: 85vh;
            display: flex;
            align-items: center;
        }
        .hero-section::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                radial-gradient(ellipse at 20% 50%, rgba(46,196,182,0.15) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 20%, rgba(11,110,79,0.2) 0%, transparent 50%),
                radial-gradient(ellipse at 50% 80%, rgba(13,59,76,0.3) 0%, transparent 50%);
        }
        .hero-section::after {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.04'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.4;
        }
        .hero-shapes {
            position: absolute;
            inset: 0;
            overflow: hidden;
            pointer-events: none;
        }
        .hero-shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
            animation: heroFloat 12s ease-in-out infinite;
        }
        .hero-shape:nth-child(1) {
            width: 300px; height: 300px;
            background: #2EC4B6;
            top: -60px; left: -60px;
            animation-delay: 0s;
        }
        .hero-shape:nth-child(2) {
            width: 200px; height: 200px;
            background: #fff;
            bottom: 40px; right: 10%;
            animation-delay: -4s;
            animation-duration: 16s;
        }
        .hero-shape:nth-child(3) {
            width: 150px; height: 150px;
            background: #0B6E4F;
            top: 30%; right: -30px;
            animation-delay: -8s;
            animation-duration: 14s;
        }
        @keyframes heroFloat {
            0%, 100% { transform: translate(0, 0) scale(1); }
            25% { transform: translate(20px, -30px) scale(1.05); }
            50% { transform: translate(-10px, 20px) scale(0.95); }
            75% { transform: translate(15px, 15px) scale(1.02); }
        }

        .page-header {
            background: linear-gradient(135deg, #0D3B4C 0%, #0B6E4F 50%, #0A8F7C 100%);
            position: relative;
            overflow: hidden;
        }
        .page-header::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse at 30% 50%, rgba(46,196,182,0.12) 0%, transparent 50%);
        }

        .card, .content-card {
            background: var(--rs-card-bg) !important;
            border: 1px solid var(--rs-border) !important;
            transition: all var(--rs-duration-normal) var(--rs-ease);
            box-shadow: var(--rs-shadow);
            will-change: transform, box-shadow;
        }
        .card-highlight {
            position: relative;
            overflow: hidden;
        }
        .card-highlight::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 60%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.06), transparent);
            transition: left 0.8s var(--rs-ease);
        }
        .card-highlight:hover::before {
            left: 150%;
        }

        .stat-card {
            transition: all var(--rs-duration-slow) var(--rs-ease);
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid var(--rs-border) !important;
            position: relative;
            will-change: transform, box-shadow;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--rs-primary), var(--rs-accent));
            opacity: 0;
            transition: opacity var(--rs-duration-normal) ease;
        }
        .stat-card:hover::before { opacity: 1; }
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: var(--rs-shadow-lg) !important;
        }
        .stat-card:active {
            transform: translateY(-3px) scale(0.99);
        }
        .stat-card .icon-wrap {
            width: 60px;
            height: 60px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            transition: transform var(--rs-duration-normal) var(--rs-ease-bounce);
        }
        .stat-card:hover .icon-wrap {
            transform: scale(1.12) rotate(-5deg);
        }
        .content-card {
            border-radius: 20px;
            overflow: hidden;
            will-change: transform, box-shadow;
        }
        .content-card:hover {
            transform: translateY(-6px);
            box-shadow: var(--rs-shadow-lg) !important;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--rs-primary) 0%, var(--rs-primary-dark) 100%);
            border: none;
            border-radius: 12px;
            font-weight: 700;
            padding: 12px 28px;
            transition: all var(--rs-duration-fast) var(--rs-ease);
            position: relative;
            overflow: hidden;
        }
        .btn-primary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.12) 0%, transparent 50%);
            opacity: 0;
            transition: opacity var(--rs-duration-fast);
        }
        .btn-primary:hover::before { opacity: 1; }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(11,110,79,0.35);
        }
        .btn-primary:active { transform: translateY(-1px) scale(0.98); }
        .btn-primary i { transition: transform var(--rs-duration-fast) var(--rs-ease-bounce); }
        .btn-primary:hover i { transform: scale(1.2) rotate(-3deg); }

        .btn-outline-primary {
            border: 2px solid var(--rs-primary);
            color: var(--rs-primary);
            border-radius: 12px;
            font-weight: 700;
            transition: all var(--rs-duration-fast) var(--rs-ease);
        }
        .btn-outline-primary:hover {
            background: var(--rs-primary);
            color: #fff;
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(11,110,79,0.2);
        }

        .btn-light {
            border-radius: 12px;
            font-weight: 700;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .btn-light:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(0,0,0,0.15) !important;
        }

        .nav-auth-btn {
            border: 1.5px solid var(--rs-border) !important;
            border-radius: 10px !important;
            padding: 6px 16px !important;
        }
        .dropdown-menu {
            border-radius: 16px;
            overflow: hidden;
            min-width: 200px;
            background: var(--rs-card-bg);
            border: 1px solid var(--rs-border);
            box-shadow: var(--rs-shadow-lg);
            padding: 8px;
        }
        .dropdown-item {
            padding: 10px 16px;
            font-weight: 500;
            transition: all 0.2s;
            color: var(--rs-text);
            border-radius: 8px;
        }
        .dropdown-item:hover {
            background: rgba(11,110,79,0.08);
            color: var(--rs-primary);
            transform: translateX(3px);
        }

        .footer {
            background: #0D3B4C !important;
            position: relative;
        }
        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--rs-primary), var(--rs-accent), var(--rs-primary));
        }
        .footer a { transition: all 0.3s ease; position: relative; }
        .footer a::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 1px;
            background: var(--rs-accent);
            transition: width 0.3s ease;
        }
        .footer a:hover::after { width: 100%; }
        .footer a:hover {
            color: var(--rs-accent) !important;
            padding-left: 3px;
        }
        .footer .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.06);
            transition: all var(--rs-duration-normal) var(--rs-ease-bounce);
            border: 1px solid rgba(255,255,255,0.08);
            will-change: transform;
        }
        .footer .social-icon:hover {
            background: var(--rs-primary);
            border-color: var(--rs-primary);
            transform: translateY(-5px) scale(1.12);
            box-shadow: 0 8px 25px rgba(11,110,79,0.3);
        }

        .form-control, .form-select {
            border-radius: 12px;
            padding: 12px 16px;
            border: 2px solid #e2e8f0;
            transition: all var(--rs-duration-fast) var(--rs-ease);
            background: var(--rs-card-bg);
            color: var(--rs-text);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--rs-primary);
            box-shadow: 0 0 0 4px rgba(11,110,79,0.12);
            transform: translateY(-1px);
        }
        .form-control:hover, .form-select:hover {
            border-color: #cbd5e1;
        }

        .table { color: var(--rs-text); }
        .table th {
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.68rem;
            letter-spacing: 0.8px;
            color: var(--rs-text-muted);
            border-bottom-width: 2px;
        }
        .table td { color: var(--rs-text); vertical-align: middle; }
        .table-hover tbody tr {
            transition: all 0.2s ease;
        }
        .table-hover tbody tr:hover {
            background: var(--rs-table-stripe);
            transform: scale(1.002);
        }

        .badge-rs { border-radius: 50px; padding: 5px 14px; font-weight: 600; }
        .progress { border-radius: 50px; overflow: hidden; background: #e9ecef; }
        .progress-bar { transition: width 1s cubic-bezier(0.22, 1, 0.36, 1); }

        .pagination .page-link {
            border-radius: 10px;
            margin: 0 3px;
            border: none;
            color: var(--rs-primary);
            font-weight: 600;
            padding: 10px 18px;
            background: var(--rs-card-bg);
            transition: all 0.3s;
        }
        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, var(--rs-primary) 0%, var(--rs-primary-dark) 100%);
            color: #fff;
            box-shadow: 0 4px 12px rgba(11,110,79,0.25);
        }
        .pagination .page-item .page-link:hover {
            background: var(--rs-primary-light);
            transform: translateY(-2px);
        }

        hr { opacity: 0.1; }
        .text-muted { color: var(--rs-text-muted) !important; }
        .btn-close { filter: var(--rs-btn-close-filter, none); }
        [data-theme="dark"] .btn-close { filter: invert(1); }
        [data-theme="dark"] .table-light { --bs-table-bg: #1e293b; --bs-table-color: #E2E8F0; }
        [data-theme="dark"] .bg-light { background-color: #1e293b !important; }
        [data-theme="dark"] .table { --bs-table-hover-bg: rgba(255,255,255,0.03); }

        #darkModeToggle {
            cursor: pointer;
            border-radius: 50px;
            padding: 6px 14px;
            background: rgba(0,0,0,0.05);
            border: 1px solid var(--rs-border);
            color: var(--rs-text);
            transition: all 0.3s;
            font-size: 14px;
        }
        [data-theme="dark"] #darkModeToggle {
            background: rgba(255,255,255,0.05);
        }
        #darkModeToggle:hover {
            background: rgba(11,110,79,0.1);
            transform: rotate(15deg);
        }

        #backToTop {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 999;
            padding: 0;
            font-size: 20px;
            box-shadow: var(--rs-shadow-lg);
            transition: all 0.4s cubic-bezier(0.22, 1, 0.36, 1);
        }
        #backToTop:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 40px rgba(11,110,79,0.3);
        }

        .toast {
            border-radius: 14px;
            backdrop-filter: blur(10px);
        }

        .gradient-text {
            background: linear-gradient(135deg, var(--rs-primary), var(--rs-accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .card-hover-3d {
            transition: transform var(--rs-duration-slow) var(--rs-ease);
            will-change: transform;
        }
        .card-hover-3d:hover {
            transform: perspective(1000px) rotateX(2deg) rotateY(2deg) translateY(-8px);
        }

        .card-float {
            animation: floatY 4s ease-in-out infinite;
        }

        .skeleton {
            background: linear-gradient(90deg,
                var(--rs-card-bg) 25%,
                rgba(11,110,79,0.06) 50%,
                var(--rs-card-bg) 75%
            );
            background-size: 200% 100%;
            animation: skeleton 1.5s ease-in-out infinite;
            border-radius: 8px;
        }
        @keyframes skeleton {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        @media (max-width: 768px) {
            .hero-section { min-height: 70vh; }
            .hero-section h1 { font-size: 1.8rem; }
            .stat-card { margin-bottom: 1rem; }
            .navbar { backdrop-filter: blur(12px); }
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 d-flex align-items-center gap-2" href="{{ route('home') }}">
                <span class="brand-icon d-inline-flex align-items-center justify-content-center rounded-3" style="width:36px;height:36px;background:linear-gradient(135deg,var(--rs-primary),var(--rs-accent));">
                    <i class="bi bi-heart-pulse-fill text-white fs-6"></i>
                </span>
                <span>The Boys Care</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="bi bi-house"></i> <span>Beranda</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('informasi') ? 'active' : '' }}" href="{{ route('informasi') }}">
                            <i class="bi bi-info-circle"></i> <span>Informasi</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('artikel.*') ? 'active' : '' }}" href="{{ route('artikel.index') }}">
                            <i class="bi bi-book"></i> <span>Artikel</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('konsultasi.*') ? 'active' : '' }}" href="{{ route('konsultasi.index') }}">
                            <i class="bi bi-chat-dots"></i> <span>Konsultasi</span>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('riwayat.*') ? 'active' : '' }}" href="{{ route('riwayat.index') }}">
                            <i class="bi bi-clock-history"></i> <span>Riwayat</span>
                        </a>
                    </li>
                    <li class="nav-item d-flex align-items-center ms-lg-2">
                        <button id="darkModeToggle" class="d-flex align-items-center gap-2" title="Toggle Dark Mode">
                            <i class="bi bi-moon-fill" id="darkIcon"></i>
                            <span class="d-none d-sm-inline" style="font-size:13px;font-weight:500;" id="darkLabel">Gelap</span>
                        </button>
                    </li>
                    @guest
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link nav-auth-btn d-flex align-items-center gap-2" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right"></i> Login
                        </a>
                    </li>
                    @else
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link d-flex align-items-center gap-2" href="{{ route('dashboard') }}" title="Dashboard">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:30px;height:30px;background:linear-gradient(135deg,var(--rs-primary),var(--rs-accent));color:#fff;font-size:13px;font-weight:700;">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </span>
                            <span class="d-none d-lg-inline">{{ auth()->user()->name }}</span>
                        </a>
                    </li>
                    @if(auth()->user()->isAdmin())
                    <li class="nav-item">
                        <a class="nav-link nav-auth-btn d-flex align-items-center gap-2" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2"></i> <span class="d-none d-lg-inline">Admin</span>
                        </a>
                    </li>
                    @endif
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="nav-link nav-auth-btn d-flex align-items-center gap-2" style="background:none;">
                                <i class="bi bi-box-arrow-right"></i> <span class="d-none d-lg-inline">Logout</span>
                            </button>
                        </form>
                    </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index:9999;" id="toastContainer"></div>

    <main class="flex-grow-1">
        <div class="page-transition">
            @yield('content')
        </div>
    </main>

    <footer class="footer text-white pt-5 pb-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3 d-flex align-items-center gap-2">
                        <span class="d-inline-flex align-items-center justify-content-center rounded-3" style="width:32px;height:32px;background:linear-gradient(135deg,var(--rs-accent),#0B6E4F);">
                            <i class="bi bi-heart-pulse-fill text-white fs-6"></i>
                        </span>
                        The Boys Care
                    </h5>
                    <p class="small lh-lg" style="color: rgba(255,255,255,0.65);">Sistem pakar diagnosis awal tingkat kecemasan (anxiety) dan stres menggunakan metode Certainty Factor berdasarkan kuesioner DASS-42. Dikembangkan oleh The Boys Care untuk membantu deteksi dini kesehatan mental masyarakat.</p>
                    <div class="d-flex gap-2 mt-3">
                        <a href="#" class="social-icon text-white"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="social-icon text-white"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="social-icon text-white"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="social-icon text-white"><i class="bi bi-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h6 class="fw-bold mb-3">Navigasi</h6>
                    <ul class="list-unstyled small" style="color: rgba(255,255,255,0.65);">
                        <li class="mb-2"><a href="{{ route('home') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.65);"><i class="bi bi-chevron-right me-1" style="font-size:10px"></i>Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('informasi') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.65);"><i class="bi bi-chevron-right me-1" style="font-size:10px"></i>Informasi</a></li>
                        <li class="mb-2"><a href="{{ route('konsultasi.index') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.65);"><i class="bi bi-chevron-right me-1" style="font-size:10px"></i>Konsultasi</a></li>
                        <li class="mb-2"><a href="{{ route('riwayat.index') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.65);"><i class="bi bi-chevron-right me-1" style="font-size:10px"></i>Riwayat</a></li>
                        <li class="mb-2"><a href="{{ route('login') }}" class="text-decoration-none" style="color: rgba(255,255,255,0.65);"><i class="bi bi-chevron-right me-1" style="font-size:10px"></i>Login Admin</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h6 class="fw-bold mb-3">Kontak</h6>
                    <ul class="list-unstyled small" style="color: rgba(255,255,255,0.65);">
                        <li class="mb-2 d-flex">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-2 me-2 mt-1 flex-shrink-0" style="width:28px;height:28px;background:rgba(255,255,255,0.06);">
                                <i class="bi bi-geo-alt" style="font-size:12px;"></i>
                            </span>
                            Jl. Soekarno-Hatta Jl. Leuwi Panjang No.24, Situsaeur, Kec. Bojongloa Kidul, Kota Bandung, Jawa Barat 40233
                        </li>
                        <li class="mb-2 d-flex align-items-center">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-2 me-2" style="width:28px;height:28px;background:rgba(255,255,255,0.06);">
                                <i class="bi bi-telephone" style="font-size:12px;"></i>
                            </span>
                            (022) 665-4321
                        </li>
                        <li class="mb-2 d-flex align-items-center">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-2 me-2" style="width:28px;height:28px;background:rgba(255,255,255,0.06);">
                                <i class="bi bi-whatsapp" style="font-size:12px;"></i>
                            </span>
                            +62 812-3456-7890
                        </li>
                        <li class="mb-2 d-flex align-items-center">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-2 me-2" style="width:28px;height:28px;background:rgba(255,255,255,0.06);">
                                <i class="bi bi-envelope" style="font-size:12px;"></i>
                            </span>
                            info@rsjiwasejahtera.id
                        </li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-4">
                    <h6 class="fw-bold mb-3">Jam Operasional</h6>
                    <ul class="list-unstyled small" style="color: rgba(255,255,255,0.65);">
                        <li class="mb-2 d-flex justify-content-between border-bottom border-light border-opacity-10 pb-2">
                            <span>Senin - Jumat</span>
                            <span class="fw-medium" style="color: #fff;">08:00 - 17:00</span>
                        </li>
                        <li class="mb-2 d-flex justify-content-between border-bottom border-light border-opacity-10 pb-2">
                            <span>Sabtu</span>
                            <span class="fw-medium" style="color: #fff;">08:00 - 14:00</span>
                        </li>
                        <li class="mb-2 d-flex justify-content-between">
                            <span>Minggu & Hari Libur</span>
                            <span class="fw-medium" style="color: #FCA5A5;">Libur</span>
                        </li>
                    </ul>
                    <div class="mt-3 p-3 rounded-3" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.06);">
                        <p class="small mb-0 d-flex align-items-start gap-2" style="color: rgba(255,255,255,0.6);">
                            <i class="bi bi-exclamation-triangle flex-shrink-0 mt-1" style="color: #FCD34D;"></i>
                            <span>Sistem ini bersifat screening awal dan bukan merupakan pengganti diagnosis medis profesional. Jika Anda mengalami gejala berat, segera konsultasikan dengan psikiater atau psikolog klinis.</span>
                        </p>
                    </div>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.06);">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="small mb-0" style="color: rgba(255,255,255,0.5);">&copy; {{ date('Y') }} <strong style="color: rgba(255,255,255,0.8);">The Boys Care</strong>. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                    <p class="small mb-0" style="color: rgba(255,255,255,0.5);">Dikembangkan untuk deteksi dini kesehatan mental <i class="bi bi-heart-fill ms-1" style="color: #FCA5A5;"></i></p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 700,
            once: true,
            offset: 30,
            easing: 'ease-out-cubic',
            mirror: false,
            anchorPlacement: 'top-bottom',
        });

        const navbar = document.querySelector('.navbar');
        window.addEventListener('scroll', function() {
            navbar.classList.toggle('scrolled', window.scrollY > 50);
        }, { passive: true });

        window.showToast = function(message, type) {
            const container = document.getElementById('toastContainer');
            const icons = { success: 'bi-check-circle-fill', danger: 'bi-exclamation-triangle-fill', warning: 'bi-exclamation-circle-fill', info: 'bi-info-circle-fill' };
            const el = document.createElement('div');
            el.className = 'toast align-items-center text-bg-' + type + ' border-0 show';
            el.role = 'alert';
            el.style.borderRadius = '14px';
            el.innerHTML = '<div class="d-flex"><div class="toast-body"><i class="bi ' + (icons[type] || icons.info) + ' me-2"></i>' + message + '</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>';
            container.appendChild(el);
            new bootstrap.Toast(el, { delay: 4000 }).show();
            el.addEventListener('hidden.bs.toast', function() { el.remove(); });
        };

        (function() {
            const html = document.documentElement;
            const toggle = document.getElementById('darkModeToggle');
            const icon = document.getElementById('darkIcon');
            const label = document.getElementById('darkLabel');
            const saved = localStorage.getItem('theme');

            function setTheme(theme) {
                if (theme === 'dark') {
                    html.setAttribute('data-theme', 'dark');
                    icon.className = 'bi bi-sun-fill';
                    if (label) label.textContent = 'Terang';
                    localStorage.setItem('theme', 'dark');
                } else {
                    html.removeAttribute('data-theme');
                    icon.className = 'bi bi-moon-fill';
                    if (label) label.textContent = 'Gelap';
                    localStorage.setItem('theme', 'light');
                }
            }

            if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                setTheme('dark');
            }

            if (toggle) {
                toggle.addEventListener('click', function() {
                    const current = html.getAttribute('data-theme');
                    setTheme(current === 'dark' ? 'light' : 'dark');
                });
            }
        })();
    </script>
    @stack('scripts')
</body>
</html>