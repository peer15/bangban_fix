<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Mitra;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key constraints to clean up tables safely
        Schema::disableForeignKeyConstraints();
        DB::table('ratings')->truncate();
        DB::table('chats')->truncate();
        DB::table('pembayaran_mitras')->truncate();
        DB::table('saldo_mitras')->truncate();
        DB::table('pesanans')->truncate();
        DB::table('mitras')->truncate();
        DB::table('users')->truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Admin
        User::create([
            'name' => 'Admin BANGBAN',
            'email' => 'admin@bangban.id',
            'phone' => '081234567890',
            'role' => 'admin',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        // 2. 5 Users (role: user)
        $usersData = [
            [
                'name' => 'Pengguna Demo (User 1)',
                'email' => 'user@bangban.id',
                'phone' => '081234567891',
                'role' => 'user',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'User Demo 2',
                'email' => 'user2@bangban.id',
                'phone' => '081234567892',
                'role' => 'user',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'User Demo 3',
                'email' => 'user3@bangban.id',
                'phone' => '081234567893',
                'role' => 'user',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'User Demo 4',
                'email' => 'user4@bangban.id',
                'phone' => '081234567894',
                'role' => 'user',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
            [
                'name' => 'User Demo 5',
                'email' => 'user5@bangban.id',
                'phone' => '081234567895',
                'role' => 'user',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ],
        ];

        foreach ($usersData as $userData) {
            User::create($userData);
        }

        // 3. 6 Mitras (role: mitra) with specific location requirements
        // Reference point (User Center): -6.568369908405589, 110.68431185121763
        $mitrasData = [
            // [1-5 km] Mitra 1: Pak Slamet (~1.7 km)
            [
                'user' => [
                    'name' => 'Pak Slamet',
                    'email' => 'mitra@bangban.id',
                    'phone' => '081111111111',
                    'role' => 'mitra',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ],
                'mitra' => [
                    'nama_usaha' => 'Tambal Ban Pak Slamet (Sengon)',
                    'alamat' => 'Jl. Raya Jepara - Kudus, Sengon, Jepara (~1.7 km dari User)',
                    'latitude' => -6.556370,
                    'longitude' => 110.694312,
                    'layanan' => ['tambal-ban', 'isi-angin'],
                    'jam_buka' => '06:00',
                    'jam_tutup' => '22:00',
                    'status' => 'aktif',
                    'is_open' => true,
                    'is_ready' => true,
                    'subscription_sampai' => now()->addMonth(),
                    'rating' => 4.8,
                    'total_layanan' => 230,
                    'saldo' => 500000,
                ]
            ],
            // [1-5 km] Mitra 2: Pak Joko (~3.7 km)
            [
                'user' => [
                    'name' => 'Pak Joko',
                    'email' => 'mitra2@bangban.id',
                    'phone' => '081111111112',
                    'role' => 'mitra',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ],
                'mitra' => [
                    'nama_usaha' => 'Isi Angin Pak Joko (Bandengan)',
                    'alamat' => 'Jl. Pemandian Bandengan, Jepara (~3.7 km dari User)',
                    'latitude' => -6.593370,
                    'longitude' => 110.662312,
                    'layanan' => ['isi-angin'],
                    'jam_buka' => '07:00',
                    'jam_tutup' => '21:00',
                    'status' => 'aktif',
                    'is_open' => true,
                    'is_ready' => true,
                    'subscription_sampai' => now()->addMonth(),
                    'rating' => 4.5,
                    'total_layanan' => 120,
                    'saldo' => 250000,
                ]
            ],
            // [Di Jepara tapi > 8 km] Mitra 3: Pak Budi (~12.5 km)
            [
                'user' => [
                    'name' => 'Pak Budi',
                    'email' => 'mitra3@bangban.id',
                    'phone' => '081111111113',
                    'role' => 'mitra',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ],
                'mitra' => [
                    'nama_usaha' => 'Ganti Ban Pak Budi (Batealit)',
                    'alamat' => 'Jl. Raya Batealit, Jepara (~12.5 km dari User)',
                    'latitude' => -6.648370,
                    'longitude' => 110.764312,
                    'layanan' => ['ganti-ban', 'tambal-ban', 'isi-angin'],
                    'jam_buka' => '08:00',
                    'jam_tutup' => '17:00',
                    'status' => 'aktif',
                    'is_open' => true,
                    'is_ready' => true,
                    'subscription_sampai' => now()->addMonth(),
                    'rating' => 4.7,
                    'total_layanan' => 85,
                    'saldo' => 150000,
                ]
            ],
            // [Luar Kota Jepara - Kudus] Mitra 4: Pak Ahmad (~40 km)
            [
                'user' => [
                    'name' => 'Pak Ahmad',
                    'email' => 'mitra4@bangban.id',
                    'phone' => '081111111114',
                    'role' => 'mitra',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ],
                'mitra' => [
                    'nama_usaha' => 'Tambal Ban Kudus Indah',
                    'alamat' => 'Jl. Sunan Kudus, Demaan, Kec. Kota Kudus, Kudus (~40 km dari User)',
                    'latitude' => -6.8048,
                    'longitude' => 110.8412,
                    'layanan' => ['tambal-ban', 'isi-angin'],
                    'jam_buka' => '06:00',
                    'jam_tutup' => '23:00',
                    'status' => 'aktif',
                    'is_open' => true,
                    'is_ready' => true,
                    'subscription_sampai' => now()->addMonth(),
                    'rating' => 4.6,
                    'total_layanan' => 150,
                    'saldo' => 300000,
                ]
            ],
            // [Luar Kota Jepara - Demak] Mitra 5: Pak Ali (~34 km)
            [
                'user' => [
                    'name' => 'Pak Ali',
                    'email' => 'mitra5@bangban.id',
                    'phone' => '081111111115',
                    'role' => 'mitra',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ],
                'mitra' => [
                    'nama_usaha' => 'Bengkel Ban Ali Demak',
                    'alamat' => 'Jl. Sultan Fatah, Bintoro, Kec. Demak, Demak (~34 km dari User)',
                    'latitude' => -6.8946,
                    'longitude' => 110.6385,
                    'layanan' => ['ganti-ban', 'tambal-ban'],
                    'jam_buka' => '08:00',
                    'jam_tutup' => '18:00',
                    'status' => 'aktif',
                    'is_open' => true,
                    'is_ready' => true,
                    'subscription_sampai' => now()->addMonth(),
                    'rating' => 4.4,
                    'total_layanan' => 60,
                    'saldo' => 100000,
                ]
            ],
            // [Luar Kota Jepara - Semarang] Mitra 6: Pak Eko (~52 km)
            [
                'user' => [
                    'name' => 'Pak Eko',
                    'email' => 'mitra6@bangban.id',
                    'phone' => '081111111116',
                    'role' => 'mitra',
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                ],
                'mitra' => [
                    'nama_usaha' => 'Eko Jaya Ban Semarang',
                    'alamat' => 'Jl. Pemuda, Sekayu, Kec. Semarang Tengah, Kota Semarang (~52 km dari User)',
                    'latitude' => -6.9932,
                    'longitude' => 110.4203,
                    'layanan' => ['ganti-ban', 'tambal-ban', 'isi-angin'],
                    'jam_buka' => '00:00',
                    'jam_tutup' => '23:59',
                    'status' => 'aktif',
                    'is_open' => true,
                    'is_ready' => true,
                    'subscription_sampai' => now()->addMonth(),
                    'rating' => 4.9,
                    'total_layanan' => 420,
                    'saldo' => 800000,
                ]
            ]
        ];

        foreach ($mitrasData as $data) {
            $createdUser = User::create($data['user']);
            
            $mitraFields = $data['mitra'];
            $mitraFields['user_id'] = $createdUser->id;
            
            Mitra::create($mitraFields);
        }
    }
}
