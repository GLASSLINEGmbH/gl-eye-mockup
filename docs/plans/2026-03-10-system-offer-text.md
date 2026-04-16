# System Offer Text Implementation Plan

> **For Claude:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Add dedicated per-system offer appendix text and append it after offer notes in the final offer PDF.

**Architecture:** The system appendix text will live on catalog system records as a separate localized translation field, not in the short UI `description`. The offer PDF pipeline will eager-load the selected system, resolve the locale-specific appendix text, and prepare one combined notes value for the Blade view so rendering stays simple and predictable.

**Tech Stack:** Laravel, Eloquent, Blade PDF templates, PHPUnit, catalog seeders/resources

---

### Task 1: Lock the PDF append behavior with failing tests

**Files:**
- Create: `tests/Feature/Offer/SystemOfferTextPdfTest.php`
- Reference: `src/Application/Offer/Commands/GenerateOfferPdfCommand.php`
- Reference: `resources/views/offers/pdf/offer-simple.blade.php`
- Reference: `src/Domain/Catalog/Factories/CollectionFactory.php`

**Step 1: Write the failing test**

```php
public function test_it_appends_system_offer_text_after_offer_notes_in_pdf_data(): void
{
    $system = Collection::factory()->create([
        'translations' => [
            'de' => [
                'name' => 'Balardo Core',
                'description' => 'Short card text',
                'offer_text' => 'System appendix text',
            ],
        ],
    ]);

    $offer = Offer::factory()->create([
        'system_id' => $system->id,
        'notes' => 'Manual offer note',
    ]);

    $command = app(GenerateOfferPdfCommand::class);
    $reflection = new ReflectionClass($command);
    $method = $reflection->getMethod('prepareData');
    $method->setAccessible(true);

    $data = $method->invoke($command, $offer->fresh(), collect(), 'de');

    $this->assertSame("Manual offer note\n\nSystem appendix text", $data['notes']);
}

public function test_it_uses_system_offer_text_when_offer_notes_are_empty(): void
{
    $system = Collection::factory()->create([
        'translations' => [
            'de' => [
                'name' => 'Balardo Core',
                'description' => 'Short card text',
                'offer_text' => 'System appendix text',
            ],
        ],
    ]);

    $offer = Offer::factory()->create([
        'system_id' => $system->id,
        'notes' => null,
    ]);

    $command = app(GenerateOfferPdfCommand::class);
    $reflection = new ReflectionClass($command);
    $method = $reflection->getMethod('prepareData');
    $method->setAccessible(true);

    $data = $method->invoke($command, $offer->fresh(), collect(), 'de');

    $this->assertSame('System appendix text', $data['notes']);
}
```

**Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/Offer/SystemOfferTextPdfTest.php`

Expected: FAIL because `prepareData()` does not load the system appendix text yet.

**Step 3: Commit**

```bash
git add tests/Feature/Offer/SystemOfferTextPdfTest.php
git commit -m "test: cover system offer text pdf output"
```

### Task 2: Lock the system resource contract for the new field

**Files:**
- Create: `tests/Feature/Catalog/CollectionResourceOfferTextTest.php`
- Modify: `src/Presentation/CatalogManagement/Resources/CollectionResource.php`
- Reference: `src/Domain/Catalog/Entities/Collection.php`

**Step 1: Write the failing test**

```php
public function test_collection_resource_exposes_offer_text_separately_from_description(): void
{
    $system = Collection::factory()->create([
        'translations' => [
            'de' => [
                'name' => 'Balardo Core',
                'description' => 'Short picker description',
                'offer_text' => 'Long appendix text',
            ],
            'en' => [
                'name' => 'Balardo Core',
                'description' => 'Short picker description',
                'offer_text' => 'Long appendix text',
            ],
        ],
    ]);

    $data = (new CollectionResource($system))->resolve();

    $this->assertSame('Short picker description', $data['description']['de']);
    $this->assertSame('Long appendix text', $data['offer_text']['de']);
}
```

**Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/Catalog/CollectionResourceOfferTextTest.php`

Expected: FAIL because `CollectionResource` does not expose `offer_text`.

**Step 3: Write minimal implementation**

Add localized `offer_text` extraction in `CollectionResource` alongside the existing `description` mapping without changing `description`.

**Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/Catalog/CollectionResourceOfferTextTest.php`

Expected: PASS

**Step 5: Commit**

```bash
git add tests/Feature/Catalog/CollectionResourceOfferTextTest.php src/Presentation/CatalogManagement/Resources/CollectionResource.php
git commit -m "feat: expose system offer text in collection resource"
```

### Task 3: Seed the approved per-system appendix texts

**Files:**
- Modify: `src/Domain/Catalog/Seeders/SystemsAndCategoriesSeeder.php`
- Optionally modify: `src/Domain/Catalog/Factories/CollectionFactory.php`
- Create: `tests/Feature/Catalog/SystemOfferTextSeederTest.php`

**Step 1: Write the failing test**

```php
public function test_systems_seeder_sets_offer_text_for_approved_systems(): void
{
    $this->seed(SystemsAndCategoriesSeeder::class);

    $system = Collection::query()->where('slug', 'balardo-core')->firstOrFail();

    $this->assertSame(
        'BALARDO core:',
        str($system->translations['de']['offer_text'])->before("\n")->toString()
    );
}
```

Add similar assertions for:

- `balardo-core-hd`
- `balardo-steel`
- `balardo-hybrid`
- `balardo-hybrid-hd`
- `balardo-hybrid-lite`

**Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/Catalog/SystemOfferTextSeederTest.php`

Expected: FAIL because the seeded systems do not contain `offer_text`.

**Step 3: Write minimal implementation**

Update the system definitions in `SystemsAndCategoriesSeeder` so each approved system stores the provided German appendix text under `translations['de']['offer_text']`. If other locales are not available yet, duplicate the German text or leave only `de` and rely on existing locale fallback rules if that matches current resource behavior.

**Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/Catalog/SystemOfferTextSeederTest.php`

Expected: PASS

**Step 5: Commit**

```bash
git add src/Domain/Catalog/Seeders/SystemsAndCategoriesSeeder.php tests/Feature/Catalog/SystemOfferTextSeederTest.php
git commit -m "feat: seed system offer appendix text"
```

### Task 4: Make PDF preparation append system offer text

**Files:**
- Modify: `src/Application/Offer/Commands/GenerateOfferPdfCommand.php`
- Modify: `src/Domain/Catalog/Entities/Collection.php`
- Optionally modify: `src/Domain/Catalog/Factories/CollectionFactory.php`
- Test: `tests/Feature/Offer/SystemOfferTextPdfTest.php`

**Step 1: Write the failing test for locale fallback if needed**

```php
public function test_it_falls_back_to_german_system_offer_text_when_locale_specific_text_is_missing(): void
{
    $system = Collection::factory()->create([
        'translations' => [
            'de' => ['name' => 'Balardo Core', 'offer_text' => 'Deutscher Text'],
            'en' => ['name' => 'Balardo Core'],
        ],
    ]);

    $offer = Offer::factory()->create([
        'system_id' => $system->id,
        'notes' => 'Base note',
    ]);

    $command = app(GenerateOfferPdfCommand::class);
    $reflection = new ReflectionClass($command);
    $method = $reflection->getMethod('prepareData');
    $method->setAccessible(true);

    $data = $method->invoke($command, $offer->fresh(), collect(), 'en');

    $this->assertSame("Base note\n\nDeutscher Text", $data['notes']);
}
```

**Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/Offer/SystemOfferTextPdfTest.php`

Expected: FAIL because no system lookup or fallback exists in PDF preparation.

**Step 3: Write minimal implementation**

- eager-load `system` in `GenerateOfferPdfCommand::execute()`
- add a `getLocalizedOfferText(?string $locale = null): ?string` helper on `Collection` or equivalent inline resolver
- combine `offer->notes` and system appendix text in `prepareData()`
- keep the Blade template consuming only one prepared `notes` string

**Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/Offer/SystemOfferTextPdfTest.php`

Expected: PASS

**Step 5: Commit**

```bash
git add src/Application/Offer/Commands/GenerateOfferPdfCommand.php src/Domain/Catalog/Entities/Collection.php tests/Feature/Offer/SystemOfferTextPdfTest.php
git commit -m "feat: append system offer text in pdf notes"
```

### Task 5: Verify the rendered PDF notes block still uses the prepared notes value

**Files:**
- Modify: `resources/views/offers/pdf/offer-simple.blade.php`
- Optionally create: `tests/Feature/Offer/SystemOfferTextViewTest.php`

**Step 1: Write the failing test**

```php
public function test_pdf_notes_block_renders_combined_notes_value(): void
{
    $html = view('offers.pdf.offer-simple', [
        'offer' => [
            'notes' => "First line\n\nSecond line",
            'items' => [],
            'payment_term_name' => '',
            'delivery_term_name' => '',
            'shipping_method_name' => '',
            'transport_cost_formatted' => '0,00€',
            'packaging_cost_formatted' => '0,00€',
            'vat_rate_pct_formatted' => '19,00',
            'vat_total_formatted' => '0,00€',
            'total_gross_formatted' => '0,00€',
            'global_discount_pct' => 0,
        ],
        'locale' => 'de',
        'universFontCss' => '',
    ])->render();

    $this->assertStringContainsString('First line<br', $html);
    $this->assertStringContainsString('Second line', $html);
}
```

**Step 2: Run test to verify it fails**

Run: `php artisan test tests/Feature/Offer/SystemOfferTextViewTest.php`

Expected: FAIL only if template changes break rendering; skip this task if the current Blade already safely renders prepared notes and no view change is needed.

**Step 3: Write minimal implementation**

Keep the template simple:

```blade
<div class="text-gray-600">{!! nl2br(e($offer['notes'])) !!}</div>
```

Only touch this file if the implementation requires a dedicated `combined_notes` key or additional guard logic.

**Step 4: Run test to verify it passes**

Run: `php artisan test tests/Feature/Offer/SystemOfferTextViewTest.php`

Expected: PASS

**Step 5: Commit**

```bash
git add resources/views/offers/pdf/offer-simple.blade.php tests/Feature/Offer/SystemOfferTextViewTest.php
git commit -m "test: cover system offer text pdf rendering"
```

### Task 6: Run focused verification and final regression checks

**Files:**
- Test: `tests/Feature/Catalog/CollectionResourceOfferTextTest.php`
- Test: `tests/Feature/Catalog/SystemOfferTextSeederTest.php`
- Test: `tests/Feature/Offer/SystemOfferTextPdfTest.php`
- Optional Test: `tests/Feature/Offer/SystemOfferTextViewTest.php`

**Step 1: Run focused test suite**

Run:

```bash
php artisan test tests/Feature/Catalog/CollectionResourceOfferTextTest.php
php artisan test tests/Feature/Catalog/SystemOfferTextSeederTest.php
php artisan test tests/Feature/Offer/SystemOfferTextPdfTest.php
php artisan test tests/Feature/Offer/SystemOfferTextViewTest.php
```

Expected: PASS for all implemented tests.

**Step 2: Run one existing related regression test**

Run:

```bash
php artisan test tests/Feature/Offer/PdfContactPartnerTest.php
```

Expected: PASS to confirm PDF preparation changes did not break adjacent logic.

**Step 3: Commit**

```bash
git add tests/Feature/Catalog/CollectionResourceOfferTextTest.php tests/Feature/Catalog/SystemOfferTextSeederTest.php tests/Feature/Offer/SystemOfferTextPdfTest.php tests/Feature/Offer/SystemOfferTextViewTest.php src/Application/Offer/Commands/GenerateOfferPdfCommand.php src/Domain/Catalog/Entities/Collection.php src/Domain/Catalog/Seeders/SystemsAndCategoriesSeeder.php src/Presentation/CatalogManagement/Resources/CollectionResource.php resources/views/offers/pdf/offer-simple.blade.php
git commit -m "test: verify system offer text flow"
```
