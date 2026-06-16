<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('label');
            $table->decimal('value', 12, 2)->default(0);
            $table->string('satuan')->nullable()->comment('Satuan nilai, misal: Rp/layanan, Rp/km');
            $table->string('group')->default('tarif')->comment('Grup pengaturan: tarif, biaya_panggil, dll');
            $table->timestamps();
        });

        // Seed default pricing values
        DB::table('settings')->insert([
            // Harga layanan dasar
            [
                'key'     => 'harga_tambal_ban',
                'label'   => 'Harga Tambal Ban Motor',
                'value'   => 35000,
                'satuan'  => 'Rp/layanan',
                'group'   => 'tarif_layanan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key'     => 'harga_isi_angin',
                'label'   => 'Harga Isi Angin / Nitrogen (per ban)',
                'value'   => 5000,
                'satuan'  => 'Rp/ban',
                'group'   => 'tarif_layanan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key'     => 'harga_ganti_ban',
                'label'   => 'Harga Ganti Ban Motor',
                'value'   => 80000,
                'satuan'  => 'Rp/layanan',
                'group'   => 'tarif_layanan',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Biaya panggil
            [
                'key'     => 'biaya_per_km',
                'label'   => 'Biaya Panggil per KM',
                'value'   => 5000,
                'satuan'  => 'Rp/km',
                'group'   => 'biaya_panggil',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key'     => 'biaya_minimum_panggil',
                'label'   => 'Biaya Panggil Minimum',
                'value'   => 5000,
                'satuan'  => 'Rp',
                'group'   => 'biaya_panggil',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key'     => 'biaya_default_panggil',
                'label'   => 'Biaya Panggil Default (saat mitra tidak terdeteksi)',
                'value'   => 10000,
                'satuan'  => 'Rp',
                'group'   => 'biaya_panggil',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Biaya platform mitra
            [
                'key'     => 'biaya_pendaftaran_mitra',
                'label'   => 'Biaya Pendaftaran Mitra',
                'value'   => 250000,
                'satuan'  => 'Rp',
                'group'   => 'biaya_mitra',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key'     => 'biaya_langganan_mitra',
                'label'   => 'Biaya Langganan Mitra (per bulan)',
                'value'   => 150000,
                'satuan'  => 'Rp/bulan',
                'group'   => 'biaya_mitra',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key'     => 'potongan_pencairan_persen',
                'label'   => 'Potongan Pencairan Saldo Mitra (%)',
                'value'   => 1,
                'satuan'  => '%',
                'group'   => 'biaya_mitra',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
