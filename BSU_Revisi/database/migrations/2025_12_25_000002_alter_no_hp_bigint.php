<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('nasabahs')) {
            // 1) Keep column as string while cleaning data: digits-only
            // Use REGEXP_REPLACE (MySQL 8+). If older MySQL, this may need alternative approach.
            DB::statement("UPDATE nasabahs SET no_hp = REGEXP_REPLACE(no_hp, '[^0-9]', '')");
            // 2) Coerce empties to '0' to satisfy NOT NULL during type change
            DB::statement("UPDATE nasabahs SET no_hp = '0' WHERE no_hp IS NULL OR no_hp = ''");
            // 3) Alter to BIGINT UNSIGNED
            DB::statement("ALTER TABLE nasabahs MODIFY COLUMN no_hp BIGINT UNSIGNED NOT NULL");
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('nasabahs')) {
            DB::statement("ALTER TABLE nasabahs MODIFY COLUMN no_hp VARCHAR(15) NOT NULL");
        }
    }
};
