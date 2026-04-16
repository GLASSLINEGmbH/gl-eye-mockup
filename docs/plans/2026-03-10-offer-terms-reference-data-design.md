# Offer Terms Reference Data Design

## Goal

Prepare the system for live offer generation by storing the approved delivery terms, shipping methods, and payment terms in the database as reference data, then using those selected values directly in offers.

## Scope

- Seed the canonical spreadsheet values into existing reference-data tables.
- Keep `payment_term_types`, `delivery_term_types`, and `shipping_method_types`.
- Remove `shipping_method_description_types` from the product entirely.
- Ensure offers render the selected reference record `name` as the visible offer text.

## Current State

- Offers already store foreign keys for:
  - `payment_term_type_id`
  - `delivery_term_type_id`
  - `shipping_method_type_id`
  - `shipping_method_description_type_id`
- Customers also store the same defaults.
- The offer wizard already loads reference data from these tables.
- The PDF and summary views already resolve names from the selected reference records.

## Approved Data Model

For seeded entries:

- `code`: exact short code from the spreadsheet
- `name`: exact text that should appear in the offer
- `description`: optional and not required for this feature

This means the seeded row itself is the offer-facing text source. No hardcoded mapping layer should exist in application code.

## Schema Changes

Remove shipping-description support because it is no longer part of the business model:

- Drop `shipping_method_description_type_id` from `offers`
- Drop `shipping_method_description_type_id` from `customers`
- Drop the `shipping_method_description_types` table
- Drop any terms-package pivot or direct references that only exist for shipping descriptions

Because the system is not live and compatibility is not required, this should be a clean removal rather than a deprecation path.

## Application Changes

### Customer defaults

- Customers keep default selections for:
  - payment term
  - delivery term
  - shipping method

### Offer wizard

- Remove shipping-description loading from initial wizard data
- Remove shipping-description state from the Vue form
- Remove shipping-description propagation from customer selection
- Remove shipping-description fields from commands, resources, and controller mapping

### Offer rendering

- The selected reference record `name` must be shown in:
  - offer summary
  - offer resource payloads where needed
  - PDF generation

## Seed Data Strategy

Create or update a dedicated reference-data seeder that inserts the spreadsheet rows as authoritative defaults.

Expected groups:

- Shipping methods (`Versandbedingungen`)
- Delivery terms (`Lieferbedingungen`)
- Payment terms (`Zahlungskondition`)

Seeder behavior:

- Upsert by `code`
- Set `name` to the spreadsheet text
- Keep entries active
- Set stable `sort_order` matching spreadsheet order

## Testing Strategy

- Add tests that verify the seeded records exist with expected `code` and `name`
- Add or update offer tests so selected seeded terms appear in the offer resource/PDF output
- Add tests covering removal of shipping-description fields from the offer flow if needed

## Non-Goals

- No generic term engine redesign
- No backward-compatibility layer
- No hardcoded offer text

## Implementation Notes

- Since there is no live data requirement, destructive cleanup is acceptable where limited to this obsolete shipping-description model.
- Prefer a dedicated migration plus dedicated seed updates rather than folding behavior into unrelated files.
