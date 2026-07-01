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
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->foreignId('pemasok_id')->constrained('pemasok')->onDelete('cascade');
            $table->enum('jenis', ['Kering', 'Basah']);
            $table->decimal('jumlah', 10, 3); // Tonase, e.g., 14.366
            $table->decimal('potongan', 5, 2)->default(0); // e.g., 0%
            $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('set null'); // Dicatat oleh
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
