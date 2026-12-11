# Issue: Membuat Project BukuWaroeng (Laravel)

## Tujuan

Membuat project baru di folder ini menggunakan **Laravel** untuk **BukuWaroeng**: platform berbasis website untuk **pembukuan, inventory, dan analitik** usaha kecil (warung/toko). Versi awal (MVP) harus memiliki **dashboard** ringkasan usaha dan **peringatan stok menipis (low stock warning)**.

## Tech Stack

| Kebutuhan | Pilihan |
|---|---|
| Framework | Laravel (versi stabil terbaru) |
| Database | MySQL |
| Frontend | Blade + Tailwind CSS (bawaan ekosistem Laravel) |
| Grafik dashboard | Library chart ringan (misalnya Chart.js) |
| Autentikasi | Starter kit resmi Laravel |

> Catatan: pilihan di atas adalah asumsi default. Jika ada preferensi lain (misalnya Livewire atau Inertia), boleh disesuaikan selama tetap sederhana.

## Ruang Lingkup MVP

**Termasuk:**
- Autentikasi pengguna
- Manajemen produk dan kategori
- Pencatatan stok (masuk, keluar, penyesuaian)
- Pencatatan penjualan dan pengeluaran (pembukuan)
- Peringatan stok menipis
- Dashboard ringkasan
- Laporan sederhana dengan filter periode

**Tidak termasuk (untuk tahap berikutnya):**
- Multi-cabang / multi-toko
- Integrasi pembayaran online atau perangkat kasir (POS hardware)
- Aplikasi mobile
- Notifikasi eksternal (WhatsApp/email), kecuali sebagai opsional

## Rencana Implementasi

### 1. Inisialisasi Project
- Buat project Laravel langsung di folder ini (bukan di subfolder baru).
- Siapkan konfigurasi `.env` untuk koneksi MySQL dan nama aplikasi "BukuWaroeng".
- Pasang starter kit autentikasi (login, logout, registrasi).
- Atur bahasa dan zona waktu ke Indonesia.

### 2. Desain Data
Rancang model dan migrasi untuk entitas utama berikut:
- **Kategori** dan **Produk** (termasuk harga beli, harga jual, satuan, stok saat ini, dan batas stok minimum)
- **Pergerakan stok** (riwayat stok masuk, keluar, dan penyesuaian per produk)
- **Penjualan** beserta item-itemnya
- **Pengeluaran** (biaya operasional/pembelian barang)

Semua data dimiliki oleh pengguna/usaha tertentu agar tidak tercampur antar akun.

### 3. Modul Inventory
- CRUD kategori dan produk.
- Pencatatan stok masuk, stok keluar manual, dan penyesuaian stok (stock opname).
- Setiap perubahan stok wajib tercatat di riwayat pergerakan stok.

### 4. Modul Pembukuan
- Pencatatan penjualan: memilih produk dan jumlah, total dihitung otomatis.
- Penjualan otomatis **mengurangi stok** dan tercatat sebagai pemasukan.
- Pencatatan pengeluaran dengan kategori sederhana.
- Ringkasan keuangan: pemasukan, pengeluaran, dan estimasi laba per periode.

### 5. Peringatan Stok Menipis
- Produk dianggap menipis jika stok saat ini **kurang dari atau sama dengan** batas stok minimum.
- Tandai produk menipis dengan indikator jelas di daftar produk.
- Tampilkan daftar produk menipis di dashboard (dengan badge jumlah/peringatan mencolok).
- Opsional: filter cepat "Stok Menipis" di halaman produk.

### 6. Dashboard
Tampilkan ringkasan utama:
- Penjualan, pengeluaran, dan laba (hari ini dan bulan ini)
- Grafik tren penjualan
- Produk terlaris
- Daftar peringatan stok menipis
- Transaksi terbaru

### 7. Analitik & Laporan
- Laporan penjualan, stok, dan keuangan dengan filter rentang tanggal.
- Analitik sederhana: produk terlaris, tren penjualan, perbandingan pemasukan vs pengeluaran.
- Opsional: ekspor laporan ke CSV/Excel atau PDF.

### 8. Data Contoh & Dokumentasi
- Siapkan seeder berisi akun demo, beberapa produk (termasuk yang stoknya menipis), dan contoh transaksi agar dashboard langsung terlihat berisi.
- Buat `README.md` singkat: prasyarat, instalasi, setup `.env`, migrasi + seeder, dan cara menjalankan.

### 9. Pengujian Dasar
- Tambahkan test untuk alur terpenting: penjualan mengurangi stok, dan logika deteksi stok menipis.

## Kriteria Selesai (Acceptance Criteria)

- [ ] Project Laravel berjalan di folder ini dan terhubung ke MySQL
- [ ] Pengguna dapat registrasi, login, dan logout
- [ ] Pengguna dapat mengelola kategori dan produk
- [ ] Stok masuk, keluar, dan penyesuaian tercatat di riwayat
- [ ] Penjualan mengurangi stok dan tercatat sebagai pemasukan
- [ ] Pengeluaran dapat dicatat dan masuk ke ringkasan keuangan
- [ ] Produk dengan stok di bawah/sama dengan batas minimum ditandai dan muncul di dashboard
- [ ] Dashboard menampilkan ringkasan keuangan, grafik, produk terlaris, dan peringatan stok
- [ ] Laporan dapat difilter berdasarkan periode
- [ ] Data pengguna satu akun tidak terlihat oleh akun lain
- [ ] Seeder dan README tersedia; test dasar lulus

## Catatan untuk Implementer

- Prioritaskan fitur inti dan kesederhanaan; ikuti konvensi standar Laravel (model, controller, form request, policy).
- Hindari menambah package di luar kebutuhan; gunakan fitur bawaan Laravel bila memungkinkan.
- Perubahan stok dan pencatatan transaksi sebaiknya dilakukan secara atomik (satu transaksi database) agar data konsisten.
- Jika ada keputusan kecil yang tidak dijelaskan di sini (nama field, tampilan, dll.), pilih opsi paling umum dan sederhana.
- langsung buatin logonya sama identitas visual juga
