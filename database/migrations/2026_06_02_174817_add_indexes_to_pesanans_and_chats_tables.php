<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->index(['user_id', 'status']);
            $table->index(['mitra_id', 'status']);
            $table->index(['status', 'mitra_id']);
        });

        Schema::table('chats', function (Blueprint $table) {
            $table->index(['pesanan_id', 'sender_role', 'is_read']);
            $table->index(['pesanan_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::table('pesanans', function (Blueprint $table) {
            $table->dropIndex(['user_id', 'status']);
            $table->dropIndex(['mitra_id', 'status']);
            $table->dropIndex(['status', 'mitra_id']);
        });

        Schema::table('chats', function (Blueprint $table) {
            $table->dropIndex(['pesanan_id', 'sender_role', 'is_read']);
            $table->dropIndex(['pesanan_id', 'created_at']);
        });
    }
};
