<?php

namespace App\Http\Controllers;

use App\Models\Komoditas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KomoditasController extends Controller
{
    public function index()
    {
        $komoditasList = Komoditas::withCount('dataHarga')->orderBy('nama_bahan')->paginate(15);
        return view('master.komoditas.index', compact('komoditasList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:100', 'unique:komoditas,nama_bahan'],
            'keterangan' => ['nullable', 'string'],
        ], [
            'nama_bahan.required' => 'Nama bahan komoditas wajib diisi.',
            'nama_bahan.unique' => 'Nama komoditas sudah terdaftar.',
        ]);

        Komoditas::create($validated);

        return redirect()->route('komoditas.index')->with('success', 'Master data komoditas berhasil ditambahkan.');
    }

    public function update(Request $request, Komoditas $komoditas)
    {
        $validated = $request->validate([
            'nama_bahan' => ['required', 'string', 'max:100', Rule::unique('komoditas', 'nama_bahan')->ignore($komoditas->id)],
            'keterangan' => ['nullable', 'string'],
        ], [
            'nama_bahan.required' => 'Nama bahan komoditas wajib diisi.',
            'nama_bahan.unique' => 'Nama komoditas sudah terdaftar.',
        ]);

        $komoditas->update($validated);

        return redirect()->route('komoditas.index')->with('success', 'Data komoditas berhasil diperbarui.');
    }

    public function destroy(Komoditas $komoditas)
    {
        if ($komoditas->dataHarga()->exists()) {
            return back()->with('error', 'Komoditas ini tidak dapat dihapus karena sudah memiliki relasi dengan data harga.');
        }

        $komoditas->delete();

        return redirect()->route('komoditas.index')->with('success', 'Data komoditas berhasil dihapus.');
    }
}

