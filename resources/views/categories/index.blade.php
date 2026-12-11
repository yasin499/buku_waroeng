<x-app-layout title="Kategori">
    <x-slot name="header"><div><h1>Kategori</h1><p>Kelompokkan produk agar mudah dicari.</p></div></x-slot>

    <div class="grid g-main">
        <div class="card">
            @forelse ($categories as $c)
                <div class="list-row" style="align-items:center">
                    <span><strong>{{ $c->name }}</strong> <span class="muted">&middot; {{ $c->products_count }} produk</span></span>
                    <span style="display:flex;gap:6px">
                        <a href="{{ route('categories.edit', $c) }}" class="btn sm">Ubah</a>
                        <form method="POST" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori {{ $c->name }}? Produknya tidak ikut terhapus.')">
                            @csrf @method('DELETE')
                            <button class="btn sm danger">Hapus</button>
                        </form>
                    </span>
                </div>
            @empty
                <p class="empty">Belum ada kategori. Tambahkan yang pertama di samping.</p>
            @endforelse
        </div>

        <div class="card">
            <h2>Tambah kategori</h2>
            <form method="POST" action="{{ route('categories.store') }}">
                @csrf
                <div class="field">
                    <label for="name">Nama kategori</label>
                    <input class="input" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Sembako" required>
                    <x-err field="name" />
                </div>
                <button class="btn primary">Simpan kategori</button>
            </form>
        </div>
    </div>
</x-app-layout>
