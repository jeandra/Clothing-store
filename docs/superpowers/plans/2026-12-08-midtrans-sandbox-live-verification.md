# Midtrans Sandbox Live Verification Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [x]`) syntax for tracking.

**Goal:** Enable and verify a real Midtrans Sandbox payment end to end, including the webhook reaching the local app through a public tunnel.

**Architecture:** Snap transactions gain an optional `X-Override-Notification` header pointing at the app's `/webhooks/midtrans` endpoint so Midtrans sends notifications to the tunnel URL without editing dashboard settings on every tunnel restart. After the code change, a manual sandbox run proves checkout → QRIS → webhook → `paid`.

**Tech Stack:** Laravel 12, PHP 8.2, SQLite, Midtrans Snap sandbox, ngrok or localtunnel.

**Spec:** `docs/superpowers/specs/2026-12-07-toko-pakaian-mvp-sandbox-design.md`

## Global Constraints

- No new PHP/JS dependencies.
- No changes to webhook verification, stock, or order-transition logic.
- `MIDTRANS_NOTIFICATION_URL` is optional; when empty, behavior is unchanged.
- Full suite baseline must remain green: 59 passed, 228 assertions.
- Project is not a git repository: skip commits, append results to `.superpowers/sdd/2026-12-07-toko-pakaian-mvp-sandbox/progress.md`.

## Review Focus

- **Header must not leak into non-Midtrans calls:** only the Snap HTTP call may carry `X-Override-Notification`.
- **Empty config must not send an empty header:** unset `MIDTRANS_NOTIFICATION_URL` produces exactly the previous request.
- **Webhook URL must be HTTPS and public:** Midtrans rejects localhost; tunnel URL changes each restart.
- **Payment page link:** the sandbox redirect URL must be visible after checkout; otherwise the buyer cannot pay.
- **Signature verification uses the raw `gross_amount` string:** Midtrans sends `"115000.00"` while the stored amount is `115000`; the webhook compares with `(int)` so this must stay intact.

---

### Task 1: Optional notification URL override on Snap transactions

**Files:**
- Modify: `config/store.php`
- Modify: `app/Services/MidtransGateway.php`
- Test: `tests/Feature/MidtransGatewayTest.php`
- Modify: `.env.example`
- Modify: `README.md`

**Interfaces:**
- Consumes: `config('store.midtrans.server_key')`, `config('store.midtrans.snap_url')` (existing).
- Produces: `config('store.midtrans.notification_url')` read from `MIDTRANS_NOTIFICATION_URL`; a Snap request carrying `X-Override-Notification` when that value is non-empty.

- [x] **Step 1: Write the failing test**

Add to `tests/Feature/MidtransGatewayTest.php`:

```php
public function test_snap_transaction_sends_notification_override_when_configured(): void
{
    config([
        'store.midtrans.server_key' => 'server-key-test',
        'store.midtrans.snap_url' => 'https://sandbox.example/snap',
        'store.midtrans.notification_url' => 'https://tunnel.example/webhooks/midtrans',
    ]);
    Http::fake([
        'sandbox.example/*' => Http::response(['token' => 'snap-token'], 201),
    ]);

    app(MidtransGateway::class)->createSnapTransaction(
        $this->orderFor(User::factory()->create())->latestPayment
    );

    Http::assertSent(fn ($request) => $request->hasHeader(
        'X-Override-Notification',
        'https://tunnel.example/webhooks/midtrans'
    ));
}

public function test_snap_transaction_omits_notification_override_when_not_configured(): void
{
    config([
        'store.midtrans.server_key' => 'server-key-test',
        'store.midtrans.snap_url' => 'https://sandbox.example/snap',
        'store.midtrans.notification_url' => null,
    ]);
    Http::fake([
        'sandbox.example/*' => Http::response(['token' => 'snap-token'], 201),
    ]);

    app(MidtransGateway::class)->createSnapTransaction(
        $this->orderFor(User::factory()->create())->latestPayment
    );

    Http::assertSent(fn ($request) => ! $request->hasHeader('X-Override-Notification'));
}
```

- [x] **Step 2: Run tests to verify they fail**

Run: `php artisan test --filter=MidtransGatewayTest`
Expected: the new override test FAILS because the header is absent; the others pass.

- [x] **Step 3: Implement config + header**

`config/store.php` — add inside the `midtrans` array:

```php
'notification_url' => env('MIDTRANS_NOTIFICATION_URL'),
```

`app/Services/MidtransGateway.php` — build the request before sending:

```php
$request = Http::withBasicAuth($serverKey, '')
    ->acceptJson();

$notificationUrl = (string) config('store.midtrans.notification_url');
if ($notificationUrl !== '') {
    $request = $request->withHeader('X-Override-Notification', $notificationUrl);
}

$response = $request
    ->post((string) config('store.midtrans.snap_url'), [...])
    ->throw()
    ->json();
```

- [x] **Step 4: Run tests to verify they pass**

Run: `php artisan test --filter=MidtransGatewayTest`
Expected: 5 passed.

- [x] **Step 5: Document the variable**

Add `MIDTRANS_NOTIFICATION_URL=` to `.env.example` under the Midtrans block, and add one README line explaining it points at the public tunnel, e.g. `https://<tunnel>/webhooks/midtrans`.

- [x] **Step 6: Run the full suite**

Run: `php artisan test`
Expected: 61 passed, ≥230 assertions.

---

### Task 2: Live sandbox run (manual, needs credentials)

**Files:** none (operational).

- [x] **Step 1:** Put sandbox `MIDTRANS_SERVER_KEY` / `MIDTRANS_CLIENT_KEY` in `.env`; run `php artisan config:clear`.
- [x] **Step 2:** Start `php artisan serve --host=127.0.0.1 --port=8000` and a public tunnel to port 8000.
- [x] **Step 3:** Set `MIDTRANS_NOTIFICATION_URL=https://<tunnel>/webhooks/midtrans`, `php artisan config:clear`, restart the server if needed.
- [x] **Step 4:** Register/login, add a product to cart, checkout; confirm the payment page shows "Buka pembayaran sandbox".
- [x] **Step 5:** Pay on the Snap sandbox page (QRIS simulator), then confirm:
  - `orders.payment_status = paid`, `orders.status = processing`
  - `payments.status = paid` with `paid_at`
  - one `webhook_events` row with `processed_at`
  - stock decremented exactly once
- [x] **Step 6:** Send the same webhook again via Midtrans dashboard "resend notification" if available; confirm no double effect.
- [x] **Step 7:** Append the result (dates, order number, statuses) to `.superpowers/sdd/2026-12-07-toko-pakaian-mvp-sandbox/progress.md`.

## Self-Review

- Spec coverage: P-01 (Snap transaction), P-02 (stored token/redirect), P-03/P-04 (webhook + signature), P-05 (idempotency), P-06 (statuses), P-07 (stock) are all exercised by the live run; only notification delivery needed the header override.
- Type consistency: `notification_url` is a nullable string in config; the gateway casts to string and skips when empty.
- Review focus: each line is covered by a step above (header isolation and empty config in Task 1 tests; HTTPS/public URL, payment link, and `gross_amount` comparison in Task 2).
