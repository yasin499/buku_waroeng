<x-app-layout title="Stok">
    <x-slot name="header">
        <div><h1>Riwayat stok</h1><p>Setiap barang masuk, keluar, dan penyesuaian tercatat di sini.</p></div>
        <a href="{{ route('stock.create') }}" class="btn primary">Catat perubahan stok</a>
    </x-slot>

    <form method="GET" class="filter">
        <div class="field"><label for="product_id">Produk</label>
            <select class="input" id="product_id" name="product_id">
                <option value="">Semua produk</option>
                @foreach ($products as $p) <option value="{{ $p->id }}" @selected(request('product_id') == $p->id)>{{ $p->name }}</option> @endforeach
            </select></div>
        <div class="field"><label for="type">Jenis</label>
            <select class="input" id="type" name="type">
                <option value="">Semua jenis</option>
                @foreach (\App\Models\StockMovement::TYPES as $k => $v) <option value="{{ $k }}" @selected(request('type') === $k)>{{ $v }}</option> @endforeach
            </select></div>
        <button class="btn">Terapkan</button>
    </form>

    <div class="card table-wrap">
        <table class="tbl">
            <thead><tr><th>Waktu</th><th>Produk</th><th>Jenis</th><th class="num">Perubahan</th><th class="num">Stok setelahnya</th><th>Catatan</th></tr></thead>
            <tbody>
            @forelse ($movements as $m)
                <tr>
                    <td>{{ $m->created_at->translatedFormat('d M Y H:i') }}</td>
                    <td>@if($m->product)<a href="{{ route('products.show', $m->product) }}">{{ $m->product->name }}</a>@endif</td>
                    <td><span class="badge {{ $m->type }}">{{ $m->type_label }}</span></td>
                    <td class="num">{{ $m->quantity > 0 ? '+' : '' }}{{ $m->quantity }}</td>
                    <td class="num">{{ $m->stock_after }}</td>
                    <td class="muted">{{ $m->note }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">Belum ada pergerakan stok.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt">{{ $movements->links() }}</div>
</x-app-layout>
