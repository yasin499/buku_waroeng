<div class="tabs">
    <a href="{{ route('reports.finance', request()->query()) }}" class="{{ request()->routeIs('reports.finance') ? 'on' : '' }}">Keuangan</a>
    <a href="{{ route('reports.sales', request()->query()) }}" class="{{ request()->routeIs('reports.sales') ? 'on' : '' }}">Penjualan</a>
    <a href="{{ route('reports.stock', request()->query()) }}" class="{{ request()->routeIs('reports.stock') ? 'on' : '' }}">Stok</a>
</div>
<form method="GET" class="filter">
    <div class="field"><label for="from">Dari tanggal</label><input class="input" id="from" name="from" type="date" value="{{ $from->toDateString() }}"></div>
    <div class="field"><label for="to">Sampai tanggal</label><input class="input" id="to" name="to" type="date" value="{{ $to->toDateString() }}"></div>
    <button class="btn primary">Tampilkan</button>
    <a class="btn" href="{{ url()->current() }}?from={{ today()->startOfMonth()->toDateString() }}&to={{ today()->toDateString() }}">Bulan ini</a>
    <a class="btn" href="{{ url()->current() }}?from={{ today()->subDays(6)->toDateString() }}&to={{ today()->toDateString() }}">7 hari</a>
</form>
