# Desain MVP Toko Pakaian Online — QRIS Sandbox

## Intent
Membangun MVP toko pakaian unisex untuk portofolio dan validasi alur belanja end-to-end. Sistem harus memungkinkan pengguna mendaftar, memilih varian produk, checkout, menjalankan pembayaran sandbox, dan melihat status pesanan. Admin dapat mengelola produk, stok, pesanan, dan resi.

MVP ini **tidak memproses uang sungguhan**. Payment gateway hanya berjalan dalam mode sandbox.

## Goals
- Menyelesaikan alur katalog sampai pembayaran sandbox.
- Mendemonstrasikan integrasi payment gateway dan webhook yang aman.
- Mencegah stok minus dan pemrosesan webhook ganda.
- Menyediakan panel admin minimal untuk operasional demo.
- Nyaman digunakan di ponsel.

## Non-goals
- Pembayaran produksi atau aktivasi merchant produksi.
- Refund dan settlement produksi.
- Checkout tamu.
- Wishlist, review, laporan penjualan, ongkir otomatis, dan tracking resi otomatis.
- Notifikasi email/WhatsApp otomatis.
- Kebijakan retur otomatis.

## Batasan
- Backend Laravel, database MySQL, Blade, Tailwind CSS, dan satu payment gateway sandbox.
- Gateway dipilih: Midtrans Sandbox, dengan detail API disesuaikan dokumentasi versi yang digunakan.
- Ongkir MVP menggunakan tarif flat.
- Nominal uang disimpan sebagai integer rupiah.
- Pengembangan harus memprioritaskan alur utama daripada fitur tambahan.

## Pendekatan yang dipertimbangkan

### 1. Midtrans Sandbox — dipilih
Menyediakan alur transaksi dan webhook yang menyerupai produksi tanpa uang sungguhan. Cocok untuk portofolio dan pengujian integrasi.

### 2. QRIS simulasi buatan sendiri
Lebih cepat, tetapi tidak membuktikan integrasi gateway dan format webhook nyata.

### 3. Langsung merchant produksi
Tidak cocok untuk MVP karena membutuhkan persetujuan merchant, rekening produksi, refund, dan kesiapan operasional.

Midtrans Sandbox dipilih karena paling seimbang antara nilai portofolio, keamanan, dan waktu pengerjaan.

## Desain status

Status pembayaran dan status order dipisahkan.

### Payment status
- `pending`: transaksi dibuat tetapi belum berhasil.
- `paid`: pembayaran sandbox terverifikasi.
- `expired`: batas waktu pembayaran lewat.
- `failed`: gateway melaporkan pembayaran gagal.

### Order status
- `pending_payment`: menunggu pembayaran.
- `processing`: pembayaran berhasil dan sedang disiapkan admin.
- `shipped`: barang dikirim dan resi tersedia.
- `completed`: pesanan selesai.
- `cancelled`: dibatalkan sebelum pembayaran.
- `expired`: pembayaran tidak dilakukan sampai batas waktu.

Transisi yang diizinkan:

```text
pending_payment -> processing | expired | cancelled
processing      -> shipped
shipped         -> completed
```

Pembayaran yang sukses mengubah `payment_status` menjadi `paid` dan order menjadi `processing`. Webhook tidak boleh menurunkan status pembayaran yang sudah `paid`.

## Alur utama

1. Pengguna login.
2. Pengguna memilih produk, ukuran, warna, dan jumlah.
3. Sistem memvalidasi stok.
4. Pengguna mengisi alamat dan melihat subtotal plus ongkir flat.
5. Dalam satu transaksi database, sistem mengunci varian terkait, memvalidasi ulang stok, menyimpan order dan item dengan harga saat order, lalu mencadangkan/mengurangi stok.
6. Sistem membuat payment attempt sandbox dan menyimpan transaction ID serta expiry time.
7. Halaman pembayaran menampilkan instruksi/QRIS sandbox dan countdown.
8. Gateway mengirim webhook.
9. Sistem memverifikasi signature atau mengecek status transaksi ke gateway, mencocokkan order ID dan nominal, lalu memproses event secara idempoten.
10. Pengguna melihat status terbaru di riwayat order.
11. Admin mengubah order menjadi shipped dan memasukkan nomor resi.

## Pembayaran sandbox

- Semua credential berada di environment variable dan tidak disimpan di repository.
- Setiap percobaan pembayaran disimpan sebagai record `payments` terpisah.
- Satu order dapat memiliki beberapa payment attempt, tetapi hanya satu yang boleh sukses.
- Pembayaran ulang hanya tersedia untuk order yang expired atau failed.
- Webhook yang tidak dikenal, nominalnya berbeda, atau signature-nya tidak valid ditolak dan dicatat.
- Event webhook memiliki unique key agar notifikasi ganda tidak mengurangi atau mengembalikan stok dua kali.
- Pengujian pembayaran dilakukan melalui dashboard/simulator sandbox atau mekanisme development-only. Endpoint simulasi tidak boleh aktif pada environment production.

## Stok

- Stok divalidasi dan dikurangi di dalam transaksi database dengan row lock.
- Stok dikembalikan saat order expired atau failed, tepat satu kali.
- Scheduler/command berkala memeriksa order pending yang melewati expiry time sebagai fallback jika webhook expired tidak diterima.
- Order yang sudah paid tidak boleh mengembalikan stok karena webhook terlambat.

## Data utama

- `users`
- `products`
- `product_variants`
- `carts`
- `cart_items`
- `orders`
- `order_items` — menyimpan nama produk, varian, dan unit price saat order.
- `payments`
- `shipments`
- `webhook_events` — menyimpan event gateway dan kunci idempotensi.

## Acceptance criteria

- Pengguna tanpa login tidak dapat checkout.
- Total order sama dengan subtotal plus ongkir flat.
- Stok tidak pernah menjadi negatif saat dua checkout bersamaan.
- Harga riwayat order tidak berubah ketika harga produk berubah.
- QRIS/transaksi sandbox dibuat dengan nominal yang tepat.
- Webhook signature atau status gateway diverifikasi sebelum status berubah.
- Webhook duplikat tidak menggandakan efek.
- Webhook dengan nominal atau order ID yang salah tidak menandai order sebagai paid.
- Order expired mengembalikan stok maksimal satu kali.
- Pengguna hanya dapat melihat order miliknya sendiri.
- User biasa tidak dapat mengakses panel admin.
- Admin dapat mengelola produk, varian, stok, order, dan nomor resi.

## Pengujian minimum

- Pembayaran sandbox berhasil.
- Webhook pending, paid, failed, dan expired.
- Webhook duplikat.
- Webhook signature tidak valid.
- Nominal webhook berbeda.
- Pembayaran ulang setelah expired.
- Dua pengguna membeli stok terakhir.
- Refresh halaman pembayaran.
- Akses order milik pengguna lain.
- Akses panel admin tanpa role admin.
- Transisi status order yang tidak valid.

## Yang masih perlu diputuskan saat implementasi

- Nilai ongkir flat.
- Detail field alamat final.
- Hosting dan domain demo.
- Pilihan UI antara daisyUI dan Flowbite.
- Versi Laravel dan format API Midtrans yang digunakan.
