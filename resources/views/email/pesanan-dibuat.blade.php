<x-mail::message>
# Terima kasih, {{ $pesanan->nama_penerima }}!

Pesanan **{{ $pesanan->nomor }}** sudah kami terima.

<x-mail::table>
| Buku | Jumlah | Subtotal |
| :--- | :----: | -------: |
@foreach ($pesanan->items as $item)
| {{ $item->judul }} | {{ $item->jumlah }} | Rp{{ number_format($item->subtotal(), 0, ',', '.') }} |
@endforeach
| **Total** | | **Rp{{ number_format($pesanan->total, 0, ',', '.') }}** |
</x-mail::table>

Transfer ke Bank Contoh 000-111-222, lalu tulis {{ $pesanan->nomor }} di catatan transfer.

<x-mail::button :url="route('pesanan.show', $pesanan)">
Lihat pesanan
</x-mail::button>

Salam,<br>
{{ config('app.name') }}
</x-mail::message>
