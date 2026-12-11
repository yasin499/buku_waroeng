@php
    $lowCount = \App\Models\Product::lowStock()->count();
    $nav = [
        ['dashboard', 'Ringkasan', 'dashboard'],
        ['sales.index', 'Penjualan', 'sales.*'],
        ['products.index', 'Produk', 'products.*'],
        ['stock.index', 'Stok', 'stock.*'],
        ['expenses.index', 'Pengeluaran', 'expenses.*'],
        ['categories.index', 'Kategori', 'categories.*'],
        ['reports.finance', 'Laporan', 'reports.*'],
    ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <x-head :title="$attributes->get('title')" />
</head>
<body>
<div class="bw-shell">
    <aside class="bw-side">
        <a href="{{ route('dashboard') }}" aria-label="BukuWaroeng, ke ringkasan">
            <img src="{{ asset('brand/logo-full-light.svg') }}" alt="BukuWaroeng">
        </a>
        <nav class="bw-nav" aria-label="Menu utama">
            @foreach ($nav as [$route, $label, $pattern])
                <a href="{{ route($route) }}" class="{{ request()->routeIs($pattern) ? 'on' : '' }}">
                    {{ $label }}
                    @if ($route === 'products.index' && $lowCount > 0)
                        <span class="count-pill" title="{{ $lowCount }} produk stok menipis">{{ $lowCount }}</span>
                    @endif
                </a>
            @endforeach
        </nav>
        <div class="me">
            {{ Auth::user()->name }}<br>
            <a href="{{ route('profile.edit') }}">Profil</a> ·
            <form method="POST" action="{{ route('logout') }}" style="display:inline">@csrf
                <button type="submit">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="bw-main">
        @isset($header)
            <header class="bw-head">{{ $header }}</header>
        @endisset

        @if (session('status'))
            <div class="flash" role="status">{{ session('status') }}</div>
        @endif

        {{ $slot }}
    </main>
</div>
</body>
</html>
