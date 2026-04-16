# Unified Contact & Region Design

This document outlines the proposed architecture for unifying Customers, Leads, Addresses, Maps, and Regions into a single, clean structure for the Glassline CRM (Tracer).

## Core Entities

### 1. `companies`

The central business entity, replacing both `customers` and `leads`.

**Key Fields:**

- `id`
- `name` / `company_name`
- `status` (enum: 'lead', 'prospect', 'customer', 'lost', 'blocked')
- `industry_id`
- `vat_number` / `tax_number`
- `website`

### 2. `contacts`

The physical people associated with a company.

**Key Fields:**

- `id`
- `company_id`
- `first_name`
- `last_name`
- `email`
- `phone`
- `mobile`
- `position`

### 3. `addresses`

The physical locations of a company. This replaces `customer_addresses`, the JSON `plz_data` on leads, and `lead_companies`.

**Key Fields:**

- `id`
- `company_id`
- `address_type` (enum: 'billing', 'shipping', 'headquarters', 'branch')
- `street`
- `city`
- `state_code`
- `postal_code`
- `country_id`
- `latitude`
- `longitude`
- `region_id` (Derived automatically)

### 4. `map_data`

Replaces `customer_map_data` and `lead_map_data`. Attached to **Addresses**, not Companies.

**Key Fields:**

- `id`
- `address_id` (foreign key)
- `last_visited_at`
- `map_shape` (circle, square, etc.)
- `color` (derived or explicit)
- `notes`

## Region Assignment Flow

1. **Trigger:** An `address` is created or updated.
2. **Lookup:** The system matches the `postal_code` against the `postal_codes` table (for Germany). If not found or not DACH, matches the `country_id` to a default region.
3. **Assignment:** Sets `addresses.region_id = matched_region.id`.
4. **Cleanup:**
    - Drop `customer_regions` pivot table.
    - Drop `lead_regions` table.
    - Remove `region_id` from all company/lead models, it strictly lives on the `address`.

## User Territory Assignment Flow

1. Users are assigned to `regions` via the existing `user_territories` table.
2. When querying "My Companies", the system finds all companies that have at least one address within the user's assigned regions.

## Trade-offs & Rationale

- **Why Pins on Addresses?** Most customers will only have one address, making it a 1:1 mapping anyway. For the few large clients (like a factory in Berlin and office in Munich), the local rep will only see the relevant local pin, preventing map clutter and territory confusion.
- **Unified Tables:** Going from ~8 scattered tables down to 4 core tables drastically simplifies queries, reporting, and bug tracking. No more syncing JSON `plz_data` across tables to generate pins.
