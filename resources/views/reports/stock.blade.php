<x-app-layout title="Laporan stok">
    <x-slot name="header"><div><h1>Laporan</h1><p>Pergerakan stok {{ $from->translatedFormat('d M Y') }} sampai {{ $to->translatedFormat('d M Y') }}</p></div></x-slot>
    @include('reports._filter')

    <div class="card stat" style="margin-bottom:16px;max-width:360px">
        <div class="lab">Nilai stok saat ini (harga beli)</div>
        <div class="big"><x-rp :value="$stockValue" /></div>
    </div>

    <div class="card table-wrap">
        <table class="tbl">
            <thead><tr><th>Produk</th><th class="num">Masuk</th><th class="num">Keluar</th><th class="num">Stok sekarang</th><th class="num">Nilai stok</th><th>Status</th></tr></thead>
            <tbody>
            @forelse ($products as $p)
                @php $f = $flows->get($p->id); @endphp
                <tr>
                    <td><a href="{{ route('products.show', $p) }}">{{ $p->name }}</a></td>
                    <td class="num">{{ (int) ($f->masuk ?? 0) }}</td>
                    <td class="num">{{ (int) ($f->keluar ?? 0) }}</td>
                    <td class="num">{{ $p->stock }} {{ $p->unit }}</td>
                    <td class="num"><x-rp :value="$p->stock * $p->buy_price" /></td>
                    <td>@if ($p->isLowStock()) <span class="badge low">Menipis</span> @else <span class="badge ok">Aman</span> @endif</td>
                </tr>
            @empty
                <tr><td colspan="6" class="empty">Belum ada produk.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
