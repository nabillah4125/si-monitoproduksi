<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>

<div class="app-container">
    @include('layouts.sidebar')

    <div class="main-content">
        @include('layouts.navbar')

        <div class="content">
            @yield('content')
        </div>
    </div>
</div>

{{-- JS GLOBAL --}}
<script>
function toggleUserMenu() {
    document.getElementById('userDropdown').classList.toggle('active');
}

document.addEventListener('click', function (e) {
    const menu = document.querySelector('.user-menu');
    const dropdown = document.getElementById('userDropdown');

    if (menu && dropdown && !menu.contains(e.target)) {
        dropdown.classList.remove('active');
    }
});
</script>

</body>
</html>
