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

                <form action="{{ route('client.menuFoodItem') }}" method="GET" class="search-bar">
                    <input type="text" name="query" placeholder="Tìm kiếm món ăn...">
                    <button type="submit" class="btn-search"><i class="fas fa-search"></i></button>
                </form>

                <div class="nav-icons">
                    <!-- <a href="#" class="nav-icon">
                        <i class="fas fa-heart"></i>
                        <span>Yêu thích</span>
                    </a> -->
                    <a href="{{route('client.cart.index')}}" class="nav-icon">
                        <i class="bi bi-basket2" title="Giỏ hàng"></i>
                        <span class="badge1" id="cart-badge-count">{{ $cartCount }}</span>
                        <!-- <span>Giỏ hàng</span> -->
                    </a>
                    @auth
                        <ul class="navbar-nav">
                            <li class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    <i class="fas fa-user-circle"></i>
                                    <span class="d-none d-sm-inline">{{ Auth::user()->name }}</span>
                                </a>

                                <ul class="dropdown-menu dropdown-menu-end">

                                    @if (Auth::user()->role == 'admin' || Auth::user()->role == 'owner')
                                        <li>
                                            <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                                <i class="fas fa-tachometer-alt me-2"></i> Trang Quản Trị
                                            </a>
                                        </li>
                                        <li>
                                            <hr class="dropdown-divider">
                                        </li>
                                    @endif

                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <i class="fas fa-id-badge me-2"></i> Hồ Sơ Cá Nhân
                                        </a>
                                    </li>

                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>

                                    <li>
                                        <a class="dropdown-item" href="{{route('client.order.index')}}">
                                            <i class="fas fa-clipboard-list me-2"></i> Lịch sử đặt
                                        </a>
                                    </li>

                                    <li>
                                        <hr class="dropdown-divider">
                                    </li>

                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="fas fa-sign-out-alt me-2"></i> Đăng xuất
                                            </button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        </ul>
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
                {{-- Flash Messages --}}
                {{-- @if(session('message')) --}}
                <div class=" position-absolute " role="alert" id="flash-message-container">
                    <span id="flash-message"></span>
                    {{-- {{ session('message') }} --}}
                    {{-- Thông báo đẹp quá đi thôi! --}}
                    {{-- <button type="button" class="btn-close" style="" data-bs-dismiss="alert"
                        aria-label="Close"></button> --}}
                </div>
                {{-- @endif --}}
            </nav>
        </div>
    </div>

    <!-- Main Navigation -->
    <nav class="main-nav">
        <div class="container">
            <ul>
                <li><a href="{{ url('/') }}" class="active"><i class="fas fa-home"></i> Trang chủ</a></li>
                <li><a href="{{route('client.menuFoodItem')}}"><i class="fas fa-hamburger"></i> Thực đơn</a></li>
                <li><a href="#"><i class="fas fa-fire"></i> Khuyến mãi</a></li>
                <li><a href="#"><i class="fas fa-store"></i> Nhà hàng</a></li>
                <li><a href="#"><i class="fas fa-newspaper"></i> Tin tức</a></li>
                <li><a href="#"><i class="fas fa-phone-alt"></i> Liên hệ</a></li>
            </ul>
        </div>
    </nav>
</header>
@push('scripts')
    <script src="{{ asset('assets/js/client/search/searchBar.js') }}"></script>
@endpush