<x-app-layout title="Ringkasan">
    <x-slot name="header">
        <div>
            <h1>Ringkasan usaha</h1>
            <p>{{ today()->translatedFormat('l, d F Y') }}</p>
        </div>
        <a href="{{ route('sales.create') }}" class="btn primary">Catat penjualan</a>
    </x-slot>

    <style>
        .stat-head { display:flex; align-items:center; justify-content:space-between; gap:6px; }
        .info-tip { position:relative; display:inline-flex; align-items:center; }
        .info-btn {
            width:18px; height:18px; border-radius:999px; border:1px solid #cbd5e1;
            background:#f8fafc; color:#475569; font-size:11px; font-weight:700;
            line-height:1; cursor:pointer; display:inline-flex; align-items:center; justify-content:center;
        }
        .info-pop {
            display:none; position:absolute; right:0; top:24px; z-index:20; width:240px;
            background:#0f172a; color:#f8fafc; font-size:12px; line-height:1.45;
            padding:10px 12px; border-radius:8px; box-shadow:0 8px 20px rgba(15,23,42,.22);
        }
        .info-tip:hover .info-pop,
        .info-tip:focus-within .info-pop { display:block; }
        .period-bar { display:flex; align-items:center; justify-content:space-between; gap:12px; margin-bottom:12px; flex-wrap:wrap; }
        .period-tabs { display:inline-flex; gap:6px; background:#f1f5f9; padding:4px; border-radius:8px; }
        .period-tab {
            border:0; background:transparent; color:#475569; font-size:13px; font-weight:600;
            padding:6px 12px; border-radius:6px; cursor:pointer;
        }
        .period-tab.active { background:#17407A; color:#fff; }
    </style>

    <div class="period-bar">
        <div class="muted" style="font-size:13px">Filter ringkasan: <strong id="period-label">Hari ini</strong></div>
        <div class="period-tabs" role="tablist" aria-label="Filter periode ringkasan">
            <button type="button" class="period-tab active" data-period="daily">Harian</button>
            <button type="button" class="period-tab" data-period="weekly">Mingguan</button>
            <button type="button" class="period-tab" data-period="monthly">Bulanan</button>
            <button type="button" class="period-tab" data-period="yearly">Tahunan</button>
        </div>
    </div>

    <div class="grid g3">
        <div class="card stat">
            <div class="stat-head">
                <div class="lab">Penjualan</div>
                <span class="info-tip">
                    <button type="button" class="info-btn" aria-label="Info penjualan">?</button>
                    <span class="info-pop">Total uang masuk dari semua transaksi penjualan sesuai periode yang dipilih (harian, mingguan, bulanan, atau tahunan).</span>
                </span>
            </div>
            <div class="big" id="stat-sales"><x-rp :value="$todayTotals['sales']" /></div>
            <div class="sub"><span class="period-sub">hari ini</span> &middot; bulan ini <x-rp :value="$monthTotals['sales']" /></div>
        </div>
        <div class="card stat out">
            <div class="stat-head">
                <div class="lab">Pengeluaran</div>
                <span class="info-tip">
                    <button type="button" class="info-btn" aria-label="Info pengeluaran">?</button>
                    <span class="info-pop">Total biaya yang dicatat di menu Pengeluaran sesuai periode yang dipilih (kulakan, listrik, air, gas, transport, dll).</span>
                </span>
            </div>
            <div class="big" id="stat-expenses"><x-rp :value="$todayTotals['expenses']" /></div>
            <div class="sub"><span class="period-sub">hari ini</span> &middot; bulan ini <x-rp :value="$monthTotals['expenses']" /></div>
        </div>
        <div class="card stat profit">
            <div class="stat-head">
                <div class="lab">Estimasi laba</div>
                <span class="info-tip">
                    <button type="button" class="info-btn" aria-label="Info estimasi laba">?</button>
                    <span class="info-pop">Perkiraan untung bersih: <strong>Penjualan &minus; Pengeluaran</strong> pada periode yang dipilih.</span>
                </span>
            </div>
            <div class="big" id="stat-profit"><x-rp :value="$todayTotals['profit']" /></div>
            <div class="sub"><span class="period-sub">hari ini</span> &middot; bulan ini <x-rp :value="$monthTotals['profit']" /></div>
        </div>
    </div>

    <div class="grid g-main mt">
        <div class="card">
            <h2>Penjualan 14 hari terakhir</h2>
            <div style="position:relative;height:260px"><canvas id="trend" aria-label="Grafik penjualan 14 hari terakhir"></canvas></div>
        </div>

        <div class="card {{ $lowStockCount ? 'alert-low' : '' }}">
            <h2>
                Stok menipis
                @if ($lowStockCount) <span class="count-pill">{{ $lowStockCount }}</span> @endif
            </h2>
            @forelse ($lowStock as $p)
                <div class="list-row">
                    <a href="{{ route('products.show', $p) }}">{{ $p->name }}</a>
                    <span><span class="badge low">{{ $p->stock }} {{ $p->unit }}</span>
                        <span class="muted" style="font-size:12px">min. {{ $p->min_stock }}</span></span>
                </div>
            @empty
                <p class="empty">Semua stok masih aman.</p>
            @endforelse
            @if ($lowStockCount)
                <p style="margin:12px 0 0"><a href="{{ route('products.index', ['filter' => 'low']) }}" class="btn sm danger">Lihat semua produk menipis</a></p>
            @endif
        </div>
    </div>

    <div class="grid g2 mt">
        <div class="card">
            <h2>Produk terlaris bulan ini</h2>
            @forelse ($topProducts as $row)
                <div class="list-row">
                    <span>{{ $row->product_name }}</span>
                    <span><strong>{{ number_format($row->qty, 0, ',', '.') }}</strong> terjual
                        <span class="muted">&middot; <x-rp :value="$row->revenue" /></span></span>
                </div>
            @empty
                <p class="empty">Belum ada penjualan bulan ini.</p>
            @endforelse
        </div>

        <div class="card">
            <h2>Transaksi terbaru</h2>
            @forelse ($recentSales as $s)
                <div class="list-row">
                    <a href="{{ route('sales.show', $s) }}">#{{ $s->id }} &middot; {{ $s->sold_on->translatedFormat('d M') }}</a>
                    <span><span class="muted">{{ $s->items_count }} jenis barang</span> &nbsp; <strong><x-rp :value="$s->total" /></strong></span>
                </div>
            @empty
                <p class="empty">Belum ada transaksi. <a href="{{ route('sales.create') }}">Catat penjualan pertama</a>.</p>
            @endforelse
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        const s = @js($series);
        const rp = n => (n < 0 ? '-Rp' : 'Rp') + new Intl.NumberFormat('id-ID').format(Math.abs(n));
        const periodData = @js([
            'daily' => ['label' => 'Hari ini', 'sub' => 'hari ini', 'data' => $todayTotals],
            'weekly' => ['label' => 'Minggu ini', 'sub' => 'minggu ini', 'data' => $weekTotals],
            'monthly' => ['label' => 'Bulan ini', 'sub' => 'bulan ini', 'data' => $monthTotals],
            'yearly' => ['label' => 'Tahun ini', 'sub' => 'tahun ini', 'data' => $yearTotals],
        ]);
        document.querySelectorAll('.period-tab').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.period-tab').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const p = periodData[btn.dataset.period];
                document.getElementById('period-label').textContent = p.label;
                document.getElementById('stat-sales').textContent = rp(p.data.sales);
                document.getElementById('stat-expenses').textContent = rp(p.data.expenses);
                document.getElementById('stat-profit').textContent = rp(p.data.profit);
                document.querySelectorAll('.period-sub').forEach(el => { el.textContent = p.sub; });
            });
        });
        new Chart(document.getElementById('trend'), {
            type: 'line',
            data: { labels: s.labels, datasets: [{
                label: 'Penjualan', data: s.sales, borderColor: '#17407A', backgroundColor: 'rgba(23,64,122,.12)',
                fill: true, tension: .3, pointRadius: 3
            }]},
            options: {
                responsive: true, maintainAspectRatio: false,
                plugins: { legend: { display: false }, tooltip: { callbacks: { label: c => rp(c.parsed.y) } } },
                scales: { y: { beginAtZero: true, ticks: { callback: v => rp(v) } }, x: { grid: { display: false } } }
            }
        });
    </script>
</x-app-layout>
