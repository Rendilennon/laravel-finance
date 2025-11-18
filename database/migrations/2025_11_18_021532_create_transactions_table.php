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
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        // Sesuai permintaan: 'Pemasukan' atau 'Pengeluaran'
        $table->enum('type', ['Pemasukan', 'Pengeluaran']); 
        $table->decimal('amount', 15, 2); // Jumlah uang
        $table->string('description'); // Deskripsi
        $table->date('date'); // Tanggal Transaksi
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
