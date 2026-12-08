# Aria Store — Toko Pakaian (MVP Sandbox)

MVP toko pakaian Laravel untuk demonstrasi alur belanja dan integrasi pembayaran QRIS Midtrans **sandbox**. Tidak memproses uang sungguhan.

## Fitur

- Registrasi, login, logout, reset password (Laravel Breeze).
- Katalog produk dengan pencarian dan filter ukuran/warna.
- Detail produk dengan varian dan stok.
- Keranjang per akun.
- Checkout dengan alamat pengiriman dan ongkir flat.
- Transaksi Midtrans Snap sandbox dengan nominal yang sama dengan total order.
- Webhook terverifikasi signature, idempoten, dan pencocokan nominal.
- Stok aman lewat transaksi database dan row lock.
- Pembayaran ulang untuk order expired/failed.
- Riwayat pesanan dan nomor resi.
- Admin produk, varian, stok, pesanan, dan pengiriman.

## Kebutuhan

- PHP 8.2+
- Composer
- Node.js 20+
- MySQL (produksi) atau SQLite (development)

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

Akun admin dari seeder:

```text
Email: admin@example.com
Password: password
```

## Midtrans Sandbox

Isi variabel berikut di `.env` dengan kredensial sandbox:

```env
MIDTRANS_CLIENT_KEY=
MIDTRANS_SERVER_KEY=
MIDTRANS_SIGNATURE_SECRET_KEY=
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_SNAP_URL=https://app.sandbox.midtrans.com/snap/v1/transactions
MIDTRANS_NOTIFICATION_URL=
```

Tanpa `MIDTRANS_SERVER_KEY`, checkout tetap membuat order dan halaman pembayaran menampilkan status tanpa transaksi gateway. Untuk webhook lokal, gunakan tunnel development dan arahkan notifikasi Midtrans ke:

```text
POST /webhooks/midtrans
```

Isi `MIDTRANS_NOTIFICATION_URL` dengan URL publik tunnel (mis. `https://<tunnel>/webhooks/midtrans`) agar setiap transaksi Snap mengirim header `X-Override-Notification`; webhook langsung masuk ke laptop tanpa mengubah setting dashboard setiap kali URL tunnel berubah.

Webhook memakai signature SHA512 Midtrans: `order_id + status_code + gross_amount + SignatureSecretKey`. Sejak 28 Oktober 2026 Midtrans memakai **Signature Secret Key** tersendiri (Settings → Access Keys → Payment); jika `MIDTRANS_SIGNATURE_SECRET_KEY` kosong, aplikasi memakai Server Key seperti perilaku lama.

## Penjadwalan

Order pending yang melewati batas waktu ditutup oleh:

```bash
php artisan orders:expire-pending
```

Jalankan scheduler Laravel:

```bash
php artisan schedule:work
```

## Test

```bash
php artisan test
```

## Batasan MVP

- Hanya Midtrans Sandbox; tidak ada pembayaran produksi, refund, atau settlement nyata.
- Ongkir flat, resi diinput manual, tanpa tracking otomatis.
- Tanpa upload foto produk (menggunakan placeholder).
- Notifikasi email/WhatsApp belum ada.
