<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('defect', function (Blueprint $table) {
            if (!Schema::hasColumn('defect', 'nama_defect')) {
                $table->string('nama_defect', 100)->after('kode_defect');
            }

            if (!Schema::hasColumn('defect', 'kategori_defect')) {
                $table->enum('kategori_defect', ['Visual','Dimensi','Fungsi'])->nullable()->after('nama_defect');
            }

            if (!Schema::hasColumn('defect', 'severity')) {
                $table->enum('severity', ['Minor','Major','Critical'])->nullable()->after('kategori_defect');
            }

            if (!Schema::hasColumn('defect', 'status')) {
                $table->enum('status', ['Open','Closed'])->default('Open')->after('severity');
            }

            if (!Schema::hasColumn('defect', 'keterangan')) {
                $table->text('keterangan')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('defect', function (Blueprint $table) {
            if (Schema::hasColumn('defect', 'keterangan')) $table->dropColumn('keterangan');
            if (Schema::hasColumn('defect', 'status')) $table->dropColumn('status');
            if (Schema::hasColumn('defect', 'severity')) $table->dropColumn('severity');
            if (Schema::hasColumn('defect', 'kategori_defect')) $table->dropColumn('kategori_defect');
            if (Schema::hasColumn('defect', 'nama_defect')) $table->dropColumn('nama_defect');
        });
    }
};
