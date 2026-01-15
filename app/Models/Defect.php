<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Defect extends Model {
    
    protected $table = 'defect';

    protected $primaryKey = 'id_defect';

    // ⬇️ id_defect AUTO INCREMENT (DEFAULT LARAVEL)
    public $incrementing = true;

    protected $fillable = [
        'kode_defect',
        'nama_defect',
        'kategori_defect',
        'keterangan'
    ];

    /**
     * Relasi ke tabel produksi_defect (pivot / detail)
     * 1 defect bisa muncul di banyak produksi
     */
    public function produksiDefects()
    {
        return $this->hasMany(
            ProduksiDefect::class,
            'defect_id',   // FK di tabel produksi_defect
            'id_defect'    // PK di tabel defect
        );
    }
}
