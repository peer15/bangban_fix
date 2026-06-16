<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE pesanans MODIFY COLUMN status ENUM('menunggu_bayar','mencari_mitra','mitra_menuju','dikerjakan','selesai','dibatalkan') DEFAULT 'mencari_mitra'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE pesanans MODIFY COLUMN status ENUM('mencari_mitra','mitra_menuju','dikerjakan','selesai','dibatalkan') DEFAULT 'mencari_mitra'");
    }
};
