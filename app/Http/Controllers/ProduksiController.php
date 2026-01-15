<?php

namespace App\Http\Controllers;

use App\Models\Produksi;
use App\Models\Produk;
use App\Models\Mesin;
use App\Models\Shift;
use Illuminate\Http\Request;

class ProduksiController extends Controller
{
    public function index()
    {
        $produksis = Produksi::with(['produk', 'mesin', 'shift'])->get();
        return view('produksi.index', compact('produksis'));
    }

    public function create()
    {
        $produk = Produk::all();
        $mesin  = Mesin::all();
        $shift  = Shift::all();

        return view('produksi.create', compact('produk', 'mesin', 'shift'));
    }

    /**
     * SIMPAN PRODUKSI BARU
     * qty_good & qty_defect TIDAK diinput user
     */
    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'produk_id' => 'required',
            'mesin_id' => 'required',
            'shift_id' => 'required',
            'total_produksi' => 'required|integer|min:1',
        ]);

        Produksi::create([
            'tanggal' => $request->tanggal,
            'produk_id' => $request->produk_id,
            'mesin_id' => $request->mesin_id,
            'shift_id' => $request->shift_id,
            'total_produksi' => $request->total_produksi,

            // DEFAULT
            'qty_defect' => 0,
            'qty_good' => $request->total_produksi,
        ]);

        return redirect()->route('produksi.index')
            ->with('success', 'Data produksi berhasil ditambahkan.');
    }

    public function show(Produksi $produksi)
    {
        $produksi->load([
            'produk',
            'mesin',
            'shift',
            'produksiDefects.defect'
        ]);

        return view('produksi.show', compact('produksi'));
    }

    public function edit(Produksi $produksi)
    {
        $produk = Produk::all();
        $mesin  = Mesin::all();
        $shift  = Shift::all();

        return view('produksi.edit', compact(
            'produksi',
            'produk',
            'mesin',
            'shift'
        ));
    }

    /**
     * UPDATE PRODUKSI
     * ❌ TIDAK boleh update qty_good & qty_defect
     */
    public function update(Request $request, Produksi $produksi)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'produk_id' => 'required',
            'mesin_id' => 'required',
            'shift_id' => 'required',
            'total_produksi' => 'required|integer|min:1',
        ]);

        $produksi->update([
            'tanggal' => $request->tanggal,
            'produk_id' => $request->produk_id,
            'mesin_id' => $request->mesin_id,
            'shift_id' => $request->shift_id,
            'total_produksi' => $request->total_produksi,
        ]);

        return redirect()->route('produksi.index')
            ->with('success', 'Data produksi berhasil diperbarui.');
    }

    public function destroy(Produksi $produksi)
    {
        $produksi->delete();

        return redirect()->route('produksi.index')
            ->with('success', 'Data produksi berhasil dihapus.');
    }

    public function __construct()
{
    $this->middleware('role:produksi,admin,manager,qc')->only(['index','show']);

    $this->middleware('role:produksi')->only([
        'create', 'store', 'edit', 'update'
    ]);
}
}
