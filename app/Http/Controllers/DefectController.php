<?php

namespace App\Http\Controllers;

use App\Models\Defect;
use Illuminate\Http\Request;

class DefectController extends Controller
{
    /**
     * Tampilkan semua defect
     */
    public function index()
    {
        $defects = Defect::all();
        return view('defect.index', compact('defects'));
    }

    /**
     * Tampilkan form create defect
     */
    public function create()
    {
        return view('defect.create');
    }

    /**
     * Simpan defect baru
     */
    public function store(Request $request)
    {
                $request->validate([
            'kode_defect' => 'required',
            'nama_defect' => 'required',
            'kategori_defect' => 'required',
            'keterangan' => 'nullable|string',
        ]);

        Defect::create([
            'kode_defect' => $request->kode_defect,
            'nama_defect' => $request->nama_defect,
            'kategori_defect' => $request->kategori_defect,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('defect.index')
            ->with('success', 'Defect berhasil ditambahkan');
    }

    /**
     * Tampilkan detail defect
     */
    public function show(Defect $defect)
    {
        return view('defect.show', compact('defect'));
    }

    /**
     * Tampilkan form edit defect
     */
    public function edit(Defect $defect)
    {
        return view('defect.edit', compact('defect'));
    }

    /**
     * Update defect
     */
    public function update(Request $request, Defect $defect)
    {
        $request->validate([
            'kode_defect' => 'required|unique:defects,kode_defect,' . $defect->id_defect,
            'nama_defect' => 'required',
            'kategori_defect' => 'required',
            'keterangan' => 'nullable',
        ]);

        // Explicit update (hindari $request->all())
        $defect->update([
            'kode_defect' => $request->kode_defect,
            'nama_defect' => $request->nama_defect,
            'kategori_defect' => $request->kategori_defect,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('defect.index')
            ->with('success', 'Defect berhasil diupdate');
    }

    /**
     * Hapus defect
     */
    public function destroy(Defect $defect)
    {
        $defect->delete();
        return redirect()->route('defect.index')
            ->with('success', 'Defect berhasil dihapus');
    }
}
