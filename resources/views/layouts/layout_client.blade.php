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

    @php
    $guestCustomerId = null;
    if (!Auth::check()) {
    $customer = \App\Models\Customer::where('guest_cookie',request()->cookie('guest_cookie'))->first();
    $guestCustomerId = $customer?->id;
    }
    @endphp

    <script>
        window.AUTH_USER_ID = @json(Auth::id());
        window.GUEST_CUSTOMER_ID = @json($guestCustomerId);
    </script>

    @vite(['resources/js/app.js'])
</head>

<body>

    @include('layouts.client.header')

    <main class="main-content">
        @yield('content')
    </main>

    @include('layouts.client.footer')

    {{-- Floating Chat Button --}}
    <div id="chat-float-btn">
        <i class="bi bi-chat-dots-fill"></i>
    </div>

    {{-- Chat Box --}}
    <div id="chat-box" class="chat-hidden">
        <div class="chat-header">
            <span>Hỗ trợ khách hàng</span>
            <button id="chat-close">×</button>
        </div>

        <div id="chat-messages" class="chat-messages">
            {{-- tin nhắn render bằng JS --}}
        </div>

        <form id="chat-form" class="chat-form">
            <input id="chat-input" type="text" placeholder="Nhập tin nhắn..." autocomplete="off" required>
            <button type="submit">
                <i class="bi bi-send-fill"></i>
            </button>
        </form>
    </div>


    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    {{-- Custom JS --}}
    {{--
    <script src="{{ asset('assets/js/client/layout.js') }}"></script> --}}
    <span class="back-drop" style=""></span>
    @vite(['resources/js/client/app.js'])

    @stack('scripts')


</body>

</html>
