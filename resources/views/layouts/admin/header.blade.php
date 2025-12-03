<div class="admin-header d-flex justify-content-between align-items-center px-4">

    <h5 class="fw-semibold m-0">@yield('page_title', 'Trang chủ')</h5>

    <div class="d-flex align-items-center gap-2">
        @auth
        <div class="dropdown">
            <button class="btn btn-light border"
                type="button"
                id="userDropdown"
                data-bs-toggle="dropdown"
                aria-expanded="false">
                <div class="fw-bold">{{ auth()->user()->name }}</div>
            </button>

            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li>
                    <a class="dropdown-item" href="{{ route('admin.profile.profile') }}">Profile</a>
                </li>
                <li>
                    <hr class="dropdown-divider">
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item">Log Out</button>
                    </form>
                </li>
            </ul>
        </div>
        @else
        <a href="{{ route('login') }}" class="btn btn-outline-primary">Đăng nhập</a>
        <a href="{{ route('register') }}" class="btn btn-primary">Đăng ký</a>
        @endauth
    </div>

</div>
