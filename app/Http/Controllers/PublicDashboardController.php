<?php

namespace App\Http\Controllers;

use App\Models\DataHarga;
use App\Models\Komoditas;
use App\Models\Pasar;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PublicDashboardController extends Controller
{
    public function index(Request $request)
    {
        $komoditasList = Komoditas::orderBy('nama_bahan')->get();
        $selectedKomoditasId = $request->get('komoditas_id', $komoditasList->first()?->id);
        
        $selectedKomoditas = $komoditasList->firstWhere('id', $selectedKomoditasId) ?? $komoditasList->first();

        // Rentang tanggal default: 30 hari terakhir
        $defaultStartDate = Carbon::now()->subDays(30)->format('Y-m-d');
        $defaultEndDate = Carbon::now()->format('Y-m-d');

        $startDate = $request->get('start_date', $defaultStartDate);
        $endDate = $request->get('end_date', $defaultEndDate);

        // Ambil data harga untuk komoditas terpilih
        $dataHargaQuery = DataHarga::with(['pasar', 'komoditas'])
            ->when($selectedKomoditas, function ($q) use ($selectedKomoditas) {
                $q->where('komoditas_id', $selectedKomoditas->id);
            })
            ->whereBetween('tanggal', [$startDate, $endDate])
            ->orderBy('tanggal', 'asc');

        $dataHarga = $dataHargaQuery->get();

        // Pasar yang memiliki data pada komoditas terpilih
        $pasarList = Pasar::orderBy('nama_pasar')->get();

        // Bentuk data untuk Line Chart:
        // Sumbu X: Daftar tanggal unik
        $uniqueDates = $dataHarga->pluck('tanggal')->map(fn($d) => $d->format('Y-m-d'))->unique()->values()->all();

        // Datasets per pasar
        $lineDatasets = [];
        $colorPalette = [
            '#0d6efd', '#198754', '#dc3545', '#fd7e14', '#6f42c1', 
            '#20c997', '#0dcaf0', '#d63384', '#6610f2', '#ffc107'
        ];

        $pasarAvg = [];

        foreach ($pasarList as $idx => $pasar) {
            $pricesByDate = [];
            $pasarPrices = $dataHarga->where('pasar_id', $pasar->id);
            
            if ($pasarPrices->count() > 0) {
                $pasarAvg[$pasar->nama_pasar] = round($pasarPrices->avg('harga'), 0);
            }

            foreach ($uniqueDates as $tgl) {
                $item = $pasarPrices->first(fn($d) => $d->tanggal->format('Y-m-d') === $tgl);
                $pricesByDate[] = $item ? (float) $item->harga : null;
            }

            // Sertakan pasar jika ada datanya
            if ($pasarPrices->count() > 0) {
                $color = $colorPalette[$idx % count($colorPalette)];
                $lineDatasets[] = [
                    'label' => $pasar->nama_pasar,
                    'data' => $pricesByDate,
                    'borderColor' => $color,
                    'backgroundColor' => $color,
                    'fill' => false,
                    'tension' => 0.2,
                    'spanGaps' => true,
                ];
            }
        }

        // Data untuk Bar Chart: Rata-rata harga komoditas terpilih per pasar
        $barLabels = array_keys($pasarAvg);
        $barValues = array_values($pasarAvg);

        // Statistik ringkasan publik
        $totalPasarAktif = count($pasarAvg);
        $minPrice = $dataHarga->min('harga');
        $maxPrice = $dataHarga->max('harga');
        $avgPrice = round($dataHarga->avg('harga') ?: 0, 0);

        // Data harga terbaru per pasar
        $latestPrices = collect();
        if ($selectedKomoditas) {
            $latestPrices = DataHarga::with('pasar')
                ->where('komoditas_id', $selectedKomoditas->id)
                ->whereIn('id', function ($query) use ($selectedKomoditas) {
                    $query->selectRaw('MAX(id)')
                        ->from('data_harga')
                        ->where('komoditas_id', $selectedKomoditas->id)
                        ->groupBy('pasar_id');
                })
                ->orderBy('harga', 'asc')
                ->get();
        }

        return view('public.index', compact(
            'komoditasList',
            'selectedKomoditas',
            'startDate',
            'endDate',
            'uniqueDates',
            'lineDatasets',
            'barLabels',
            'barValues',
            'totalPasarAktif',
            'minPrice',
            'maxPrice',
            'avgPrice',
            'latestPrices'
        ));
    }
}

