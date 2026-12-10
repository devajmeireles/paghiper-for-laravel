# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

`devajmeireles/paghiper-for-laravel`: a Laravel package wrapping the PagHiper payment API for Boleto (bank slip) and PIX. It's a package, not an app: there's no `artisan`, the test harness is Orchestra Testbench. User-facing docs live in `docs/` (VitePress, pt-BR, dark only, published to GitHub Pages by `.github/workflows/docs.yml` on push to `main`); code, identifiers and exception messages are in English. Run them with `npm install && npm run docs:dev` inside `docs/`. The sidebar in `docs/.vitepress/config.mts` is also the source for `llms.txt`/`llms-full.txt` and the per-page `.md` copies that its `buildEnd` hook writes for AI agents, so a page missing from the sidebar is missing from those too.

## Commands

```bash
composer test                                   # ./vendor/bin/pest
./vendor/bin/pest --parallel                    # what CI runs (with --ci)
./vendor/bin/pest tests/Actions/Pix/RefundPixTest.php
./vendor/bin/pest --filter="refund pix casting to array"
./vendor/bin/pint --test                        # CI fails on style; `composer format` fixes
composer analyse                                # PHPStan level 5 over src/ (not run in CI)
./vendor/bin/pest --type-coverage --min=100     # not run in CI
```

CI (`.github/workflows/tests.yml`) runs Pint + Pest across PHP 8.2–8.5 × Laravel 11/12/13 × Guzzle 7/8. Guzzle 8 is only tested with Laravel 13 (13.26+ allows it), and Laravel 11 needs `policy.advisories.block false` because Composer blocks it for open advisories. PHP floor is `^8.1` (enums, readonly), and PHPStan is pinned to `phpVersion: 80100`. Pest 5 needs PHP 8.4+ and Laravel 13.23+, so Composer only picks it on those matrix rows; older rows stay on Pest 2–4. Keep support for every version in the constraints when touching dependencies.

## Architecture

Entry point is `PagHiper` (facade `DevAjMeireles\PagHiper\Facades\PagHiper`), which hands out `Billet`, `Pix` or `Account` objects. `Account` holds what belongs to the PagHiper account rather than to a charge: bank accounts (`banks()`), PagHiper fee invoices (`invoices()`) and cash out (`withdraw()`). Each public method delegates to a static action in `src/Actions/{Billet,Pix,Account}/` and then casts the HTTP response.

The package covers all 15 documented endpoints. `dev.paghiper.com/llms.txt` is not a complete index (it skips the endpoint pages); the full sidebar is embedded as JSON (`"sidebar":[...]`) in the HTML of any reference page, and each page is available as Markdown at `/reference/<slug>.md`.

- **Two hosts.** Boleto and `Account` hit `https://api.paghiper.com/` (`transaction/*`, `bank_accounts/*`, `invoice/list/`), PIX hits `https://pix.paghiper.com/` (`invoice/*`). `invoice/list/` exists on both hosts with different meanings: fee invoices on `api`, Pix listing on `pix`. `Account` actions use `resource('billet')`. `Request::resource('billet'|'pix')` picks the host. It stores the base URL in **static** properties, so `Request::execute()` always uses whatever `resource()` set last. Every call goes through `resource()` first; keep that pattern.
- **Request flow** (`src/Request.php`): every call is a JSON POST. `apiKey`/`token` are merged into the body from the resolver callbacks, falling back to `config('paghiper.api'|'token')`. The notification URL resolver for the current resource overrides any `notification_url` in the body. Any endpoint containing `create/` throws `UnallowedEmptyNotificationUrl` when no notification URL ends up set.
- **Actions** each expose `END_POINT` and a static `execute()`. They throw `PagHiperRejectException` when `<index>.result === 'reject'`, where the index is the PagHiper response envelope key (`create_request`, `pix_create_request`, `status_request`, `cancellation_request`, `refund_request`, `transaction_list_request`, `bank_account_list_request`, `invoice_list_request`, `cash_out_request`). Notifications reuse `status_request`, and both listings (Boleto and PIX) answer under `transaction_list_request`. The multiple bank slip PDF (`Billet::pdf()`) also reads `status_request`: PagHiper's docs show its response as `{}`, so this follows the official SDK and isn't confirmed against the real API.
- **Casting** (`Enums\Cast`): `Array` (default), `Json`, `Collect`/`Collection`, `Response`, plus `BilletNotification`/`PixNotification`, which only apply to `notification()` and wrap the response in `PagHiperBilletNotification`/`PagHiperPixNotification`. Using the wrong notification cast on the wrong resource, or any notification cast on `account()`, throws `UnsupportedCastTypeExcetion` (the typo is in the class name; don't "fix" it without a BC plan).
- **Resolvers** (`src/Resolvers/`) are singletons holding a callback, registered through `PagHiper::resolve*Using()`. They let the app supply credentials and notification URLs at runtime (multi-tenant use).
- **DTOs** (`src/DTO/Objects/`): `Basic`, `Payer`, `Item`, `Billet\Address`, `Filter` use `MakeableObject` (`make(...)` + fluent `set()`) and `toArray()` into PagHiper field names. `Filter` is shared by both listings, drops unset (null) keys, and formats `DateTimeInterface` dates as `Y-m-d`. `ParseRequestBody` assembles the create payload; address fields are only sent for Boleto.
- **Model as payer.** `create()` accepts an Eloquent model implementing `Contracts\PagHiperModelAbstraction` instead of a `Payer`. `HighOrderModelCreation` maps it, and `order_id` is rewritten to `"{order_id}|{ModelClass}:{id}"`. The notification DTO's `modelable()` parses that string back into the model. Changing either side breaks the other.
- **Notification DTOs** share all accessors via `DTO\Objects\Traits\ShareableNotificationObject`.

## Tests

Pest, organized by area (`tests/Actions/{Billet,Pix,Account}`, `tests/Dto`, `tests/Resolvers`, …). HTTP is faked through helpers in `tests/Pest.php`: `fakeBilletResponse()`/`fakePixResponse()` take an action's `END_POINT`, the envelope index and the payload (`Account` tests use `fakeBilletResponse()`, same host); `fakeBilletCreationBody()`/`fakePixCreationBody()` build `[Basic, Payer, Item]`. Each action test usually covers every cast (array, json, collect/collection via dataset, response) plus the reject path.

`tests/Structure/StructureTest.php` holds Pest arch rules that restrict where traits may be used (`MakeableObject` only in DTOs, `Resolveable` only in resolvers, etc.), require `Request` to be final and exceptions to extend `Exception`. A new DTO, resolver, exception or entry class using `ShareableBaseConstructor` (like `Account`) must be added to those lists.

## Conventions

- Pint config (`pint.json`) is PSR-12 plus `group_import` (grouped `use A\{B, C}`), aligned `=` and `=>`, and blank line before `return`/`if`/`foreach`/`throw`. Run Pint rather than formatting by hand. `tests/Structure/StructureTest.php` and `tests/Facades/PagHiperTest.php` are excluded from Pint.
- A new endpoint usually means: action in `src/Actions/{Billet,Pix,Account}/`, method on `Billet`/`Pix`/`Account` calling `$this->cast->response($response, '<envelope>')`, a test file covering casts + reject, and a page under `docs/recursos/` added to the sidebar in `docs/.vitepress/config.mts`.
