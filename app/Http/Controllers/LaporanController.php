<?php

namespace App\Http\Controllers;

use App\Exports\PenjualanExport;
use App\Http\Requests\LaporanRequest;
use App\Models\ItemPesanan;
use App\Models\Pesanan;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;

class LaporanController extends Controller
{
    public function index(LaporanRequest $request)
    {
        $dari = $request->dari();
        $sampai = $request->sampai();
        $pesanan = Pesanan::terjual($dari, $sampai);

        $terlaris = ItemPesanan::whereIn('pesanan_id', (clone $pesanan)->select('id'))
            ->selectRaw('judul, SUM(jumlah) as terjual')
            ->groupBy('judul')
            ->orderByDesc('terjual')
            ->orderBy('judul')
            ->get();

        $perBulan = $this->omzetPerBulan($pesanan, $dari, $sampai);

        return view('laporan', [
            'dari' => $dari,
            'sampai' => $sampai,
            'angka' => [
                'Omzet' => 'Rp'.number_format((clone $pesanan)->sum('total'), 0, ',', '.'),
                'Pesanan' => (clone $pesanan)->count(),
                'Buku terjual' => $terlaris->sum('terjual'),
            ],
            'label' => array_keys($perBulan),
            'omzet' => array_values($perBulan),
            'terlaris' => $terlaris->take(5),
        ]);
    }

    public function excel(LaporanRequest $request)
    {
        $dari = $request->dari();
        $sampai = $request->sampai();

        return Excel::download(
            new PenjualanExport($dari, $sampai),
            "penjualan-{$dari->format('Y-m-d')}-sampai-{$sampai->format('Y-m-d')}.xlsx",
        );
    }

    private function omzetPerBulan($pesanan, Carbon $dari, Carbon $sampai): array
    {
        $perHari = (clone $pesanan)
            ->selectRaw('DATE(created_at) as tanggal, SUM(total) as omzet')
            ->groupBy('tanggal')
            ->toBase()
            ->get();

        $hasil = [];

        for ($bulan = $dari->copy()->startOfMonth(); $bulan->lte($sampai); $bulan->addMonth()) {
            $hasil[$bulan->translatedFormat('M Y')] = (int) $perHari
                ->filter(fn ($baris) => str_starts_with($baris->tanggal, $bulan->format('Y-m')))
                ->sum('omzet');
        }

        return $hasil;
    }
}
