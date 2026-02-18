<div class="position-sticky pt-3">
    <div class="text-center mb-4">
        <h4>ICCM</h4>
        <small>Issabel Call Center Manager</small>
    </div>
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="fas fa-home me-2"></i>
                لوحة التحكم
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('cdr.index') ? 'active' : '' }}" href="{{ route('cdr.index') }}">
                <i class="fas fa-list me-2"></i>
                سجل المكالمات
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-users me-2"></i>
                إدارة المستخدمين
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-cogs me-2"></i>
                الإعدادات
            </a>
        </li>
    </ul>
    
    <hr>
    
    <div class="px-3">
        <small class="text-muted">تسجيل الخروج</small>
        <form action="{{ route('logout') }}" method="POST" class="mt-2">
            @csrf
            <button type="submit" class="btn btn-outline-light btn-sm w-100">
                <i class="fas fa-sign-out-alt me-2"></i> خروج
            </button>
        </form>
    </div>
</div>
