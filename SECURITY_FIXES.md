# Security Fix Tasks — tracksubs

Handoff task list from the security review (2026-08-08). Each task is self-contained; execute in order (1→5). After completing all tasks: `php artisan test` green, `vendor/bin/pint --dirty` clean, `npm run build` passes.

---

## TASK-1 (HIGH) — Make vendors per-user and stop cascade data loss

**Why:** Vendors are a shared global pool with no owner. `subscriptions.vendor_id` is `cascadeOnDelete()`, so any user can delete a shared vendor and destroy **other users'** subscription records.

**Files:**
- `database/migrations/2026_04_29_025641_create_vendors_table.php` (new migration, don't edit old ones)
- `database/migrations/2026_04_29_025642_create_subscriptions_table.php` (new migration)
- `app/Models/Vendor.php`

**Steps:**
1. Create migration adding `user_id` to `vendors` (nullable FK → `users`, `cascadeOnDelete()`).
2. Backfill: assign existing vendors to the earliest user — `User::orderBy('id')->first()` — so no vendor is ownerless.
3. Replace the global unique `name` index with a per-user unique index `unique(['user_id', 'name'])` (drop old index first).
4. New migration changing `subscriptions.vendor_id` FK from `cascadeOnDelete()` to `nullOnDelete()` — deleting a vendor must never delete subscriptions.
5. Add `user_id` to `Vendor::$fillable`.

**Verification:**
- `php artisan migrate` runs clean on a fresh DB and on the existing DB.
- Feature test: user A's subscription referencing vendor V survives after user B deletes V; `subscriptions.vendor_id` becomes null.
- `vendor/bin/pint --dirty` clean.

---

## TASK-2 (HIGH) — Enforce vendor ownership in controllers

**Why:** `VendorController` has zero ownership checks — any user can edit/delete any vendor; subscription forms offer the global vendor list.

**Files:**
- `app/Http/Controllers/VendorController.php`
- `app/Http/Controllers/SubscriptionController.php` (lines 51, 109 `Vendor::all()`)

**Steps:**
1. `VendorController::index/create/edit/update/destroy` — scope to `Auth::user()->vendors()` and add `abort_unless($vendor->user_id === Auth::id(), 403)` on `edit/update/destroy`.
2. `SubscriptionController::create()` and `edit()` — replace `Vendor::all()` with `Auth::user()->vendors`.
3. `SubscriptionController::store()` / `update()` — change `'vendor_id' => 'exists:vendors,id'` to a rule that also requires the vendor to belong to the current user (e.g. `Rule::exists('vendors', 'id')->where('user_id', Auth::id())`).
4. Consider a `VendorPolicy` if the controller checks start duplicating (Breeze app has no policies yet; inline checks are acceptable).

**Verification:**
- Feature test: user B gets 403 on `GET/PUT/DELETE /vendors/{userA_vendor}`.
- Feature test: user B cannot create a subscription with user A's `vendor_id` (validation error).
- `php artisan test`, `vendor/bin/pint --dirty` clean.

---

## TASK-3 (HIGH) — Fix IDOR: vendor page leaks other users' subscription amounts

**Why:** `VendorController::show()` loads `$vendor->subscriptions` unfiltered; `vendors/show.blade.php` renders each row's amount, currency, billing period, next billing date, and status for **all users**.

**Files:**
- `app/Http/Controllers/VendorController.php:36-42`
- `resources/views/vendors/show.blade.php:92-101`

**Steps:**
1. Scope the eager load to the current user:
   ```php
   $vendor->load(['subscriptions' => fn ($q) => $q->where('user_id', Auth::id())]);
   ```
2. Keep the view as-is — it renders whatever the scoped collection contains.

**Verification:**
- Feature test: create vendor V with subscriptions owned by users A and B; A's `GET /vendors/{V}` response contains A's subscription name/amount but **not** B's.

---

## TASK-4 (HIGH) — Fix stored XSS in JS confirm dialogs

**Why:** User-controlled `name` is interpolated into a JS string inside `onsubmit` attributes. HTML entity escaping is decoded before JS parsing, so `x');alert(document.cookie);//` breaks out of the string and executes. Vendor names are shared → fires in every user's session from the vendor list page alone.

**Files (all three occurrences):**
- `resources/views/vendors/index.blade.php:66`
- `resources/views/vendors/show.blade.php:42`
- `resources/views/subscriptions/show.blade.php:57`

**Steps:**
1. Replace `{{ $name }}` inside the confirm strings with Blade's JSON-safe `@js()`:
   ```blade
   onsubmit="return confirm(@js('Delete vendor "'.$vendor->name.'"? Associated subscriptions will be kept.'))"
   ```
   (`@js()` JSON-encodes, so `'`, `"`, `</script>`, newlines can't break the JS context.)
2. Preferred alternative if time allows: drop inline handlers entirely — render `data-confirm` attributes on the forms and attach one delegated `addEventListener` in `resources/js/app.js`.
3. Grep the whole `resources/views` for any other dynamic value inside `onsubmit=`/`onclick=`/inline `<script>` and fix the same way.

**Verification:**
- Feature test asserting the rendered vendor page contains the JSON-escaped form of a hostile name (e.g. name `x');alert(1);//` renders as `x\u0027\u0029...` inside the confirm string, never as a raw `'` breaking the string).
- Manual: create vendor named `x');alert(1);//`, open `/vendors` — no alert.

---

## TASK-5 (MEDIUM) — Update vulnerable dependencies

**Why:** `composer audit` reports 30 advisories across 10 packages, including **high** severity: laravel/framework 13.7.0 (CRLF injection in the `email` validation rule — used in registration/login/profile/password-reset), symfony/mime 8.0.8 (email header/SMTP injection), guzzle 7.10.0 (host bypass), symfony/http-kernel 8.0.8 (HEAD method-filter bypass), plus league/commonmark DoS advisories.

**Files:** `composer.json` / `composer.lock`

**Steps:**
1. Run `composer update` (or target: `composer update laravel/framework guzzlehttp/guzzle guzzlehttp/psr7 symfony/routing symfony/mime symfony/mailer symfony/http-kernel symfony/http-foundation symfony/polyfill-intl-idn league/commonmark`).
2. Confirm `composer audit --locked` returns no remaining advisories for these packages.
3. Run `php artisan test` and `npm run build` to confirm nothing regressed.

**Verification:**
- `composer audit --locked` clean (or only unrelated dev-dependency advisories, documented).
- Full test suite passes.

---

## Notes for the fixing agent

- Follow `AGENTS.md`: run `vendor/bin/pint --dirty` after PHP edits; add feature tests via `php artisan make:test`; don't touch dependencies beyond this task without approval.
- Do **not** edit existing migration files — add new ones.
- The existing inline `user_id !== Auth::id()` checks in `SubscriptionController`/`SubscriptionReminderController` are correct — keep that pattern (or extract Policies) for the new vendor checks.
- After all tasks: `php artisan test` green, `vendor/bin/pint --dirty` clean, `npm run build` passes.
