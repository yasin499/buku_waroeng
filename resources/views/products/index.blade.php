<x-app-layout title="Produk">
    <x-slot name="header">
        <div><h1>Produk</h1><p>Harga, stok, dan batas minimum tiap barang.</p></div>
        <a href="{{ route('products.create') }}" class="btn primary">Tambah produk</a>
    </x-slot>

    <div class="tabs">
        <a href="{{ route('products.index') }}" class="{{ $filter !== 'low' ? 'on' : '' }}">Semua</a>
        <a href="{{ route('products.index', ['filter' => 'low']) }}" class="{{ $filter === 'low' ? 'on' : '' }}">Stok menipis @if($lowCount)({{ $lowCount }})@endif</a>
    </div>

    <form method="GET" class="filter">
        @if ($filter) <input type="hidden" name="filter" value="{{ $filter }}"> @endif
        <div class="field"><label for="q">Cari nama produk</label><input class="input" id="q" name="q" value="{{ $q }}"></div>
        <button class="btn">Cari</button>
    </form>

    <div class="card table-wrap">
        <table class="tbl">
            <thead><tr><th>Produk</th><th class="num">Harga beli</th><th class="num">Harga jual</th><th class="num">Stok</th><th></th></tr></thead>
            <tbody>
            @forelse ($products as $p)
                <tr>
                    <td><a href="{{ route('products.show', $p) }}"><strong>{{ $p->name }}</strong></a><br>
                        <span class="muted" style="font-size:13px">{{ $p->category?->name ?? 'Tanpa kategori' }}</span></td>
                    <td class="num"><x-rp :value="$p->buy_price" /></td>
                    <td class="num"><x-rp :value="$p->sell_price" /></td>
                    <td class="num">
                        {{ $p->stock }} {{ $p->unit }}<br>
                        @if ($p->isLowStock()) <span class="badge low">Menipis (min. {{ $p->min_stock }})</span>
                        @else <span class="badge ok">Aman</span> @endif
                    </td>
                    <td class="num">
                        <a class="btn sm" href="{{ route('stock.create', ['product_id' => $p->id]) }}">Ubah stok</a>
                        <a class="btn sm" href="{{ route('products.edit', $p) }}">Ubah</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">
                    @if ($filter === 'low') Tidak ada produk dengan stok menipis.
                    @else Belum ada produk. <a href="{{ route('products.create') }}">Tambah produk pertama</a>. @endif
                </td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt">{{ $products->links() }}</div>
</x-app-layout>
