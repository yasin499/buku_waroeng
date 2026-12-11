<x-app-layout title="Pengeluaran">
    <x-slot name="header"><div><h1>Pengeluaran</h1><p>Total bulan ini <strong><x-rp :value="$monthTotal" /></strong></p></div></x-slot>

    <div class="grid g-main">
        <div class="card table-wrap">
            <table class="tbl">
                <thead><tr><th>Tanggal</th><th>Kategori</th><th>Keterangan</th><th class="num">Jumlah</th><th></th></tr></thead>
                <tbody>
                @forelse ($expenses as $e)
                    <tr>
                        <td>{{ $e->spent_on->translatedFormat('d M Y') }}</td>
                        <td><span class="badge info">{{ $e->category }}</span></td>
                        <td class="muted">{{ $e->description }}</td>
                        <td class="num"><x-rp :value="$e->amount" /></td>
                        <td class="num">
                            <form method="POST" action="{{ route('expenses.destroy', $e) }}" onsubmit="return confirm('Hapus pengeluaran ini?')">
                                @csrf @method('DELETE')<button class="btn sm danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty">Belum ada pengeluaran tercatat.</td></tr>
                @endforelse
                </tbody>
            </table>
            <div class="mt">{{ $expenses->links() }}</div>
        </div>

        <div class="card">
            <h2>Catat pengeluaran</h2>
            <form method="POST" action="{{ route('expenses.store') }}">
                @csrf
                <div class="field"><label for="spent_on">Tanggal</label>
                    <input class="input" id="spent_on" name="spent_on" type="date" max="{{ today()->toDateString() }}" value="{{ old('spent_on', today()->toDateString()) }}" required><x-err field="spent_on" /></div>
                <div class="field"><label for="category">Kategori</label>
                    <select class="input" id="category" name="category" required>
                        @foreach (\App\Models\Expense::CATEGORIES as $c) <option @selected(old('category') === $c)>{{ $c }}</option> @endforeach
                    </select><x-err field="category" /></div>
                <div class="field"><label for="amount">Jumlah (Rp)</label>
                    <input class="input" id="amount" name="amount" type="number" min="1" value="{{ old('amount') }}" required><x-err field="amount" /></div>
                <div class="field"><label for="description">Keterangan (opsional)</label>
                    <input class="input" id="description" name="description" value="{{ old('description') }}"><x-err field="description" /></div>
                <button class="btn primary">Simpan pengeluaran</button>
            </form>
        </div>
    </div>
</x-app-layout>
