<?php

namespace App\Http\Controllers;

use App\Models\Produksi;
use App\Models\ProduksiDefect;
use App\Models\Defect;
use Illuminate\Http\Request;

class ProduksiDetailController extends Controller
{
    public function create(Produksi $produksi)
    {
        $defects = Defect::orderBy('nama_defect')->get();

        return view('produksi.detail.create', compact('produksi', 'defects'));
    }

    public function store(Request $request, Produksi $produksi)
    {
        $request->validate([
            'line_produksi' => 'required',
            'defect_id'     => 'required',
            'qty'           => 'required|integer|min:1',
            'keterangan'    => 'nullable',
        ]);

        ProduksiDefect::create([
            'produksi_id'   => $produksi->id_produksi,
            'line_produksi' => $request->line_produksi,
            'defect_id'     => $request->defect_id,
            'qty'           => $request->qty,
            'keterangan'    => $request->keterangan,
        ]);

        return redirect()
            ->route('produksi.show', $produksi->id_produksi)
            ->with('success', 'Defect berhasil ditambahkan');
    }

    public function edit($id)
    {
        $detail  = ProduksiDefect::findOrFail($id);
        $defects = Defect::all();

        return view('produksi.detail.edit', compact('detail', 'defects'));
    }

    public function update(Request $request, $id)
    {
        $detail = ProduksiDefect::findOrFail($id);

        $request->validate([
            'line_produksi' => 'required',
            'defect_id'     => 'required',
            'qty'           => 'required|integer|min:1',
            'keterangan'    => 'nullable',
        ]);

        $detail->update([
            'line_produksi' => $request->line_produksi,
            'defect_id'     => $request->defect_id,
            'qty'           => $request->qty,
            'keterangan'    => $request->keterangan,
        ]);

        return redirect()
            ->route('produksi.show', $detail->produksi_id)
            ->with('success', 'Defect berhasil diperbarui');
    }

    public function destroy($id)
    {
        $detail = ProduksiDefect::findOrFail($id);
        $produksiId = $detail->produksi_id;

        $detail->delete();

        return redirect()
            ->route('produksi.show', $produksiId)
            ->with('success', 'Defect berhasil dihapus');
    }
}
