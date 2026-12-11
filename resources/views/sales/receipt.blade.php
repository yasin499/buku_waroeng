<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk #{{ $sale->id }} - {{ auth()->user()->name ?? 'BukuWaroeng' }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Courier New', Courier, monospace;
            background: #f3f4f6;
            color: #111827;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .actions {
            margin-bottom: 16px;
            display: flex;
            gap: 8px;
        }
        .btn {
            font-family: system-ui, -apple-system, sans-serif;
            font-size: 14px;
            padding: 8px 16px;
            border-radius: 6px;
            border: 1px solid #d1d5db;
            background: #fff;
            color: #111827;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-primary {
            background: #1e3a8a;
            color: #fff;
            border-color: #1e3a8a;
        }
        .receipt {
            width: 300px;
            background: #fff;
            padding: 16px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            font-size: 13px;
            line-height: 1.4;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .bold { font-weight: bold; }
        .divider {
            border-top: 1px dashed #9ca3af;
            margin: 10px 0;
        }
        .row {
            display: flex;
            justify-content: space-between;
            gap: 8px;
        }
        .item { margin-bottom: 6px; }
        .item-sub {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: #374151;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
            }
            .actions { display: none; }
            .receipt {
                width: 100%;
                max-width: 80mm;
                box-shadow: none;
                padding: 0;
            }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="actions">
        <button type="button" class="btn btn-primary" onclick="window.print()">Cetak Struk</button>
        <a href="{{ route('sales.show', $sale) }}" class="btn">Kembali</a>
    </div>

    <div class="receipt">
        <div class="center">
            <div class="bold" style="font-size:15px;">{{ auth()->user()->name ?? 'BukuWaroeng' }}</div>
            <div style="font-size:11px;color:#4b5563;">Struk Penjualan #{{ $sale->id }}</div>
            <div style="font-size:11px;color:#4b5563;">{{ $sale->sold_on->translatedFormat('d/m/Y') }}</div>
        </div>

        <div class="divider"></div>

        @foreach ($sale->items as $item)
            <div class="item">
                <div class="bold">{{ $item->product_name }}</div>
                <div class="item-sub">
                    <span>{{ $item->quantity }} x Rp {{ number_format($item->unit_price, 0, ',', '.') }}</span>
                    <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
            </div>
        @endforeach

        <div class="divider"></div>

        <div class="row bold" style="font-size:14px;">
            <span>TOTAL</span>
            <span>Rp {{ number_format($sale->total, 0, ',', '.') }}</span>
        </div>

        @if ($sale->note)
            <div class="divider"></div>
            <div style="font-size:11px;">Catatan: {{ $sale->note }}</div>
        @endif

        <div class="divider"></div>
        <div class="center" style="font-size:11px;color:#4b5563;">
            Terima kasih telah berbelanja!
        </div>
    </div>
</body>
</html>
