<x-app-layout :title="'Penjualan #'.$sale->id">
    <x-slot name="header">
        <div><h1>Penjualan #{{ $sale->id }}</h1><p>{{ $sale->sold_on->translatedFormat('l, d F Y') }}@if($sale->note) &middot; {{ $sale->note }}@endif</p></div>
        <div style="display:flex;gap:.5rem;">
            <a href="{{ route('sales.receipt', $sale) }}" target="_blank" class="btn btn-primary">Print Struk</a>
            <a href="{{ route('sales.index') }}" class="btn">Kembali</a>
        </div>
    </x-slot>
    <div class="card table-wrap">
        <table class="tbl">
            <thead><tr><th>Produk</th><th class="num">Harga</th><th class="num">Jumlah</th><th class="num">Subtotal</th></tr></thead>
            <tbody>
            @foreach ($sale->items as $i)
                <tr>
                    <td>{{ $i->product_name }}</td>
                    <td class="num"><x-rp :value="$i->unit_price" /></td>
                    <td class="num">{{ $i->quantity }}</td>
                    <td class="num"><x-rp :value="$i->subtotal" /></td>
                </tr>
            @endforeach
            </tbody>
            <tfoot><tr><td colspan="3" class="num">Total</td><td class="num"><x-rp :value="$sale->total" /></td></tr></tfoot>
        </table>
    </div>
</x-app-layout>
