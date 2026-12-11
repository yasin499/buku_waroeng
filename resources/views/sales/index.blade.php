<x-app-layout title="Penjualan">
    <x-slot name="header">
        <div><h1>Penjualan</h1><p>Setiap penjualan otomatis mengurangi stok.</p></div>
        <a href="{{ route('sales.create') }}" class="btn primary">Catat penjualan</a>
    </x-slot>
    <div class="card table-wrap">
        <table class="tbl">
            <thead><tr><th>No.</th><th>Tanggal</th><th class="num">Jenis barang</th><th>Catatan</th><th class="num">Total</th></tr></thead>
            <tbody>
            @forelse ($sales as $s)
                <tr>
                    <td><a href="{{ route('sales.show', $s) }}">#{{ $s->id }}</a></td>
                    <td>{{ $s->sold_on->translatedFormat('d M Y') }}</td>
                    <td class="num">{{ $s->items_count }}</td>
                    <td class="muted">{{ $s->note }}</td>
                    <td class="num"><strong><x-rp :value="$s->total" /></strong></td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">Belum ada penjualan. <a href="{{ route('sales.create') }}">Catat yang pertama</a>.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt">{{ $sales->links() }}</div>
</x-app-layout>
