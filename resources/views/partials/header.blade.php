<header class="navbar navbar-light sticky-top bg-light flex-md-nowrap p-0 shadow-sm mb-3">
    <button class="navbar-toggler position-absolute d-md-none collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu" aria-expanded="false" aria-label="عرض القائمة">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="w-100"></div>
    <div class="navbar-nav">
        <div class="nav-item text-nowrap px-3">
            <span class="text-muted">مرحباً، {{ Auth::user()->name ?? 'زائر' }}</span>
        </div>
    </div>
</header>
