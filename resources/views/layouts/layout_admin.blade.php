<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Icon --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    {{-- Custom admin CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/admin/layout.css') }}">

    @vite(['resources/js/app.js'])

</head>

<body data-order-id="{{ $order->id ?? '' }}">
    <div class="admin-wrapper d-flex" id="toast-container">

        {{-- Sidebar --}}
        @include('layouts.admin.sidebar')

        <div class="content-area flex-grow-1">

            {{-- Header --}}
            @include('layouts.admin.header')

            {{-- Nội dung --}}
            <div class="p-4">
                {{-- Flash Messages --}}
                @if(session('message'))
                <div class="alert alert-success alert-dismissible fade show" role="alert" id="flash-message">
                    {{ session('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                @yield('content')
            </div>

            {{-- Footer --}}
            @include('layouts.admin.footer')

        </div>

    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>


    {{-- Custom JS --}}
    <script src="{{ asset('assets/js/admin/layout.js') }}"></script>
    @stack('scripts')
</body>

</html>
