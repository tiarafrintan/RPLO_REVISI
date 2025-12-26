<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('nasabahs')) {
            // 1) Temporarily allow both old and new enum values
            DB::statement("ALTER TABLE nasabahs MODIFY COLUMN status ENUM('menunggu','terdaftar','ditolak','aktif','tidak_aktif') NOT NULL DEFAULT 'menunggu'");

            // 2) Migrate data to new values
            DB::table('nasabahs')->whereIn('status', ['menunggu', 'ditolak'])->update(['status' => 'tidak_aktif']);
            DB::table('nasabahs')->where('status', 'terdaftar')->update(['status' => 'aktif']);

            // 3) Restrict to new enum only
            DB::statement("ALTER TABLE nasabahs MODIFY COLUMN status ENUM('aktif','tidak_aktif') NOT NULL DEFAULT 'aktif'");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('nasabahs')) {
            // 1) Allow both sets again to permit data mapping back
            DB::statement("ALTER TABLE nasabahs MODIFY COLUMN status ENUM('menunggu','terdaftar','ditolak','aktif','tidak_aktif') NOT NULL DEFAULT 'menunggu'");

            // 2) Map back to old values
            DB::table('nasabahs')->where('status', 'aktif')->update(['status' => 'terdaftar']);
            DB::table('nasabahs')->where('status', 'tidak_aktif')->update(['status' => 'menunggu']);

            // 3) Restrict to original enum only
            DB::statement("ALTER TABLE nasabahs MODIFY COLUMN status ENUM('menunggu','terdaftar','ditolak') NOT NULL DEFAULT 'menunggu'");
        }
    }
};
