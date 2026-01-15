<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesin extends Model
{
    protected $table = 'mesin';        // ⬅️ PENTING
    protected $primaryKey = 'id_mesin';

    protected $fillable = [
          'kode_mesin',
            'nama_mesin',
            'line_produksi',
            'kapasitas',
            'satuan',
            'periode',
            'status'
    ];
}
