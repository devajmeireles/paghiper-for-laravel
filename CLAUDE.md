# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## What this is

`devajmeireles/paghiper-for-laravel`: a Laravel package wrapping the PagHiper payment API for Boleto (bank slip) and PIX. It's a package, not an app: there's no `artisan`, the test harness is Orchestra Testbench. User-facing docs live in `docs/` (MkDocs, pt-BR, published to GitHub Pages); code, identifiers and exception messages are in English.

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

CI (`.github/workflows/tests.yml`) runs Pint + Pest across PHP 8.2–8.5 × Laravel 11/12/13 × Guzzle 7/8. Guzzle 8 is only tested with Laravel 13 (13.26+ allows it), and Laravel 11 needs `policy.advisories.block false` because Composer blocks it for open advisories. `composer.json` says PHP `^8.0`, but the code needs 8.1+ (enums, readonly); PHPStan is pinned to `phpVersion: 80100`. Keep support for every version in the constraints when touching dependencies.

## Architecture

Entry point is `PagHiper` (facade `DevAjMeireles\PagHiper\Facades\PagHiper`), which hands out `Billet` or `Pix` objects. Each public method on those delegates to a static action in `src/Actions/{Billet,Pix}/` and then casts the HTTP response.

- **Two hosts.** Boleto hits `https://api.paghiper.com/` (`transaction/*`), PIX hits `https://pix.paghiper.com/` (`invoice/*`). `Request::resource('billet'|'pix')` picks the host. It stores the base URL in **static** properties, so `Request::execute()` always uses whatever `resource()` set last. Every call goes through `resource()` first; keep that pattern.
- **Request flow** (`src/Request.php`): every call is a JSON POST. `apiKey`/`token` are merged into the body from the resolver callbacks, falling back to `config('paghiper.api'|'token')`. The notification URL resolver for the current resource overrides any `notification_url` in the body. Any endpoint containing `create/` throws `UnallowedEmptyNotificationUrl` when no notification URL ends up set.
- **Actions** each expose `END_POINT` and a static `execute()`. They throw `PagHiperRejectException` when `<index>.result === 'reject'`, where the index is the PagHiper response envelope key (`create_request`, `pix_create_request`, `status_request`, `cancellation_request`, `refund_request`). Notifications reuse `status_request`.
- **Casting** (`Enums\Cast`): `Array` (default), `Json`, `Collect`/`Collection`, `Response`, plus `BilletNotification`/`PixNotification`, which only apply to `notification()` and wrap the response in `PagHiperBilletNotification`/`PagHiperPixNotification`. Using the wrong notification cast on the wrong resource throws `UnsupportedCastTypeExcetion` (the typo is in the class name; don't "fix" it without a BC plan).
- **Resolvers** (`src/Resolvers/`) are singletons holding a callback, registered through `PagHiper::resolve*Using()`. They let the app supply credentials and notification URLs at runtime (multi-tenant use).
- **DTOs** (`src/DTO/Objects/`): `Basic`, `Payer`, `Item`, `Billet\Address` use `MakeableObject` (`make(...)` + fluent `set()`) and `toArray()` into PagHiper field names. `ParseRequestBody` assembles the create payload; address fields are only sent for Boleto.
- **Model as payer.** `create()` accepts an Eloquent model implementing `Contracts\PagHiperModelAbstraction` instead of a `Payer`. `HighOrderModelCreation` maps it, and `order_id` is rewritten to `"{order_id}|{ModelClass}:{id}"`. The notification DTO's `modelable()` parses that string back into the model. Changing either side breaks the other.
- **Notification DTOs** share all accessors via `DTO\Objects\Traits\ShareableNotificationObject`.

## Tests

Pest, organized by area (`tests/Actions/{Billet,Pix}`, `tests/Dto`, `tests/Resolvers`, …). HTTP is faked through helpers in `tests/Pest.php`: `fakeBilletResponse()`/`fakePixResponse()` take an action's `END_POINT`, the envelope index and the payload; `fakeBilletCreationBody()`/`fakePixCreationBody()` build `[Basic, Payer, Item]`. Each action test usually covers every cast (array, json, collect/collection via dataset, response) plus the reject path.

`tests/Structure/StructureTest.php` holds Pest arch rules that restrict where traits may be used (`MakeableObject` only in DTOs, `Resolveable` only in resolvers, etc.), require `Request` to be final and exceptions to extend `Exception`. A new DTO, resolver or exception must be added to those lists.

## Conventions

- Pint config (`pint.json`) is PSR-12 plus `group_import` (grouped `use A\{B, C}`), aligned `=` and `=>`, and blank line before `return`/`if`/`foreach`/`throw`. Run Pint rather than formatting by hand. `tests/Structure/StructureTest.php` and `tests/Facades/PagHiperTest.php` are excluded from Pint.
- A new endpoint usually means: action in `src/Actions/{Billet,Pix}/`, method on `Billet`/`Pix` calling `$this->cast->response($response, '<envelope>')`, a test file covering casts + reject, and a page under `docs/docs/recursos/` added to `docs/mkdocs.yml` nav.
