<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Admin Panel')</title>

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Icon --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    {{-- Custom admin CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/admin/layout.css') }}">
</head>

<body>
    <div class="admin-wrapper d-flex">

        {{-- Sidebar --}}
        @include('layouts.admin.sidebar')

        <div class="content-area flex-grow-1">

            {{-- Header --}}
            @include('layouts.admin.header')

            {{-- Nội dung --}}
            <div class="p-4">
                @yield('content')
            </div>

            {{-- Footer --}}
            @include('layouts.admin.footer')

        </div>

    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    {{-- Custom Scripts --}}
    @stack('scripts')

</body>

</html>
