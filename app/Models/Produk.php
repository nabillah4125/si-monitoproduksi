<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id_produk';

    public $incrementing = false; // PENTING
    protected $keyType = 'string'; // karena id berupa string

    protected $fillable = [
        'id_produk',
        'nama_produk',
        'target_harian'
    ];
}
