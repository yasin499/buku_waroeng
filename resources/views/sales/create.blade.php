<x-app-layout title="Catat penjualan">
    <x-slot name="header"><div><h1>Catat penjualan</h1><p>Pilih barang dan jumlahnya. Total dihitung otomatis.</p></div></x-slot>

    <script>
        function saleForm(products, rows) {
            return {
                products, rows,
                add() { this.rows.push({ product_id: '', quantity: 1 }); },
                remove(i) { this.rows.splice(i, 1); if (!this.rows.length) this.add(); },
                find(id) { return this.products.find(p => p.id == id); },
                sub(r) { const p = this.find(r.product_id); return p ? p.price * (parseInt(r.quantity) || 0) : 0; },
                get total() { return this.rows.reduce((s, r) => s + this.sub(r), 0); },
                rp(n) { return 'Rp' + new Intl.NumberFormat('id-ID').format(n); },
            };
        }
    </script>

    @if ($products->isEmpty())
        <div class="card"><p class="empty">Belum ada produk. <a href="{{ route('products.create') }}">Tambah produk</a> dulu sebelum mencatat penjualan.</p></div>
    @else
    <form method="POST" action="{{ route('sales.store') }}" class="card" style="max-width:820px"
          x-data="saleForm(@js($products), @js(old('items', [['product_id' => '', 'quantity' => 1]])))">
        @csrf
        <div class="form-row">
            <div class="field"><label for="sold_on">Tanggal</label>
                <input class="input" id="sold_on" name="sold_on" type="date" max="{{ today()->toDateString() }}" value="{{ old('sold_on', today()->toDateString()) }}" required>
                <x-err field="sold_on" /></div>
            <div class="field"><label for="note">Catatan (opsional)</label>
                <input class="input" id="note" name="note" value="{{ old('note') }}"><x-err field="note" /></div>
        </div>

        @error('items')<p class="flash error">{{ $message }}</p>@enderror

        <div class="table-wrap">
        <table class="tbl">
            <thead><tr><th>Produk</th><th class="num" style="width:110px">Jumlah</th><th class="num">Subtotal</th><th style="width:44px"></th></tr></thead>
            <tbody>
                <template x-for="(r, i) in rows" :key="i">
                    <tr>
                        <td>
                            <select class="input" :name="'items[' + i + '][product_id]'" x-model="r.product_id" required>
                                <option value="">Pilih produk</option>
                                <template x-for="p in products" :key="p.id">
                                    <option :value="p.id" x-text="p.name + ' (' + rp(p.price) + ', stok ' + p.stock + ')'"></option>
                                </template>
                            </select>
                        </td>
                        <td><input class="input num" type="number" min="1" :name="'items[' + i + '][quantity]'" x-model="r.quantity" required></td>
                        <td class="num" x-text="rp(sub(r))"></td>
                        <td><button type="button" class="btn sm danger" @click="remove(i)" aria-label="Hapus baris">&times;</button></td>
                    </tr>
                </template>
            </tbody>
            <tfoot><tr><td colspan="2" class="num">Total</td><td class="num" x-text="rp(total)"></td><td></td></tr></tfoot>
        </table>
        </div>
        @foreach ($errors->get('items.*') as $messages) @foreach ($messages as $m) <p class="err">{{ $m }}</p> @endforeach @endforeach

        <p style="margin:14px 0 0;display:flex;gap:8px;flex-wrap:wrap">
            <button type="button" class="btn" @click="add()">Tambah barang</button>
            <button class="btn primary">Simpan penjualan</button>
        </p>
    </form>
    @endif
</x-app-layout>
