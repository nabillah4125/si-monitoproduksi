<?php

namespace App\Http\Controllers;

use App\Models\Produksi;
use App\Models\ProduksiDefect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Untuk query kompleks

class MonitoringController extends Controller
{
    public function index()
    {
        // 1. Total produksi per hari (hari ini)
        $totalProduksiHari = Produksi::whereDate('tanggal', today())->sum('total_produksi');

        // 2. Total Good, Defect, dan Defect Rate keseluruhan
        $totalGood = Produksi::sum('qty_good');
        $totalDefect = Produksi::sum('qty_defect');
        $totalProduksi = Produksi::sum('total_produksi');
        $defectRateKeseluruhan = $totalProduksi > 0 ? ($totalDefect / $totalProduksi) * 100 : 0;

        // 3. Defect rate per mesin
        $defectRatesPerMesin = Produksi::with('mesin')
            ->select('mesin_id', DB::raw('AVG((qty_defect / total_produksi) * 100) as defect_rate'))
            ->groupBy('mesin_id')
            ->get();

        // 4. Yield (Good Rate) keseluruhan
        $yield = $totalProduksi > 0 ? ($totalGood / $totalProduksi) * 100 : 0;

        // 5. Efisiensi produksi (rata-rata berdasarkan target harian)
        $efisiensi = Produksi::with('produk')
            ->select(DB::raw('AVG((total_produksi / produk.target_harian) * 100) as efisiensi'))
            ->first()->efisiensi ?? 0;

        // 6. Pareto defect (top 5 jenis defect berdasarkan jumlah)
        $paretoDefect = ProduksiDefect::with('defect')
            ->select('defect_id', DB::raw('SUM(jumlah) as total_jumlah'))
            ->groupBy('defect_id')
            ->orderBy('total_jumlah', 'desc')
            ->take(5)
            ->get();

        // 7. Mesin paling bermasalah (berdasarkan defect rate tertinggi)
        $mesinBermasalah = $defectRatesPerMesin->sortByDesc('defect_rate')->first();

        // Pass data ke view
        return view('monitoring.index', compact(
            'totalProduksiHari', 'totalGood', 'totalDefect', 'defectRateKeseluruhan',
            'defectRatesPerMesin', 'yield', 'efisiensi', 'paretoDefect', 'mesinBermasalah'
        ));
    }

    // Opsional: Method untuk export laporan (gunakan Maatwebsite Excel)
    public function export(Request $request)
    {
        // Contoh sederhana: Export data produksi ke Excel
        // Pastikan install maatwebsite/excel
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\ProduksiExport, 'laporan_produksi.xlsx');
    }
}