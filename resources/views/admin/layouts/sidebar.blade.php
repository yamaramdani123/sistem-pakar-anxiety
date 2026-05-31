<div class="d-flex flex-column flex-shrink-0 p-3 text-white sidebar" style="width: 260px; min-height: 100vh;">
    <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center mb-3 text-white text-decoration-none gap-2">
        <span class="d-inline-flex align-items-center justify-content-center rounded-3" style="width:38px;height:38px;background:linear-gradient(135deg,var(--rs-accent),var(--rs-primary));">
            <i class="bi bi-shield-plus fs-5"></i>
        </span>
        <span class="fs-5 fw-bold">Admin Panel</span>
    </a>
    <hr class="border-white border-opacity-10 my-3">
    <ul class="nav nav-pills flex-column mb-auto gap-1">
        <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link text-white {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2 me-2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="{{ route('admin.gejala.index') }}" class="nav-link text-white {{ request()->routeIs('admin.gejala.*') ? 'active' : '' }}">
                <i class="bi bi-clipboard-data me-2"></i> Gejala
            </a>
        </li>
        <li>
            <a href="{{ route('admin.gangguan.index') }}" class="nav-link text-white {{ request()->routeIs('admin.gangguan.*') ? 'active' : '' }}">
                <i class="bi bi-exclamation-triangle me-2"></i> Gangguan
            </a>
        </li>
        <li>
            <a href="{{ route('admin.basis-pengetahuan.index') }}" class="nav-link text-white {{ request()->routeIs('admin.basis-pengetahuan.*') ? 'active' : '' }}">
                <i class="bi bi-book me-2"></i> Basis Pengetahuan
            </a>
        </li>
        <li>
            <a href="{{ route('admin.artikel.index') }}" class="nav-link text-white {{ request()->routeIs('admin.artikel.*') ? 'active' : '' }}">
                <i class="bi bi-newspaper me-2"></i> Artikel
            </a>
        </li>
        <li>
            <a href="{{ route('admin.self_help.index') }}" class="nav-link text-white {{ request()->routeIs('admin.self_help.*') ? 'active' : '' }}">
                <i class="bi bi-heart-pulse me-2"></i> Self-Help
            </a>
        </li>
        <li>
            <a href="{{ route('admin.diagnosa.index') }}" class="nav-link text-white {{ request()->routeIs('admin.diagnosa.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i> Hasil Diagnosa
            </a>
        </li>
        <li>
            <a href="{{ route('admin.export.excel') }}" class="nav-link text-white">
                <i class="bi bi-file-earmark-excel me-2"></i> Export Excel
            </a>
        </li>
        <li>
            <a href="{{ route('admin.laporan.index') }}" class="nav-link text-white {{ request()->routeIs('admin.laporan.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-pdf me-2"></i> Laporan
            </a>
        </li>
    </ul>
    <hr class="border-white border-opacity-10 my-3">
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle gap-2" data-bs-toggle="dropdown">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width:34px;height:34px;background:linear-gradient(135deg,var(--rs-accent),var(--rs-primary));font-size:14px;font-weight:700;">
                {{ substr(auth()->user()->name, 0, 1) }}
            </span>
            <strong class="small">{{ auth()->user()->name }}</strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" style="border-radius:14px;border:none;padding:8px;">
            <li><a class="dropdown-item" href="{{ route('dashboard') }}" style="border-radius:8px;"><i class="bi bi-house"></i> Beranda</a></li>
            <li><hr class="dropdown-divider"></li>
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item" style="border-radius:8px;"><i class="bi bi-box-arrow-right"></i> Logout</button>
                </form>
            </li>
        </ul>
    </div>
</div>