# Offer Show Page Redesign

**Date:** 2026-03-11  
**Status:** Approved

---

## Goal

Redesign `Offers/Show.vue` from a data-display page into a focused **deal-tracking and review dashboard**. The page should let a sales rep instantly assess the deal's progress, review the actual PDF, confirm it, and advance the sales stage — all without leaving the page.

---

## Layout

### Overall Structure

Two-column sticky layout at `lg:` breakpoint and above:

```
[HEADER]
[SALES STAGE STEPPER — full width]
[LEFT 55% sticky PDF | RIGHT 45% scrollable detail panel]
```

On mobile: stepper → PDF → detail panel, stacked vertically.

---

## Section Design

### 1. Page Header

Mirrors the `CustomersHeader` glass-card pattern:
- Left: FileText icon + Offer number as H1 + status Badge + created date
- Right: action buttons — **Download PDF**, **Send** (OfferSendDialog), **Edit** (if `is_editable`), **Confirm / Unconfirm** (if applicable)
- Same `rounded-3xl bg-white/50 dark:bg-zinc-900/50 backdrop-blur-xl` card

### 2. Sales Stage Stepper (full-width, below header)

Horizontal progress track replacing the existing Select dropdown entirely.

**Stages (from `OfferSalesStage` enum):**

| # | Key | % | Color |
|---|---|---|---|
| 1 | `budget_price_indication` | 5% | slate |
| 2 | `offer_created_no_sales_context` | 20% | zinc |
| 3 | `general_contractor_has_order` | 40% | amber |
| 4 | `executing_company_has_order_no_competition_info` | 50% | orange |
| 5 | `executing_company_has_order_in_competition` | 60% | blue |
| 6 | `verbal_order_commitment` | 80% | violet |
| 7 | `written_order_received` | 100% | green |

**Visual design:**
- 7 step dots connected by a horizontal line
- Past stages: filled dot (muted color), check icon
- Current stage: larger dot with ring, colored per enum `.color()`, label + % badge shown below
- Future stages: outline dot, label shown on hover as tooltip
- A progress bar fills from left to current stage's position
- Click on any stage dot → calls `PATCH /offers/{offer}/sales-stage`
- Loading state on the clicked dot during the request
- Non-editable offers: stepper is display-only (no click handler)

**Component:** `OfferSalesStepper.vue` — new standalone component

### 3. Left Column — PDF Viewer (sticky, ~55% width)

- `<iframe>` pointed at `/offers/{id}/pdf`
- `height: calc(100vh - 6rem)` to fill viewport, sticky top
- Loading skeleton while iframe loads (show spinner over gray area)
- If PDF unavailable: empty state with "PDF not yet generated" message + "Generate PDF" button
- Glass card wrapper: `rounded-3xl overflow-hidden border`

### 4. Right Column — Detail Panel (scrollable, ~45% width)

Scrollable independently of the PDF. Contains these cards top to bottom:

#### 4a. KPI Strip (2×2 grid)
Using the same `CustomersStats` card pattern with glow effects:
- **Total** — formatted currency
- **VAT** — formatted currency + rate %  
- **Items** — count
- **Valid Until** — formatted date or "—"

#### 4b. Client Engagement Card
New card, not on current page:
- Eye icon + view count ("Viewed 3 times")
- Last viewed: relative timestamp ("2 hours ago") or "Not yet viewed"
- Subtle blue accent if viewed

#### 4c. Confirmation Status Card
- If confirmed: green accent card — "Confirmed" + confirmed_at date + confirmed_by_name
- If not confirmed + editable: Card with amber accent + "Confirm Offer" button inline
- If not confirmed + not editable: neutral "Pending confirmation" message

#### 4d. Customer Card
Same as existing Show.vue customer card — Avatar initials, name, email, workspace, currency.

#### 4e. Payment & Shipping Terms Card
Same as existing Show.vue — payment term, shipping method, delivery term.

#### 4f. Notes Card
Only shown if `offer.notes` is present. Same as existing.

---

## Component Architecture

```
Offers/
├── Pages/
│   └── Show.vue                    ← full rewrite
└── Components/
    ├── OfferSalesStepper.vue       ← NEW
    ├── OfferEngagementCard.vue     ← NEW
    ├── OfferSendDialog.vue         ← unchanged
    ├── OfferStageDots.vue          ← unchanged (used on Index)
    ├── OfferKpiStrip.vue           ← unchanged (used on Index)
    ├── OfferFiltersBar.vue         ← unchanged (used on Index)
    └── OfferActionsMenu.vue        ← unchanged (used on Index)
```

---

## Data Requirements

The `OfferResource` already exposes everything needed:
- `view_count`, `viewed_at` ✅
- `pdf_preview_confirmed_at`, `confirmed_by_name` ✅
- `sales_stage`, `sales_stage_*` fields ✅
- `is_editable`, `is_confirmed` ✅

The `salesStageOptions` prop from the controller is **no longer needed** — the stepper component derives all 7 stages from a hardcoded constant (matching the PHP enum) since they never change.

---

## Behaviour Notes

- **Stepper interaction:** `PATCH /offers/{offer}/sales-stage` with `{ sales_stage: value }` — existing route, existing handler. On success: `router.reload({ only: ['offer'] })`.
- **Items table removed** from Show page — items are visible in the PDF.
- **No new backend changes required** — all data already available in `OfferResource`.

---

## Removed from Current Show.vue

- Items table (→ visible in PDF)
- Sales stage `<Select>` dropdown (→ replaced by stepper)
- Raw `summary stats` plain cards (→ replaced by KPI strip with glow pattern)
