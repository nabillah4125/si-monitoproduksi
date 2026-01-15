<?php

namespace App\Http\Controllers;

use App\Models\Produksi;
use App\Models\ProduksiDefect;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduksi = Produksi::count();
        $totalDefect   = ProduksiDefect::sum('qty');

        return view('dashboard', compact(
            'totalProduksi',
            'totalDefect'
        ));
    }
}
