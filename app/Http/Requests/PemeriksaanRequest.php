<?php

namespace App\Http\Requests;

use App\Models\RiwayatKoreksi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class PemeriksaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Pembatasan peran tetap lewat middleware di routes/web.php seperti sekarang.
        return true;
    }

    public function rules(): array
    {
        return [
            // "sudah_dikoreksi" sengaja tidak ada di sini: diisi otomatis oleh sistem
            'status_pemeriksaan'  => ['required', Rule::in(['sesuai', 'perlu_tindak_lanjut', 'belum_diperiksa'])],
            'catatan_pemeriksaan' => ['nullable', 'string', 'max:1000'],

            // Koreksi hanya boleh bila statusnya "perlu tindak lanjut"
            'harga_koreksi'       => ['nullable', 'numeric', 'gt:0', 'prohibited_if:status_pemeriksaan,sesuai,belum_diperiksa'],

            // Alasan wajib bila harga dikoreksi
            'alasan_kategori'     => ['nullable', 'required_with:harga_koreksi', Rule::in(array_keys(RiwayatKoreksi::KATEGORI))],
            'alasan_catatan'      => ['nullable', 'string', 'max:500', 'required_if:alasan_kategori,lainnya'],
        ];
    }

    public function messages(): array
    {
        return [
            'status_pemeriksaan.required'   => 'Pilih status tindak lanjut pemeriksaan.',
            'harga_koreksi.prohibited_if'   => 'Harga hanya bisa dikoreksi bila status "Perlu Tindak Lanjut".',
            'alasan_kategori.required_with' => 'Alasan koreksi wajib dipilih.',
            'alasan_catatan.required_if'    => 'Catatan wajib diisi bila alasan "Lainnya".',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            $hasil = $this->route('hasilDeteksi');

            if ($this->filled('harga_koreksi')) {
                if ($hasil->status_pemeriksaan === 'sudah_dikoreksi') {
                    $v->errors()->add('harga_koreksi', 'Baris ini sudah dikoreksi. Periksa hasil deteksi yang baru.');
                } elseif ((float) $this->input('harga_koreksi') === (float) $hasil->dataHarga->harga) {
                    $v->errors()->add('harga_koreksi', 'Harga koreksi sama dengan harga saat ini.');
                }
            }
        });
    }
}