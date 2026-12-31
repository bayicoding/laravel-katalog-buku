<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Invoice {{ $pesanan->nomor }}</title>
    <style>
        @page { margin: 40px 48px; }
        body { font-family: Helvetica, sans-serif; font-size: 12px; color: #222; }
        table { width: 100%; border-collapse: collapse; }
        .kepala td { vertical-align: top; padding-bottom: 24px; }
        .toko { font-size: 22px; font-weight: bold; color: #0d6efd; }
        .kanan { text-align: right; }
        .isi th { background: #0d6efd; color: #fff; text-align: left; padding: 8px; }
        .isi td { padding: 8px; border-bottom: 1px solid #ddd; }
        .isi .kanan { text-align: right; }
        .total td { font-size: 14px; font-weight: bold; border-bottom: 0; }
        .kaki { margin-top: 32px; color: #666; }
    </style>
</head>
<body>
    <table class="kepala">
        <tr>
            <td>
                <span class="toko">{{ config('app.name') }}</span><br>
                Invoice {{ $pesanan->nomor }}<br>
                {{ $pesanan->created_at->translatedFormat('j F Y') }}
            </td>
            <td class="kanan">
                <strong>{{ $pesanan->nama_penerima }}</strong><br>
                {{ $pesanan->telepon }}<br>
                {!! nl2br(e($pesanan->alamat)) !!}
            </td>
        </tr>
    </table>

    <table class="isi">
        <tr>
            <th>Buku</th>
            <th class="kanan">Harga</th>
            <th class="kanan">Jumlah</th>
            <th class="kanan">Subtotal</th>
        </tr>
        @foreach ($pesanan->items as $item)
            <tr>
                <td>{{ $item->judul }}</td>
                <td class="kanan">Rp{{ number_format($item->harga, 0, ',', '.') }}</td>
                <td class="kanan">{{ $item->jumlah }}</td>
                <td class="kanan">Rp{{ number_format($item->subtotal(), 0, ',', '.') }}</td>
            </tr>
        @endforeach
        <tr class="total">
            <td colspan="3" class="kanan">Total</td>
            <td class="kanan">Rp{{ number_format($pesanan->total, 0, ',', '.') }}</td>
        </tr>
    </table>

    <p class="kaki">Status saat dicetak: {{ $pesanan->status->label() }}. Terima kasih sudah berbelanja.</p>
</body>
</html>
