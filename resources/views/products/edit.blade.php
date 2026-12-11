<x-app-layout title="Ubah produk">
    <x-slot name="header"><div><h1>Ubah produk</h1><p>{{ $product->name }}</p></div></x-slot>
    <div class="card" style="max-width:760px">
        <form method="POST" action="{{ route('products.update', $product) }}">
            @csrf @method('PUT')
            @include('products._form')
            <button class="btn primary">Simpan perubahan</button>
            <a href="{{ route('products.show', $product) }}" class="btn">Batal</a>
        </form>
        <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Yakin ingin menghapus produk ini?')" style="margin-top:1rem;padding-top:1rem;border-top:1px solid #e5e7eb;">
            @csrf @method('DELETE')
            <button class="btn" style="color:#b91c1c;border-color:#fca5a5;">Hapus produk</button>
        </form>
    </div>
</x-app-layout>
