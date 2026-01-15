<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shift extends Model {
    protected $table = 'shift';        // ⬅️ PENTING
    protected $primaryKey = 'id_shift';
    protected $fillable = ['nama_shift', 'jam_mulai', 'jam_selesai'];
    public function produksi() { return $this->hasMany(Produksi::class, 'shift_id', 'id_shift'); }
}
