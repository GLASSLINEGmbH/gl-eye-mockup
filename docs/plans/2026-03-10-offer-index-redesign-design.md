# Offer Index Page Redesign

**Date:** 2026-03-10  
**Status:** Approved  
**Approach:** B+C Hybrid (Metric Header Cards + Sales Stage Progress Column)

---

## Goal

Redesign the existing `Offers/Index.vue` page to give sales teams a cleaner, more scannable view of all offers. The page should communicate deal maturity (sales stage) at a glance while keeping the table lean. Deep metrics live on the Dashboard — this page is for daily workflow.

---

## Layout Overview

```
Page Header (title, search, create button)
├── KPI Strip (4 stat cards)
├── Filter/Controls Bar (status, stage, sort)
└── Offers Table Card
    ├── Table rows (with 7-dot stage progress)
    └── Pagination footer
```

---

## Section 1: Page Header

- **Left**: `h1` "Offers" + subtitle description
- **Right**: Search bar (offer no. / customer name) + "Create Offer" primary button
- Identical to current layout, no changes needed

---

## Section 2: KPI Summary Strip

Four compact stat cards in a horizontal row. Static counts — no click-to-filter.

| Card | Value | Source |
|------|-------|--------|
| Total Offers | count of all offers in workspace | index query |
| Draft | count where status = 'draft' | index query |
| Sent | count where status = 'sent' | index query |
| Avg. Stage | average of mapped stage percentages (null excluded) | index query |

Style:
- Small border card, number large, label small muted below
- No heavy shadows — subtle, secondary to the table
- Counts passed from controller via Inertia props (summary object)

---

## Section 3: Filter / Controls Bar

Single compact row below the KPI strip:

- **Status dropdown**: All · Draft · Sent
- **Sales Stage dropdown**: All + 7 enum values (ordered by sort index)
- **Sort dropdown**: Newest · Oldest · Total ↑ · Total ↓
- **Reset link**: Appears only when any filter is active

Filters applied via `router.get()` with `preserveState: true` (existing pattern). Each filter is a query param: `status`, `sales_stage`, `sort`.

---

## Section 4: The Table

### Columns

| Column | Content | Notes |
|--------|---------|-------|
| Offer No. | Monospace, clickable → Show page | e.g. `OFF-2026-00001` |
| Customer / Title | Customer name bold, offer title small muted below | Stacked two-line cell |
| Sales Stage | 7-dot progress track + % + short label | Primary status indicator |
| Status | Tiny colored pill: Draft / Sent | Secondary, narrow |
| Total | Formatted currency, right-aligned | |
| Views | Eye icon + count, "–" if 0 | |
| PDF | Checkmark icon (confirmed) or dash (not confirmed) | Tooltip: confirmed by/date |
| Created | Relative ("3 days ago"), full date on hover tooltip | |
| Actions | Three-dot dropdown menu | |

### Sales Stage Column (7-dot progress)

```
●●●○○○○  40%  General contractor...
```

- 7 small circle dots, filled (colored) up to current stage
- Active dot is slightly larger with accent color
- % shown to the right of dots
- Short stage label after % (truncated with ellipsis)
- If no stage set: all 7 grey dots + "Not set" muted italic text

Stage → percentage mapping (from SalesStage enum):
1. `budget_price_indication` → 5%
2. `offer_created_no_sales_context` → 20%
3. `general_contractor_has_order` → 40%
4. `executing_company_has_order_no_competition_info` → 50%
5. `executing_company_has_order_in_competition` → 60%
6. `verbal_order_commitment` → 80%
7. `written_order_received` → 100%

### Status Pill Colors

| Status | Color |
|--------|-------|
| draft | Gray / secondary |
| sent | Blue / info |

Note: "Completed" (sales_stage = written_order_received) shows in the stage column, not status.

### Actions Three-Dot Menu

- View Offer → `offers.show`
- Edit Offer → `offers.edit` *(only if `is_editable`)*
- Download PDF → `offer-pdf.download`
- Send Offer → *(only if pdf confirmed)*
- —
- Delete *(destructive, opens confirm dialog)*

### Row UX

- Hover: subtle background highlight (`hover:bg-muted/50`)
- Full row click navigates to Show page
- PDF icon tooltip: "Confirmed by [user name] on [date]"
- Views tooltip: "Last viewed [relative date]"

---

## Section 5: Empty State

**No offers at all:**
```
[📄 icon]
No offers yet
Create your first offer to get started.
[ + Create Offer button ]
```

**No results for active filters:**
```
[🔍 icon]
No offers found
No offers match the selected filters.
[ Reset Filters link ]
```

Uses existing translation keys:
- `offers.messages.noOffersYet`
- `offers.messages.noOffersFound`
- `offers.messages.tryDifferentFilters`
- `offers.resetFilters`

---

## Section 6: Pagination

- 25 items per page (default)
- Numbered pagination below the table
- Shows "Showing 1–25 of 60 offers" 
- Uses Laravel paginator → Inertia paginated response
- Navigation via `router.get()` preserving active filters

---

## Backend Changes Required

### Controller / Query Handler

The `OfferController@index` needs to:
1. Accept query params: `status`, `sales_stage`, `sort`, `search`, `page`
2. Return paginated result (25/page) instead of full collection
3. Return a `summary` object alongside the paginated data:
   ```json
   {
     "total": 60,
     "draft": 45,
     "sent": 12,
     "avg_stage_percentage": 42
   }
   ```
4. Eager load: `customer`, `currency`, `confirmedBy` (user name for tooltip)

### Inertia Props Shape

```typescript
interface Props {
  offers: {
    data: Offer[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
  };
  summary: {
    total: number;
    draft: number;
    sent: number;
    avg_stage_percentage: number | null;
  };
  filters: {
    search: string | null;
    status: string | null;
    sales_stage: string | null;
    sort: string | null;
  };
}
```

### Offer Resource Fields to Add

- `confirmed_by_name` (user display name for tooltip, nullable)
- `view_count`
- `viewed_at`
- `pdf_preview_confirmed_at`
- `sales_stage_percentage` (already exists)
- `sales_stage_label` (already exists)
- `sales_stage_sort_order` (already exists)

---

## Frontend Components

### New components to create

- `Offers/Components/OfferStageDots.vue` — the 7-dot progress track
- `Offers/Components/OfferKpiStrip.vue` — the 4 stat cards
- `Offers/Components/OfferFiltersBar.vue` — filter controls row
- `Offers/Components/OfferActionsMenu.vue` — three-dot dropdown

### Pages to update

- `pages/Offers/Index.vue` — wire everything together

---

## Translation Keys to Add

In `lang/en/offers.php` and `lang/de/offers.php`:

```php
'labels' => [
    // existing keys...
    'views' => 'Views',
    'pdfConfirmed' => 'PDF Confirmed',
    'avgStage' => 'Avg. Stage',
    'draft' => 'Draft',
    'sent' => 'Sent',
    'notSet' => 'Not set',
],
'summary' => [
    'totalOffers' => 'Total Offers',
    'draft' => 'Draft',
    'sent' => 'Sent',
    'avgStage' => 'Avg. Stage',
],
```

---

## Non-Goals (for this task)

- Kanban / pipeline view (future dashboard feature)
- Duplicate offer action (future)
- Export to CSV
- Rich inline editing
- Bulk actions
