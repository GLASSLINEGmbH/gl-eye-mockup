# Offer Show Page Redesign Implementation Plan

> **For Claude:** REQUIRED SUB-SKILL: Use superpowers:executing-plans to implement this plan task-by-task.

**Goal:** Completely rewrite `Offers/Show.vue` into a side-by-side PDF-viewer + deal-tracking dashboard with an interactive `OfferSalesStepper` replacing the dropdown, and a new `OfferEngagementCard`.

**Architecture:** Pure frontend-only change. The `OfferResource` already exposes all required fields (`view_count`, `viewed_at`, `confirmed_by_name`, `sales_stage_*`). Two new Vue components are created; `Show.vue` is rewritten. No backend changes required.

**Tech Stack:** Vue 3 Composition API, TypeScript, Inertia.js v2, shadcn-vue (Card/Button/Badge/Tooltip), lucide-vue-next, `useI18n()` from vue-i18n. Pattern: match `CustomersStats`/`CustomersFilters` glass-card aesthetic.

---

## Reference Files

Before implementing, read these for patterns:
- `resources/js/Customers/Components/CustomersStats.vue` — KPI card pattern
- `resources/js/Customers/Components/CustomersHeader.vue` — header banner pattern
- `resources/js/Offers/Components/OfferStageDots.vue` — existing stage color map
- `resources/js/pages/Offers/Show.vue` — current file to replace
- `src/Domain/Offer/Enums/OfferSalesStage.php` — 7 stages with percentage and color

## Stage Constants

```typescript
const SALES_STAGES = [
    { value: 'budget_price_indication',                         sortOrder: 1, percentage: 5,   color: 'slate'  },
    { value: 'offer_created_no_sales_context',                  sortOrder: 2, percentage: 20,  color: 'zinc'   },
    { value: 'general_contractor_has_order',                    sortOrder: 3, percentage: 40,  color: 'amber'  },
    { value: 'executing_company_has_order_no_competition_info', sortOrder: 4, percentage: 50,  color: 'orange' },
    { value: 'executing_company_has_order_in_competition',      sortOrder: 5, percentage: 60,  color: 'blue'   },
    { value: 'verbal_order_commitment',                         sortOrder: 6, percentage: 80,  color: 'violet' },
    { value: 'written_order_received',                          sortOrder: 7, percentage: 100, color: 'green'  },
] as const;
```

---

## Task 1: OfferSalesStepper Component

**Files:**
- Create: `resources/js/Offers/Components/OfferSalesStepper.vue`

**Step 1: Create the component**

Horizontal 7-dot progress track:
- Connecting line behind dots, filled up to current stage position
- Past stages: filled muted dot with a check icon (w-6 h-6)
- Current stage: larger dot (w-8 h-8) with ring, stage color, label + % badge below
- Future stages: outline dot, hover shows label tooltip, click triggers stage update
- Non-editable: no click handler, cursor-default

Key props: `offerId: number`, `salesStage: string | null`, `isEditable: boolean`

Color dot class map (mirrors `OfferStageDots.vue`):
```typescript
const COLOR_DOT_CLASSES: Record<string, string> = {
    slate: 'border-slate-400 text-slate-500 bg-slate-50 dark:bg-slate-900/30',
    zinc:  'border-zinc-400  text-zinc-500  bg-zinc-50  dark:bg-zinc-900/30',
    amber: 'border-amber-500 text-amber-600 bg-amber-50 dark:bg-amber-900/30',
    orange:'border-orange-500 text-orange-600 bg-orange-50 dark:bg-orange-900/30',
    blue:  'border-blue-500  text-blue-600  bg-blue-50  dark:bg-blue-900/30',
    violet:'border-violet-500 text-violet-600 bg-violet-50 dark:bg-violet-900/30',
    green: 'border-green-500 text-green-600 bg-green-50 dark:bg-green-900/30',
};
```

Click handler — calls `PATCH /offers/{id}/sales-stage` via `router.patch()`:
```typescript
router.patch(`/offers/${props.offerId}/sales-stage`, { sales_stage: stage.value }, {
    preserveScroll: true,
    onSuccess: () => toast.success(t('offers.messages.salesStageUpdated')),
    onError:   () => toast.error(t('offers.messages.salesStageUpdateFailed')),
    onFinish:  () => { loading.value = false; loadingStage.value = null; },
});
```

Card wrapper: `bg-white/50 dark:bg-zinc-900/50 border-zinc-200/50 dark:border-white/5 backdrop-blur-xl rounded-3xl shadow-sm`

**Step 2: Commit**
```bash
git add resources/js/Offers/Components/OfferSalesStepper.vue
git commit -m "feat: add OfferSalesStepper interactive stage component"
```

---

## Task 2: OfferEngagementCard Component

**Files:**
- Create: `resources/js/Offers/Components/OfferEngagementCard.vue`

**Step 1: Create the component**

Props: `viewCount: number`, `viewedAt: string | null`

Layout:
- Eye icon in colored icon box (blue if viewed, zinc if not)
- Blue left-accent border if viewCount > 0
- Row: "Views" label → large count number
- Row: "Last Viewed" label → formatRelative(viewedAt) or "Not yet viewed"

Import `formatRelative` from `@/shared/lib/formatters`

**Step 2: Commit**
```bash
git add resources/js/Offers/Components/OfferEngagementCard.vue
git commit -m "feat: add OfferEngagementCard component"
```

---

## Task 3: Add translation keys to both locales

**Files:**
- Modify: `resources/js/locales/en/offers.ts`
- Modify: `resources/js/locales/de/offers.ts`

**Step 1: Add under `labels`:**
```typescript
// EN
"clientEngagement": "Client Engagement",
"lastViewed": "Last Viewed",
"allStages": "All Stages",

// DE
"clientEngagement": "Kundeninteraktion",
"lastViewed": "Zuletzt angesehen",
"allStages": "Alle Phasen",
```

**Step 2: Add under `messages`:**
```typescript
// EN
"notYetViewed": "Not yet viewed",

// DE
"notYetViewed": "Noch nicht angesehen",
```

**Step 3: Add under `statuses`:**
```typescript
// EN
"pendingConfirmation": "Pending Confirmation",

// DE
"pendingConfirmation": "Warte auf Bestätigung",
```

**Step 4: Commit**
```bash
git add resources/js/locales/en/offers.ts resources/js/locales/de/offers.ts
git commit -m "feat: add offer show page translation keys"
```

---

## Task 4: Rewrite Show.vue

**Files:**
- Modify: `resources/js/pages/Offers/Show.vue` (full rewrite)

**Overall structure:**

```
<AppLayout>
  HEADER (glass banner — matches CustomersHeader pattern)
  OFFER SALES STEPPER (full width)
  TWO-COLUMN (lg: flex-row, mobile: flex-col)
    LEFT 55% sticky: PDF iframe in Card (height: calc(100vh - 7rem))
    RIGHT 45% scrollable:
      2x2 KPI grid (total, vat, items count, valid until)
      OfferEngagementCard
      Confirmation status card (green if confirmed, amber if pending)
      Customer card (Avatar initials + name + email + workspace + currency)
      Terms card (payment / shipping / delivery rows)
      Notes card (conditional)
</AppLayout>
```

**PDF iframe:**
```html
<iframe
    :src="`/offers/${offer.id}/pdf`"
    class="w-full h-full border-0"
    @load="pdfLoading = false"
/>
```
Show spinner overlay while `pdfLoading = true` (set to `true` initially).

**Confirmation card:** amber accent (`border-amber-500/20 bg-amber-500/5`) if not confirmed, green accent if confirmed. Show `confirmed_by_name` if available.

**Remove from current Show.vue:**
- Items table (removed entirely — visible in PDF)
- Sales stage `<Select>` dropdown — replaced by stepper
- `salesStageOptions` prop (no longer needed)

**Keep from current Show.vue:**
- All `handleConfirm` / `handleUnconfirm` logic (using `apiClient.post`)
- `OfferSendDialog` component
- `downloadPdf` function
- `handleEdit` function
- `formatDate` / `formatCurrency` imports

**Step 2: Commit**
```bash
git add resources/js/pages/Offers/Show.vue
git commit -m "feat: rewrite Offer Show page — PDF viewer, stepper, engagement card"
```

---

## Task 5: Verify in browser

1. Run `composer run dev` if not already running
2. Visit `http://localhost:8000/offers` → click any offer row
3. Verify checklist:
   - [ ] Header: offer number, status badge, Download / Send / Edit / Confirm buttons
   - [ ] Stepper: 7 dots with current stage highlighted (color per enum), past dots show check
   - [ ] Clicking a future stage updates it via PATCH and reloads (toast shown)
   - [ ] Non-editable offer: stepper dots not clickable
   - [ ] PDF loads in left iframe — spinner shown while loading
   - [ ] Engagement card: shows view count and relative last-viewed time
   - [ ] Confirmation card: green if confirmed (shows date + confirmer), amber if pending
   - [ ] Customer card: initials avatar, name, email, workspace, currency
   - [ ] Terms card: payment / shipping / delivery rows
   - [ ] Mobile: all sections stack vertically without overflow
4. Check browser console for JS errors

---

## Task 6: Check/export from Components index

```bash
ls resources/js/Offers/Components/index.ts
```

If the file exists, add:
```typescript
export { default as OfferSalesStepper } from './OfferSalesStepper.vue';
export { default as OfferEngagementCard } from './OfferEngagementCard.vue';
```

```bash
git add resources/js/Offers/Components/index.ts
git commit -m "chore: export new offer components"
```
