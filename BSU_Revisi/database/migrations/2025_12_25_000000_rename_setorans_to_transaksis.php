<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('setorans') && !Schema::hasTable('transaksis')) {
            Schema::rename('setorans', 'transaksis');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('transaksis') && !Schema::hasTable('setorans')) {
            Schema::rename('transaksis', 'setorans');
        }
    }
};
