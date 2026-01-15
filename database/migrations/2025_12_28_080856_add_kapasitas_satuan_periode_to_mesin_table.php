<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
            public function up()
{
    Schema::table('mesin', function (Blueprint $table) {
    $table->integer('kapasitas')->nullable();
    $table->enum('satuan', ['pcs','kg','meter'])->nullable();
    $table->enum('periode', ['jam','hari','bulan'])->nullable();
});
}


        public function down()
{
    Schema::table('mesin', function (Blueprint $table) {
        if (Schema::hasColumn('mesin', 'satuan')) {
            $table->dropColumn('satuan');
        }

        if (Schema::hasColumn('mesin', 'periode')) {
            $table->dropColumn('periode');
        }
    });
}


};
