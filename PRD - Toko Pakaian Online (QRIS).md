# PRD: Toko Pakaian Online dengan Pembayaran QRIS

**Penyusun:** Jeandra **Versi:** 1.0 (draf) **Tanggal:** 7 Desember 2026 **Target selesai MVP:** 11 Desember 2026

## 1. Ringkasan

Website e-commerce pakaian unisex untuk pelanggan nyata berusia 17-30 tahun. Pembeli membuat akun, memilih produk, checkout, dan membayar lewat QRIS dinamis melalui payment gateway. Status pembayaran diperbarui otomatis lewat webhook. Admin mengelola produk, stok, dan pesanan lewat panel admin.

## 2. Tujuan dan Metrik Keberhasilan

**Tujuan**

- Menyediakan toko online yang bisa dipakai untuk berjualan sungguhan.
- Mengotomatiskan konfirmasi pembayaran agar admin tidak perlu mengecek mutasi manual.
- Menjadi proyek portofolio full stack yang menunjukkan integrasi pembayaran.

**Metrik keberhasilan MVP**

- Pembeli dapat menyelesaikan alur daftar, pilih produk, checkout, bayar QRIS (sandbox) tanpa bantuan.
- Status pesanan berubah otomatis menjadi "dibayar" setelah webhook diterima.
- Admin dapat menambah produk, mengatur stok, dan memproses pesanan.
- Halaman utama dan katalog tampil baik di layar ponsel.

## 3. Pengguna

| Peran | Deskripsi | Kebutuhan utama |
| --- | --- | --- |
| Pengguna (pembeli) | Usia 17-30, belanja lewat ponsel | Menemukan produk, checkout cepat, bayar mudah, melihat status pesanan |
| Admin | Pengelola toko | Mengelola produk, stok, pesanan, dan nomor resi |

Hanya ada dua peran: admin dan pengguna.

## 4. Ruang Lingkup

### 4.1 MVP (wajib, target 11 Desember)

1. **Autentikasi:** registrasi, login, logout, reset kata sandi dasar. Checkout hanya untuk pengguna yang login.
2. **Katalog produk:** daftar produk (sekitar 20 item), pencarian sederhana, filter ukuran dan warna.
3. **Detail produk:** foto, deskripsi, harga, pilihan ukuran dan warna, stok per varian.
4. **Keranjang:** tambah, ubah jumlah, hapus item.
5. **Checkout:** alamat pengiriman, ringkasan pesanan, ongkir tarif flat.
6. **Pembayaran QRIS:** pembuatan QR dinamis per pesanan lewat gateway (Midtrans atau Xendit, mode sandbox), batas waktu pembayaran, pembaruan status via webhook.
7. **Riwayat pesanan:** daftar dan detail pesanan, status pembayaran dan pengiriman, nomor resi.
8. **Panel admin dasar:** CRUD produk dan varian, pengaturan stok, daftar pesanan, ubah status pesanan, input nomor resi.

### 4.2 Ditunda ke fase 2

- Wishlist.
- Review dan rating produk.
- Size guide interaktif (di MVP cukup tabel ukuran statis di halaman produk).
- Ongkir otomatis (RajaOngkir/Biteship) dan pelacakan resi otomatis.
- Laporan penjualan.
- Kebijakan retur otomatis dan refund lewat sistem.
- Peralihan ke akun merchant produksi.

### 4.3 Di luar lingkup

- Metode pembayaran selain QRIS.
- Checkout sebagai tamu.
- Aplikasi mobile native.

## 5. Alur Pengguna Utama

**Alur pembelian**

1. Pengguna login lalu membuka katalog dan memilih produk.
2. Memilih ukuran dan warna, lalu menambah ke keranjang.
3. Di halaman checkout, mengisi atau memilih alamat dan meninjau total (subtotal + ongkir flat).
4. Menekan "Bayar"; sistem membuat pesanan berstatus **Menunggu Pembayaran** dan menampilkan QRIS dengan hitung mundur.
5. Pengguna memindai QRIS dengan aplikasi bank atau e-wallet.
6. Gateway mengirim webhook; sistem memverifikasi dan mengubah status menjadi **Dibayar**.
7. Admin memproses dan mengirim barang, mengisi nomor resi, dan status menjadi **Dikirim**.
8. Pengguna melihat status dan nomor resi di riwayat pesanan.

**Alur pembayaran gagal atau kedaluwarsa**

- Jika QRIS melewati batas waktu, pesanan menjadi **Kedaluwarsa**, stok yang dicadangkan dikembalikan, dan pengguna dapat membuat pembayaran baru dari pesanan yang sama atau memesan ulang.

## 6. Kebutuhan Fungsional

### 6.1 Pengguna

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| F-01 | Registrasi dengan nama, email, kata sandi, dan nomor telepon | Wajib |
| F-02 | Login dan logout, sesi aman | Wajib |
| F-03 | Melihat dan mencari produk, filter ukuran dan warna | Wajib |
| F-04 | Detail produk dengan varian dan ketersediaan stok | Wajib |
| F-05 | Keranjang belanja (simpan per akun) | Wajib |
| F-06 | Checkout dengan alamat pengiriman | Wajib |
| F-07 | Pembayaran QRIS dinamis dengan hitung mundur | Wajib |
| F-08 | Riwayat dan detail pesanan, termasuk nomor resi | Wajib |
| F-09 | Wishlist | Fase 2 |
| F-10 | Review produk (hanya untuk pembeli yang pesanannya selesai) | Fase 2 |

### 6.2 Admin

| ID | Kebutuhan | Prioritas |
| --- | --- | --- |
| A-01 | Login admin terpisah dengan pembatasan akses berdasarkan peran | Wajib |
| A-02 | CRUD produk: nama, deskripsi, harga, foto, kategori | Wajib |
| A-03 | Kelola varian (ukuran, warna) dan stok per varian | Wajib |
| A-04 | Melihat daftar pesanan dan filter berdasarkan status | Wajib |
| A-05 | Mengubah status pesanan dan menginput nomor resi | Wajib |
| A-06 | Melihat status pembayaran tiap pesanan | Wajib |
| A-07 | Laporan penjualan sederhana | Fase 2 |

### 6.3 Pembayaran

| ID | Kebutuhan |
| --- | --- |
| P-01 | Membuat transaksi QRIS dinamis di gateway untuk setiap pesanan dengan nominal tepat |
| P-02 | Menyimpan ID transaksi gateway dan waktu kedaluwarsa pada pesanan |
| P-03 | Endpoint webhook untuk menerima notifikasi status pembayaran |
| P-04 | Memverifikasi keaslian webhook (signature atau pengecekan status langsung ke API gateway) sebelum mengubah status |
| P-05 | Pemrosesan webhook bersifat idempoten: notifikasi ganda tidak menggandakan efek |
| P-06 | Penanganan status: pending, berhasil, kedaluwarsa, gagal |
| P-07 | Stok dicadangkan saat pesanan dibuat dan dikembalikan jika pembayaran kedaluwarsa atau gagal |

## 7. Status Pesanan

| Status | Arti | Pemicu |
| --- | --- | --- |
| Menunggu Pembayaran | Pesanan dibuat, QRIS aktif | Pengguna menekan Bayar |
| Dibayar | Pembayaran terverifikasi | Webhook berhasil |
| Diproses | Admin menyiapkan barang | Admin |
| Dikirim | Barang dikirim, resi tersedia | Admin menginput resi |
| Selesai | Barang diterima | Admin atau konfirmasi pengguna |
| Kedaluwarsa | Pembayaran tidak dilakukan tepat waktu | Sistem (batas waktu) |
| Dibatalkan | Dibatalkan sebelum pembayaran | Pengguna atau admin |

## 8. Kebutuhan Non-Fungsional

- **Responsif:** desain mobile-first; halaman utama dan katalog nyaman di layar ponsel.
- **Keamanan:** kata sandi di-hash, perlindungan CSRF, validasi input di sisi server, pembatasan akses admin, kunci API gateway disimpan di variabel lingkungan (tidak masuk repositori), verifikasi webhook.
- **Privasi:** data pelanggan (alamat, telepon) hanya dapat diakses pemilik akun dan admin.
- **Performa:** gambar produk dikompresi dan memakai lazy loading.
- **Keandalan:** pencatatan log untuk setiap webhook pembayaran agar mudah ditelusuri.
- **Tampilan:** UI bersih bergaya toko pakaian, foto produk dengan rasio konsisten, grid dua kolom di ponsel, pemilih ukuran dan warna yang jelas.

## 9. Arsitektur dan Tech Stack

| Lapisan | Pilihan |
| --- | --- |
| Backend | Laravel (PHP) |
| Database | MySQL |
| Frontend | Blade + Tailwind CSS + daisyUI atau Flowbite |
| Payment gateway | Midtrans atau Xendit (QRIS dinamis, sandbox dulu) |
| Hosting | Ditentukan kemudian (VPS kecil atau shared hosting yang mendukung PHP modern) |

**Entitas data utama:** users, products, product\_variants, carts, cart\_items, orders, order\_items, payments, shipments.

## 10. Asumsi

Ditandai agar mudah dikoreksi:

- Pemilihan gateway antara Midtrans dan Xendit belum final; keduanya menyediakan QRIS dinamis dan sandbox.
- Batas waktu pembayaran QRIS diasumsikan 30 menit.
- Ongkir memakai tarif flat di MVP.
- Nomor resi diinput manual oleh admin.
- Kebijakan retur/tukar ukuran belum ditentukan; diusulkan maksimal 7 hari setelah barang diterima dan ditangani manual di luar sistem pada MVP.
- Pengembangan dilakukan sendiri dan seluruh transaksi MVP berjalan di sandbox.

## 11. Risiko

| Risiko | Dampak | Mitigasi |
| --- | --- | --- |
| Waktu pengerjaan sangat singkat (sekitar 4 hari, dikerjakan sendiri) | Fitur tidak selesai | Pegang ketat ruang lingkup MVP, tunda fitur fase 2 |
| Integrasi webhook gagal atau tidak terverifikasi | Status pembayaran salah | Uji penuh di sandbox, log semua notifikasi |
| Pembayaran masuk tetapi stok sudah habis | Pesanan bermasalah | Cadangkan stok saat pesanan dibuat |
| Persetujuan akun merchant produksi memakan waktu | Tidak bisa menerima uang sungguhan saat peluncuran | Mulai pendaftaran lebih awal, tentukan pemilik usaha dan rekening |
| Webhook palsu | Pesanan dianggap lunas tanpa pembayaran | Verifikasi signature dan cek status ke API gateway |

## 12. Rencana Waktu (7-11 Desember 2026)

| Hari | Fokus |
| --- | --- |
| 7 Des | Setup proyek Laravel, database, autentikasi, tata letak dasar |
| 8 Des | Katalog, detail produk dengan varian, keranjang |
| 9 Des | Checkout, integrasi QRIS sandbox, webhook, kedaluwarsa |
| 10 Des | Panel admin (produk, stok, pesanan, resi), riwayat pesanan |
| 11 Des | Pengujian alur penuh, perbaikan UI mobile, perbaikan bug, deploy |

## 13. Pertanyaan Terbuka

1. Midtrans atau Xendit sebagai gateway?
2. Siapa pemilik usaha dan rekening yang akan didaftarkan sebagai merchant produksi?
3. Berapa tarif flat ongkir yang dipakai, dan apakah berlaku sama untuk seluruh Indonesia?
4. Kebijakan retur dan tukar ukuran yang final.
5. Hosting dan domain yang akan dipakai.
