<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('produksi_defects', function (Blueprint $table) {
            $table->id(); // bigint unsigned auto increment

            $table->unsignedBigInteger('produksi_id');
            $table->unsignedBigInteger('defect_id');

            $table->string('line_produksi', 50);
            $table->enum('severity', ['Minor', 'Major', 'Critical']);
            $table->integer('qty');
            $table->text('keterangan')->nullable();

            $table->timestamps();

            // optional: foreign key (kalau tabelnya ada)
            // $table->foreign('produksi_id')->references('id')->on('produksi')->onDelete('cascade');
            // $table->foreign('defect_id')->references('id')->on('defects')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('produksi_defects');
    }
};
