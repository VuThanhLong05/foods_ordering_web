<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="storage-url" content="{{ asset('storage') }}">
    @routes()
    <title>@yield('title', 'FoodHub - Đặt Đồ Ăn Online')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Icon --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    {{-- Custom client CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/client/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/client/chat.css') }}">

    <script>
        window.AUTH_USER_ID = @json(Auth::id());
        window.GUEST_COOKIE = @json(request()->cookie('guest_cookie'));
    </script>
    <!-- @vite(['resources/css/app.css']) -->

</head>

<body data-page="@yield('page')">

    @include('layouts.client.header')

    <main class="main-content">
        @yield('content')
    </main>

    {{-- Floating Chat Button --}}
    <div id="chat-float-btn">
        <i class="bi bi-chat-dots-fill"></i>
    </div>

    {{-- Chat Box --}}
    @include('layouts.client.chat')

    @include('layouts.client.footer')

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    <div id="toast-container" class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100">
    </div>
    <span class="back-drop" style=""></span>
    <script>
        function showMessage(message, type) {
        const flashMessage = document.getElementById("flash-message-container");
        flashMessage.textContent = message;
        flashMessage.style.display = 'block';
        flashMessage.classList.remove("show");
        console.log(type);
        setTimeout(() => {
            flashMessage.classList.add("show");
        }, 10);
        if (type == 'success') {
            flashMessage.style.backgroundColor = 'var(--primary)';
        } else {
            flashMessage.style.backgroundColor = 'var(--danger)';
        }
        setTimeout(() => {
            flashMessage.classList.remove("show");
        }, 3000);
        setTimeout(() => {
            flashMessage.style.display = 'none';
        }, 3500);

        }
        @if(session('success'))
            showMessage("{{ session('success') }}", 'success');
        @endif
    </script>
    {{-- Import Chat JS --}}
        @vite(['resources/js/client/app.js', 'resources/js/app.js'])

    @stack('scripts')

</body>

</html>
