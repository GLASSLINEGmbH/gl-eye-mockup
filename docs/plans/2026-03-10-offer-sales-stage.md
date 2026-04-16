# Offer Sales Stage Implementation Plan

> **For Claude:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Add a fixed business-stage enum to offers, simplify technical offer status to `draft`/`sent`, and expose the new sales-stage data for offer screens and dashboard analytics.

**Architecture:** Keep offer document workflow and business probability as separate concerns. Introduce a new enum-backed `sales_stage` field on the offer model, derive percentage/label/order from enum metadata, and update resources, analytics, and UI to consume that normalized data.

**Tech Stack:** Laravel, PHP enums, Eloquent, Inertia.js, Vue, PHPUnit

---

### Task 1: Add regression tests for the new offer sales-stage model

**Files:**
- Modify: `tests/Feature/Offer/OfferControllerTest.php`
- Modify: `tests/Feature/Domain/Offer/Feature/SendOfferTest.php`
- Create: `tests/Feature/Offer/OfferSalesStageTest.php`

**Step 1: Write the failing test**

Add feature coverage for:

- creating/updating an offer with a fixed `sales_stage`
- exposing `sales_stage`, label, percentage, and sort order through `OfferResource`
- restricting technical `status` to `draft` and `sent`
- preserving `sales_stage` when an offer is sent

**Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/Offer/OfferSalesStageTest.php tests/Feature/Offer/OfferControllerTest.php tests/Feature/Domain/Offer/Feature/SendOfferTest.php`

Expected: failures because `sales_stage` is not implemented and old status expectations still exist.

**Step 3: Write minimal implementation**

Do not implement yet. This task is only the red step and verification.

**Step 4: Run test to verify it fails correctly**

Run the same command and confirm the failures are caused by missing business-stage support or outdated offer status values, not by test mistakes.

**Step 5: Commit**

```bash
git add tests/Feature/Offer/OfferSalesStageTest.php tests/Feature/Offer/OfferControllerTest.php tests/Feature/Domain/Offer/Feature/SendOfferTest.php
git commit -m "test: add offer sales stage coverage"
```

### Task 2: Add enum and database support for sales stage and simplified status

**Files:**
- Create: `src/Domain/Offer/Enums/OfferSalesStage.php`
- Modify: `src/Domain/Offer/Enums/OfferStatus.php`
- Create: `database/migrations/2026_03_10_130000_add_sales_stage_to_offers_and_simplify_status.php`
- Modify: `src/Domain/Offer/Entities/Offer.php`
- Modify: `src/Domain/Offer/Factories/OfferFactory.php`

**Step 1: Write the failing test**

Use the new tests from Task 1 as the failing proof.

**Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/Offer/OfferSalesStageTest.php`

Expected: FAIL because the enum/casts/schema do not exist yet.

**Step 3: Write minimal implementation**

Implement:

- `OfferSalesStage` enum with the seven fixed cases
- methods on the enum for exact percentage, label, and sort order
- simplified `OfferStatus` enum values: `draft`, `sent`
- migration adding nullable `sales_stage` column and updating `offers.status` allowed values
- Eloquent cast for `sales_stage`
- factory defaults that remain valid with the new schema

**Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/Offer/OfferSalesStageTest.php`

Expected: PASS for enum/schema/model assertions.

**Step 5: Commit**

```bash
git add src/Domain/Offer/Enums/OfferSalesStage.php src/Domain/Offer/Enums/OfferStatus.php database/migrations/2026_03_10_130000_add_sales_stage_to_offers_and_simplify_status.php src/Domain/Offer/Entities/Offer.php src/Domain/Offer/Factories/OfferFactory.php
git commit -m "feat: add offer sales stage enum"
```

### Task 3: Wire sales stage through offer commands, handlers, controllers, and resources

**Files:**
- Modify: `src/Application/Offer/Commands/CreateOfferCommand.php`
- Modify: `src/Application/Offer/Commands/UpdateOfferCommand.php`
- Modify: `src/Application/Offer/CommandHandlers/CreateOfferHandler.php`
- Modify: `src/Application/Offer/CommandHandlers/UpdateOfferHandler.php`
- Modify: `src/Presentation/OfferManagement/Controllers/OfferController.php`
- Modify: `src/Presentation/OfferManagement/Resources/OfferResource.php`
- Modify: `src/Infrastructure/Offer/Repositories/EloquentOfferRepository.php`

**Step 1: Write the failing test**

Extend controller/resource tests to assert:

- requests can persist a valid `sales_stage`
- responses include `sales_stage`, label, percentage, and sort order
- invalid values are rejected or ignored according to current validation conventions

**Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/Offer/OfferControllerTest.php tests/Feature/Offer/OfferSalesStageTest.php`

Expected: FAIL because command and resource plumbing is incomplete.

**Step 3: Write minimal implementation**

Update the request-to-command flow and handlers so `sales_stage` is accepted and saved. Update the resource to emit normalized analytics/UI fields.

**Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/Offer/OfferControllerTest.php tests/Feature/Offer/OfferSalesStageTest.php`

Expected: PASS.

**Step 5: Commit**

```bash
git add src/Application/Offer/Commands/CreateOfferCommand.php src/Application/Offer/Commands/UpdateOfferCommand.php src/Application/Offer/CommandHandlers/CreateOfferHandler.php src/Application/Offer/CommandHandlers/UpdateOfferHandler.php src/Presentation/OfferManagement/Controllers/OfferController.php src/Presentation/OfferManagement/Resources/OfferResource.php src/Infrastructure/Offer/Repositories/EloquentOfferRepository.php
git commit -m "feat: persist offer sales stage"
```

### Task 4: Update analytics to group offers by business stage

**Files:**
- Modify: `src/Application/Offers/Services/OffersAnalyticsService.php`
- Modify: `src/Infrastructure/Offer/Repositories/EloquentOfferRepository.php`
- Modify: `src/Application/Offers/QueryHandlers/GetOffersAnalyticsHandler.php`
- Modify: `resources/js/Analytics/Components/OffersAnalyticsTab.vue`
- Modify: `resources/js/Analytics/Components/Charts/OffersTrendChart.vue`

**Step 1: Write the failing test**

Add or extend analytics tests to prove:

- stage distribution counts are grouped by `sales_stage`
- display labels and percentages are sourced from enum metadata
- stage ordering in analytics follows the exact business order

**Step 2: Run test to verify it fails**

Run: `php artisan test --filter=OffersAnalytics`

Expected: FAIL or missing coverage that demonstrates current analytics are still based on technical status only.

**Step 3: Write minimal implementation**

Update repository queries and analytics mapping to aggregate by `sales_stage` and emit chart-friendly records ordered by enum sort order.

**Step 4: Run test to verify it passes**

Run: `php artisan test --filter=OffersAnalytics`

Expected: PASS.

**Step 5: Commit**

```bash
git add src/Application/Offers/Services/OffersAnalyticsService.php src/Infrastructure/Offer/Repositories/EloquentOfferRepository.php src/Application/Offers/QueryHandlers/GetOffersAnalyticsHandler.php resources/js/Analytics/Components/OffersAnalyticsTab.vue resources/js/Analytics/Components/Charts/OffersTrendChart.vue
git commit -m "feat: report offers by sales stage"
```

### Task 5: Add offer UI controls for the fixed business stages

**Files:**
- Modify: `resources/js/pages/Offers/Show.vue`
- Modify: `resources/js/pages/Offers/Create.vue`
- Modify: `resources/js/Offers/Types/index.ts`
- Modify: `resources/js/Offers/Types/schema.ts`
- Modify: `resources/js/locales/en/offers.ts`
- Modify: `resources/js/locales/de/offers.ts`

**Step 1: Write the failing test**

If frontend tests exist for offers, extend them. Otherwise define manual verification criteria:

- offer detail shows current stage and percentage
- authorized users can update stage
- options are shown in exact business order
- UI continues to show technical status separately

**Step 2: Run test to verify it fails**

Run the existing frontend or feature test command if available. If none exists, use backend assertions plus manual verification after implementation.

**Step 3: Write minimal implementation**

Add typed sales-stage support to the offer pages and translations. Render the fixed ordered options and surface the percentage beside the label.

**Step 4: Run test to verify it passes**

Run the applicable frontend checks, or capture manual verification evidence if the repo has no automated frontend coverage for this flow.

**Step 5: Commit**

```bash
git add resources/js/pages/Offers/Show.vue resources/js/pages/Offers/Create.vue resources/js/Offers/Types/index.ts resources/js/Offers/Types/schema.ts resources/js/locales/en/offers.ts resources/js/locales/de/offers.ts
git commit -m "feat: add offer sales stage controls"
```

### Task 6: Run full verification and reconcile affected status tests

**Files:**
- Modify: any failing offer tests still expecting removed statuses such as `viewed`, `accepted`, `rejected`, or `expired`

**Step 1: Write the failing test**

Use the existing full offer-related suite as the verification surface.

**Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/Offer tests/Feature/Domain/Offer tests/Unit/Domain/Offer`

Expected: any remaining failures should point to outdated assumptions about technical status values or missing sales-stage propagation.

**Step 3: Write minimal implementation**

Fix remaining broken expectations and keep changes scoped to the new two-axis model.

**Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/Offer tests/Feature/Domain/Offer tests/Unit/Domain/Offer`

Expected: PASS.

**Step 5: Commit**

```bash
git add tests/Feature/Offer tests/Feature/Domain/Offer tests/Unit/Domain/Offer
git commit -m "test: align offer suite with sales stage model"
```

### Task 7: Final verification

**Files:**
- No planned code changes

**Step 1: Run backend verification**

Run: `php artisan test tests/Feature/Offer tests/Feature/Domain/Offer tests/Unit/Domain/Offer --compact`

Expected: all targeted offer tests pass.

**Step 2: Run broader analytics verification**

Run: `php artisan test --filter=OffersAnalytics --compact`

Expected: analytics coverage passes with the new grouping.

**Step 3: Run formatting or static checks if the project has a standard command**

Run the project-standard formatter/linter for touched PHP and frontend files.

**Step 4: Review the diff**

Run: `git diff --stat`

Expected: only the intended offer sales-stage and status simplification changes remain.

**Step 5: Commit**

```bash
git add .
git commit -m "feat: add fixed offer sales stages"
```
