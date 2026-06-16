# BANGBAN Features

## User (Mobile)

- Pesan layanan tambal ban, isi angin, atau ganti ban dengan peta interaktif.
- Pilih metode pembayaran: tunai (COD) atau e-wallet via DOKU.
- Tracking pesanan real-time dengan progress stepper.
- Chat langsung dengan mitra melalui panggilan telepon & WhatsApp.
- Beri rating dan ulasan setelah pesanan selesai.
- Lihat riwayat pesanan dengan status badge.
- Mode gelap / terang di profil.
- Fitur SOS darurat (112).

## Mitra (Mobile)

- Dashboard mitra menampilkan saldo, statistik, pesanan aktif, dan rating.
- Terima pesanan dengan panduan route map OSRM.
- Update status pesanan dari "mitra menuju" → "dikerjakan" → "selesai".
- Melihat saldo dan ajukan pencairan dana.
- Bayar pendaftaran mitra (Rp 250.000) dan langganan bulanan (Rp 150.000) melalui DOKU WebView.
- Chat dengan pelanggan untuk koordinasi lokasi atau status.
- Toggle status buka/tutup toko.
- Waiting screen saat akun masih menunggu verifikasi admin.
- Kelola foto profil dan profil usaha.

## Admin (Web)

- Dashboard statistik platform.
- Verifikasi, aktivasi, dan nonaktifkan mitra.
- Monitoring semua pesanan aktif dan riwayat pesanan.
- Manajemen pembayaran mitra dan pencairan saldo.
- Peta lokasi semua mitra aktif.

## Technical & Supporting Features

- Backend API menggunakan Laravel dengan autentikasi Sanctum.
- Payment gateway terintegrasi dengan DOKU Checkout API.
- Peta menggunakan Leaflet.js + OpenStreetMap.
- Routing jarak / rute menggunakan OSRM (Dijkstra algorithm).
- Mobile app dibangun dengan React Native + Expo, TypeScript, dan NativeWind.
- Axios untuk komunikasi API mobile.
- Penyimpanan aman menggunakan expo-secure-store.
- Pembayaran e-wallet DOKU dijalankan di dalam in-app WebView.

## Hubungan Antar Fitur

- **User → Mitra:** User membuat pesanan via aplikasi, lalu backend menugaskan mitra terdekat berdasarkan data lokasi. Mitra menerima pesanan, memperbarui status, dan user melihat status tersebut secara real-time.
- **User → Payment:** User memilih metode pembayaran, dan jika pilih e-wallet, frontend mobile membuka DOKU WebView untuk menyelesaikan transaksi. Backend memverifikasi callback DOKU lalu melanjutkan proses pencarian mitra.
- **Mitra → Saldo & Payout:** Setelah pesanan selesai, sistem mencatat pendapatan ke saldo mitra. Mitra dapat mengajukan pencairan saldo melalui aplikasi, lalu admin memprosesnya di panel web.
- **Mitra → Admin:** Mitra harus diverifikasi oleh admin setelah pendaftaran. Admin dapat mengaktifkan atau menonaktifkan mitra, dan mitra menunggu status verifikasi di layar waiting.
- **Admin → Pengawasan:** Admin memonitor seluruh pesanan dan mitra aktif melalui dashboard. Data order, lokasi mitra, dan status payout terhubung ke backend yang menyimpan semua aktivitas.
- **Maps & Routing → Semua Peran:** Maps digunakan oleh user untuk menentukan lokasi dan melihat rute; oleh mitra untuk menavigasi ke lokasi user; oleh admin untuk memantau jaringan mitra aktif.
- **Chat → Coordinasi:** Fitur chat menjadi penghubung antara user dan mitra selama proses pemesanan, memudahkan perbaikan lokasi dan detail layanan.
- **Rating → Quality Loop:** Rating dan ulasan dari user mempengaruhi reputasi mitra, membantu admin dan sistem menjaga kualitas layanan di platform.
