<x-app-layout title="Ubah kategori">
    <x-slot name="header"><div><h1>Ubah kategori</h1></div></x-slot>
    <div class="card" style="max-width:480px">
        <form method="POST" action="{{ route('categories.update', $category) }}">
            @csrf @method('PUT')
            <div class="field">
                <label for="name">Nama kategori</label>
                <input class="input" id="name" name="name" value="{{ old('name', $category->name) }}" required>
                <x-err field="name" />
            </div>
            <button class="btn primary">Simpan perubahan</button>
            <a href="{{ route('categories.index') }}" class="btn">Batal</a>
        </form>
    </div>
</x-app-layout>
