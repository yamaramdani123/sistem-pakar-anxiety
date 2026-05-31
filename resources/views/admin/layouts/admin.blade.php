<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - {{ config('app.name', 'Sistem Pakar Anxiety') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --rs-primary: #0B6E4F;
            --rs-primary-dark: #085A40;
            --rs-accent: #2EC4B6;
            --rs-dark: #0D3B4C;
            --rs-sidebar-bg: #0D1B2A;
            --rs-ease: cubic-bezier(0.22, 1, 0.36, 1);
            --rs-ease-bounce: cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        html { scroll-behavior: smooth; }
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        ::selection { background: var(--rs-primary); color: #fff; }
        body { background: #F0F4F8; }

        .page-content {
            animation: adminEnter 0.4s var(--rs-ease) both;
        }
        @keyframes adminEnter {
            from { opacity: 0; transform: translateY(8px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .sidebar {
            background: linear-gradient(180deg, var(--rs-sidebar-bg) 0%, var(--rs-primary) 120%);
            transition: all var(--rs-duration-normal, 0.4s) ease;
            will-change: transform;
        }
        .sidebar .nav-link {
            border-radius: 12px;
            margin: 3px 10px;
            transition: all 0.25s var(--rs-ease);
            font-weight: 500;
        }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            transform: translateX(4px);
        }
        .sidebar .nav-link:active {
            transform: translateX(2px) scale(0.98);
        }
        .sidebar .nav-link.active {
            background: linear-gradient(135deg, var(--rs-accent), var(--rs-primary)) !important;
            color: #fff !important;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(46,196,182,0.25);
        }
        .card {
            border-radius: 20px;
            border: none !important;
            box-shadow: 0 1px 3px rgba(0,0,0,0.04), 0 1px 2px rgba(0,0,0,0.02);
            transition: all 0.35s var(--rs-ease);
            will-change: transform, box-shadow;
        }
        .card:hover {
            box-shadow: 0 12px 28px -5px rgba(0,0,0,0.08);
            transform: translateY(-2px);
        }
        .card-header {
            border-radius: 20px 20px 0 0 !important;
            font-weight: 700;
            background: transparent;
            border-bottom: 1px solid rgba(0,0,0,0.04);
            padding: 16px 20px;
        }
        .table th {
            font-weight: 700;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: var(--rs-text-muted, #64748b);
        }
        .table-hover tbody tr {
            transition: all 0.2s var(--rs-ease);
        }
        .table-hover tbody tr:hover {
            background: rgba(11,110,79,0.04);
            transform: scale(1.002);
        }
        .btn {
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.25s var(--rs-ease);
        }
        .btn:hover { transform: translateY(-2px); }
        .btn:active { transform: translateY(0) scale(0.97); }
        .stat-card {
            border-radius: 20px;
            transition: all var(--rs-duration-slow, 0.6s) var(--rs-ease);
            position: relative;
            overflow: hidden;
            will-change: transform, box-shadow;
        }
        .stat-card:hover { transform: translateY(-8px); }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--rs-accent), var(--rs-primary));
            opacity: 0;
            transition: opacity 0.4s ease;
        }
        .stat-card:hover::before { opacity: 1; }
        .badge-rs { border-radius: 50px; padding: 5px 14px; font-weight: 600; }
        .pagination .page-link {
            border-radius: 10px;
            margin: 0 3px;
            border: none;
            font-weight: 600;
            transition: all 0.25s var(--rs-ease);
        }
        .pagination .page-item.active .page-link {
            background: var(--rs-primary);
            box-shadow: 0 4px 12px rgba(11,110,79,0.2);
        }
        .pagination .page-item .page-link:hover {
            transform: translateY(-2px);
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: var(--rs-primary); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--rs-primary-dark); }

        .alert { border-radius: 14px; border: none; }
        .form-control, .form-select {
            border-radius: 12px;
            padding: 10px 14px;
            border: 2px solid #e2e8f0;
            transition: all 0.25s var(--rs-ease);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--rs-primary);
            box-shadow: 0 0 0 4px rgba(11,110,79,0.1);
            transform: translateY(-1px);
        }
        .form-control:hover, .form-select:hover {
            border-color: #cbd5e1;
        }
    </style>
</head>
<body>
    <div class="d-flex">
        @include('admin.layouts.sidebar')
        <div class="flex-grow-1 d-flex flex-column" style="min-height: 100vh;">
            @include('admin.layouts.header')
            <div class="p-4 page-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center shadow-sm py-2 px-3">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center shadow-sm py-2 px-3">
                        <i class="bi bi-exclamation-circle-fill me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>