<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up() {
    Schema::create('mesin', function (Blueprint $table) {
        $table->id('id_mesin');
        $table->string('kode_mesin', 20)->unique();
        $table->string('nama_mesin', 100);
        $table->string('line_produksi', 50)->nullable();
        $table->enum('status', ['Aktif', 'Maintenance', 'Rusak'])->default('Aktif');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mesin');
    }
};
