<?php

namespace App\Exports;

use App\Models\Pesanan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Columns\DateTime;
use Maatwebsite\Excel\Columns\Number;
use Maatwebsite\Excel\Columns\Price;
use Maatwebsite\Excel\Columns\Text;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithColumns;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PenjualanExport implements FromQuery, ShouldAutoSize, WithColumns, WithStyles
{
    public function __construct(private Carbon $dari, private Carbon $sampai) {}

    public function query(): Builder
    {
        return Pesanan::terjual($this->dari, $this->sampai)
            ->with('user')
            ->withSum('items', 'jumlah')
            ->orderBy('created_at')
            ->orderBy('id');
    }

    public function columns(): array
    {
        return [
            Text::make('Nomor', fn ($pesanan) => $pesanan->nomor),
            DateTime::make('Tanggal', 'created_at')->format('dd/mm/yyyy hh:mm'),
            Text::make('Pembeli', fn ($pesanan) => $pesanan->user->name),
            Text::make('Status', fn ($pesanan) => $pesanan->status->label()),
            Number::make('Jumlah buku', 'items_sum_jumlah'),
            Price::make('Total', 'total')->format('"Rp"#,##0'),
        ];
    }

    public function styles(Worksheet $sheet): ?array
    {
        return [1 => ['font' => ['bold' => true]]];
    }
}
