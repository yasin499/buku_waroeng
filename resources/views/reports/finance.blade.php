<x-app-layout title="Laporan keuangan">
    <x-slot name="header"><div><h1>Laporan</h1><p>{{ $from->translatedFormat('d M Y') }} sampai {{ $to->translatedFormat('d M Y') }}</p></div></x-slot>
    @include('reports._filter')

    <div class="grid g3">
        <div class="card stat"><div class="lab">Pemasukan</div><div class="big"><x-rp :value="$totals['sales']" /></div></div>
        <div class="card stat out"><div class="lab">Pengeluaran</div><div class="big"><x-rp :value="$totals['expenses']" /></div></div>
        <div class="card stat profit"><div class="lab">Estimasi laba</div><div class="big"><x-rp :value="$totals['profit']" /></div>
            <div class="sub">pemasukan dikurangi pengeluaran</div></div>
    </div>

    <div class="grid g-main mt">
        <div class="card">
            <h2>Pemasukan dan pengeluaran per hari</h2>
            <div style="position:relative;height:280px"><canvas id="cmp" aria-label="Grafik pemasukan dan pengeluaran per hari"></canvas></div>
        </div>
        <div class="card">
            <h2>Pengeluaran per kategori</h2>
            @forelse ($byCategory as $row)
                <div class="list-row"><span>{{ $row->category }}</span><strong><x-rp :value="$row->total" /></strong></div>
            @empty
                <p class="empty">Tidak ada pengeluaran pada periode ini.</p>
            @endforelse
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        const s = @js($series);
        const rp = n => 'Rp' + new Intl.NumberFormat('id-ID').format(n);
        new Chart(document.getElementById('cmp'), {
            type: 'bar',
            data: { labels: s.labels, datasets: [
                { label: 'Pemasukan', data: s.sales, backgroundColor: '#17407A' },
                { label: 'Pengeluaran', data: s.expenses, backgroundColor: '#D6372B' },
            ]},
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { tooltip: { callbacks: { label: c => c.dataset.label + ': ' + rp(c.parsed.y) } } },
                scales: { y: { beginAtZero: true, ticks: { callback: v => rp(v) } }, x: { grid: { display: false } } }
            }
        });
    </script>
</x-app-layout>
