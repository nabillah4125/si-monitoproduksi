<?php

namespace App\Http\Controllers;

use App\Models\Produksi;
use App\Models\ProduksiDefect;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller; // ⬅️ WAJIB

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'totalProduksi' => Produksi::count(),
            'totalDefect'   => ProduksiDefect::sum('qty'),
            'qtyGood'       => Produksi::sum('qty_good'),
        ]);
    }
}
