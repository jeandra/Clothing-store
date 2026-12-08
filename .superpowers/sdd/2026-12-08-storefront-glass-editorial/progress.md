# SDD ledger — plan: docs/superpowers/plans/2026-12-08-storefront-glass-editorial.md

Pre-flight: no Git repository exists, so no worktree/commit is possible. Progress is recorded here; the MVP plan has its own ledger and is not reused.
Pre-flight shared interfaces: Task 1 produces the shell/tokens/images consumed by Tasks 2–6; Tasks 4–5 consume unchanged controller field names from the existing MVP code. No conflicts found.

Task 1: in progress
Task 1: complete (dark shell, homepage hero, tokens, 5 local photos, seeder image paths, HomeController; tests: StorefrontDesignTest -> 1 passed, full suite -> 55 passed / 207 assertions).
Task 1: Ruling: generate_image failed with insufficient OpenRouter credits, so five free-license Pexels photos were downloaded locally to public/images/store instead; replaces the generated-shot plan, visual match is approximate (dark teal studio vs light grey reference). Cost if wrong: images can be swapped by replacing files, no code change.
Task 1: Ruling: homepage featured collection prefers products with image_path and falls back to all latest active products; seeded photos therefore appear without moving image assignments to the newest rows. Cost if wrong: new products without photos are not featured until an image is added.
Task 2: complete (editorial catalog grid, dark filters, image fallback; CatalogTest -> 5 passed, short suite -> 7 passed).
Task 3: complete (product detail glass panel, variant pills, stock/disabled states; MvpFlowTest -> 1 passed, full suite -> 57 passed).
Task 4: complete (cart/checkout/payment dark surfaces, sticky summaries; CheckoutTest -> 4 passed, MidtransGatewayTest -> 3 passed, full suite -> 58 passed).
Task 5: complete (dark auth card + 6 auth pages, iOS-style form components, orders list/detail, profile page aligned; Auth+Profile+Orders+UI tests -> 32 passed).
Task 6: complete (admin products/orders, profile and modal aligned to dark system; full suite -> 59 passed / 228 assertions; npm run build -> green).
Task 6: visual verification: Chrome headless + CDP device emulation at 375/768/1024/1440; fixed home h1 mobile size (2.15rem) and grid min-width overflow (min-w-0); no horizontal page overflow at 375 (scrollWidth == 375). Screenshots checked for home, catalog, detail, login, cart, checkout, orders, payment, profile, admin lists/detail; authenticated pages 200 and render glass panels correctly.
Task 6: Ruling: automated suite ends at 59 tests (one extra UI test vs the planned 58) because auth/orders gained its own test; all existing behavior tests remain green. Cost if wrong: none.
Task 6: Ruling: hero-black.jpg is used as the Kemeja Linen product image and editorial-detail.jpg remains an unused spare local asset; no hotlinked images are used. Cost if wrong: delete the spare file or map it in the seeder.
Ongoing manual follow-up: real Midtrans Sandbox transaction still needs MIDTRANS_SERVER_KEY; no sandbox money flow was exercised.
