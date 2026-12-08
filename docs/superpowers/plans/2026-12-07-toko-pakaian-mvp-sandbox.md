# Toko Pakaian MVP Sandbox Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Membuat MVP toko pakaian Laravel dengan katalog, keranjang, checkout, pembayaran Midtrans Sandbox, webhook idempoten, stok aman, dan panel admin sederhana.

**Architecture:** Laravel monolith dengan Blade, Tailwind/daisyUI, MySQL, dan Laravel Breeze. Checkout menyimpan snapshot order dan mengurangi stok dalam transaksi database; integrasi gateway dipisahkan melalui service payment dan endpoint webhook.

**Tech Stack:** PHP 8.3+, Laravel stable yang tersedia, MySQL, Blade, Tailwind CSS, daisyUI, Laravel Breeze, Midtrans Sandbox.

**Spec:** `docs/superpowers/specs/2026-12-07-toko-pakaian-mvp-sandbox-design.md`

## Global Constraints

- Pembayaran hanya Midtrans Sandbox; tidak ada uang sungguhan.
- Checkout wajib login.
- Status payment dan order dipisahkan.
- Nominal uang disimpan sebagai integer rupiah.
- Stok dikurangi saat checkout dan dikembalikan maksimal satu kali saat expired/failed.
- Webhook harus diverifikasi dan idempoten.
- Pengguna hanya dapat melihat order miliknya sendiri.
- Jangan menambah dependency atau fitur di luar MVP tanpa kebutuhan nyata.
- UI mengikuti `design-system/toko-pakaian-online/MASTER.md`.

## Review Focus

- Checkout bersamaan untuk stok terakhir tidak boleh membuat stok negatif — test concurrency/row-lock pada service checkout.
- Webhook palsu, nominal salah, dan webhook duplikat tidak boleh menandai order sebagai paid atau menggandakan efek — test webhook handler.
- Retry payment tidak boleh membatalkan payment sukses pertama — test payment attempts.
- Pengguna tidak boleh membaca order pengguna lain — test authorization order.
- Order expired harus mengembalikan stok tepat satu kali — test expiry command/service.

---

### Task 1: Bootstrap Laravel dan autentikasi

**Files:**
- Create: Laravel application files in project root
- Modify: `.env.example`, `composer.json`, `package.json`
- Test: Laravel default feature tests

**Interfaces:**
- Produces: Laravel app dengan database config, Breeze auth, role `admin`/`user`, layout Blade, Tailwind build.

- [ ] Buat aplikasi Laravel pada folder proyek tanpa menimpa dokumen PRD, design system, atau skill lokal.
- [ ] Pasang dan konfigurasi Breeze Blade, Tailwind, dan daisyUI hanya bila belum tersedia.
- [ ] Tambahkan role user sederhana dan middleware/policy admin.
- [ ] Jalankan migration, build asset, dan test default.
- [ ] Verifikasi register, login, logout, dan proteksi route admin.

### Task 2: Model katalog, varian, cart, order, dan payment

**Files:**
- Create: migrations, models, factories, seeders
- Test: feature tests for relationships and snapshots

**Interfaces:**
- Produces: `Product`, `ProductVariant`, `Cart`, `CartItem`, `Order`, `OrderItem`, `Payment`, `WebhookEvent`, `Shipment`.

- [ ] Buat migration dengan foreign key, unique key payment/webhook, soft-delete atau status aktif untuk produk/varian, dan snapshot alamat/order item.
- [ ] Buat model relationships dan casts untuk nominal integer serta timestamp expiry.
- [ ] Buat seeder sekitar 20 produk, varian, stok, dan akun admin.
- [ ] Test harga order tetap sama setelah harga produk berubah.
- [ ] Jalankan migration fresh, seeder, dan test.

### Task 3: Katalog dan keranjang

**Files:**
- Create: controllers, requests, routes, Blade views/components
- Modify: shared layout/navigation
- Test: feature tests catalog/cart

**Interfaces:**
- Produces: katalog search/filter, detail varian, cart CRUD dengan satu cart aktif per user.

- [ ] Tulis test pengguna dapat melihat produk aktif, mencari, memfilter ukuran/warna, dan memilih varian.
- [ ] Tulis test tambah, ubah jumlah, dan hapus cart item serta validasi stok.
- [ ] Implementasikan route/controller/request validation minimal.
- [ ] Buat UI Blade mengikuti Master design system: Playfair Display untuk heading, Inter untuk body, token warna, SVG icons, focus state, dan mobile breakpoints.
- [ ] Jalankan feature tests dan build asset.

### Task 4: Checkout dan reservasi stok aman

**Files:**
- Create: `CheckoutService`, checkout controller/requests/views
- Modify: order/cart models as needed
- Test: checkout and stock tests

**Interfaces:**
- Consumes: authenticated cart and product variants.
- Produces: `CheckoutService::createPendingOrder(User $user, CheckoutData $data): Order`.

- [ ] Tulis test total subtotal + ongkir flat, snapshot alamat, order items, dan validasi stok.
- [ ] Tulis test stok terakhir tidak dapat dijual dua kali dan expiry mengembalikan stok sekali.
- [ ] Implementasikan transaksi database dengan row lock, validasi ulang stok, pengurangan stok, dan pembuatan order.
- [ ] Simpan payment status `pending`, order status `pending_payment`, dan expiry 30 menit.
- [ ] Buat halaman checkout mobile-first dengan error inline yang jelas.
- [ ] Jalankan test checkout.

### Task 5: Midtrans Sandbox dan webhook

**Files:**
- Create: payment service, webhook controller, config, command/job bila diperlukan
- Modify: `.env.example`, routes
- Test: payment/webhook tests

**Interfaces:**
- Produces: `PaymentGateway::createPayment(Order $order, Payment $payment): GatewayPaymentResult` dan webhook endpoint.

- [ ] Tambahkan credential Midtrans dari environment variable tanpa secret di repository.
- [ ] Tulis test transaksi sandbox menyimpan gateway transaction ID, amount, dan expiry.
- [ ] Tulis test signature invalid, order ID/nominal salah, duplicate webhook, paid, failed, dan expired.
- [ ] Implementasikan verifikasi signature atau status API gateway, pencocokan nominal, pencatatan `WebhookEvent`, dan idempotensi.
- [ ] Pastikan paid pertama menjadi pemenang; attempt lain diabaikan setelah order paid.
- [ ] Buat halaman payment sandbox dengan countdown dan retry hanya untuk expired/failed.
- [ ] Buat command scheduler untuk menutup order pending yang melewati expiry sebagai fallback.
- [ ] Jalankan seluruh test payment.

### Task 6: Riwayat order dan panel admin

**Files:**
- Create: user order controllers/views; admin controllers/views/requests
- Test: authorization and admin workflow tests

**Interfaces:**
- Produces: user order history/detail; admin CRUD product/variant, stock, order status, shipment/resi.

- [ ] Tulis test pengguna hanya dapat melihat order sendiri.
- [ ] Tulis test user biasa ditolak dari admin dan transisi status ilegal ditolak.
- [ ] Implementasikan riwayat order/detail dan status payment/order.
- [ ] Implementasikan admin product/variant CRUD, stok, daftar/filter order, dan input resi.
- [ ] Wajibkan resi sebelum `processing -> shipped`; izinkan `shipped -> completed` oleh admin.
- [ ] Buat UI admin responsif dengan tabel yang tidak rusak di mobile.
- [ ] Jalankan authorization dan workflow tests.

### Task 7: Verifikasi MVP

**Files:**
- Modify: docs/README/environment notes as needed
- Test: full feature suite

- [ ] Jalankan migration fresh, seed, test suite, dan production asset build.
- [ ] Uji manual alur register → katalog → cart → checkout → sandbox webhook → admin shipped → completed.
- [ ] Uji 375px, 768px, 1024px, dan 1440px.
- [ ] Periksa kontras minimal 4.5:1, keyboard focus, label form, reduced motion, dan SVG icon accessibility.
- [ ] Periksa tidak ada secret gateway, endpoint simulasi development-only, atau data user yang bocor.
- [ ] Catat command setup dan batasan sandbox di README.
