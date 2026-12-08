# Storefront Glass Editorial Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [x]`) syntax for tracking.

**Goal:** Restyle the entire Laravel storefront into the approved dark, glass-panel fashion-editorial concept while keeping all commerce behavior and tests intact.

**Architecture:** Replace the light green store shell with a dark editorial system (tokens, glass panels, pill navigation, orange accent), add a dedicated homepage with generated fashion photography, then restyle catalog, product detail, cart, checkout, payment, orders, auth, and admin surfaces. Controllers, routes, checkout/stock/payment logic, and tests for behavior are untouched except for additive homepage data.

**Tech Stack:** Laravel 12 Blade, Tailwind CSS 3, Vite, existing Breeze auth, generated local JPG assets.

**Spec:** `docs/superpowers/specs/2026-12-08-storefront-glass-editorial-design.md`

## Global Constraints

- Palette: page `#0A0A0B`, elevated `#121214`, text `#F5F5F4`, muted `#A8A29E`, accent `#EA580C` (hover `#C2410C`), line `rgba(255,255,255,0.12)`.
- Glass: `rgba(255,255,255,0.08)` + `backdrop-blur-xl` + 1px light border, always with a solid fallback surface.
- Type: Inter for display/body; Playfair Display italic only as an editorial accent.
- Radii: 20â€“28px panels; fully rounded pills.
- No new PHP/JS dependencies; no daisyUI. No changes to checkout, stock, webhook, payment, or admin transitions.
- Images are local under `public/images/store/` and rendered with `asset($product->image_path)`. No hotlinked images.
- `motion-safe:` only for hover/transition; no essential animation.
- Minimum text contrast 4.5:1; visible `focus-visible` rings everywhere.
- Project is not a git repository: skip commit steps and append verified task results to `.superpowers/sdd/2026-12-07-toko-pakaian-mvp-sandbox/progress.md`.
- Existing suite baseline must remain green: 54 passed, 202 assertions.

## Review Focus

- **375px layout:** floating hero and glass panels must stack without overflow; verify manually in Task 6 because automated tests cannot see layout.
- **Contrast on glass:** muted text over photography can fall below 4.5:1; verify in Task 6 and prefer solid overlays behind body copy.
- **Auth after restyle:** login/register must still submit and redirect; covered by the existing AuthenticationTest in Task 5.
- **Behavior regression:** every task ends with the full suite, not only the new test.
- **Missing product photo:** products without `image_path` must show the editorial monogram placeholder, not a broken image; test in Task 2.

---

### Task 1: Shared shell, homepage, and generated imagery

**Files:**
- Create: `app/Http/Controllers/HomeController.php`
- Create: `resources/views/home.blade.php`
- Create: `public/images/store/hero-orange.jpg`, `hero-black.jpg`, `product-hoodie.jpg`, `product-tee.jpg`, `editorial-detail.jpg`
- Modify: `routes/web.php` (`/` route only)
- Modify: `resources/views/components/layouts/store.blade.php`
- Modify: `database/seeders/DatabaseSeeder.php`
- Modify: `resources/css/app.css`, `tailwind.config.js`
- Test: `tests/Feature/StorefrontDesignTest.php`

**Interfaces:**
- Produces: `HomeController::__invoke(): View` returning `home` with `$featured` (Collection<Product> with `variants`).
- Produces: `<x-store-layout :flush="true" :overlay="true">` where `flush` removes the main max-width/padding and `overlay` makes the header absolute over the hero.
- Produces: CSS component classes `.glass-panel`, `.pill`, `.editorial-title`, `.product-media`, `.field-dark`.

- [x] **Step 1: Generate imagery**

Call `generate_image` five times with these prompts and exact paths:
1. `public/images/store/hero-orange.jpg` â€” "Editorial fashion studio photograph, androgynous model in an oversized vivid orange hoodie and black sunglasses, side profile, clean light grey seamless background, soft diffused light, shot on medium format, 4:5 portrait, no text."
2. `public/images/store/hero-black.jpg` â€” "Full-body editorial fashion photograph, model in oversized black technical jacket and black trousers, light grey studio background, dramatic soft shadow, 4:5 portrait, no text."
3. `public/images/store/product-hoodie.jpg` â€” "Back view product photograph of a vivid orange oversized hoodie with subtle black graphic, neutral grey studio background, 4:5, sharp fabric detail, no text."
4. `public/images/store/product-tee.jpg` â€” "Front product photograph of an off-white heavyweight cotton t-shirt on an androgynous model, cropped at chin, neutral grey background, 4:5, no text."
5. `public/images/store/editorial-detail.jpg` â€” "Close-up editorial detail of orange fleece fabric and black stitching, dramatic side light, dark neutral background, 4:5, no text."

Wait for all five files before continuing; do not use external fallbacks.

- [x] **Step 2: Write the failing test**

`tests/Feature/StorefrontDesignTest.php`:

```php
public function test_home_shows_editorial_hero_and_featured_product(): void
{
    $product = Product::create([
        'name' => 'Hoodie Sunset', 'slug' => 'hoodie-sunset', 'price' => 289000,
        'image_path' => 'images/store/product-hoodie.jpg', 'is_active' => true,
    ]);
    $product->variants()->create(['size' => 'M', 'color' => 'Oranye', 'stock' => 4, 'price' => 289000]);

    $this->get('/')
        ->assertOk()
        ->assertSee('Potongan tegas')
        ->assertSee('Hoodie Sunset')
        ->assertSee('images/store/hero-orange.jpg', false)
        ->assertSee('data-testid="hero-panel"', false);
}
```

- [x] **Step 3: Run test to verify it fails**

Run: `php artisan test tests/Feature/StorefrontDesignTest.php`
Expected: FAIL â€” hero copy and `hero-panel` absent because `/` still renders `products.index`.

- [x] **Step 4: Implement tokens and shared shell**

`tailwind.config.js` extend colours `ink: '#0A0A0B'`, `surface: '#121214'`, `accent: '#EA580C'`, `accent-soft: '#FDBA74'`; keep Inter/Playfair fonts.

`resources/css/app.css`:

```css
@layer components {
    .glass-panel { @apply rounded-[28px] border border-white/15 bg-white/[0.08] backdrop-blur-xl shadow-2xl shadow-black/40; }
    .pill { @apply inline-flex items-center justify-center rounded-full border border-white/15 px-5 py-2 text-sm transition-colors; }
    .editorial-title { @apply font-sans font-light tracking-[-0.04em]; }
    .product-media { @apply relative overflow-hidden rounded-[22px] bg-[#1A1A1D]; }
    .field-dark { @apply w-full rounded-xl border-white/15 bg-white/5 text-[#F5F5F4] placeholder:text-[#78716C] focus:border-[#EA580C] focus:ring-[#EA580C]; }
}
```

Rewrite `components/layouts/store.blade.php`: dark body, fixed/absolute transparent header on `overlay`, pill nav, orange cart badge, glass fallback `bg-[#17171A]` behind `supports-[backdrop-filter]:bg-white/[0.08]`, footer with brand statement and sandbox note. Keep all existing route links labels (`Katalog`, `Keranjang`, `Pesanan`, `Admin`, `Masuk`, `Daftar`, `Keluar`) so existing tests keep passing.

- [x] **Step 5: Implement homepage**

`HomeController` returns latest four active products with active variants. `routes/web.php` points `/` to it. `home.blade.php` uses `<x-store-layout title="ARIA â€” Editorial Essentials" :flush="true" :overlay="true">`, a full-bleed `hero-orange.jpg` hero with `min-h-[100svh]`, the glass shell marked `data-testid="hero-panel"`, headline containing `Potongan tegas`, short copy, CTA to catalog, spotlight card for `$featured->first()` with sizes/colours and add-to-cart form, then a "New arrivals" grid of `$featured` and an editorial footer strip.

- [x] **Step 6: Attach images in the seeder**

In `database/seeders/DatabaseSeeder.php`, set `image_path` on the first four seeded products: `images/store/hero-orange.jpg`, `images/store/hero-black.jpg`, `images/store/product-hoodie.jpg`, `images/store/product-tee.jpg`. Keep the other sixteen without images so the monogram fallback is exercised.

- [x] **Step 7: Run test to verify it passes**

Run: `php artisan test tests/Feature/StorefrontDesignTest.php`
Expected: PASS.

- [x] **Step 8: Run the full suite and record progress**

Run: `php artisan test`
Expected: 55 passed (existing 54 + new test).

Append to the ledger: `Task UI-1: complete (dark shell, homepage hero, generated assets; tests: StorefrontDesignTest -> 1 passed, full suite -> 55 passed).`

---

### Task 2: Editorial catalog grid

**Files:**
- Modify: `resources/views/products/index.blade.php`
- Test: `tests/Feature/StorefrontDesignTest.php`

**Interfaces:**
- Consumes: dark shell and component classes from Task 1.
- Produces: catalog markup with `data-testid="catalog-grid"` and `data-testid="image-placeholder"`.

- [x] **Step 1: Add failing assertions**

```php
public function test_catalog_uses_editorial_grid_and_image_fallback(): void
{
    Product::create(['name' => 'Tanpa Foto', 'slug' => 'tanpa-foto', 'price' => 99000, 'is_active' => true]);

    $this->get('/products')
        ->assertOk()
        ->assertSee('Semua produk')
        ->assertSee('data-testid="catalog-grid"', false)
        ->assertSee('data-testid="image-placeholder"', false);
}
```

- [x] **Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/StorefrontDesignTest.php --filter=editorial_grid`
Expected: FAIL â€” new heading/testids absent.

- [x] **Step 3: Restyle catalog**

Rewrite `products/index.blade.php`: dark editorial header (`Semua produk`, Playfair italic accent line), filter form with `field-dark` inputs and `pill` submit, 2/4-column `data-testid="catalog-grid"` grid, 4:5 `product-media` images via `asset($product->image_path)` with hover zoom `motion-safe:group-hover:scale-105`, monogram `data-testid="image-placeholder"` when missing, orange price, hover `Lihat produk`, dark pagination. Keep the `q`, `size`, `color` field names and the `products` collection unchanged.

- [x] **Step 4: Run catalog and full suites**

Run: `php artisan test tests/Feature/CatalogTest.php tests/Feature/StorefrontDesignTest.php`
Expected: all pass.
Run: `php artisan test`
Expected: 56 passed.

- [x] **Step 5: Record progress**

Append `Task UI-2: complete (editorial catalog, image fallback; CatalogTest -> 5 passed, full suite -> 56 passed).`

---

### Task 3: Product detail glass panel

**Files:**
- Modify: `resources/views/products/show.blade.php`
- Test: `tests/Feature/StorefrontDesignTest.php`

**Interfaces:**
- Produces: `data-testid="product-panel"` around product info; variant radio inputs keep `name="product_variant_id"` and quantity keeps `name="quantity"`.

- [x] **Step 1: Add failing assertion**

```php
public function test_product_detail_uses_glass_panel_and_variant_pills(): void
{
    $product = Product::create(['name' => 'Kemeja Linen', 'slug' => 'kemeja-linen', 'price' => 150000, 'is_active' => true]);
    $product->variants()->create(['size' => 'L', 'color' => 'Navy', 'stock' => 3, 'price' => 150000]);

    $this->get('/products/kemeja-linen')
        ->assertOk()
        ->assertSee('data-testid="product-panel"', false)
        ->assertSee('L / Navy')
        ->assertSee('Tambah ke keranjang');
}
```

- [x] **Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/StorefrontDesignTest.php --filter=glass_panel`
Expected: FAIL â€” `product-panel` absent.

- [x] **Step 3: Restyle detail page**

Rewrite `products/show.blade.php`: two-column desktop layout, dominant 4:5 image with monogram fallback, `glass-panel` info panel (`data-testid="product-panel"`), category eyebrow, large name, orange price, description, variant radios styled as pills with stock/disabled states, quantity field, orange add-to-cart CTA, shipping/expiry note. Keep the guest "Masuk untuk membeli" link to `login`.

- [x] **Step 4: Run tests**

Run: `php artisan test tests/Feature/StorefrontDesignTest.php tests/Feature/MvpFlowTest.php`
Expected: all pass, MvpFlow still sees product name.

- [x] **Step 5: Record progress**

Append `Task UI-3: complete (product detail glass panel; MvpFlowTest -> 1 passed).`

---

### Task 4: Cart, checkout, and payment surfaces

**Files:**
- Modify: `resources/views/cart/index.blade.php`
- Modify: `resources/views/checkout/index.blade.php`
- Modify: `resources/views/payments/show.blade.php`
- Test: `tests/Feature/StorefrontDesignTest.php`

**Interfaces:**
- Produces: `data-testid="cart-summary"`, `data-testid="checkout-summary"`, `data-testid="payment-card"`.
- Consumes: unchanged cart/checkout/payment controllers and field names.

- [x] **Step 1: Add failing test**

```php
public function test_transaction_pages_use_editorial_panels(): void
{
    $user = User::factory()->create();
    $product = Product::create(['name' => 'Kaos Panel', 'slug' => 'kaos-panel', 'price' => 100000, 'is_active' => true]);
    $variant = $product->variants()->create(['size' => 'M', 'color' => 'Hitam', 'stock' => 5, 'price' => 100000]);

    $this->actingAs($user)->post('/cart', ['product_variant_id' => $variant->id, 'quantity' => 1]);
    $this->actingAs($user)->get('/cart')->assertOk()->assertSee('data-testid="cart-summary"', false);
    $this->actingAs($user)->get('/checkout')->assertOk()->assertSee('data-testid="checkout-summary"', false);

    $this->actingAs($user)->post('/checkout', [
        'recipient_name' => 'Budi', 'phone' => '08123', 'address' => 'Jl. Contoh',
        'city' => 'Bandung', 'province' => 'Jawa Barat', 'postal_code' => '40123',
    ]);
    $order = $user->orders()->firstOrFail();

    $this->actingAs($user)->get("/orders/{$order->id}/payment")
        ->assertOk()->assertSee('data-testid="payment-card"', false);
}
```

- [x] **Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/StorefrontDesignTest.php --filter=transaction_pages`
Expected: FAIL â€” testids absent.

- [x] **Step 3: Restyle the three pages**

Cart: dark rows with 3:4 thumbnails (asset or monogram), quantity controls using `field-dark`, remove action, sticky `glass-panel` summary marked `cart-summary`, orange checkout CTA.

Checkout: keep the exact `name` attributes and `@error` blocks; use grouped dark sections, `field-dark`, inline errors in `#FCA5A5`, sticky summary marked `checkout-summary`, heading text must still contain `Checkout`.

Payment: centred `glass-panel` marked `payment-card`, large amount, status/expiry chips, QRIS sandbox block, retry form for `expired`/`failed`, keep `$payment->payload['redirect_url']` behaviour.

- [x] **Step 4: Run transaction and full suites**

Run: `php artisan test tests/Feature/StorefrontDesignTest.php tests/Feature/CheckoutTest.php tests/Feature/MidtransGatewayTest.php`
Expected: all pass.
Run: `php artisan test`
Expected: 57 passed.

- [x] **Step 5: Record progress**

Append `Task UI-4: complete (cart/checkout/payment dark surfaces; CheckoutTest -> 4 passed, MidtransGatewayTest -> 3 passed).`

---

### Task 5: Orders and auth

**Files:**
- Modify: `resources/views/orders/index.blade.php`
- Modify: `resources/views/orders/show.blade.php`
- Modify: `resources/views/layouts/guest.blade.php`
- Modify: `resources/views/auth/login.blade.php`, `register.blade.php`, `forgot-password.blade.php`, `reset-password.blade.php`, `confirm-password.blade.php`, `verify-email.blade.php`
- Test: `tests/Feature/StorefrontDesignTest.php`

**Interfaces:**
- Produces: `data-testid="order-status"`, `data-testid="auth-card"`.
- Auth field names, routes, and Breeze behaviour stay unchanged.

- [x] **Step 1: Add failing test**

```php
public function test_auth_and_orders_use_store_shell(): void
{
    $this->get('/login')->assertOk()->assertSee('data-testid="auth-card"', false)->assertSee('ARIA');

    $user = User::factory()->create();
    $order = Order::create([
        'user_id' => $user->id, 'number' => 'INV-UI-1', 'status' => 'processing', 'payment_status' => 'paid',
        'subtotal' => 100000, 'shipping_fee' => 15000, 'total_amount' => 115000,
        'recipient_name' => 'Budi', 'phone' => '08123', 'address' => 'Jl. Contoh',
        'city' => 'Bandung', 'province' => 'Jawa Barat', 'postal_code' => '40123',
    ]);

    $this->actingAs($user)->get("/orders/{$order->id}")
        ->assertOk()->assertSee('data-testid="order-status"', false)->assertSee('INV-UI-1');
}
```

- [x] **Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/StorefrontDesignTest.php --filter=auth_and_orders`
Expected: FAIL â€” testids absent.

- [x] **Step 3: Restyle orders**

Orders list: editorial header, dark order rows with status chips and orange totals. Detail: two-column layout, `glass-panel` status block marked `order-status`, item list, totals, shipping/address panels, keep order number and tracking number visible.

- [x] **Step 4: Restyle auth**

Guest layout: dark background, brand wordmark, centred `glass-panel` `data-testid="auth-card"`, Inter/Playfair fonts, footer. Update the six Breeze auth views to use `field-dark`, orange primary button, muted links, and readable error text. Do not change form actions, field names, or Breeze controllers.

- [x] **Step 5: Run auth, order, and full suites**

Run: `php artisan test tests/Feature/StorefrontDesignTest.php tests/Feature/Auth tests/Feature/OrderFlowTest.php`
Expected: all pass.
Run: `php artisan test`
Expected: 58 passed.

- [x] **Step 6: Record progress**

Append `Task UI-5: complete (orders + auth dark shell; AuthenticationTest and OrderFlowTest green, full suite -> 58 passed).`

---

### Task 6: Admin alignment and final verification

**Files:**
- Modify: `resources/views/admin/products/index.blade.php`, `create.blade.php`, `edit.blade.php`
- Modify: `resources/views/admin/orders/index.blade.php`, `show.blade.php`

**Interfaces:**
- No behaviour or field-name changes; admin controllers and routes untouched.

- [x] **Step 1: Align admin surfaces**

Replace white cards/tables with `bg-[#121214]`, `border-white/10`, `text-[#F5F5F4]`, `text-[#A8A29E]`; keep all form names, buttons, and routes. Keep tables horizontally scrollable; primary buttons orange, secondary outline white/15.

- [x] **Step 2: Run the full suite**

Run: `php artisan test`
Expected: 58 passed, 0 failures.

- [x] **Step 3: Build assets**

Run: `npm run build`
Expected: exit 0, `public/build/manifest.json` present.

- [x] **Step 4: Smoke-test the running app**

Run: `php artisan serve --port=8124` in the background, then:
`Invoke-WebRequest http://127.0.0.1:8124/`, `/products`, `/products/{slug}`, `/login`.
Expected: all 200 and no Vite manifest error. Stop the server afterwards.

- [x] **Step 5: Manual visual and accessibility pass**

At 375, 768, 1024, 1440: no horizontal scroll, hero panel readable, forms usable. Tab through home, product, cart, checkout, login; focus ring visible. Check text contrast on glass; verify `prefers-reduced-motion` disables hover transforms. Fix any failures before claiming completion.

- [x] **Step 6: Record final progress**

Append `Task UI-6: complete (admin alignment; full suite -> 58 passed; npm build -> passed; smoke /, /products, detail, /login -> 200; manual responsive/contrast/focus checklist completed).`

