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
    Schema::create('laporan_keuangan', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal');
        $table->integer('total_transaksi');
        $table->decimal('total_pendapatan', 15, 2);
        $table->decimal('total_keuntungan', 15, 2);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_keuangan');
    }
};
