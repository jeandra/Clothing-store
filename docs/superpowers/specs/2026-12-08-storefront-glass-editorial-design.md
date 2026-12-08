# Storefront Glass Editorial — Design

**Date:** 2026-12-08
**Status:** Proposed
**Scope:** Storefront visual redesign only; commerce behavior unchanged.

## Intent

Make the store feel like a premium unisex fashion label: large editorial photography, a floating frosted-glass application shell, minimal pill navigation, and a single warm orange accent. The reference is a studio fashion hero with a grey glass panel suspended over the model, not a conventional e-commerce template.

The redesign must keep the existing Laravel flow intact: catalog → detail → cart → checkout → Midtrans sandbox → order history → admin shipping.

## Goals

- Homepage: full-bleed model hero, floating glass shell, pill nav, editorial headline, product spotlight card, featured products below.
- Catalog: dark editorial grid, pill filters, restrained metadata, orange accent on price/action.
- Product detail: dominant photography, glass info panel, pill variant selector, clear add-to-cart.
- Cart, checkout, payment, orders, auth: calm dark surfaces, readable forms, sticky summary, orange primary CTA.
- Consistent 375 / 768 / 1024 / 1440 layouts with visible keyboard focus and 4.5:1 contrast.
- Generated local fashion photography so the store no longer depends on empty image slots.

## Non-goals

- No changes to checkout, stock, webhook, payment, or admin workflow logic.
- No new payment methods, wishlist, reviews, notifications, or shipping integrations.
- No daisyUI dependency; continue with Tailwind utilities.
- Admin pages keep their current functional layout with only token/colour alignment.

## Anti-goals

- Glass effects that make text hard to read.
- Blur applied to form fields or long body copy.
- Desktop-only composition that collapses badly on mobile.
- Style over correctness: tests must stay green.

## Constraints

- Laravel Blade + Tailwind, existing Breeze auth.
- Keep existing routes, controllers, and tests; only additive view data where needed.
- Images stored locally under `public/images/store/`.
- No secrets or external image hotlinks.
- Prefer `motion-safe:` for hover/transitions; no essential animation.

## Approaches Considered

1. **Glass Editorial (chosen)** — reproduce the reference: hero photography + floating frosted shell; dark editorial catalog; quieter dark transaction pages. Highest resemblance, moderate responsive care.
2. **Dark Editorial Store** — consistent dark theme without the floating glass shell. Simpler, faster, less distinctive.
3. **Light Gallery** — keep the light background, change type and accent only. Safest, weakest resemblance.

## Visual System

**Palette**
- Page: `#0A0A0B`; elevated: `#121214`; line: `rgba(255,255,255,0.12)`
- Glass: `rgba(255,255,255,0.08)` with `backdrop-blur-xl`, 1px light border
- Text: `#F5F5F4`; muted: `#A8A29E`
- Accent: `#EA580C` (hover `#C2410C`); soft accent: `#FDBA74`
- Success/status chips use muted green only where semantically needed

**Type**
- Display: Inter, weights 300–600, tight tracking, large sizes
- Editorial accent: Playfair Display italic for select words / section labels
- Body: Inter 400/500

**Shape & depth**
- Panels: 20–28px radius, 1px light border, deep soft shadow
- Pills: fully rounded; selected state = white text on orange or frosted white
- Product media: 4:5 with subtle grain/vignette overlay

**Motion**
- 200–300ms hover lift/opacity, `motion-safe:` only

## Page Plan

1. **Home** — full-height hero image; glass shell overlay containing logo, pill nav, login/cart, headline, short copy, newsletter-style CTA, and a spotlight card with product name, price, sizes, colours, add-to-cart. Below: “New arrivals” grid and brand footer.
2. **Catalog** — editorial header, pill search/filter row, responsive 2/4-column grid, hover reveal “Lihat produk”, pagination.
3. **Product detail** — large image(s) left, glass panel right: category, name, price, description, variant pills with stock state, quantity, CTA, shipping note.
4. **Cart** — line items with thumbnails and qty controls, sticky glass summary, orange checkout CTA.
5. **Checkout** — grouped address fields on elevated dark surface, inline errors, sticky summary.
6. **Payment** — centred dark card: amount, status, expiry, QRIS/sandbox panel, retry for expired/failed.
7. **Orders** — editorial list and detail with status chips, shipping info, address.
8. **Auth** — dark glass login/register matching the storefront; Breeze behavior unchanged.

## Images

Generate locally (4–6 assets): orange hoodie hero (portrait/wide), black outerwear alternative, orange hoodie detail/back, neutral product shot, and two supporting editorial shots. Assign to featured/seeded products; remaining products use an editorial monogram placeholder that matches the new palette.

## Data Changes

- `CatalogController@index`: pass a small featured collection for the homepage spotlight (latest active products with variants). No schema change.
- Seeder: attach available generated image paths to selected products.
- No changes to orders, payments, stock, or webhook code.

## Accessibility

- Contrast ≥ 4.5:1 for text; orange reserved for large text/actions.
- Visible `focus-visible` rings on every interactive element.
- Real labels for all inputs; `aria-current` on nav; alt text on imagery.
- Glass panels paired with a solid fallback background via `supports-[backdrop-filter]`.

## Verification

- `php artisan test` stays green (currently 54 passed / 202 assertions).
- `npm run build` succeeds.
- HTTP smoke: `/`, `/products`, product detail, `/login` return 200.
- Manual visual check at 375, 768, 1024, 1440; keyboard tab pass; reduced-motion check.

## Decisions Left to the Builder

Exact image selection/crops, spacing rhythm, grain overlay intensity, number of featured products, and small copy refinements.
