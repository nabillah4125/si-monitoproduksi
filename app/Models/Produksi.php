<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produksi extends Model {
    protected $table = 'produksi';        // ⬅️ PENTING
    protected $primaryKey = 'id_produksi';
    protected $fillable = ['tanggal', 'produk_id', 'mesin_id', 'shift_id', 'qty_good', 'qty_defect', 'total_produksi'];
    public function produk() { return $this->belongsTo(Produk::class, 'produk_id', 'id_produk'); }
    public function mesin() { return $this->belongsTo(Mesin::class, 'mesin_id', 'id_mesin'); }
    public function shift() { return $this->belongsTo(Shift::class, 'shift_id', 'id_shift'); }
    public function produksiDefects() { return $this->hasMany(ProduksiDefect::class, 'produksi_id', 'id_produksi'); }

    // App\Models\Produksi.php
        public function hitungUlangQty()
        {
            $totalDefect = $this->produksiDefects()->sum('qty');

            $this->update([
                'qty_defect' => $totalDefect,
                'qty_good'   => $this->total_produksi - $totalDefect,
            ]);
        }

}
