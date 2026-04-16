# Offer Terms Reference Data Implementation Plan

> **For Claude:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Seed the approved payment, delivery, and shipping values into the database, remove shipping descriptions from the product, and make offers use the seeded reference-data names as their visible term text.

**Architecture:** The implementation keeps the existing offer/customer foreign-key model for payment, delivery, and shipping method terms, while deleting the unused shipping-description concept from schema, backend, and UI. Seed data becomes the canonical source of offer-facing term text by storing the spreadsheet text in each record’s `name`.

**Tech Stack:** Laravel, Eloquent, Inertia.js, Vue 3, PHPUnit

---

### Task 1: Lock the seed-data contract with a failing reference-data test

**Files:**
- Modify: `tests/Feature/TermsManagementTest.php`
- Reference: `database/seeders/ReferenceDataSeeder.php`

**Step 1: Write the failing test**

Add a test that runs `ReferenceDataSeeder` and asserts:
- `payment_term_types` contains spreadsheet rows like `07-3-30`, `14-2-30`, `SOFORT`
- `delivery_term_types` contains rows like `CPT`, `inkl. Verp`, `WERK o. VE`
- `shipping_method_types` contains rows like `AB WERK`, `DPD FREI`, `DPU`, `EXPRESS`, `Stand DAP`
- Each asserted row uses the spreadsheet text in `name`
- No new test references `shipping_method_description_types`

**Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/TermsManagementTest.php --filter=seed`

Expected: FAIL because current seeder inserts old placeholder values.

**Step 3: Write minimal implementation**

Prepare `ReferenceDataSeeder` changes only after the failure is confirmed in Task 3.

**Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/TermsManagementTest.php --filter=seed`

Expected: PASS after Task 3 is complete.

**Step 5: Commit**

```bash
git add tests/Feature/TermsManagementTest.php database/seeders/ReferenceDataSeeder.php
git commit -m "test: cover offer terms reference seed data"
```

### Task 2: Lock removal of shipping descriptions with failing feature coverage

**Files:**
- Modify: `tests/Feature/Offer/OfferControllerTest.php`
- Modify: `tests/Feature/TermsManagementTest.php`
- Reference: `src/Presentation/OfferManagement/Controllers/OfferController.php`
- Reference: `src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php`

**Step 1: Write the failing test**

Add tests asserting:
- Offer create/edit props no longer include `shippingMethodDescriptions`
- Reference-data API rejects or no longer routes `shipping-descriptions`
- Terms management page data no longer exposes shipping descriptions

**Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/Offer/OfferControllerTest.php tests/Feature/TermsManagementTest.php`

Expected: FAIL because shipping descriptions are still present in backend responses.

**Step 3: Write minimal implementation**

Implement the removals in Tasks 4-6 after the failure is confirmed.

**Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/Offer/OfferControllerTest.php tests/Feature/TermsManagementTest.php`

Expected: PASS after backend and UI payload cleanup is complete.

**Step 5: Commit**

```bash
git add tests/Feature/Offer/OfferControllerTest.php tests/Feature/TermsManagementTest.php
git commit -m "test: remove shipping description coverage"
```

### Task 3: Replace placeholder term seed data with the approved spreadsheet values

**Files:**
- Modify: `database/seeders/ReferenceDataSeeder.php`
- Possibly modify: `database/seeders/DatabaseSeeder.php`

**Step 1: Write the failing test**

Use Task 1’s failing test as the red state.

**Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/TermsManagementTest.php --filter=seed`

Expected: FAIL.

**Step 3: Write minimal implementation**

Update `ReferenceDataSeeder` to:
- remove old generic payment/delivery/shipping entries
- upsert the spreadsheet rows using exact `code`
- put the offer-visible text into `name`
- keep `description` nullable or mirror `name` only if needed by current UI
- set `sort_order` to spreadsheet order
- set `days` only where it is clearly derivable and otherwise leave nullable

Representative rows to encode:

```php
['code' => 'AB WERK', 'name' => 'Ab Werk zzgl. Transportkosten', 'sort_order' => 1]
['code' => 'CPT', 'name' => 'CPT D-Adelsheim', 'sort_order' => 1]
['code' => '07-3-30', 'name' => '7 Tage mt 3% Skonto, 30 Tage rein netto (ohne Abzug)', 'days' => 30, 'sort_order' => 2]
```

**Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/TermsManagementTest.php --filter=seed`

Expected: PASS.

**Step 5: Commit**

```bash
git add database/seeders/ReferenceDataSeeder.php tests/Feature/TermsManagementTest.php
git commit -m "feat: seed approved offer terms reference data"
```

### Task 4: Remove shipping descriptions from the database schema

**Files:**
- Create: `database/migrations/<timestamp>_remove_shipping_descriptions_from_offer_terms.php`
- Modify: `src/Domain/TermsPackages/Entities/TermsPackage.php`
- Modify: `src/Domain/Customers/Entities/Customer.php`
- Modify: `src/Domain/Offer/Entities/Offer.php`

**Step 1: Write the failing test**

Use Task 2’s failing tests as the red state for this behavior.

**Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/Offer/OfferControllerTest.php tests/Feature/TermsManagementTest.php`

Expected: FAIL.

**Step 3: Write minimal implementation**

Create a migration that drops:
- `shipping_method_description_type_id` from `customers`
- `shipping_method_description_type_id` from `offers`
- `shipping_method_description_type_id` from `terms_packages`
- `terms_package_shipping_description_options`
- `shipping_method_description_types`

Then remove related fillable fields and relationships from the affected models.

**Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/Offer/OfferControllerTest.php tests/Feature/TermsManagementTest.php`

Expected: PASS or reduced failures limited to still-unupdated controllers/resources.

**Step 5: Commit**

```bash
git add database/migrations src/Domain/TermsPackages/Entities/TermsPackage.php src/Domain/Customers/Entities/Customer.php src/Domain/Offer/Entities/Offer.php
git commit -m "refactor: drop shipping description term model"
```

### Task 5: Remove shipping descriptions from backend payloads and command flow

**Files:**
- Modify: `src/Application/Offer/QueryHandlers/GetOfferWizardInitialDataHandler.php`
- Modify: `src/Presentation/OfferManagement/Controllers/OfferController.php`
- Modify: `src/Presentation/OfferManagement/Resources/OfferResource.php`
- Modify: `src/Presentation/CustomersManagement/Resources/CustomerResource.php`
- Modify: `src/Application/Offer/Commands/UpdateOfferCommand.php`
- Modify: `src/Application/Offer/CommandHandlers/UpdateOfferHandler.php`
- Modify: `src/Presentation/CustomersManagement/Requests/StoreCustomerRequest.php`
- Modify: `src/Presentation/CustomersManagement/Requests/UpdateCustomerRequest.php`
- Modify: `src/Presentation/ReferenceDataManagement/Controllers/Api/ReferenceDataApiController.php`
- Delete or stop routing: `src/Presentation/ReferenceDataManagement/Controllers/ShippingMethodDescriptionTypeController.php`

**Step 1: Write the failing test**

Use Task 2’s failing tests as the red state.

**Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/Offer/OfferControllerTest.php tests/Feature/TermsManagementTest.php`

Expected: FAIL.

**Step 3: Write minimal implementation**

Remove all shipping-description references from:
- wizard initial data
- controller request mapping
- offer/customer resources
- offer update command and handler
- customer validation
- reference-data API type map and validation match

**Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/Offer/OfferControllerTest.php tests/Feature/TermsManagementTest.php`

Expected: PASS.

**Step 5: Commit**

```bash
git add src/Application/Offer src/Presentation/OfferManagement src/Presentation/CustomersManagement src/Presentation/ReferenceDataManagement
git commit -m "refactor: remove shipping descriptions from offer flow"
```

### Task 6: Remove shipping descriptions from terms-package and reference-data UI

**Files:**
- Modify: `resources/js/shared/components/ReferenceDataManager.vue`
- Modify: `resources/js/TermsPackages/Components/TermsPackageManager.vue`
- Modify: `resources/js/TermsPackages/Types/index.ts`
- Modify: `resources/js/pages/TermsPackages/Index.vue`
- Modify: `resources/js/pages/Offers/Create.vue`
- Modify: `resources/js/Offers/WizardSteps/CustomerSelectionStep.vue`
- Modify: `resources/js/Offers/WizardSteps/SummaryStep.vue`

**Step 1: Write the failing test**

If frontend tests exist for these components, add one minimal failing assertion. If not, rely on the backend feature tests plus manual verification notes.

**Step 2: Run test to verify it fails**

Run available frontend test command if configured, otherwise skip and note no frontend harness exists.

Expected: FAIL if harness exists, otherwise document the gap.

**Step 3: Write minimal implementation**

Remove:
- shipping-description tab and manager wiring from terms settings
- shipping-description select state and props from offer wizard
- shipping-description display from summary

Update labels so the surviving three groups map to the approved business vocabulary only.

**Step 4: Run test to verify it passes**

Run available frontend tests if present, otherwise verify with backend test suite and manual browser smoke test later during execution.

**Step 5: Commit**

```bash
git add resources/js/shared/components/ReferenceDataManager.vue resources/js/TermsPackages resources/js/pages/Offers/Create.vue resources/js/Offers/WizardSteps/CustomerSelectionStep.vue resources/js/Offers/WizardSteps/SummaryStep.vue
git commit -m "refactor: remove shipping description ui"
```

### Task 7: Verify seeded terms appear in offer output

**Files:**
- Modify: `tests/Feature/Offer/OfferControllerTest.php`
- Modify: `tests/Feature/Offer/PdfContactPartnerTest.php` or create a dedicated PDF/offer terms test
- Reference: `src/Application/Offer/Commands/GenerateOfferPdfCommand.php`
- Reference: `resources/views/offers/pdf/partials/offer-page1-content.blade.php`
- Reference: `resources/views/offers/pdf/offer-merged.blade.php`

**Step 1: Write the failing test**

Add a focused offer-output test asserting that when an offer selects seeded:
- payment term
- delivery term
- shipping method

the corresponding `name` values appear in the offer resource or generated PDF view data.

**Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/Offer/OfferControllerTest.php tests/Feature/Offer/PdfContactPartnerTest.php`

Expected: FAIL if any output still expects the removed shipping-description field or does not surface seeded names correctly.

**Step 3: Write minimal implementation**

Update PDF/resource mapping only where necessary so selected relation names are exposed from the existing FK relationships.

**Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/Offer/OfferControllerTest.php tests/Feature/Offer/PdfContactPartnerTest.php`

Expected: PASS.

**Step 5: Commit**

```bash
git add tests/Feature/Offer/OfferControllerTest.php tests/Feature/Offer/PdfContactPartnerTest.php src/Application/Offer/Commands/GenerateOfferPdfCommand.php resources/views/offers/pdf
git commit -m "test: verify seeded terms appear in offers"
```

### Task 8: Final verification

**Files:**
- Modify: any files touched above as needed

**Step 1: Run focused test suite**

Run:

```bash
php artisan test tests/Feature/TermsManagementTest.php tests/Feature/Offer/OfferControllerTest.php tests/Feature/Offer/PdfContactPartnerTest.php
```

Expected: PASS.

**Step 2: Run broader safety check**

Run:

```bash
php artisan test
```

Expected: PASS, or document unrelated existing failures precisely.

**Step 3: Manual verification checklist**

- Terms Settings page shows only payment terms, delivery terms, and shipping methods
- Seeded spreadsheet values are present and ordered correctly
- Offer wizard can select those values
- Offer summary shows the selected seeded texts
- PDF shows the selected seeded texts

**Step 4: Commit**

```bash
git add .
git commit -m "feat: align offers with seeded reference terms"
```
