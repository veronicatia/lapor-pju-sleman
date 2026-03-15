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
        Schema::create('mcda_results', function (Blueprint $table) {
            $table->id();

            // Foreign key ke reports
            $table->unsignedBigInteger('report_id');

            // Skor tiap kriteria MCDA
            $table->integer('c1_road_score');
            $table->integer('c2_facility_score');
            $table->integer('c3_density_score');
            $table->integer('c4_crowd_score');

            // Total skor
            $table->integer('total_score');

            // Klasifikasi prioritas
            $table->enum('priority_level', ['rendah', 'sedang', 'tinggi']);

            // Waktu analisis MCDA
            $table->timestamp('analyzed_at')->useCurrent();

            // Relasi & constraint
            $table->foreign('report_id')
                  ->references('id')
                  ->on('reports')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mcda_results');
    }
};