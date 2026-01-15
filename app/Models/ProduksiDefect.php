<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProduksiDefect extends Model
{
    protected $table = 'produksi_defects';

    protected $fillable = [
    'produksi_id',
    'defect_id',
    'line_produksi',
    'severity',
    'qty',
    'keterangan',
];

 // 🔗 RELASI KE PRODUKSI
    public function produksi()
    {
        return $this->belongsTo(
            Produksi::class,
            'produksi_id',
            'id_produksi'
        );
    }

    // 🔗 RELASI KE DEFECT (INI YANG KURANG)
    public function defect()
    {
        return $this->belongsTo(
            Defect::class,
            'defect_id',
            'id_defect'
        );
    }

    protected static function booted()
    {
        static::created(function ($detail) {
            $detail->produksi?->hitungUlangQty();
        });

        static::updated(function ($detail) {
            $detail->produksi?->hitungUlangQty();
        });

        static::deleted(function ($detail) {
            $detail->produksi?->hitungUlangQty();
        });
    }

}
