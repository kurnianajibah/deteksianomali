<?php

namespace App\Http\Controllers;

use App\Models\HasilDeteksi;
use App\Models\Komoditas;
use App\Models\Pasar;
use App\Models\RiwayatAnalisis;
use Illuminate\Http\Request;

class RekapitulasiController extends Controller
{
    public function index(Request $request)
    {
        $riwayatList = RiwayatAnalisis::orderBy('id', 'desc')->get();
        $komoditasList = Komoditas::orderBy('nama_bahan')->get();
        $pasarList = Pasar::orderBy('nama_pasar')->get();

        $query = HasilDeteksi::with(['riwayatAnalisis', 'dataHarga.komoditas', 'dataHarga.pasar', 'pemeriksa']);

        if ($request->filled('riwayat_id')) {
            $query->where('riwayat_analisis_id', $request->riwayat_id);
        }

        if ($request->filled('komoditas_id')) {
            $query->whereHas('dataHarga', fn($q) => $q->where('komoditas_id', $request->komoditas_id));
        }

        if ($request->filled('pasar_id')) {
            $query->whereHas('dataHarga', fn($q) => $q->where('pasar_id', $request->pasar_id));
        }

        if ($request->filled('status_anomali') && $request->status_anomali !== 'semua') {
            $query->where('status_anomali', $request->status_anomali);
        }

        if ($request->filled('status_pemeriksaan') && $request->status_pemeriksaan !== 'semua') {
            $query->where('status_pemeriksaan', $request->status_pemeriksaan);
        }

        if ($request->filled('start_date')) {
            $query->whereHas('dataHarga', fn($q) => $q->whereDate('tanggal', '>=', $request->start_date));
        }

        if ($request->filled('end_date')) {
            $query->whereHas('dataHarga', fn($q) => $q->whereDate('tanggal', '<=', $request->end_date));
        }

        // Statistik agregat berdasarkan filter yang diterapkan
        $statsQuery = clone $query;
        $totalItem = $statsQuery->count();
        $totalAnomali = (clone $query)->where('status_anomali', 'anomali')->count();
        $totalSesuai = (clone $query)->where('status_pemeriksaan', 'sesuai')->count();
        $totalPerluTindakLanjut = (clone $query)->where('status_pemeriksaan', 'perlu_tindak_lanjut')->count();
        $totalBelumDiperiksa = (clone $query)->where('status_anomali', 'anomali')->where('status_pemeriksaan', 'belum_diperiksa')->count();

        $hasilList = $query->orderBy('id', 'desc')->paginate(30)->withQueryString();

        return view('rekapitulasi.index', compact(
            'hasilList',
            'riwayatList',
            'komoditasList',
            'pasarList',
            'totalItem',
            'totalAnomali',
            'totalSesuai',
            'totalPerluTindakLanjut',
            'totalBelumDiperiksa'
        ));
    }
}

