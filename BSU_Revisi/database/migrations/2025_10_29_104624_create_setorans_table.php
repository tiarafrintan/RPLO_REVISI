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
        Schema::create('setorans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nasabah_id')->constrained('nasabahs')->cascadeOnDelete();
            $table->date('tanggal');
            $table->enum('jenis', ['Rak Telur', 'Botol', 'Kardus', 'Minyak Jelantah', 'Buku']);
            $table->enum('satuan', ['Liter', 'Pcs', 'Kilogram']);
            $table->decimal('harga_per_satuan', 12, 2);
            $table->decimal('jumlah', 12, 2);
            $table->decimal('saldo', 14, 2); // auto-calculated = harga_per_satuan * jumlah
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setorans');
    }
};
