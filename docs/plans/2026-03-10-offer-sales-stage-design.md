# Offer Sales Stage Design

**Date:** 2026-03-10

## Goal

Add a fixed business-stage model to offers so sales teams can assign the company-defined closing probability to each offer, while keeping the existing technical offer lifecycle separate.

## Problem

The current offer model already has a `status` field, but it represents the technical lifecycle of the document (`draft`, `sent`, and related workflow states). The company also needs a second dimension: a fixed set of sales stages with exact percentages that reflect the commercial maturity of an offer.

If these concepts are stored in the same field, reporting becomes ambiguous and the business meaning of the percentages is lost.

## Decision

Use two separate concepts on the offer:

- `status` for the technical document state
- `sales_stage` for the business opportunity stage

`sales_stage` will be implemented as a fixed enum with seven allowed cases. Each enum case exposes:

- the exact percentage
- the label/description
- the sort order

The dashboard will group offers by `sales_stage` and use the enum metadata to display counts and percentages consistently.

## Fixed Stages

The stages are fixed exactly as provided by the business:

1. 5%: Budget offer / price indication
2. 20%: Offer created, no knowledge of sales situation
3. 40%: General contractor has the order
4. 50%: Executing company has the order, no knowledge of competition
5. 60%: Executing company has the order, we are in competition
6. 80%: Verbal order commitment
7. 100%: Written order received

These stages must be sorted in exactly this order.

## Data Model

Add a nullable `sales_stage` column to `offers`.

Why nullable:

- existing offers can remain valid during rollout
- backfill can be handled later if needed
- UI can prompt users to set the stage without breaking older records

The percentage should not be free-form user input. It should be derived from the enum so reporting stays consistent.

## Status Simplification

The technical offer status should be reduced to the lightweight document workflow needed by the business:

- `draft`
- `sent`

This keeps document handling separate from sales forecasting.

## API / Resource Shape

Expose the following on offer resources:

- `sales_stage`
- `sales_stage_label`
- `sales_stage_percentage`
- `sales_stage_sort_order`

Keep existing `status` fields for the technical lifecycle.

## UI

Users with offer update access should be able to update the business stage on an offer.

The UI should:

- show the current stage clearly
- display the mapped percentage
- use the exact business order in selectors and summaries

## Analytics

Dashboard analytics should aggregate offers by `sales_stage`, not by display label.

Expected dashboard use cases:

- count of offers per stage
- stage distribution charts
- display of the mapped percentage for each stage

## Non-Goals

- automated email follow-up logic
- custom percentages
- custom stage creation
- probability history or audit trail
