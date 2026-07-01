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
        Schema::create('perhitungan_moora', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->json('kriteria_snapshot');
            $table->json('hasil_snapshot');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perhitungan_mooras');
    }
};
