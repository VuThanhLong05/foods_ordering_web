<div class="sidebar">

    <div class="sidebar-header d-flex align-items-center p-3">
        <span class="fw-bold fs-4 text-white">Trang Admin</span>
    </div>

    <!-- <div class="user-box text-center text-white p-3">
        <img src="https://i.pravatar.cc/60" class="rounded-circle mb-2">
        <div class="fw-bold">{{ auth()->user()->name ?? 'longvt' }}</div>
        <div class="small opacity-75">Trang cá nhân</div>
    </div> -->

    <ul class="nav flex-column mt-3">
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-house"></i> Thống kê
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.category.index') }}">
                <i class="bi bi-calendar-week"></i> Danh mục
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.food_items.index') }}">
                <i class="bi bi-journal-text"></i> Món ăn
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.promotion.index') }}">
                <i class="bi bi-tags-fill"></i>
                Khuyến mãi
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.user.index') }}">
                <i class="bi bi-person-circle"></i> Tài khoản
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.order.index') }}">
                <i class="bi bi-bag"></i> Đơn hàng
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('admin.chat.index') }}">
                <i class="bi bi-chat-dots-fill"></i> Liên hệ
            </a>
        </li>
        <!-- <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="bi bi-pencil-square"></i> Đơn đăng ký
            </a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="bi bi-people"></i> Nhân sự
            </a>
        </li> -->

        <!-- <li class="nav-item logout">
            <a class="nav-link text-danger" href="#">
                <i class="bi bi-box-arrow-left"></i> Đăng xuất
            </a>
        </li> -->
    </ul>
</div>
