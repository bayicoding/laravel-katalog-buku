<?php

namespace App\Enums;

enum StatusPesanan: string
{
    case Menunggu = 'menunggu';
    case Dibayar = 'dibayar';
    case Dikirim = 'dikirim';
    case Selesai = 'selesai';
    case Batal = 'batal';

    public function label(): string
    {
        return match ($this) {
            self::Menunggu => 'Menunggu pembayaran',
            self::Dibayar => 'Sudah dibayar',
            self::Dikirim => 'Dalam pengiriman',
            self::Selesai => 'Selesai',
            self::Batal => 'Dibatalkan',
        };
    }

    public function warna(): string
    {
        return match ($this) {
            self::Menunggu => 'warning',
            self::Dibayar => 'info',
            self::Dikirim => 'primary',
            self::Selesai => 'success',
            self::Batal => 'secondary',
        };
    }

    public function berikutnya(): ?self
    {
        return match ($this) {
            self::Menunggu => self::Dibayar,
            self::Dibayar => self::Dikirim,
            self::Dikirim => self::Selesai,
            default => null,
        };
    }
}
