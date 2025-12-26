<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('nasabahs', function (Blueprint $table) {
            $table->enum('gender', ['laki_laki', 'perempuan'])->nullable()->after('status');
            $table->date('tanggal_lahir')->nullable()->after('gender');
        });
    }

    public function down(): void
    {
        Schema::table('nasabahs', function (Blueprint $table) {
            $table->dropColumn(['gender', 'tanggal_lahir']);
        });
    }
};
