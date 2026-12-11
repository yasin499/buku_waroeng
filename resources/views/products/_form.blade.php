@php $isNew = ! $product->exists; @endphp
<div class="form-row">
    <div class="field" style="grid-column:1/-1">
        @if ($isNew)
            <label for="product_preset">Pilih produk</label>
            <select class="input" id="product_preset" style="margin-bottom:.5rem">
                <option value="">-- Pilih produk --</option>
                <option value="__new__">+ Barang baru (ketik manual)</option>
            </select>
            <div id="custom_name_wrap" style="{{ old('name') ? '' : 'display:none;' }}">
                <label for="name">Nama barang baru</label>
                <input class="input" id="name" name="name" value="{{ old('name', $product->name) }}" required>
            </div>
        @else
            <label for="name">Nama produk</label>
            <input class="input" id="name" name="name" value="{{ old('name', $product->name) }}" required>
        @endif
        <x-err field="name" />
    </div>
    <div class="field">
        <label for="category_id">Kategori</label>
        <select class="input" id="category_id" name="category_id">
            <option value="">Tanpa kategori</option>
            @foreach ($categories as $c)
                <option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>
            @endforeach
        </select>
        <x-err field="category_id" />
    </div>
    <div class="field">
        <label for="sku">Kode (opsional)</label>
        <input class="input" id="sku" name="sku" value="{{ old('sku', $product->sku) }}">
        <x-err field="sku" />
    </div>
    <div class="field">
        <label for="unit">Satuan</label>
        <input class="input" id="unit" name="unit" value="{{ old('unit', $product->unit) }}" placeholder="pcs, bungkus, liter" required>
        <x-err field="unit" />
    </div>
    <div class="field">
        <label for="buy_price">Harga beli (Rp)</label>
        <input class="input" id="buy_price" name="buy_price" type="number" min="0" value="{{ old('buy_price', $product->buy_price ?? 0) }}" required>
        <x-err field="buy_price" />
    </div>
    <div class="field">
        <label for="sell_price">Harga jual (Rp)</label>
        <input class="input" id="sell_price" name="sell_price" type="number" min="0" value="{{ old('sell_price', $product->sell_price ?? 0) }}" required>
        <x-err field="sell_price" />
    </div>
    <div class="field">
        <label for="min_stock">Batas stok minimum</label>
        <input class="input" id="min_stock" name="min_stock" type="number" min="0" value="{{ old('min_stock', $product->min_stock) }}" required>
        <span class="hint">Produk ditandai menipis bila stok sama dengan atau di bawah angka ini.</span>
        <x-err field="min_stock" />
    </div>
    @if ($isNew)
        <div class="field">
            <label for="stock">Jumlah</label>
            <input class="input" id="stock" name="stock" type="number" min="0" value="{{ old('stock', 0) }}" required>
            <x-err field="stock" />
        </div>
    @endif
</div>
@unless ($isNew)
    <p class="muted" style="margin-top:0">Stok saat ini {{ $product->stock }} {{ $product->unit }}. Ubah stok lewat menu <a href="{{ route('stock.create', ['product_id' => $product->id]) }}">Stok</a> supaya tercatat di riwayat.</p>
@endunless
@if ($isNew)
<script>
document.addEventListener('DOMContentLoaded', function () {
    const presets = [
        { name: 'Beras 5 kg', category: 'Sembako', unit: 'karung', buy: 62000, sell: 68000, min: 5 },
        { name: 'Minyak goreng 1 L', category: 'Sembako', unit: 'botol', buy: 16500, sell: 18500, min: 8 },
        { name: 'Gula pasir 1 kg', category: 'Sembako', unit: 'kg', buy: 15000, sell: 17000, min: 6 },
        { name: 'Telur ayam', category: 'Sembako', unit: 'kg', buy: 26000, sell: 29000, min: 5 },
        { name: 'Mi instan', category: 'Sembako', unit: 'bungkus', buy: 2800, sell: 3500, min: 30 },
        { name: 'Tepung terigu 1 kg', category: 'Sembako', unit: 'kg', buy: 10000, sell: 12000, min: 5 },
        { name: 'Kecap manis', category: 'Sembako', unit: 'botol', buy: 12000, sell: 14500, min: 5 },
        { name: 'Kopi sachet', category: 'Minuman', unit: 'sachet', buy: 1200, sell: 2000, min: 40 },
        { name: 'Teh botol', category: 'Minuman', unit: 'botol', buy: 3500, sell: 5000, min: 12 },
        { name: 'Air mineral 600 ml', category: 'Minuman', unit: 'botol', buy: 2200, sell: 3500, min: 24 },
        { name: 'Susu kental manis', category: 'Minuman', unit: 'kaleng', buy: 11000, sell: 13000, min: 10 },
        { name: 'Keripik singkong', category: 'Jajanan', unit: 'bungkus', buy: 4500, sell: 6500, min: 10 },
        { name: 'Sabun cuci piring', category: 'Kebutuhan rumah', unit: 'botol', buy: 7000, sell: 9500, min: 5 },
        { name: 'Gas LPG 3 kg', category: 'Kebutuhan rumah', unit: 'tabung', buy: 18000, sell: 22000, min: 3 },
    ];

    const select = document.getElementById('product_preset');
    const customWrap = document.getElementById('custom_name_wrap');
    const nameInput = document.getElementById('name');
    const categorySelect = document.getElementById('category_id');
    const unitInput = document.getElementById('unit');
    const buyInput = document.getElementById('buy_price');
    const sellInput = document.getElementById('sell_price');
    const minInput = document.getElementById('min_stock');

    const newOption = select.querySelector('option[value="__new__"]');
    presets.forEach(function (item, idx) {
        const opt = document.createElement('option');
        opt.value = idx;
        opt.textContent = item.name + ' (' + item.unit + ')';
        select.insertBefore(opt, newOption);
    });

    select.addEventListener('change', function () {
        if (this.value === '__new__') {
            customWrap.style.display = '';
            nameInput.value = '';
            nameInput.focus();
            return;
        }
        if (this.value === '') {
            customWrap.style.display = 'none';
            nameInput.value = '';
            return;
        }
        const item = presets[Number(this.value)];
        if (!item) return;

        customWrap.style.display = 'none';
        nameInput.value = item.name;
        unitInput.value = item.unit;
        buyInput.value = item.buy;
        sellInput.value = item.sell;
        minInput.value = item.min;

        for (const opt of categorySelect.options) {
            if (opt.text.trim().toLowerCase() === item.category.toLowerCase()) {
                categorySelect.value = opt.value;
                break;
            }
        }
    });
});
</script>
@endif
