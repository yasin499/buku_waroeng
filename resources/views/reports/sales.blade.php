<x-app-layout title="Laporan penjualan">
    <x-slot name="header">
        <div><h1>Laporan</h1><p>{{ $from->translatedFormat('d M Y') }} sampai {{ $to->translatedFormat('d M Y') }}</p></div>
        <a class="btn" href="{{ route('reports.sales', array_merge(request()->query(), ['export' => 'csv'])) }}">Unduh CSV</a>
    </x-slot>
    @include('reports._filter')

    <div class="grid g-main">
        <div class="card table-wrap">
            <h2>Transaksi penjualan</h2>
            <table class="tbl">
                <thead><tr><th>Tanggal</th><th>No.</th><th class="num">Jenis barang</th><th class="num">Total</th></tr></thead>
                <tbody>
                @forelse ($sales as $s)
                    <tr><td>{{ $s->sold_on->translatedFormat('d M Y') }}</td><td><a href="{{ route('sales.show', $s) }}">#{{ $s->id }}</a></td>
                        <td class="num">{{ $s->items_count }}</td><td class="num"><x-rp :value="$s->total" /></td></tr>
                @empty
                    <tr><td colspan="4" class="empty">Tidak ada penjualan pada periode ini.</td></tr>
                @endforelse
                </tbody>
                <tfoot><tr><td colspan="3" class="num">{{ $sales->count() }} transaksi</td><td class="num"><x-rp :value="$sales->sum('total')" /></td></tr></tfoot>
            </table>
        </div>
        <div class="card">
            <h2>Produk terlaris</h2>
            @forelse ($topProducts as $row)
                <div class="list-row"><span>{{ $row->product_name }}</span><span><strong>{{ number_format($row->qty, 0, ',', '.') }}</strong> <span class="muted">terjual</span></span></div>
            @empty
                <p class="empty">Belum ada data.</p>
            @endforelse
        </div>
    </div>
</x-app-layout>
