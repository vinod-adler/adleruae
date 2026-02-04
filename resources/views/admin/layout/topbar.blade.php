<!-- Topbar -->
<div class="topbar bg-white shadow-sm d-flex justify-content-between align-items-center px-4 py-2 border-bottom" style="height: 64px;">
    <div class="d-flex align-items-center">
        <h5 class="mb-0 fw-semibold text-secondary">Admin Dashboard</h5>
    </div>

    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle" 
           id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fa fa-user-circle me-2" style="font-size: 22px; color: #6c63ff;"></i>
            <span class="fw-semibold">
                @auth
                    {{ Auth::user()->name }}
                @else
                    Account
                @endauth
            </span>
        </a>

        <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 rounded-3 mt-2" aria-labelledby="userDropdown">
            @auth
                <li>
                    <a class="dropdown-item py-2" href="#">
                        <i class="fa fa-user me-2 text-muted"></i> Profile
                    </a>
                </li>
               
                <li>
                    <a class="dropdown-item py-2 text-danger" href="{{ route('logout') }}"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fa fa-sign-out-alt me-2"></i> Logout
                    </a>
                </li>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            @else
                <li>
                    <a class="dropdown-item py-2" href="{{ route('login') }}">
                        <i class="fa fa-sign-in-alt me-2 text-muted"></i> Login
                    </a>
                </li>
            @endauth
        </ul>
    </div>
</div>

<!-- CSS -->
<style>
.topbar {
    position: sticky;
    top: 0;
    z-index: 1030;
}

.dropdown-menu {
    min-width: 180px;
}

.dropdown-item:hover {
    background-color: #f8f9fa;
    color: #000;
}
</style>
