<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS after_penyewaan_update');
        DB::unprepared('DROP TRIGGER IF EXISTS before_penyewaan_delete');
    }

    public function down(): void
    {
        DB::unprepared('DROP TRIGGER IF EXISTS after_penyewaan_update');
        DB::unprepared('DROP TRIGGER IF EXISTS before_penyewaan_delete');
    }
};
