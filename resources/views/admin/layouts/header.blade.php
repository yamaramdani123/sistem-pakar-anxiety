<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm px-4" style="border-bottom:1px solid rgba(0,0,0,0.04);">
    <div class="container-fluid">
        <span class="navbar-brand mb-0 h6 fw-bold" style="color: var(--rs-dark);">@yield('title', 'Dashboard')</span>
        <div class="d-flex align-items-center gap-3">
            <span class="badge badge-rs px-3 py-2 d-flex align-items-center gap-1" style="background: rgba(11,110,79,0.1); color: var(--rs-primary); font-weight: 600;">
                <i class="bi bi-shield-lock"></i> Admin
            </span>
            <span class="text-muted small d-none d-md-inline">{{ auth()->user()->email }}</span>
        </div>
    </div>
</nav>