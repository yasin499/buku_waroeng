<x-app-layout title="Catat stok">
    <x-slot name="header"><div><h1>Catat perubahan stok</h1></div></x-slot>

    <div class="card" style="max-width:620px" x-data="{ type: '{{ old('type', $type) }}' }">
        <form method="POST" action="{{ route('stock.store') }}">
            @csrf
            <div class="field">
                <label for="product_id">Produk</label>
                <select class="input" id="product_id" name="product_id" required>
                    <option value="">Pilih produk</option>
                    @foreach ($products as $p)
                        <option value="{{ $p->id }}" @selected(old('product_id', $selected) == $p->id)>{{ $p->name }} (stok {{ $p->stock }} {{ $p->unit }})</option>
                    @endforeach
                </select>
                <x-err field="product_id" />
            </div>

            <div class="field">
                <label>Jenis perubahan</label>
                <div style="display:flex;gap:18px;flex-wrap:wrap">
                    <label><input type="radio" name="type" value="in" x-model="type"> Stok masuk</label>
                    <label><input type="radio" name="type" value="out" x-model="type"> Stok keluar</label>
                    <label><input type="radio" name="type" value="adjustment" x-model="type"> Penyesuaian (stok opname)</label>
                </div>
                <x-err field="type" />
            </div>

            <div class="field">
                <label for="quantity" x-text="type === 'adjustment' ? 'Stok sebenarnya hasil hitung' : 'Jumlah'">Jumlah</label>
                <input class="input" id="quantity" name="quantity" type="number" min="0" value="{{ old('quantity') }}" required>
                <span class="hint" x-show="type === 'adjustment'">Isi jumlah yang benar-benar ada di rak. Selisihnya dicatat otomatis.</span>
                <span class="hint" x-show="type === 'out'">Untuk barang rusak, hilang, atau dipakai sendiri. Penjualan dicatat lewat menu Penjualan.</span>
                <x-err field="quantity" />
            </div>

            <div class="field">
                <label for="note">Catatan (opsional)</label>
                <input class="input" id="note" name="note" value="{{ old('note') }}" placeholder="Contoh: belanja di pasar, barang rusak">
                <x-err field="note" />
            </div>

            <button class="btn primary">Simpan perubahan stok</button>
            <a href="{{ route('stock.index') }}" class="btn">Batal</a>
        </form>
    </div>
</x-app-layout>
