<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::table('reports', function (Blueprint $table) {
        $table->string('kode_tiang')->nullable();
        $table->string('jalan')->nullable();
        $table->string('desa')->nullable();
        $table->string('kecamatan')->nullable();
        $table->string('nama_ruas')->nullable();
        $table->string('no_ruas')->nullable();
        $table->string('jenis_pju')->nullable();
        $table->string('status_pju')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
{
    Schema::table('reports', function (Blueprint $table) {
        $table->dropColumn([
            'kode_tiang',
            'jalan',
            'desa',
            'kecamatan',
            'nama_ruas',
            'no_ruas',
            'jenis_pju',
            'status_pju'
        ]);
    });
}
};
