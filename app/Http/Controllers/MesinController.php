<?php

namespace App\Http\Controllers;

use App\Models\Mesin;
use Illuminate\Http\Request;

class MesinController extends Controller
{
    public function index()
    {
        $mesins = Mesin::all();
        return view('mesin.index', compact('mesins'));
    }

    // ✅ HANYA TAMPILKAN FORM
    public function create()
    {
        return view('mesin.create');
    }

    // ✅ SIMPAN DATA BARU
    public function store(Request $request)
    {
        $request->validate([
            'kode_mesin'   => 'required|string|max:20|unique:mesin,kode_mesin',
            'nama_mesin'   => 'required|string|max:100',
            'line_produksi'=> 'nullable|string|max:50',
            'kapasitas'    => 'required|integer|min:1',
            'satuan'       => 'required|in:pcs,kg,meter',
            'periode'      => 'required|in:shift,jam,hari',
            'status'       => 'required|in:Aktif,Maintenance,Rusak',
        ]);

        Mesin::create([
            'kode_mesin'    => $request->kode_mesin,
            'nama_mesin'    => $request->nama_mesin,
            'line_produksi' => $request->line_produksi,
            'kapasitas'     => $request->kapasitas,
            'satuan'        => $request->satuan,
            'periode'       => $request->periode,
            'status'        => $request->status,
        ]);

        return redirect()->route('mesin.index')
            ->with('success', 'Mesin berhasil ditambahkan.');
    }

    public function show(Mesin $mesin)
    {
        return view('mesin.show', compact('mesin'));
    }

    public function edit(Mesin $mesin)
    {
        return view('mesin.edit', compact('mesin'));
    }

    // ✅ UPDATE DATA
    public function update(Request $request, Mesin $mesin)
    {
        $request->validate([
            'kode_mesin' => 'required|string|max:20|unique:mesin,kode_mesin,' . $mesin->id_mesin . ',id_mesin',
            'nama_mesin' => 'required|string|max:100',
            'line_produksi' => 'nullable|string|max:50',
            'kapasitas' => 'required|integer|min:1',
            'satuan' => 'required|in:pcs,kg,meter',
            'periode' => 'required|in:shift,jam,hari',
            'status' => 'required|in:Aktif,Maintenance,Rusak',
        ]);

        $mesin->update([
            'kode_mesin'    => $request->kode_mesin,
            'nama_mesin'    => $request->nama_mesin,
            'line_produksi' => $request->line_produksi,
            'kapasitas'     => $request->kapasitas,
            'satuan'        => $request->satuan,
            'periode'       => $request->periode,
            'status'        => $request->status,
        ]);

        return redirect()->route('mesin.index')
            ->with('success', 'Mesin berhasil diperbarui.');
    }

    public function destroy(Mesin $mesin)
    {
        $mesin->delete();
        return redirect()->route('mesin.index')
            ->with('success', 'Mesin berhasil dihapus.');
    }
}
