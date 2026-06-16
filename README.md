# BANGBAN — Tambal Ban Panggilan Online

Platform pemesanan jasa tambal ban panggilan yang menghubungkan pengguna dengan mitra teknisi ban terdekat secara real-time.

---

## Fitur per Pengguna

### 👤 User (Pelanggan)

#### Autentikasi
- Registrasi akun dengan nama, email, nomor HP, dan password
- Login dengan throttle proteksi (maks. 10x percobaan per menit)
- Logout dari semua sesi

#### Pemesanan Layanan
- Pilih jenis layanan: **Tambal Ban**, **Isi Angin / Nitrogen**, atau **Ganti Ban**
- Set lokasi via peta interaktif (Leaflet + OpenStreetMap) dengan GPS otomatis
- Tampil daftar mitra terdekat dalam radius 5 km (Haversine formula)
- Estimasi biaya otomatis (biaya layanan + biaya panggil per km)
- Tambah catatan lokasi (opsional)
- Pilih metode pembayaran:
  - **COD (Tunai)** — bayar langsung ke mitra setelah selesai
  - **Online Payment (DOKU)** — QRIS, ShopeePay, DANA, OVO, Transfer Bank

#### Tracking Pesanan Real-time
- Status "Menunggu Pembayaran" dengan tombol cek status ke DOKU
- Status "Mencari Mitra" dengan animasi radar
- Progress stepper: Mencari Mitra → Mitra Menuju → Dikerjakan → Selesai
- Auto-refresh halaman setiap 5–10 detik
- Info detail mitra yang menangani (nama, rating, total layanan, alamat)
- Batalkan pesanan selama belum selesai

#### Komunikasi dengan Mitra
- Chat real-time dengan mitra per pesanan
- Tombol telepon langsung ke nomor HP mitra
- Tombol WhatsApp langsung ke mitra
- Badge notifikasi pesan belum dibaca

#### Riwayat & Rating
- Riwayat semua pesanan dengan status dan detail biaya
- Rating bintang (1–5) + ulasan teks setelah pesanan selesai
- Riwayat pesanan dipaginasi (10 per halaman)

#### Profil & Pengaturan
- Update nama, email, nomor HP
- Ganti password
- Foto profil (upload)
- Mode gelap / terang

#### Lainnya
- Halaman SOS Darurat (112)
- Halaman "Tentang" aplikasi

---

### 🔧 Mitra (Teknisi)

#### Pendaftaran & Aktivasi
- Daftar mitra dengan data usaha: nama usaha, alamat, lokasi GPS, jenis layanan, jam operasional, foto usaha, rekening bank
- Pembayaran pendaftaran **Rp 250.000** via DOKU (sudah termasuk starter kit + 1 bulan langganan)
- Waiting screen saat akun menunggu verifikasi admin
- Notifikasi status akun (pending / aktif / nonaktif)

#### Dashboard
- Statistik: total pesanan selesai, pendapatan bulan ini, rating rata-rata
- Pesanan aktif yang sedang ditangani
- Toggle buka/tutup toko (is_open)

#### Manajemen Pesanan
- Lihat daftar pesanan masuk dari user terdekat
- Terima pesanan (otomatis assign ke mitra, status: `mitra_menuju`)
- Update status pesanan bertahap: **Mitra Menuju → Dikerjakan → Selesai**
- Tampil route map ke lokasi user (OSRM routing via Dijkstra)
- Batalkan pesanan yang sedang ditangani
- Polling pesanan baru masuk secara otomatis

#### Saldo & Keuangan
- Saldo masuk otomatis setelah pesanan ewallet selesai
- Riwayat transaksi saldo (masuk/keluar)
- Ajukan pencairan saldo ke rekening bank terdaftar

#### Langganan Bulanan
- Cek status langganan aktif dan tanggal kadaluarsa
- Perpanjang langganan **Rp 150.000/bulan** via DOKU
- Riwayat semua pembayaran (pendaftaran & langganan) dengan status
- Tombol cek status pembayaran manual

#### Komunikasi
- Chat real-time dengan pelanggan per pesanan
- Inbox semua percakapan aktif

#### Profil
- Update profil usaha: nama, alamat, lokasi GPS, jenis layanan, jam operasional
- Update rekening bank (untuk pencairan saldo)
- Update foto profil & foto usaha

---

### 🛡️ Admin (Web)

#### Dashboard
- Statistik platform: total user, total mitra aktif, total pesanan, pendapatan platform

#### Manajemen Mitra
- Daftar semua mitra dengan filter status (pending / aktif / nonaktif)
- Daftar mitra pending yang menunggu verifikasi
- Verifikasi mitra (aktifkan akun setelah bayar pendaftaran)
- Nonaktifkan mitra yang melanggar ketentuan
- Aktifkan kembali mitra yang sudah nonaktif

#### Manajemen Pesanan
- Monitoring semua pesanan dari semua user
- Detail per pesanan: status, layanan, biaya, pembayaran, mitra

#### Manajemen User
- Daftar semua user terdaftar
- Detail profil dan riwayat pesanan per user

#### Keuangan
- Daftar semua transaksi pembayaran mitra (pendaftaran & langganan)
- Daftar permintaan pencairan saldo mitra
- Konfirmasi pencairan saldo selesai

#### Peta & Tarif
- Peta real-time lokasi semua mitra aktif (Leaflet + OpenStreetMap)
- Kelola tarif layanan (harga tambal ban, isi angin, ganti ban, biaya panggil per km)

---

## Tech Stack

### Backend

| Komponen  | Teknologi                             |
| --------- | ------------------------------------- |
| Framework | Laravel 11                            |
| PHP       | ^8.3                                  |
| Database  | MySQL                                 |
| Auth API  | Laravel Sanctum                       |
| Auth Web  | Laravel Session                       |
| Payment   | DOKU Checkout API                     |
| Maps      | Leaflet.js + OpenStreetMap            |
| Routing   | OSRM (Dijkstra algorithm)             |
| Queue     | Database queue                        |

### Mobile (React Native)

| Komponen    | Teknologi                       |
| ----------- | ------------------------------- |
| Framework   | React Native 0.76 + Expo SDK 52 |
| Language    | TypeScript                      |
| Navigation  | Expo Router v4 (file-based)     |
| Styling     | NativeWind v4 (Tailwind CSS)    |
| HTTP Client | Axios                           |
| Maps        | Leaflet.js via WebView          |
| Storage     | expo-secure-store / localStorage (web) |
| Payment     | DOKU via in-app WebView         |

---

## Instalasi & Setup

### Prasyarat

- PHP >= 8.3 + Composer
- Node.js >= 18 + NPM
- MySQL
- Laragon (disarankan) atau XAMPP

### 1. Setup Laravel Backend

```bash
# Masuk ke folder project
cd bangban_fix

# Install PHP dependencies
composer install

# Setup environment
cp .env.example .env
php artisan key:generate

# Konfigurasi .env (DB, DOKU, APP_URL)

# Jalankan migrasi + seeder
php artisan migrate
php artisan db:seed

# Link storage untuk foto upload
php artisan storage:link

# Build assets web
npm install && npm run build

# Jalankan server
php artisan serve
```

Akses web di: `http://127.0.0.1:8000`

### 2. Setup Mobile App

```bash
# Masuk ke folder mobile
cd bangban-mobile

# Install dependencies
npm install

# Konfigurasi IP API di lib/api.ts
# Ganti dengan IP lokal laptop (cek: ipconfig)
# export const API_URL = 'http://192.168.x.x/bangban_fix/public/api';

# Jalankan Expo
npx expo start

# Untuk web
npx expo start --web
```

Download **Expo Go** di HP → scan QR code di terminal.  
HP dan laptop harus terhubung ke **WiFi yang sama**.

---

## Konfigurasi `.env`

```env
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bangban_online
DB_USERNAME=root
DB_PASSWORD=

DOKU_CLIENT_ID=your_client_id
DOKU_SECRET_KEY=your_secret_key
DOKU_BASE_URL=https://api-sandbox.doku.com
# Production: https://api.doku.com
```

---

## Akun Demo

| Role  | Email            | Password |
| ----- | ---------------- | -------- |
| User  | user@bangban.id  | password |
| Mitra | mitra@bangban.id | password |
| Admin | admin@bangban.id | password |

> Dibuat otomatis saat `php artisan db:seed`

---

## Alur Sistem

### Alur User (Pelanggan)

```
Daftar / Login
  → Pilih Layanan & Set Lokasi di Peta
  → Lihat Mitra Terdekat + Estimasi Biaya
  → Pilih Pembayaran (COD / E-Wallet)
  → [E-Wallet] Bayar via DOKU → Cek Status → Lanjut
  → Mencari Mitra (polling otomatis)
  → Mitra Ditemukan → Tracking Real-time
  → Pesanan Selesai → Rating & Ulasan
```

### Alur Mitra (Teknisi)

```
Daftar + Upload Data Usaha
  → Bayar Pendaftaran Rp 250.000 via DOKU
  → Tunggu Verifikasi Admin
  → Login → Toggle Buka Toko
  → Lihat Pesanan Masuk → Terima Pesanan
  → Update Status (Menuju → Dikerjakan → Selesai)
  → Saldo Masuk (ewallet) / Bayar COD Langsung
  → Cairkan Saldo ke Rekening
  → Perpanjang Langganan Rp 150.000/bulan
```

### Alur Admin

```
Login → Dashboard Statistik
  → Verifikasi Mitra Pending
  → Monitor Pesanan & Pembayaran
  → Konfirmasi Pencairan Saldo
  → Atur Tarif Layanan
```

---

## API Endpoints

### Public

```
POST /api/login
POST /api/register
POST /api/daftar-mitra
GET  /api/harga-layanan
```

### User (Sanctum Auth)

```
GET  /api/me
PUT  /api/profil
POST /api/profil/foto
GET  /api/user/stats
GET  /api/mitra-terdekat
POST /api/pesanan
GET  /api/pesanan/aktif
GET  /api/pesanan/{id}
POST /api/pesanan/{id}/cancel
GET  /api/pesanan/{id}/cek-bayar
GET  /api/riwayat
POST /api/pesanan/{id}/rating
GET  /api/chat/inbox
GET  /api/chat/{pesanan}/messages
POST /api/chat/{pesanan}/send
GET  /api/chat/unread
POST /api/logout
```

### Mitra (Sanctum Auth)

```
GET  /api/mitra/dashboard
POST /api/mitra/toggle-open
GET  /api/mitra/pesanan-masuk
GET  /api/mitra/pesanan/incoming
POST /api/mitra/pesanan/{id}/terima
PATCH /api/mitra/pesanan/{id}/status
POST /api/mitra/pesanan/{id}/cancel
GET  /api/mitra/saldo
POST /api/mitra/saldo/cairkan
GET  /api/mitra/riwayat
PUT  /api/mitra/profil
GET  /api/mitra/langganan
POST /api/mitra/langganan/bayar
POST /api/mitra/pendaftaran/bayar
GET  /api/mitra/pembayaran/status
```

### DOKU Webhook (Tanpa Auth)

```
GET  /pesanan/callback       ← redirect browser setelah user bayar
GET  /pembayaran/callback    ← redirect browser setelah mitra bayar
POST /pembayaran/notify      ← server-to-server notification dari DOKU
```

---

## Role & Middleware

| Route      | Middleware           | Akses                  |
| ---------- | -------------------- | ---------------------- |
| `/admin/*` | `auth`, `role:admin` | Admin panel (web)      |
| `/mitra/*` | `auth`, `role:mitra` | Mitra web dashboard    |
| `/home`, `/pesan`, dll | `auth`, `role:user` | User web dashboard |
| `/api/*`   | `auth:sanctum`       | Mobile API             |
| `/pesanan/callback` | — | Publik (DOKU redirect) |
| `/pembayaran/notify` | — | Publik (DOKU webhook) |

---

## Struktur Project

```
bangban_fix/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/                  # Mobile API (Sanctum)
│   │   │   │   ├── AuthApiController.php
│   │   │   │   ├── PesananApiController.php
│   │   │   │   ├── MitraApiController.php
│   │   │   │   └── ChatApiController.php
│   │   │   ├── AdminController.php
│   │   │   ├── AuthController.php
│   │   │   ├── MitraController.php
│   │   │   ├── PembayaranController.php
│   │   │   ├── UserController.php
│   │   │   └── ChatController.php
│   │   ├── Middleware/
│   │   │   └── RoleMiddleware.php
│   │   └── Requests/                 # Form validation
│   ├── Models/
│   │   ├── User.php
│   │   ├── Mitra.php
│   │   ├── Pesanan.php
│   │   ├── Chat.php
│   │   ├── Rating.php
│   │   ├── SaldoMitra.php
│   │   ├── PembayaranMitra.php
│   │   └── Setting.php
│   └── Services/
│       ├── DokuService.php           # DOKU payment integration
│       ├── PesananService.php        # Order business logic + Haversine
│       ├── PembayaranService.php     # Mitra payment flow
│       └── SaldoService.php          # Saldo & pencairan
├── routes/
│   ├── api.php                       # API routes (Sanctum)
│   └── web.php                       # Web routes (session)
├── resources/views/                  # Blade templates
│   ├── user/                         # Halaman user web
│   ├── mitra/                        # Halaman mitra web
│   ├── admin/                        # Halaman admin web
│   └── layouts/
├── database/
│   ├── migrations/
│   └── seeders/
│       └── DatabaseSeeder.php
└── bangban-mobile/                   # Expo React Native App
    ├── app/
    │   ├── (auth)/
    │   │   ├── login.tsx
    │   │   ├── register.tsx
    │   │   └── daftar-mitra.tsx
    │   ├── (user)/
    │   │   ├── home.tsx
    │   │   ├── pesan.tsx             # Order + peta + pilih pembayaran
    │   │   ├── tracking.tsx          # Status pesanan real-time
    │   │   ├── riwayat.tsx
    │   │   ├── chat.tsx
    │   │   ├── chat-room.tsx
    │   │   ├── profil.tsx
    │   │   ├── edit-profil.tsx
    │   │   ├── rating.tsx
    │   │   └── tentang.tsx
    │   └── (mitra)/
    │       ├── dashboard.tsx
    │       ├── pesanan.tsx           # Pesanan masuk + route map OSRM
    │       ├── riwayat.tsx
    │       ├── profil.tsx
    │       ├── edit-profil.tsx
    │       ├── saldo.tsx
    │       ├── langganan.tsx         # Langganan + pembayaran DOKU
    │       ├── chat.tsx
    │       ├── chat-room.tsx
    │       └── waiting.tsx           # Menunggu verifikasi admin
    ├── lib/
    │   ├── api.ts                    # Axios instance + base URL
    │   ├── auth-context.tsx          # Auth state & token management
    │   └── storage.ts                # Cross-platform storage (native/web)
    └── components/
        └── BackHeader.tsx
```

---

## Deployment Notes

- Ganti `DOKU_BASE_URL` ke `https://api.doku.com` untuk production
- Set `APP_ENV=production` dan `APP_DEBUG=false`
- Jalankan `php artisan storage:link` untuk foto upload
- DOKU notification webhook (`POST /pembayaran/notify`) butuh URL publik yang accessible dari internet
- Untuk production, gunakan HTTPS dan set `SESSION_SECURE_COOKIE=true`

---

## Lisensi

MIT
