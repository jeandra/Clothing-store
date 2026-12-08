# Checkout Address Autocomplete & Phone Validation — Design

**Date:** 2026-12-08
**Status:** Proposed
**Scope:** Checkout shipping address entry via address API autocomplete + numeric recipient phone validation.

## Intent

Make the checkout address step API-driven instead of fully manual: the buyer types a place and picks a suggestion, the app fills the full address fields (address / city / province / postal code). The recipient phone field must be validated as a numeric Indonesian mobile number.

## Goals

- Address input becomes a debounced search + dropdown picker fed by a server-side address API proxy.
- Selecting a suggestion fills `address`, `city`, `province`, and `postal_code` on the checkout form.
- Manual fallback stays available when the API is unreachable.
- `phone` validated as a numeric Indonesian mobile number.

## Non-goals

- No address persistence to the user profile (order-level data stays as-is).
- No Google Places switch in this change (decided: OpenStreetMap).
- No new shipping / payment integrations.

## Anti-goals

- Replacing manual entry with no fallback (API outage must not block checkout).
- Over-engineering the autocomplete (district-level precision is out of scope).

## Constraints

- Laravel 12 / PHP 8.2; no new composer packages (use built-in Laravel HTTP client); no new frontend dependencies (vanilla fetch + Alpine).
- Must not break existing checkout flow or tests.
- Respect existing design system (dark glass surfaces, Tailwind).

## Approaches Considered

1. **OpenStreetMap Nominatim proxy + Alpine autocomplete (chosen)** — free, no API key. Server proxy via `Http::get` to `nominatim.openstreetmap.org/search`; light cache; debounced frontend search; fallback to manual textarea. Tested reachable from this environment (200 OK).
2. **Google Places Autocomplete + Details** — higher quality (kecamatan-level), but requires API key + billing and a server proxy for CORS. Deferred.
3. **Indonesia wilayah API dropdown** — free, no key, but only administrative levels; not full autocomplete. Deferred as follow-up.

## Phone Validation (proposed rule)

```php
'phone' => ['required', 'string', 'max:20', 'regex:/^(?:\+62|0)8[1-9][0-9]{8,9}$/'],
```

- Required, numeric format (08 / +62 followed by a mobile prefix).
- Max length for storage safety.

## Parts of the how (defaults)

- New endpoint: `GET /api/checkout/addresses?q={query}&limit={n}` → JSON list of `{ label, address, city, province, postal_code }`.
- Checkout Blade: address input + hidden results dropdown; Alpine `x-model`-driven fetch on input with debounce; on select, fill fields and clear query.
- Validation: applied in checkout submit path (controller/form request).

## Open questions

- None blocking. Phone regex is a proposal to be confirmed.

## Verification

- Feature tests for the new address endpoint and phone validation.
- Existing checkout flow tests must stay green.
