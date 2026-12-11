<x-app-layout title="Tambah produk">
    <x-slot name="header"><div><h1>Tambah produk</h1></div></x-slot>
    <div class="card" style="max-width:760px">
        <form method="POST" action="{{ route('products.store') }}">
            @csrf
            @include('products._form')
            <button class="btn primary">Simpan produk</button>
            <a href="{{ route('products.index') }}" class="btn">Batal</a>
        </form>
    </div>
</x-app-layout>
