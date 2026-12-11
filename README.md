# BukuWaroeng

Pembukuan, inventory, dan analitik sederhana untuk warung dan toko kecil. MVP: dashboard ringkasan dan peringatan stok menipis.

Stack: Laravel (terbaru), MySQL, Blade + Tailwind (starter kit Laravel Breeze), Chart.js untuk grafik.

## Prasyarat
- PHP 8.2+ dengan ekstensi `pdo_mysql` dan `pdo_sqlite` (SQLite dipakai test)
- Composer 2
- Node.js 18+ dan npm
- MySQL 8 / MariaDB 10.6+
- Koneksi internet saat pemasangan; Chart.js dan font dimuat dari CDN saat aplikasi dibuka

## Instalasi
Folder ini berisi kode aplikasi BukuWaroeng. Kerangka Laravel dan Breeze dipasang oleh skrip:

```bash
./setup.sh
```

Skrip membuat kerangka Laravel, memasang Breeze (login, registrasi, profil), menyatukannya dengan kode di folder ini, mengatur `.env` (nama aplikasi, MySQL, bahasa `id`, zona waktu `Asia/Jakarta`), lalu memasang dependensi dan membangun aset. Berkas BukuWaroeng tidak ditimpa.

Setelah itu:

```bash
mysql -u root -p -e "CREATE DATABASE bukuwaroeng CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
php artisan migrate --seed
php artisan serve
```

Buka http://localhost:8000 dan masuk dengan akun demo `demo@bukuwaroeng.test` / `password`. Atau daftar akun baru; datanya terpisah dari akun lain.

Jika kredensial MySQL kamu bukan `root` tanpa kata sandi, ubah `DB_USERNAME` dan `DB_PASSWORD` di `.env` sebelum migrasi.

## Fitur
- **Akun**: registrasi, login, logout, profil (Breeze).
- **Produk dan kategori**: harga beli, harga jual, satuan, stok, batas stok minimum.
- **Stok**: stok masuk, keluar, dan penyesuaian (stok opname). Setiap perubahan tercatat di riwayat dengan stok sesudahnya.
- **Penjualan**: pilih produk dan jumlah, total dihitung otomatis, stok berkurang, tercatat sebagai pemasukan.
- **Pengeluaran**: dicatat per kategori sederhana.
- **Stok menipis**: produk dengan stok **kurang dari atau sama dengan** batas minimum ditandai di daftar produk, di badge menu Produk, dan di dashboard. Ada filter cepat "Stok menipis".
- **Dashboard**: penjualan, pengeluaran, laba (hari ini dan bulan ini), grafik 14 hari, produk terlaris, peringatan stok, transaksi terbaru.
- **Laporan** dengan filter tanggal: keuangan (grafik pemasukan vs pengeluaran), penjualan (bisa diunduh CSV), dan stok (masuk, keluar, nilai stok).

Estimasi laba = pemasukan penjualan dikurangi pengeluaran pada periode yang sama. Karena belanja barang dicatat sebagai pengeluaran, harga beli tidak dihitung lagi sebagai biaya.

## Keputusan desain
- **Data antar akun terpisah** lewat trait `App\Models\Concerns\BelongsToUser` (global scope `user_id`). Mengakses data akun lain lewat URL menghasilkan 404, dan validasi `exists` selalu dibatasi ke pemilik.
- **Konsistensi data**: semua perubahan stok lewat `StockService` dan penjualan lewat `SaleService`, dalam satu transaksi database dengan baris produk dikunci (`lockForUpdate`). Penjualan yang stoknya kurang dibatalkan seluruhnya.
- **Riwayat harga**: item penjualan menyimpan nama, harga jual, dan harga beli saat transaksi, jadi laporan lama tidak berubah bila harga produk diubah.
- Stok dihitung dalam bilangan bulat. Barang timbangan pecahan (misalnya 0,5 kg) belum didukung.
- Jumlah uang disimpan sebagai rupiah bulat.

## Struktur
```
app/Models/Concerns/BelongsToUser.php   isolasi data per akun
app/Services/{Stock,Sale,Report}Service.php
app/Http/{Controllers,Requests}/
database/migrations, factories, seeders
resources/views/                        layout, dashboard, produk, stok, penjualan, laporan
public/css/bukuwaroeng.css              gaya identitas visual
public/brand/                           logo (lihat BRAND.md)
lang/id*                                terjemahan Indonesia
tests/Feature/                          penjualan mengurangi stok, deteksi stok menipis, isolasi akun
```

## Pengujian
```bash
php artisan test
```
Test inti: penjualan mengurangi stok dan mencatat pemasukan, penjualan ditolak bila stok kurang, penyesuaian stok, data akun lain tidak bisa diakses, dan deteksi serta tampilan stok menipis.

## Belum termasuk
Multi-cabang, pembayaran online/POS, aplikasi mobile, notifikasi WhatsApp/email, ekspor Excel/PDF, pembatalan (void) penjualan.
"# buku_waroeng" 
"# buku_waroeng" 
