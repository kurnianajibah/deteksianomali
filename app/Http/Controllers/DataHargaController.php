<?php

namespace App\Http\Controllers;

use App\Models\DataHarga;
use App\Models\Komoditas;
use App\Models\Pasar;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DataHargaController extends Controller
{
    public function index(Request $request)
    {
        $komoditasList = Komoditas::orderBy('nama_bahan')->get();
        $pasarList = Pasar::orderBy('nama_pasar')->get();

        $query = DataHarga::with(['komoditas', 'pasar', 'user']);

        if ($request->filled('komoditas_id')) {
            $query->where('komoditas_id', $request->komoditas_id);
        }

        if ($request->filled('pasar_id')) {
            $query->where('pasar_id', $request->pasar_id);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('tanggal', '<=', $request->end_date);
        }

        $dataHarga = $query->orderBy('tanggal', 'desc')->orderBy('komoditas_id')->paginate(20)->withQueryString();

        return view('data-harga.index', compact('dataHarga', 'komoditasList', 'pasarList'));
    }

    public function edit(DataHarga $dataHarga)
    {
        $komoditasList = Komoditas::orderBy('nama_bahan')->get();
        $pasarList = Pasar::orderBy('nama_pasar')->get();

        return view('data-harga.edit', compact('dataHarga', 'komoditasList', 'pasarList'));
    }

    public function update(Request $request, DataHarga $dataHarga)
    {
        // Harga TIDAK bisa diubah di sini. Perubahan harga dilakukan lewat koreksi
        // pada halaman hasil deteksi agar tercatat beserta alasannya.
        $validated = $request->validate([
            'komoditas_id' => ['required', 'exists:komoditas,id'],
            'pasar_id' => ['required', 'exists:pasar,id'],
            'tanggal' => ['required', 'date'],
            'sumber_data' => ['nullable', 'string', 'max:100'],
        ]);

        // withTrashed: index unik database tetap menghitung data yang sudah di-soft delete
        $bentrok = DataHarga::withTrashed()
            ->where('komoditas_id', $validated['komoditas_id'])
            ->where('pasar_id', $validated['pasar_id'])
            ->whereDate('tanggal', $validated['tanggal'])
            ->where('id', '!=', $dataHarga->id)
            ->first();

        if ($bentrok) {
            $pesan = $bentrok->trashed()
                ? 'Kombinasi komoditas, pasar, dan tanggal tersebut pernah ada dan sudah dihapus. Pulihkan lewat impor Excel atau gunakan kombinasi lain.'
                : 'Data harga untuk komoditas, pasar, dan tanggal tersebut sudah terdaftar pada rekaman lain.';

            return back()->withInput()->with('error', $pesan);
        }

        $kunciBerubah = $dataHarga->komoditas_id != $validated['komoditas_id']
            || $dataHarga->pasar_id != $validated['pasar_id']
            || $dataHarga->tanggal->format('Y-m-d') !== Carbon::parse($validated['tanggal'])->format('Y-m-d');

        $dataHarga->update($validated);

        $pesan = 'Data harga berhasil diperbarui.';
        if ($kunciBerubah) {
            $pesan .= ' Komoditas, pasar, atau tanggal berubah, jalankan ulang deteksi agar hasilnya sesuai data terbaru.';
        }

        return redirect()->route('data-harga.index')->with('success', $pesan);
    }

    public function destroy(Request $request, DataHarga $dataHarga)
    {
        $validated = $request->validate([
            'alasan_hapus' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'alasan_hapus.required' => 'Alasan penghapusan wajib diisi.',
            'alasan_hapus.min' => 'Alasan penghapusan minimal 5 karakter.',
        ]);

        DB::transaction(function () use ($dataHarga, $validated) {
            $dataHarga->forceFill([
                'alasan_hapus' => $validated['alasan_hapus'],
                'dihapus_oleh' => Auth::id(),
            ])->save();

            $dataHarga->delete(); // soft delete
        });

        return redirect()->route('data-harga.index')
            ->with('success', 'Data harga berhasil dihapus. Jalankan ulang deteksi agar hasilnya sesuai data terbaru.');
    }

    public function upload()
    {
        return view('data-harga.upload');
    }

    /**
     * Memproses impor berkas Excel harga bahan pokok
     */
    public function importExcel(Request $request)
    {
        $request->validate([
            'file_excel' => ['required', 'file', 'mimes:xlsx,xls', 'max:10240'], // Maks 10MB
        ], [
            'file_excel.required' => 'Pilih berkas Excel (.xlsx / .xls) untuk diunggah.',
            'file_excel.mimes' => 'Format berkas harus berekstensi .xlsx atau .xls.',
            'file_excel.max' => 'Ukuran berkas tidak boleh melebihi 10MB.',
        ]);

        $file = $request->file('file_excel');

        try {
            $spreadsheet = IOFactory::load($file->getRealPath());
            $sheet = $spreadsheet->getActiveSheet();
            $rows = $sheet->toArray(null, true, true, true);

            if (count($rows) < 2) {
                return back()->with('error', 'Berkas Excel kosong atau tidak memiliki baris data.');
            }

            // Identifikasi baris header (baris 1)
            $headerRow = array_shift($rows);

            // Petakan kolom
            $colMap = [
                'komoditas' => null,
                'pasar' => null,
                'tanggal' => null,
                'harga' => null,
                'sumber' => null,
            ];

            foreach ($headerRow as $colLetter => $val) {
                $cleaned = strtolower(trim((string)$val));
                if (in_array($cleaned, ['komoditas', 'nama komoditas', 'nama bahan', 'bahan pokok'])) {
                    $colMap['komoditas'] = $colLetter;
                } elseif (in_array($cleaned, ['pasar', 'nama pasar', 'lokasi pasar', 'pasar survei'])) {
                    $colMap['pasar'] = $colLetter;
                } elseif (in_array($cleaned, ['tanggal', 'tgl', 'date', 'periode'])) {
                    $colMap['tanggal'] = $colLetter;
                } elseif (in_array($cleaned, ['harga', 'harga (rp)', 'nilai harga', 'price'])) {
                    $colMap['harga'] = $colLetter;
                } elseif (in_array($cleaned, ['sumber', 'sumber data', 'keterangan'])) {
                    $colMap['sumber'] = $colLetter;
                }
            }

            if (!$colMap['komoditas'] || !$colMap['pasar'] || !$colMap['tanggal'] || !$colMap['harga']) {
                return back()->with('error', 'Format header Excel tidak sesuai ketentuan. Pastikan terdapat kolom: Komoditas, Pasar, Tanggal, dan Harga. Silakan gunakan template yang telah disediakan.');
            }

            $successCount = 0;
            $updatedCount = 0;
            $skippedCount = 0;
            $restoredCount = 0;
            $errors = [];

            DB::beginTransaction();

            foreach ($rows as $rowNum => $row) {
                $namaKomoditas = trim((string)($row[$colMap['komoditas']] ?? ''));
                $namaPasar = trim((string)($row[$colMap['pasar']] ?? ''));
                $rawTanggal = trim((string)($row[$colMap['tanggal']] ?? ''));
                $rawHarga = trim((string)($row[$colMap['harga']] ?? ''));
                $sumber = $colMap['sumber'] ? trim((string)($row[$colMap['sumber']] ?? '')) : 'Survei Excel BPS';

                // Lewati baris kosong
                if (empty($namaKomoditas) && empty($namaPasar) && empty($rawHarga)) {
                    continue;
                }

                if (empty($namaKomoditas) || empty($namaPasar) || empty($rawTanggal) || empty($rawHarga)) {
                    $skippedCount++;
                    $errors[] = "Baris {$rowNum}: Data tidak lengkap (komoditas, pasar, tanggal, atau harga kosong).";
                    continue;
                }

                // Bersihkan dan validasi harga
                $cleanHarga = preg_replace('/[^\d.]/', '', str_replace(',', '.', $rawHarga));
                if (!is_numeric($cleanHarga) || (float)$cleanHarga <= 0) {
                    $skippedCount++;
                    $errors[] = "Baris {$rowNum}: Format harga '{$rawHarga}' tidak valid.";
                    continue;
                }
                $harga = (float)$cleanHarga;

                // Parsing tanggal
                try {
                    if (is_numeric($rawTanggal)) {
                        // Tanggal dalam format Excel serial number
                        $parsedDate = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($rawTanggal)->format('Y-m-d');
                    } else {
                        $parsedDate = Carbon::parse($rawTanggal)->format('Y-m-d');
                    }
                } catch (Exception $e) {
                    $skippedCount++;
                    $errors[] = "Baris {$rowNum}: Format tanggal '{$rawTanggal}' tidak dapat dipahami.";
                    continue;
                }

                // Cari atau buat master Komoditas & Pasar
                $komoditas = Komoditas::firstOrCreate(
                    ['nama_bahan' => $namaKomoditas],
                    ['keterangan' => 'Ditambahkan otomatis dari impor Excel']
                );

                $pasar = Pasar::firstOrCreate(
                    ['nama_pasar' => $namaPasar]
                );

                // Cari record TERMASUK yang sudah di-soft delete (index unik tetap menghitungnya)
                $record = DataHarga::withTrashed()
                    ->where('komoditas_id', $komoditas->id)
                    ->where('pasar_id', $pasar->id)
                    ->whereDate('tanggal', $parsedDate)
                    ->first();

                $sumberFinal = !empty($sumber) ? $sumber : 'Survei Excel BPS';

                if (!$record) {
                    DataHarga::create([
                        'komoditas_id' => $komoditas->id,
                        'pasar_id' => $pasar->id,
                        'tanggal' => $parsedDate,
                        'harga' => $harga,
                        'sumber_data' => $sumberFinal,
                        'created_by' => Auth::id(),
                    ]);
                    $successCount++;
                    continue;
                }

                // Harga yang sudah dikoreksi operator tidak boleh tertimpa impor ulang
                if ($record->sudah_dikoreksi) {
                    $skippedCount++;
                    $errors[] = "Baris {$rowNum}: Harga {$namaKomoditas} di {$namaPasar} ({$parsedDate}) sudah dikoreksi, sehingga tidak ditimpa.";
                    continue;
                }

                if ($record->trashed()) {
                    $record->restore();
                    $record->forceFill(['alasan_hapus' => null, 'dihapus_oleh' => null]);
                    $restoredCount++;
                } else {
                    $updatedCount++;
                }

                $record->update([
                    'harga' => $harga,
                    'sumber_data' => $sumberFinal,
                    'created_by' => Auth::id(),
                ]);
            }

            DB::commit();

            $msg = "Impor data berhasil diproses: {$successCount} data baru ditambahkan, {$updatedCount} data diperbarui.";
            if ($restoredCount > 0) {
                $msg .= " {$restoredCount} data yang sebelumnya dihapus dipulihkan.";
            }
            if ($skippedCount > 0) {
                $msg .= " ({$skippedCount} baris dilewati: format tidak sesuai atau harga sudah dikoreksi).";
            }

            return redirect()->route('data-harga.index')->with('success', $msg)->with('import_errors', array_slice($errors, 0, 5));

        } catch (Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memproses berkas Excel: ' . $e->getMessage());
        }
    }

    /**
     * Mengunduh Template Resmi Excel BPS untuk input harga
     */
    public function downloadTemplate(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Harga Pasar');

        // Header
        $headers = ['Komoditas', 'Pasar', 'Tanggal', 'Harga', 'Sumber Data'];
        $sheet->fromArray([$headers], null, 'A1');

        // Style header
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '0D6EFD']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ];
        $sheet->getStyle('A1:E1')->applyFromArray($headerStyle);
        $sheet->getRowDimension(1)->setRowHeight(24);

        // Contoh baris data
        $sampleData = [
            ['Beras Premium', 'Pasar Jakabaring', date('Y-m-d'), 15000, 'Survei BPS'],
            ['Beras Premium', 'Pasar 16 Ilir', date('Y-m-d'), 15200, 'Survei BPS'],
            ['Beras Premium', 'Pasar Cinde', date('Y-m-d'), 15100, 'Survei BPS'],
            ['Minyak Goreng Kemasan', 'Pasar Jakabaring', date('Y-m-d'), 18000, 'Survei BPS'],
            ['Minyak Goreng Kemasan', 'Pasar 16 Ilir', date('Y-m-d'), 18500, 'Survei BPS'],
        ];

        $sheet->fromArray($sampleData, null, 'A2');

        foreach (range('A', 'E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Template_Input_Harga_BPS_Palembang.xlsx';

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}