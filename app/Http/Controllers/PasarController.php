<?php

namespace App\Http\Controllers;

use App\Models\Pasar;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PasarController extends Controller
{
    public function index()
    {
        $pasarList = Pasar::withCount('dataHarga')->orderBy('nama_pasar')->paginate(15);
        return view('master.pasar.index', compact('pasarList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pasar' => ['required', 'string', 'max:100', 'unique:pasar,nama_pasar'],
        ], [
            'nama_pasar.required' => 'Nama pasar wajib diisi.',
            'nama_pasar.unique' => 'Nama pasar sudah terdaftar.',
        ]);

        Pasar::create($validated);

        return redirect()->route('pasar.index')->with('success', 'Master data pasar berhasil ditambahkan.');
    }

    public function update(Request $request, Pasar $pasar)
    {
        $validated = $request->validate([
            'nama_pasar' => ['required', 'string', 'max:100', Rule::unique('pasar', 'nama_pasar')->ignore($pasar->id)],
        ], [
            'nama_pasar.required' => 'Nama pasar wajib diisi.',
            'nama_pasar.unique' => 'Nama pasar sudah terdaftar.',
        ]);

        $pasar->update($validated);

        return redirect()->route('pasar.index')->with('success', 'Data pasar berhasil diperbarui.');
    }

    public function destroy(Pasar $pasar)
    {
        if ($pasar->dataHarga()->exists()) {
            return back()->with('error', 'Pasar ini tidak dapat dihapus karena sudah memiliki relasi dengan data harga.');
        }

        $pasar->delete();

        return redirect()->route('pasar.index')->with('success', 'Data pasar berhasil dihapus.');
    }
}

