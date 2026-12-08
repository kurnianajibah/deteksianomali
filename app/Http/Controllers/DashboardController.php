<?php

namespace App\Http\Controllers;

use App\Models\DataHarga;
use App\Models\HasilDeteksi;
use App\Models\Komoditas;
use App\Models\Pasar;
use App\Models\RiwayatAnalisis;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'total_komoditas' => Komoditas::count(),
            'total_pasar' => Pasar::count(),
            'total_data_harga' => DataHarga::count(),
            'total_riwayat_deteksi' => RiwayatAnalisis::count(),
            'total_anomali' => HasilDeteksi::where('status_anomali', 'anomali')->count(),
            'belum_diperiksa' => HasilDeteksi::where('status_anomali', 'anomali')->where('status_pemeriksaan', 'belum_diperiksa')->count(),
            'sesuai' => HasilDeteksi::where('status_anomali', 'anomali')->where('status_pemeriksaan', 'sesuai')->count(),
            'perlu_tindak_lanjut' => HasilDeteksi::where('status_anomali', 'anomali')->where('status_pemeriksaan', 'perlu_tindak_lanjut')->count(),
            'total_user' => User::count(),
        ];

        // 5 Deteksi terakhir
        $recentRuns = RiwayatAnalisis::with('user')
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        // 8 Anomali terbaru yang perlu perhatian
        $pendingAnomalies = HasilDeteksi::with(['dataHarga.komoditas', 'dataHarga.pasar', 'riwayatAnalisis'])
            ->where('status_anomali', 'anomali')
            ->where('status_pemeriksaan', 'belum_diperiksa')
            ->orderBy('id', 'desc')
            ->limit(8)
            ->get();

        // 5 Data harga terbaru yang diinput
        $recentPrices = DataHarga::with(['komoditas', 'pasar', 'user'])
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        return view('dashboard.index', compact('user', 'stats', 'recentRuns', 'pendingAnomalies', 'recentPrices'));
    }
}

