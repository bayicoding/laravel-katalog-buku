<x-mail::message>
# Bukumu sedang di jalan!

Pesanan **{{ $pesanan->nomor }}** sudah kami serahkan ke kurir. Tujuannya:

<x-mail::panel>
{{ $pesanan->nama_penerima }}, {{ $pesanan->telepon }}<br>
{{ $pesanan->alamat }}
</x-mail::panel>

<x-mail::button :url="route('pesanan.show', $pesanan)">
Lihat pesanan
</x-mail::button>

Salam,<br>
{{ config('app.name') }}
</x-mail::message>
