<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produksi', function (Blueprint $table) {
            $table->bigIncrements('id_produksi');

            $table->date('tanggal');

            $table->string('produk_id', 20);

            $table->unsignedBigInteger('mesin_id');
            $table->unsignedBigInteger('shift_id');

            $table->integer('qty_good');
            $table->integer('qty_defect');
            $table->integer('total_produksi');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produksi');
    }
};
