# Checkout Address Autocomplete Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Checkout shipping address is filled via an OpenStreetMap (Nominatim) autocomplete API instead of fully manual entry, and the recipient phone is validated as a numeric Indonesian mobile number.

**Architecture:** Server-side proxy endpoint (`GET /checkout/addresses?q=…`) backed by Nominatim via Laravel HTTP client with graceful failure handling; Alpine component on the checkout Blade debounces input, renders a results dropdown, and fills address/city/province/postal on select; phone rule tightened to a numeric Indonesian regex.

**Tech Stack:** Laravel 12.75 / PHP 8.2, Blade + Tailwind, Alpine.js, vanilla fetch, PHPUnit.

**Spec:** docs/superpowers/specs/2026-12-08-checkout-address-autocomplete-design.md

## Global Constraints

- Laravel 12 / PHP 8.2 (latest release compatible; no PHP 8.3 runtime bump).
- No new composer or npm dependencies.
- Design system: dark surfaces, Tailwind tokens, keep `data-testid` hooks (`checkout-summary`, etc.).
- Midtrans flow, stock logic, webhook behavior must remain untouched.
- `php artisan test` must stay green; `npm run build` must pass after frontend changes.

## Review Focus

- Nominatim rate limit (~1 req/s): frontend debounce must be ≥ 300 ms and query length ≥ 2 before calling the endpoint.
- API outage fallback: manual address entry must remain usable.
- Phone regex must accept existing valid test fixtures (e.g. `08123456789`) and reject non-numeric input.
- Nominatim response mapping robustness when optional fields are absent.

---

### Task 1: Numeric phone validation on checkout

**Files:**
- Modify: `app/Http/Controllers/CheckoutController.php` (validation block, lines ~30-38)
- Test: `tests/Feature/CheckoutTest.php`, `tests/Feature/StorefrontDesignTest.php`, `tests/Feature/WebhookTest.php`

**Interfaces:**
- Consumes: nothing new.
- Produces: `phone` validated as `regex:/^(?:\+62|0)8[1-9][0-9]{8,9}$/`; invalid values fail with session error keyed `phone`.

- [ ] **Step 1: Write the failing test**

Add to `tests/Feature/CheckoutTest.php`:

```php
public function test_checkout_rejects_non_numeric_phone(): void
{
    $user = User::factory()->create();
    $variant = $this->variantWithStock(5);

    $this->actingAs($user)->post('/cart', [
        'product_variant_id' => $variant->id,
        'quantity' => 1,
    ]);

    $this->actingAs($user)->post('/checkout', [
        ...$this->address(),
        'phone' => '0812abc',
    ])->assertSessionHasErrors('phone');

    $this->assertDatabaseCount('orders', 0);
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=test_checkout_rejects_non_numeric_phone`
Expected: FAIL (current rule allows any string).

- [ ] **Step 3: Implement the phone rule**

In `app/Http/Controllers/CheckoutController.php`:

```php
'phone' => ['required', 'string', 'max:20', 'regex:/^(?:\+62|0)8[1-9][0-9]{8,9}$/'],
```

- [ ] **Step 4: Run test to verify it passes**

Run: `php artisan test --filter=test_checkout_rejects_non_numeric_phone`
Expected: PASS.

- [ ] **Step 5: Update stale fixtures and run full suite**

Change `phone` values `08123` → `08123456789` in the `/checkout` POST fixtures of:
- `tests/Feature/StorefrontDesignTest.php` (line ~105)
- `tests/Feature/WebhookTest.php` (line ~46)

Run: `php artisan test`
Expected: PASS (68 + new tests).

---

### Task 2: Address autocomplete endpoint (Nominatim proxy)

**Files:**
- Create: `app/Services/AddressService.php`
- Create: `app/Http/Controllers/CheckoutAddressController.php`
- Modify: `routes/web.php` (add route inside auth group)
- Test: `tests/Feature/CheckoutAddressTest.php` (new)

**Interfaces:**
- Consumes: `AddressService::search(string $query, int $limit = 8): array`
- Produces: JSON shape `['data' => [['label' => string, 'address' => string, 'city' => ?string, 'province' => ?string, 'postal_code' => ?string]]]`

- [ ] **Step 1: Write the failing tests**

Create `tests/Feature/CheckoutAddressTest.php` with:

```php
public function test_guest_cannot_open_address_search(): void
{
    $this->get('/checkout/addresses?q=Bandung')->assertRedirect('/login');
}

public function test_address_search_returns_mapped_results(): void
{
    Http::fake([
        'nominatim.openstreetmap.org/*' => Http::response([
            [
                'place_id' => 31757453,
                'display_name' => 'Jalan Braga, Bandung, Jawa Barat, 40123, Indonesia',
                'lat' => '-6.89',
                'lon' => '107.60',
            ],
        ]),
    ]);

    $this->actingAs(User::factory()->create())
        ->get('/checkout/addresses?q=Jalan%20Braga')
        ->assertOk()
        ->assertJsonStructure(['data' => [['label', 'address', 'city', 'province', 'postal_code']]]);

    $this->assertNotEmpty(...); // mapped values present
}
```

- [ ] **Step 2: Run tests to verify they fail**

Run: `php artisan test --filter=CheckoutAddressTest`
Expected: FAIL (route/controller/service do not exist).

- [ ] **Step 3: Implement `AddressService`**

`app/Services/AddressService.php`:

```php
public function search(string $query, int $limit = 8): array
{
    try {
        $response = Http::withHeaders(['User-Agent' => 'ARIA-Store/1.0'])->get('https://nominatim.openstreetmap.org/search', [
            'q' => $query,
            'format' => 'jsonv2',
            'addressdetails' => 1,
            'countrycodes' => 'id',
            'limit' => $limit,
        ]);

        if ($response->failed()) {
            return [];
        }

        return collect($response->json('data', []))
            ->map(fn (array $place) => [
                'label' => (string) ($place['display_name'] ?? ''),
                'address' => trim(((string) ($place['address']['road'] ?? '')) . ', ' . ((string) ($place['address']['suburb'] ?? '')) . ' ' . ((string) ($place['address']['city'] ?? '')) . ' ' . ((string) ($place['address']['state'] ?? '')) . ' ' . ((string) ($place['address']['postcode'] ?? ''))),
                'city' => $place['address']['city'] ?? null,
                'province' => $place['address']['state'] ?? null,
                'postal_code' => $place['address']['postcode'] ?? null,
            ])
            ->filter(fn (array $item) => $item['label'] !== '')
            ->values()
            ->all();
    } catch (\Throwable) {
        return [];
    }
}

private function map(array $place): ?array { ... }
```

- [ ] **Step 4: Implement controller + route**

`app/Http/Controllers/CheckoutAddressController.php`:

```php
public function index(Request $request): JsonResponse
{
    $data = $request->validate(['q' => ['required', 'string', 'max:255']] );

    return response()->json(['data' => app(AddressService::class)->search($data['q'], 6)]);
}
```

Add to `routes/web.php` inside the auth middleware group:

```php
Route::get('/checkout/addresses', [CheckoutAddressController::class, 'index'])->name('checkout.addresses');
```

- [ ] **Step 5: Run tests to verify they pass**

Run: `php artisan test --filter=CheckoutAddressTest`
Expected: PASS.

---

### Task 3: Alpine address picker on checkout page

**Files:**
- Modify: `resources/views/checkout/index.blade.php`
- Test: `tests/Feature/StorefrontDesignTest.php` (add assertion for new testids)

**Interfaces:**
- Consumes: `GET /checkout/addresses?q=` endpoint from Task 2.
- Produces: checkout form still posts the same fields; address input + results dropdown.

- [ ] **Step 1: Write the failing design test**

Add to `StorefrontDesignTest`:

```php
public function test_checkout_page_renders_address_autocomplete(): void
{
    // ... actingAs user, cart with item, get /checkout
    ->assertOk()
    ->assertSee('data-testid="address-input"', false);
}
```

- [ ] **Step 2: Run test to verify it fails**

Run: `php artisan test --filter=StorefrontDesignTest`
Expected: FAIL (testid not present).

- [ ] **Step 3: Implement Blade + Alpine picker**

Replace the address textarea block with:
- Input: `id="address" name="address_query"`? — no, design says posted field is `address`. Implementation: visible input `x-model="addressQuery" @input.debounce.350="searchAddress($event.target.value)" data-testid="address-input"`, plus hidden input `name="address" x-model="selectedAddress"`, plus dropdown `x-show="addressResults.length > 0"`, plus refs-based prefill for city/province/postal.

- [ ] **Step 4: Run tests to verify they pass**

Run: `php artisan test --filter=StorefrontDesignTest`
Expected: PASS.

- [ ] **Step 5: Build + full verification**

Run: `npm run build`
Run: `php artisan test`
Expected: all green; build passes.

---

## Verification Commands (summary)

- `php artisan test --filter=test_checkout_rejects_non_numeric_phone`
- `php artisan test --filter=CheckoutAddressTest`
- `php artisan test --filter=StorefrontDesignTest`
- `php artisan test`
- `npm run build`

## Done Definition

- Checkout address filled via Nominatim-backed API with debounce + dropdown + fallback manual.
- Phone validated as numeric Indonesian mobile number.
- Full test suite green, build green, existing Midtrans flow untouched.
