<header class="header">
    <!-- Top Bar -->
    <div class="header-top">
        <div class="container">
            <div>
                <a href="https://maps.app.goo.gl/tQ4Wf7US6p7GpfPG6">
                    <i class="fas fa-map-marker-alt"></i> Địa chỉ quán: <strong>161 Xuân La, Hà Nội, Việt Nam</strong>
                </a>
            </div>
            <div>
                <a href="tel:1900xxxx"><i class="fas fa-phone"></i> 0862323128</a>
                <a href="#"><i class="fas fa-headset"></i> Hỗ trợ</a>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <div class="header-main">
        <div class="container">
            <nav class="nav-container position-relative">
                <a href="{{ route('client.home') }}" class="logo">
                    <i class="fas fa-utensils"></i>
                    <span>FoodHub</span>
                </a>

                <form action="{{ route('client.menuFoodItem') }}" method="GET" class="search-bar position-relative">
                    <input type="text" name="query" placeholder="Tìm kiếm món ăn..."
                        value="{{ old('query') ?? request('query') ?? '' }}">
                    <ul class=" live-search-results ps-2 pe-1">
                    </ul>
                    <button type="submit" data-url="{{ route('client.menuFoodItem') }}" id="btn-search"
                        class="btn-search"><i class="fas fa-search"></i></button>
                </form>

                <div class="nav-icons">
                    <div class="dropdown">
                        <button
                            class="btn position-relative"
                            type="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">

                            <i class="bi bi-bell"></i>

                            <span
                                id="notification-badge"
                                class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger d-none">
                                0
                            </span>
                        </button>

                        <ul
                            class="dropdown-menu dropdown-menu-end p-0"
                            style="width: 360px; max-height: 420px; overflow-y: auto;"
                            id="notification-list">

                            <li class="dropdown-header fw-bold px-3 py-2">
                                Thông báo
                            </li>

                            <div id="notification-list"></div>

                            <li>
                                <hr class="dropdown-divider">
                            </li>

                            <li class="text-center py-2">
                                <a href="#" class="small text-muted">Xem tất cả</a>
                            </li>
                        </ul>
                    </div>

                    <a href="{{route('client.cart.index')}}" class="nav-icon">
                        <i class="bi bi-basket2" title="Giỏ hàng"></i>
                        <span class="badge1" id="cart-badge-count">{{ $cartCount }}</span>
                        <!-- <span>Giỏ hàng</span> -->
                    </a>
                    @auth
                        <div class="navbar-nav ">
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="fas fa-user-circle"></i>
                                    <span class="d-none d-sm-inline">{{ Auth::user()->name }}</span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg " id="option-dropdown">
                                    @if (Auth::user()->role == 'admin' || Auth::user()->role == 'owner')
                                        <li>
                                            <a class="dropdown-item d-flex align-items-center"
                                                href="{{ route('admin.dashboard') }}">
                                                <i class="fas fa-chart-line me-2"></i>
                                                <span>Trang Quản Trị</span>
                                            </a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                    @endif

                                    <li>
                                        <a class="dropdown-item d-flex align-items-center" href="{{ route('client.profile') }}">
                                            <i class="fas fa-user-circle me-2"></i>
                                            <span>Hồ Sơ Cá Nhân</span>
                                        </a>
                                    </li>

                                    <li>
                                        <a class="dropdown-item d-flex align-items-center"
                                            href="{{route('client.order.index')}}">
                                            <i class="fas fa-history me-2"></i>
                                            <span>Lịch sử đặt món</span>
                                        </a>
                                    </li>

                                <li>
                                    <hr class="dropdown-divider">
                                </li>

                                    <li>
                                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                            @csrf
                                            <button type="submit"
                                                class="dropdown-item d-flex align-items-center w-100 border-0 bg-transparent">
                                                <i class="fas fa-power-off me-2"></i>
                                                <span>Đăng xuất</span>
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    @else
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i>
                        Đăng nhập
                    </a>
                    @endauth
                </div>

                <button class="mobile-menu-btn">
                    <i class="fas fa-bars"></i>
                </button>
                <div class=" position-absolute top-100 p-3" id="flash-message-container">
                    <span id="flash-message"></span>
                </div>
            </nav>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="main-nav ">
        <div class="container">
            <ul>
                <li><a href="{{ url('/') }}" class="nav-item {{ request()->routeIs('client.home') ? 'active' : '' }}"><i
                            class="fas fa-home"></i> Trang chủ</a></li>
                <li><a href="{{route('client.menuFoodItem')}}"
                        class="{{ request()->routeIs('client.menuFoodItem') ? 'active' : '' }}"><i
                            class="fas fa-hamburger"></i> Thực đơn</a></li>
                <li><a href="#"><i class="fas fa-fire"></i> Khuyến mãi</a></li>
                <li><a href="{{ route('client.order.index') }}"
                        class="{{ request()->routeIs('client.order.*') ? 'active' : '' }}"><i class="fas fa-store"></i>
                        Đơn hàng</a></li>
                <li><a href="#"><i class="fas fa-drumstick-bite"></i> Sản phẩm nổi bật</a></li>
                {{-- <li><a href="#"><i class="fas fa-phone-alt"></i> Liên hệ</a></li> --}}
            </ul>
        </div>
    </nav>
</header>
