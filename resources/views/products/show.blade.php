<x-app-layout :title="$product->name">
    <x-slot name="header">
        <div><h1>{{ $product->name }}</h1><p>{{ $product->category?->name ?? 'Tanpa kategori' }}@if($product->sku) &middot; {{ $product->sku }}@endif</p></div>
        <div style="display:flex;gap:8px">
            <a class="btn primary" href="{{ route('stock.create', ['product_id' => $product->id]) }}">Ubah stok</a>
            <a class="btn" href="{{ route('products.edit', $product) }}">Ubah produk</a>
        </div>
    </x-slot>

    <div class="grid g3">
        <div class="card stat {{ $product->isLowStock() ? 'out' : '' }}">
            <div class="lab">Stok saat ini</div>
            <div class="big">{{ $product->stock }} {{ $product->unit }}</div>
            <div class="sub">
                @if ($product->isLowStock()) <span class="badge low">Menipis</span> @else <span class="badge ok">Aman</span> @endif
                batas minimum {{ $product->min_stock }}
            </div>
        </div>
        <div class="card stat"><div class="lab">Harga beli</div><div class="big"><x-rp :value="$product->buy_price" /></div></div>
        <div class="card stat"><div class="lab">Harga jual</div><div class="big"><x-rp :value="$product->sell_price" /></div>
            <div class="sub">margin <x-rp :value="$product->sell_price - $product->buy_price" /> per {{ $product->unit }}</div></div>
    </div>

    <div class="card mt table-wrap">
        <h2>Riwayat stok terakhir</h2>
        <table class="tbl">
            <thead><tr><th>Waktu</th><th>Jenis</th><th class="num">Perubahan</th><th class="num">Stok setelahnya</th><th>Catatan</th></tr></thead>
            <tbody>
            @forelse ($movements as $m)
                <tr>
                    <td>{{ $m->created_at->translatedFormat('d M Y H:i') }}</td>
                    <td><span class="badge {{ $m->type }}">{{ $m->type_label }}</span></td>
                    <td class="num">{{ $m->quantity > 0 ? '+' : '' }}{{ $m->quantity }}</td>
                    <td class="num">{{ $m->stock_after }}</td>
                    <td class="muted">{{ $m->note }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">Belum ada pergerakan stok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <form method="POST" action="{{ route('products.destroy', $product) }}" class="mt" onsubmit="return confirm('Hapus produk ini beserta riwayat stoknya? Riwayat penjualan tetap tersimpan.')">
        @csrf @method('DELETE')
        <button class="btn danger sm">Hapus produk</button>
    </form>
</x-app-layout>
