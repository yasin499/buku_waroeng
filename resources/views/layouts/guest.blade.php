<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-head />
</head>
<body>
<div class="guest">
    <div class="brand">
        <img src="{{ asset('brand/logo-full-light.svg') }}" alt="BukuWaroeng">
        <p>Catat jualan, pantau stok, tahu untungnya.</p>
    </div>
    <div class="box">
        {{ $slot }}
    </div>
</div>
</body>
</html>
