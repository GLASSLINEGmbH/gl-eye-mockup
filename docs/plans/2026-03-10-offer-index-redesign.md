# Offer Index Page Redesign — Implementation Plan

> **For Claude:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Redesign the Offers Index page with a 4-KPI summary strip, compact filter controls, and a rich table where the Sales Stage column (7-dot progress) is the primary status indicator.

**Architecture:** Extend the existing CQRS query pipeline — add `sales_stage` and `sort` filter params to `GetAllOffersQuery`, switch to Laravel pagination, and add a `summary` object to the Inertia response. New Vue components are isolated in `Offers/Components/`. The table replaces the current raw `<table>` with a rich, Nuxt UI-styled equivalent.

**Tech Stack:** Laravel 12 · Inertia v2 · Vue 3 (Composition API + `<script setup lang="ts">`) · Nuxt UI v3 · Tailwind v4 · PHPUnit 11

**Design doc:** `docs/plans/2026-03-10-offer-index-redesign-design.md`

---

## Task 1: Extend `GetAllOffersQuery` with new filter params

**Files:**
- Modify: `src/Application/Offer/Queries/GetAllOffersQuery.php`

**Step 1: Write the failing test**

Create `tests/Feature/Application/Offer/GetAllOffersQueryTest.php`:

```php
<?php

declare(strict_types=1);

namespace Tests\Feature\Application\Offer;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Src\Application\Offer\Queries\GetAllOffersQuery;

class GetAllOffersQueryTest extends TestCase
{
    use RefreshDatabase;

    public function test_query_accepts_sales_stage_filter(): void
    {
        $query = new GetAllOffersQuery(salesStage: 'budget_price_indication');
        $this->assertEquals('budget_price_indication', $query->salesStage);
    }

    public function test_query_accepts_sort_parameter(): void
    {
        $query = new GetAllOffersQuery(sort: 'total_desc');
        $this->assertEquals('total_desc', $query->sort);
    }

    public function test_query_accepts_per_page_parameter(): void
    {
        $query = new GetAllOffersQuery(perPage: 25);
        $this->assertEquals(25, $query->perPage);
    }
}
```

**Step 2: Run to verify it fails**

```bash
php artisan test tests/Feature/Application/Offer/GetAllOffersQueryTest.php --compact
```
Expected: FAIL — properties `salesStage`, `sort`, `perPage` do not exist.

**Step 3: Add the new params**

In `src/Application/Offer/Queries/GetAllOffersQuery.php`, add the three new constructor params:

```php
final readonly class GetAllOffersQuery extends Query
{
    public function __construct(
        public ?int $workspaceId = null,
        public ?int $customerId = null,
        public ?string $status = null,
        public ?int $userId = null,
        public ?string $number = null,
        public ?string $salesStage = null,    // NEW
        public ?string $sort = null,           // NEW — 'newest'|'oldest'|'total_asc'|'total_desc'
        public int $perPage = 25,              // NEW
    ) {}
}
```

**Step 4: Run tests**

```bash
php artisan test tests/Feature/Application/Offer/GetAllOffersQueryTest.php --compact
```
Expected: PASS

**Step 5: Commit**

```bash
git add src/Application/Offer/Queries/GetAllOffersQuery.php tests/Feature/Application/Offer/GetAllOffersQueryTest.php
git commit -m "feat(offers): add salesStage, sort, perPage params to GetAllOffersQuery"
```

---

## Task 2: Update `GetAllOffersHandler` — filtering, sorting, pagination

**Files:**
- Modify: `src/Application/Offer/QueryHandlers/GetAllOffersHandler.php`
- Modify: `src/Infrastructure/Offer/Repositories/EloquentOfferRepository.php`
- Modify: `src/Domain/Offer/Repositories/OfferRepositoryInterface.php`

**Step 1: Write the failing test**

Add to `tests/Feature/Application/Offer/GetAllOffersQueryTest.php`:

```php
public function test_sales_stage_filter_is_applied(): void
{
    $workspace = \App\Models\Workspace::factory()->create();
    \Src\Domain\Offer\Entities\Offer::factory()->for($workspace)->create(['sales_stage' => 'budget_price_indication']);
    \Src\Domain\Offer\Entities\Offer::factory()->for($workspace)->create(['sales_stage' => 'verbal_order_commitment']);

    $query = new GetAllOffersQuery(
        workspaceId: $workspace->id,
        salesStage: 'budget_price_indication',
    );

    $handler = app(\Src\Application\Offer\QueryHandlers\GetAllOffersHandler::class);
    $result = $handler->handle($query);

    $this->assertCount(1, $result->items());
}

public function test_results_are_paginated(): void
{
    $workspace = \App\Models\Workspace::factory()->create();
    \Src\Domain\Offer\Entities\Offer::factory()->for($workspace)->count(30)->create();

    $query = new GetAllOffersQuery(workspaceId: $workspace->id, perPage: 10);
    $handler = app(\Src\Application\Offer\QueryHandlers\GetAllOffersHandler::class);
    $result = $handler->handle($query);

    $this->assertCount(10, $result->items());
    $this->assertEquals(30, $result->total());
}

public function test_sort_by_total_desc_is_applied(): void
{
    $workspace = \App\Models\Workspace::factory()->create();
    \Src\Domain\Offer\Entities\Offer::factory()->for($workspace)->create(['total' => 100]);
    \Src\Domain\Offer\Entities\Offer::factory()->for($workspace)->create(['total' => 500]);
    \Src\Domain\Offer\Entities\Offer::factory()->for($workspace)->create(['total' => 50]);

    $query = new GetAllOffersQuery(workspaceId: $workspace->id, sort: 'total_desc');
    $handler = app(\Src\Application\Offer\QueryHandlers\GetAllOffersHandler::class);
    $result = $handler->handle($query);

    $this->assertEquals(500, (float) $result->items()[0]->total);
    $this->assertEquals(100, (float) $result->items()[1]->total);
}
```

**Step 2: Run to verify it fails**

```bash
php artisan test tests/Feature/Application/Offer/GetAllOffersQueryTest.php --compact
```

**Step 3: Update the handler**

Replace `src/Application/Offer/QueryHandlers/GetAllOffersHandler.php`:

```php
<?php

declare(strict_types=1);

namespace Src\Application\Offer\QueryHandlers;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Src\Application\Offer\Queries\GetAllOffersQuery;
use Src\Domain\Offer\Repositories\OfferRepositoryInterface;

final readonly class GetAllOffersHandler
{
    public function __construct(
        private OfferRepositoryInterface $offerRepository,
    ) {}

    public function handle(GetAllOffersQuery $query): LengthAwarePaginator
    {
        $filters = [];
        $user = auth()->user();

        $userId = $query->userId;
        if ($user && ! $user->can('offers.view-all') && ! $user->hasRole('Super Admin')) {
            $userId = $user->id;
        }

        if ($query->workspaceId)  { $filters['workspace_id'] = $query->workspaceId; }
        if ($query->customerId)   { $filters['customer_id']  = $query->customerId; }
        if ($query->status)       { $filters['status']       = $query->status; }
        if ($userId)              { $filters['user_id']      = $userId; }
        if ($query->number)       { $filters['number']       = $query->number; }
        if ($query->salesStage)   { $filters['sales_stage']  = $query->salesStage; }
        if ($query->sort)         { $filters['sort']         = $query->sort; }

        return $this->offerRepository->getAllPaginated($filters, $query->perPage);
    }
}
```

**Step 4: Add `getAllPaginated` to the interface**

In `src/Domain/Offer/Repositories/OfferRepositoryInterface.php`, add:

```php
public function getAllPaginated(array $filters, int $perPage): \Illuminate\Contracts\Pagination\LengthAwarePaginator;
```

**Step 5: Implement `getAllPaginated` in the repository**

In `src/Infrastructure/Offer/Repositories/EloquentOfferRepository.php`, add the new method:

```php
public function getAllPaginated(array $filters = [], int $perPage = 25): \Illuminate\Contracts\Pagination\LengthAwarePaginator
{
    $query = Offer::query()->with(['customer', 'currency', 'confirmedBy']);

    if (isset($filters['workspace_id'])) { $query->where('workspace_id', $filters['workspace_id']); }
    if (isset($filters['customer_id']))  { $query->where('customer_id',  $filters['customer_id']); }
    if (isset($filters['status']))       { $query->where('status',        $filters['status']); }
    if (isset($filters['user_id']))      { $query->where('user_id',       $filters['user_id']); }
    if (isset($filters['sales_stage']))  { $query->where('sales_stage',   $filters['sales_stage']); }
    if (isset($filters['number'])) {
        $query->where('offer_no', 'like', "%{$filters['number']}%");
    }

    match ($filters['sort'] ?? 'newest') {
        'oldest'     => $query->orderBy('created_at', 'asc'),
        'total_asc'  => $query->orderBy('total', 'asc'),
        'total_desc' => $query->orderBy('total', 'desc'),
        default      => $query->orderBy('created_at', 'desc'),
    };

    return $query->paginate($perPage);
}
```

**Step 6: Add `confirmedBy` relationship to Offer entity if missing**

In `src/Domain/Offer/Entities/Offer.php`, check for and add if needed:

```php
public function confirmedBy(): \Illuminate\Database\Eloquent\Relations\BelongsTo
{
    return $this->belongsTo(\App\Models\User::class, 'confirmed_by');
}
```

**Step 7: Run tests**

```bash
php artisan test tests/Feature/Application/Offer/GetAllOffersQueryTest.php --compact
```
Expected: all PASS

**Step 8: Commit**

```bash
git add src/ tests/Feature/Application/Offer/GetAllOffersQueryTest.php
git commit -m "feat(offers): paginate getAllOffers with sales_stage/sort filters"
```

---

## Task 3: Update controller `index()` — summary KPIs + new filters

**Files:**
- Modify: `src/Presentation/OfferManagement/Controllers/OfferController.php`

**Step 1: Write the failing test**

Create `tests/Feature/Presentation/Offer/OfferIndexControllerTest.php`:

```php
<?php

declare(strict_types=1);

namespace Tests\Feature\Presentation\Offer;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OfferIndexControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_offers_and_summary(): void
    {
        $this->actingAsAuthenticatedUser();

        $response = $this->get(route('offers.index'));

        $response->assertInertia(fn ($page) => $page
            ->component('Offers/Index')
            ->has('offers.data')
            ->has('offers.total')
            ->has('summary.total')
            ->has('summary.draft')
            ->has('summary.sent')
            ->has('summary.avg_stage_percentage')
            ->has('filters')
        );
    }

    public function test_index_filters_by_sales_stage(): void
    {
        $user = $this->actingAsAuthenticatedUser();
        $workspaceId = $user->workspace_id ?? null;

        \Src\Domain\Offer\Entities\Offer::factory()->create([
            'workspace_id' => $workspaceId,
            'user_id' => $user->id,
            'sales_stage' => 'budget_price_indication',
        ]);
        \Src\Domain\Offer\Entities\Offer::factory()->create([
            'workspace_id' => $workspaceId,
            'user_id' => $user->id,
            'sales_stage' => 'verbal_order_commitment',
        ]);

        $response = $this->get(route('offers.index', ['sales_stage' => 'budget_price_indication']));

        $response->assertInertia(fn ($page) => $page
            ->component('Offers/Index')
            ->where('offers.total', 1)
        );
    }
}
```

> **Note on `actingAsAuthenticatedUser()`:** Check if this helper exists in `tests/TestCase.php`. If not, substitute with: `$user = \App\Models\User::factory()->create(); $this->actingAs($user); return $user;`

**Step 2: Run to verify it fails**

```bash
php artisan test tests/Feature/Presentation/Offer/OfferIndexControllerTest.php --compact
```

**Step 3: Update `index()` in `OfferController`**

Replace only the `index()` method (lines 28–44):

```php
public function index(Request $request): InertiaResponse
{
    $activeWorkspace = $this->workspaceService->getActiveWorkspace();

    $query = new \Src\Application\Offer\Queries\GetAllOffersQuery(
        workspaceId: $activeWorkspace?->id,
        status: $request->input('status'),
        userId: auth()->id(),
        number: $request->input('number'),
        salesStage: $request->input('sales_stage'),
        sort: $request->input('sort', 'newest'),
        perPage: 25,
    );

    $offers = $this->queryBus->ask($query);

    // Summary KPI counts — unfiltered, same workspace/user scope
    $baseQuery = \Src\Domain\Offer\Entities\Offer::query()
        ->where('workspace_id', $activeWorkspace?->id);

    $user = auth()->user();
    if ($user && ! $user->can('offers.view-all') && ! $user->hasRole('Super Admin')) {
        $baseQuery->where('user_id', $user->id);
    }

    $summary = $baseQuery->selectRaw("
        COUNT(*) as total,
        COUNT(CASE WHEN status = 'draft' THEN 1 END) as draft,
        COUNT(CASE WHEN status = 'sent' THEN 1 END) as sent,
        AVG(CASE WHEN sales_stage IS NOT NULL THEN
            CASE sales_stage
                WHEN 'budget_price_indication' THEN 5
                WHEN 'offer_created_no_sales_context' THEN 20
                WHEN 'general_contractor_has_order' THEN 40
                WHEN 'executing_company_has_order_no_competition_info' THEN 50
                WHEN 'executing_company_has_order_in_competition' THEN 60
                WHEN 'verbal_order_commitment' THEN 80
                WHEN 'written_order_received' THEN 100
            END
        END) as avg_stage_percentage
    ")->first();

    return Inertia::render('Offers/Index', [
        'offers'  => OfferResource::collection($offers)->response()->getData(true),
        'summary' => [
            'total'               => (int) ($summary->total ?? 0),
            'draft'               => (int) ($summary->draft ?? 0),
            'sent'                => (int) ($summary->sent ?? 0),
            'avg_stage_percentage' => $summary->avg_stage_percentage !== null
                ? (int) round((float) $summary->avg_stage_percentage)
                : null,
        ],
        'filters' => $request->only(['status', 'number', 'sales_stage', 'sort']),
    ]);
}
```

**Step 4: Add `confirmed_by_name`, `view_count`, `viewed_at` to `OfferResource`**

In `src/Presentation/OfferManagement/Resources/OfferResource.php`, after `'is_confirmed'` line, add:

```php
'confirmed_by_name' => $this->whenLoaded('confirmedBy', fn () => $this->confirmedBy?->name),
'view_count'        => (int) ($this->view_count ?? 0),
'viewed_at'         => $this->viewed_at?->toISOString(),
```

**Step 5: Run tests**

```bash
php artisan test tests/Feature/Presentation/Offer/OfferIndexControllerTest.php --compact
```
Expected: all PASS

**Step 6: Commit**

```bash
git add src/ tests/Feature/Presentation/Offer/
git commit -m "feat(offers): update index controller with summary KPIs and new filter params"
```

---

## Task 4: Create `OfferStageDots.vue`

**Files:**
- Create: `resources/js/Offers/Components/OfferStageDots.vue`

```vue
<template>
    <div class="flex items-center gap-2">
        <div class="flex items-center gap-0.5">
            <span
                v-for="i in 7"
                :key="i"
                :class="[
                    'rounded-full transition-all',
                    i <= filledCount
                        ? ['w-2.5 h-2.5', stageColorClass]
                        : 'w-2 h-2 bg-muted-foreground/20',
                    i === filledCount && filledCount > 0 ? 'ring-1 ring-offset-1 ring-current' : '',
                ]"
            />
        </div>
        <span v-if="percentage !== null" class="text-xs font-semibold tabular-nums text-foreground">
            {{ percentage }}%
        </span>
        <span v-if="label" class="text-xs text-muted-foreground truncate max-w-[140px]" :title="label ?? ''">
            {{ label }}
        </span>
        <span v-else class="text-xs text-muted-foreground italic">
            {{ t('offers.labels.notSet') }}
        </span>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useTranslations } from '@/Domains/Shared/Composables/useTranslations';

const { t } = useTranslations();

const props = defineProps<{
    salesStage: string | null;
    salesStagePercentage: number | null;
    salesStageSortOrder: number | null;
    salesStageLabel: string | null;
    salesStageColor: string | null;
}>();

const filledCount = computed(() => props.salesStageSortOrder ?? 0);
const percentage = computed(() => props.salesStagePercentage);
const label = computed(() => props.salesStageLabel);

const COLOR_MAP: Record<string, string> = {
    slate:  'bg-slate-400',
    zinc:   'bg-zinc-400',
    amber:  'bg-amber-500',
    orange: 'bg-orange-500',
    blue:   'bg-blue-500',
    violet: 'bg-violet-500',
    green:  'bg-green-500',
};

const stageColorClass = computed(() =>
    props.salesStageColor ? (COLOR_MAP[props.salesStageColor] ?? 'bg-primary') : 'bg-primary'
);
</script>
```

**Commit:**
```bash
git add resources/js/Offers/Components/OfferStageDots.vue
git commit -m "feat(offers): add OfferStageDots component"
```

---

## Task 5: Create `OfferKpiStrip.vue`

**Files:**
- Create: `resources/js/Offers/Components/OfferKpiStrip.vue`

```vue
<template>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
        <div
            v-for="card in cards"
            :key="card.key"
            class="rounded-lg border border-border/50 bg-card px-4 py-3"
        >
            <p class="text-2xl font-bold tabular-nums">{{ card.value }}</p>
            <p class="text-xs text-muted-foreground mt-0.5">{{ card.label }}</p>
        </div>
    </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { useTranslations } from '@/Domains/Shared/Composables/useTranslations';

const { t } = useTranslations();

const props = defineProps<{
    total: number;
    draft: number;
    sent: number;
    avgStagePercentage: number | null;
}>();

const cards = computed(() => [
    { key: 'total', value: props.total, label: t('offers.summary.totalOffers') },
    { key: 'draft', value: props.draft, label: t('offers.summary.draft') },
    { key: 'sent',  value: props.sent,  label: t('offers.summary.sent') },
    {
        key: 'avg',
        value: props.avgStagePercentage !== null ? `${props.avgStagePercentage}%` : '—',
        label: t('offers.summary.avgStage'),
    },
]);
</script>
```

**Commit:**
```bash
git add resources/js/Offers/Components/OfferKpiStrip.vue
git commit -m "feat(offers): add OfferKpiStrip component"
```

---

## Task 6: Create `OfferFiltersBar.vue`

**Files:**
- Create: `resources/js/Offers/Components/OfferFiltersBar.vue`

```vue
<template>
    <div class="flex flex-wrap items-center gap-3">
        <USelect
            v-model="localFilters.status"
            :items="statusOptions"
            value-key="value"
            label-key="label"
            :placeholder="t('offers.labels.status')"
            class="w-36"
            @update:model-value="emit('change', { ...localFilters })"
        />
        <USelect
            v-model="localFilters.sales_stage"
            :items="salesStageOptions"
            value-key="value"
            label-key="label"
            :placeholder="t('offers.labels.salesStage')"
            class="w-56"
            @update:model-value="emit('change', { ...localFilters })"
        />
        <USelect
            v-model="localFilters.sort"
            :items="sortOptions"
            value-key="value"
            label-key="label"
            class="w-44"
            @update:model-value="emit('change', { ...localFilters })"
        />
        <UButton
            v-if="hasActiveFilters"
            variant="ghost"
            size="sm"
            @click="onReset"
        >
            {{ t('offers.resetFilters') }}
        </UButton>
    </div>
</template>

<script setup lang="ts">
import { computed, reactive, watch } from 'vue';
import { useTranslations } from '@/Domains/Shared/Composables/useTranslations';

const { t } = useTranslations();

const props = defineProps<{
    filters: { status: string | null; sales_stage: string | null; sort: string | null };
    salesStageOptions: Array<{ value: string; label: string }>;
}>();

const emit = defineEmits<{
    (e: 'change', filters: typeof localFilters): void;
    (e: 'reset'): void;
}>();

const localFilters = reactive({ ...props.filters });
watch(() => props.filters, (val) => Object.assign(localFilters, val), { deep: true });

const hasActiveFilters = computed(
    () => !!localFilters.status || !!localFilters.sales_stage || (!!localFilters.sort && localFilters.sort !== 'newest')
);

const onReset = () => {
    localFilters.status = null;
    localFilters.sales_stage = null;
    localFilters.sort = 'newest';
    emit('reset');
};

const statusOptions = computed(() => [
    { value: '', label: t('offers.labels.allStatuses') },
    { value: 'draft', label: t('offers.statuses.draft') },
    { value: 'sent',  label: t('offers.statuses.sent') },
]);

const sortOptions = [
    { value: 'newest',     label: 'Newest first' },
    { value: 'oldest',     label: 'Oldest first' },
    { value: 'total_desc', label: 'Total ↓' },
    { value: 'total_asc',  label: 'Total ↑' },
];
</script>
```

**Commit:**
```bash
git add resources/js/Offers/Components/OfferFiltersBar.vue
git commit -m "feat(offers): add OfferFiltersBar component"
```

---

## Task 7: Create `OfferActionsMenu.vue`

**Files:**
- Create: `resources/js/Offers/Components/OfferActionsMenu.vue`

```vue
<template>
    <UDropdownMenu :items="menuItems">
        <UButton variant="ghost" size="xs" icon="i-lucide-ellipsis" />
    </UDropdownMenu>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { useTranslations } from '@/Domains/Shared/Composables/useTranslations';
import {
    show as offerShow,
    edit as offerEdit,
} from '@/actions/Src/Presentation/OfferManagement/Controllers/OfferController';
import { download as pdfDownload } from '@/actions/Src/Presentation/OfferManagement/Controllers/OfferPdfController';

const { t } = useTranslations();

const props = defineProps<{
    offerId: number;
    isEditable: boolean;
    isConfirmed: boolean;
}>();

const emit = defineEmits<{ (e: 'delete', id: number): void }>();

const menuItems = computed(() => {
    const items: any[] = [
        {
            label: t('common.actions.view'),
            icon: 'i-lucide-eye',
            onSelect: () => router.visit(offerShow(props.offerId).url),
        },
    ];

    if (props.isEditable) {
        items.push({
            label: t('common.actions.edit'),
            icon: 'i-lucide-pencil',
            onSelect: () => router.visit(offerEdit(props.offerId).url),
        });
    }

    items.push({
        label: t('offers.downloadPdf'),
        icon: 'i-lucide-download',
        onSelect: () => window.open(pdfDownload(props.offerId).url, '_blank'),
    });

    items.push({ type: 'separator' });

    items.push({
        label: t('common.actions.delete'),
        icon: 'i-lucide-trash-2',
        class: 'text-destructive',
        onSelect: () => emit('delete', props.offerId),
    });

    return items;
});
</script>
```

> **Note:** Check that `download` export exists in `@/actions/Src/Presentation/OfferManagement/Controllers/OfferPdfController.ts`. If not, use a raw URL: `window.open(\`/offers/${props.offerId}/pdf\`, '_blank')`.

**Commit:**
```bash
git add resources/js/Offers/Components/OfferActionsMenu.vue
git commit -m "feat(offers): add OfferActionsMenu component"
```

---

## Task 8: Add missing translation keys

**Files:**
- Modify: `resources/js/locales/en/offers.ts`
- Modify: `resources/js/locales/de/offers.ts`

**English additions** (add at top-level of the export object):

```typescript
summary: {
    totalOffers: 'Total Offers',
    draft: 'Draft',
    sent: 'Sent',
    avgStage: 'Avg. Stage',
},
```

Inside `labels` object:
```typescript
notSet: 'Not set',
views: 'Views',
pdfConfirmed: 'PDF Confirmed',
```

**German additions**:

```typescript
summary: {
    totalOffers: 'Angebote gesamt',
    draft: 'Entwurf',
    sent: 'Gesendet',
    avgStage: 'Ø Phase',
},
```

Inside `labels`:
```typescript
notSet: 'Nicht gesetzt',
views: 'Aufrufe',
pdfConfirmed: 'PDF bestätigt',
```

**Commit:**
```bash
git add resources/js/locales/en/offers.ts resources/js/locales/de/offers.ts
git commit -m "feat(offers): add translation keys for index redesign"
```

---

## Task 9: Add `formatRelative` to formatters if missing

**Files:**
- Modify: `resources/js/shared/lib/formatters.ts`

**Step 1: Check if it exists**

```bash
grep -n "formatRelative" resources/js/shared/lib/formatters.ts
```

**Step 2: If missing, add**

```typescript
export function formatRelative(dateStr: string | null | undefined): string {
    if (!dateStr) return '—';
    const date = new Date(dateStr);
    const now = new Date();
    const diffDays = Math.floor((now.getTime() - date.getTime()) / 86400000);
    if (diffDays === 0) return 'Today';
    if (diffDays === 1) return 'Yesterday';
    if (diffDays < 7) return `${diffDays} days ago`;
    if (diffDays < 30) return `${Math.floor(diffDays / 7)} weeks ago`;
    return formatDate(dateStr);
}
```

**Commit:**
```bash
git add resources/js/shared/lib/formatters.ts
git commit -m "feat(shared): add formatRelative utility"
```

---

## Task 10: Rewrite `Offers/Index.vue`

**Files:**
- Modify: `resources/js/pages/Offers/Index.vue` (full rewrite)

**Step 1: Check the `destroy` Wayfinder action exists**

```bash
grep -n "destroy" resources/js/actions/Src/Presentation/OfferManagement/Controllers/OfferController.ts 2>/dev/null || echo "MISSING"
```

Also:
```bash
php artisan route:list --name=offers.destroy
```

If no `destroy` route exists, skip the delete modal for now — add a comment `// TODO: delete route needed`.

**Step 2: Write the full page**

Replace the entire `resources/js/pages/Offers/Index.vue`:

```vue
<template>
    <AppLayout :breadcrumbs="breadcrumbs">
        <Head :title="t('offers.title')" />

        <div class="flex flex-1 flex-col gap-6 px-6 py-8 lg:px-10">

            <!-- Page Header -->
            <div class="flex items-center justify-between gap-4 flex-wrap">
                <div>
                    <h1 class="text-3xl font-bold tracking-tight">{{ t('offers.title') }}</h1>
                    <p class="text-sm text-muted-foreground mt-1">{{ t('offers.description') }}</p>
                </div>
                <div class="flex items-center gap-3">
                    <div class="relative w-full max-w-xs">
                        <UIcon name="i-lucide-search" class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-muted-foreground pointer-events-none" />
                        <UInput
                            v-model="localFilters.number"
                            :placeholder="t('offers.labels.offerNo')"
                            class="pl-8"
                            @input="handleSearch"
                        />
                    </div>
                    <UButton icon="i-lucide-plus" @click="createOffer">
                        {{ t('offers.buttons.createNew') }}
                    </UButton>
                </div>
            </div>

            <!-- KPI Strip -->
            <OfferKpiStrip
                :total="summary.total"
                :draft="summary.draft"
                :sent="summary.sent"
                :avg-stage-percentage="summary.avg_stage_percentage"
            />

            <!-- Filters Bar -->
            <OfferFiltersBar
                :filters="{ status: localFilters.status, sales_stage: localFilters.sales_stage, sort: localFilters.sort }"
                :sales-stage-options="salesStageOptions"
                @change="onFilterChange"
                @reset="onResetFilters"
            />

            <!-- Table Card -->
            <UCard class="overflow-hidden p-0">
                <!-- Empty: no offers at all -->
                <div v-if="offers.total === 0 && !hasActiveFilters" class="flex flex-col items-center justify-center py-20 text-center">
                    <UIcon name="i-lucide-file-text" class="h-14 w-14 text-muted-foreground/30 mb-4" />
                    <h3 class="text-lg font-semibold mb-1">{{ t('offers.messages.noOffersYet') }}</h3>
                    <p class="text-sm text-muted-foreground mb-6">{{ t('offers.messages.createFirstOffer') }}</p>
                    <UButton icon="i-lucide-plus" @click="createOffer">{{ t('offers.buttons.createNew') }}</UButton>
                </div>

                <!-- Empty: filters returned no results -->
                <div v-else-if="offers.data.length === 0" class="flex flex-col items-center justify-center py-20 text-center">
                    <UIcon name="i-lucide-search-x" class="h-14 w-14 text-muted-foreground/30 mb-4" />
                    <h3 class="text-lg font-semibold mb-1">{{ t('offers.messages.noOffersFound') }}</h3>
                    <p class="text-sm text-muted-foreground mb-4">{{ t('offers.messages.tryDifferentFilters') }}</p>
                    <UButton variant="ghost" @click="onResetFilters">{{ t('offers.resetFilters') }}</UButton>
                </div>

                <!-- Table -->
                <div v-else class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-border/50 text-left">
                                <th class="px-4 py-3 font-semibold text-muted-foreground whitespace-nowrap">{{ t('offers.labels.offerNo') }}</th>
                                <th class="px-4 py-3 font-semibold text-muted-foreground">{{ t('offers.labels.customer') }}</th>
                                <th class="px-4 py-3 font-semibold text-muted-foreground min-w-[200px]">{{ t('offers.labels.salesStage') }}</th>
                                <th class="px-4 py-3 font-semibold text-muted-foreground whitespace-nowrap">{{ t('offers.labels.status') }}</th>
                                <th class="px-4 py-3 font-semibold text-muted-foreground text-right whitespace-nowrap">{{ t('offers.labels.total') }}</th>
                                <th class="px-4 py-3 font-semibold text-muted-foreground text-center whitespace-nowrap">{{ t('offers.labels.views') }}</th>
                                <th class="px-4 py-3 font-semibold text-muted-foreground text-center whitespace-nowrap">{{ t('offers.labels.pdfConfirmed') }}</th>
                                <th class="px-4 py-3 font-semibold text-muted-foreground whitespace-nowrap">{{ t('offers.labels.createdAt') }}</th>
                                <th class="px-4 py-3 w-10"></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="offer in offers.data"
                                :key="offer.id"
                                class="border-b border-border/30 hover:bg-muted/40 transition-colors cursor-pointer"
                                @click="viewOffer(offer.id)"
                            >
                                <!-- Offer No. -->
                                <td class="px-4 py-3 font-mono text-xs text-muted-foreground whitespace-nowrap">
                                    {{ offer.offer_no }}
                                </td>

                                <!-- Customer / Title -->
                                <td class="px-4 py-3">
                                    <p class="font-medium leading-tight">{{ offer.customer?.display_name ?? '—' }}</p>
                                    <p v-if="offer.title" class="text-xs text-muted-foreground truncate max-w-[200px]">{{ offer.title }}</p>
                                </td>

                                <!-- Sales Stage -->
                                <td class="px-4 py-3" @click.stop>
                                    <OfferStageDots
                                        :sales-stage="offer.sales_stage"
                                        :sales-stage-percentage="offer.sales_stage_percentage"
                                        :sales-stage-sort-order="offer.sales_stage_sort_order"
                                        :sales-stage-label="offer.sales_stage_label"
                                        :sales-stage-color="offer.sales_stage_color"
                                    />
                                </td>

                                <!-- Status pill -->
                                <td class="px-4 py-3">
                                    <UBadge
                                        :color="offer.status === 'sent' ? 'info' : 'neutral'"
                                        variant="subtle"
                                        size="sm"
                                    >
                                        {{ t(`offers.statuses.${offer.status}`) }}
                                    </UBadge>
                                </td>

                                <!-- Total -->
                                <td class="px-4 py-3 text-right font-semibold tabular-nums whitespace-nowrap">
                                    {{ formatCurrency(offer.total, offer.currency?.symbol) }}
                                </td>

                                <!-- Views -->
                                <td class="px-4 py-3 text-center">
                                    <UTooltip
                                        v-if="offer.view_count > 0"
                                        :text="offer.viewed_at ? `Last viewed ${formatRelative(offer.viewed_at)}` : 'Viewed'"
                                    >
                                        <span class="flex items-center justify-center gap-1 text-xs text-muted-foreground">
                                            <UIcon name="i-lucide-eye" class="h-3.5 w-3.5" />
                                            {{ offer.view_count }}
                                        </span>
                                    </UTooltip>
                                    <span v-else class="text-muted-foreground/40 text-xs">—</span>
                                </td>

                                <!-- PDF Confirmed -->
                                <td class="px-4 py-3 text-center">
                                    <UTooltip
                                        v-if="offer.is_confirmed"
                                        :text="offer.confirmed_by_name ? `Confirmed by ${offer.confirmed_by_name}` : 'Confirmed'"
                                    >
                                        <UIcon name="i-lucide-check-circle" class="h-4 w-4 text-green-500 mx-auto" />
                                    </UTooltip>
                                    <span v-else class="text-muted-foreground/40 text-xs">—</span>
                                </td>

                                <!-- Created At -->
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <UTooltip :text="formatDate(offer.created_at)">
                                        <span class="text-xs text-muted-foreground">{{ formatRelative(offer.created_at) }}</span>
                                    </UTooltip>
                                </td>

                                <!-- Actions -->
                                <td class="px-4 py-3 text-right" @click.stop>
                                    <OfferActionsMenu
                                        :offer-id="offer.id"
                                        :is-editable="offer.is_editable"
                                        :is-confirmed="offer.is_confirmed"
                                        @delete="onDeleteOffer"
                                    />
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <!-- Pagination -->
                    <div v-if="offers.last_page > 1" class="flex items-center justify-between px-4 py-3 border-t border-border/50">
                        <p class="text-xs text-muted-foreground">
                            Showing {{ offers.from }}–{{ offers.to }} of {{ offers.total }} offers
                        </p>
                        <UPagination
                            v-model:page="currentPage"
                            :total="offers.total"
                            :items-per-page="offers.per_page"
                            @update:page="onPageChange"
                        />
                    </div>
                </div>
            </UCard>
        </div>

        <!-- Delete confirm modal -->
        <UModal v-model:open="deleteModal.open">
            <template #content>
                <UCard>
                    <template #header>
                        <p class="font-semibold">Delete Offer?</p>
                    </template>
                    <p class="text-sm text-muted-foreground">This action cannot be undone.</p>
                    <template #footer>
                        <div class="flex justify-end gap-2">
                            <UButton variant="ghost" @click="deleteModal.open = false">Cancel</UButton>
                            <UButton color="error" :loading="deleteModal.loading" @click="confirmDelete">Delete</UButton>
                        </div>
                    </template>
                </UCard>
            </template>
        </UModal>
    </AppLayout>
</template>

<script setup lang="ts">
import { ref, computed, reactive } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/AppLayout.vue';
import OfferStageDots from '@/Offers/Components/OfferStageDots.vue';
import OfferKpiStrip from '@/Offers/Components/OfferKpiStrip.vue';
import OfferFiltersBar from '@/Offers/Components/OfferFiltersBar.vue';
import OfferActionsMenu from '@/Offers/Components/OfferActionsMenu.vue';
import { useTranslations } from '@/Domains/Shared/Composables/useTranslations';
import {
    index as offersIndex,
    show as offerShow,
    create as offerCreate,
} from '@/actions/Src/Presentation/OfferManagement/Controllers/OfferController';
import { formatDate, formatCurrency, formatRelative } from '@/shared/lib/formatters';

const { t } = useTranslations();

interface Offer {
    id: number;
    offer_no: string;
    title: string | null;
    total: number;
    status: string;
    sales_stage: string | null;
    sales_stage_label: string | null;
    sales_stage_percentage: number | null;
    sales_stage_sort_order: number | null;
    sales_stage_color: string | null;
    view_count: number;
    viewed_at: string | null;
    is_confirmed: boolean;
    confirmed_by_name: string | null;
    is_editable: boolean;
    created_at: string;
    customer?: { display_name: string } | null;
    currency?: { symbol: string } | null;
}

interface PaginatedOffers {
    data: Offer[];
    total: number;
    per_page: number;
    current_page: number;
    last_page: number;
    from: number;
    to: number;
}

interface Props {
    offers: PaginatedOffers;
    summary: {
        total: number;
        draft: number;
        sent: number;
        avg_stage_percentage: number | null;
    };
    filters: {
        number: string | null;
        status: string | null;
        sales_stage: string | null;
        sort: string | null;
    };
}

const props = defineProps<Props>();

const breadcrumbs = [
    { label: t('common.home'), href: '/' },
    { label: t('offers.title'), href: offersIndex().url },
];

const salesStageOptions = [
    { value: '', label: 'All Stages' },
    { value: 'budget_price_indication',                          label: t('offers.salesStages.budget_price_indication') },
    { value: 'offer_created_no_sales_context',                   label: t('offers.salesStages.offer_created_no_sales_context') },
    { value: 'general_contractor_has_order',                     label: t('offers.salesStages.general_contractor_has_order') },
    { value: 'executing_company_has_order_no_competition_info',  label: t('offers.salesStages.executing_company_has_order_no_competition_info') },
    { value: 'executing_company_has_order_in_competition',       label: t('offers.salesStages.executing_company_has_order_in_competition') },
    { value: 'verbal_order_commitment',                          label: t('offers.salesStages.verbal_order_commitment') },
    { value: 'written_order_received',                           label: t('offers.salesStages.written_order_received') },
];

const localFilters = reactive({
    number:      props.filters.number      ?? '',
    status:      props.filters.status      ?? '',
    sales_stage: props.filters.sales_stage ?? '',
    sort:        props.filters.sort        ?? 'newest',
});

const currentPage = ref(props.offers.current_page);

const hasActiveFilters = computed(
    () => !!localFilters.status || !!localFilters.sales_stage || (!!localFilters.sort && localFilters.sort !== 'newest')
);

let searchTimeout: ReturnType<typeof setTimeout>;
const handleSearch = () => {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => applyFilters(), 500);
};

const applyFilters = (extra: Record<string, any> = {}) => {
    router.get(offersIndex().url, { ...localFilters, ...extra }, {
        preserveState: true, preserveScroll: true, replace: true,
    });
};

const onFilterChange = (filters: typeof localFilters) => {
    Object.assign(localFilters, filters);
    applyFilters({ page: 1 });
};

const onResetFilters = () => {
    Object.assign(localFilters, { status: '', sales_stage: '', sort: 'newest', number: '' });
    applyFilters({ page: 1 });
};

const onPageChange = (page: number) => {
    currentPage.value = page;
    applyFilters({ page });
};

const createOffer = () => router.visit(offerCreate().url);
const viewOffer   = (id: number) => router.visit(offerShow(id).url);

const deleteModal = reactive({ open: false, id: null as number | null, loading: false });

const onDeleteOffer = (id: number) => {
    deleteModal.id = id;
    deleteModal.open = true;
};

const confirmDelete = () => {
    if (!deleteModal.id) return;
    deleteModal.loading = true;
    // TODO: add offers.destroy route and use Wayfinder action here
    router.delete(`/offers/${deleteModal.id}`, {
        onFinish: () => {
            deleteModal.loading = false;
            deleteModal.open = false;
            deleteModal.id = null;
        },
    });
};
</script>
```

**Step 3: Commit**

```bash
git add resources/js/pages/Offers/Index.vue
git commit -m "feat(offers): rewrite offers index with KPI strip, stage progress, filters"
```

---

## Task 11: Run full test suite and verify

**Step 1: Run offer-related tests**

```bash
php artisan test --filter=Offer --compact
```

Expected: all PASS

**Step 2: Run all tests**

```bash
php artisan test --compact
```

Expected: all PASS

**Step 3: Run linter**

```bash
vendor/bin/pint --dirty
git add -A && git commit -m "chore: pint formatting"
```

---

## Summary of Files Changed

| File | Change |
|------|--------|
| `src/Application/Offer/Queries/GetAllOffersQuery.php` | Add `salesStage`, `sort`, `perPage` params |
| `src/Application/Offer/QueryHandlers/GetAllOffersHandler.php` | Paginated result, pass new filters |
| `src/Domain/Offer/Repositories/OfferRepositoryInterface.php` | Add `getAllPaginated()` signature |
| `src/Infrastructure/Offer/Repositories/EloquentOfferRepository.php` | Implement `getAllPaginated()` |
| `src/Domain/Offer/Entities/Offer.php` | Add `confirmedBy()` relation if missing |
| `src/Presentation/OfferManagement/Controllers/OfferController.php` | Update `index()` |
| `src/Presentation/OfferManagement/Resources/OfferResource.php` | Add tracking fields |
| `resources/js/pages/Offers/Index.vue` | Full rewrite |
| `resources/js/Offers/Components/OfferStageDots.vue` | NEW |
| `resources/js/Offers/Components/OfferKpiStrip.vue` | NEW |
| `resources/js/Offers/Components/OfferFiltersBar.vue` | NEW |
| `resources/js/Offers/Components/OfferActionsMenu.vue` | NEW |
| `resources/js/locales/en/offers.ts` | Add `summary.*` + `labels.notSet/views/pdfConfirmed` |
| `resources/js/locales/de/offers.ts` | Same in German |
| `resources/js/shared/lib/formatters.ts` | Add `formatRelative()` if missing |
| `tests/Feature/Application/Offer/GetAllOffersQueryTest.php` | NEW |
| `tests/Feature/Presentation/Offer/OfferIndexControllerTest.php` | NEW |
