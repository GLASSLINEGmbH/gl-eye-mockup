# Changelog — February 10–11, 2026

**Branch:** `feature/route-planner`
**Period:** Feb 10–11, 2026
**Total:** 19 commits · 206+ files changed · +12,600 / −60,000 lines (−59k from removed `de.json` geojson)

---

## Feb 10 — WSL Migration & Foundation Work

### 🔧 Environment
- **Migrated development environment to WSL** (Windows Subsystem for Linux)
- Removed large `geojson-data/de.json` file (−58,661 lines)

### 👥 Customers
- **Dropped redundant customer columns** — migration `drop_redundant_customer_columns`
- **Customer import service** cleanup — removed unused code from `CustomerImportService`

### 📄 Offers / PDF
- **Footer text support (NEW):** Added `footer_text` column to offers table (migration)
- **Contact partner in PDF:** Updated `GenerateOfferPdfCommand` to include Ansprechpartner info
- **Customer selection step:** Updated offer wizard `CustomerSelectionStep.vue` and `SummaryStep.vue` with footer text fields
- **Offer resource/entity:** Added footer_text field to `Offer` entity and `OfferResource`
- **Tests:** `OfferPdfContactPartnerTest` (228 lines)

### 💰 Pricing (Foundation)
- **Minimum price column (NEW):** Migration `add_minimum_price_to_prices_table`
- **Price editing:** Updated `UpdatePriceHandler`, `UpdatePriceCommand`, `PriceData` to support minimum price
- **Price table UI:** Updated `PriceTable.vue`, `PriceTableRow.vue`, `usePriceEditing.ts` for minimum price display/edit
- **PriceList policy:** Expanded `PriceListPolicy` for access control
- **Tests:** `PricingMinimumPriceTest` (244 lines)

### 👥 Users
- **Seller type improvements:** Updated `User` entity with seller type helpers
- **User resource:** Updated `UserResource` with seller type info
- **Tests:** `UserSellerTypeTest` (87 lines)

### 🗺️ Maps (Foundation)
- **BackfillShapesCommand:** Major refactor (74 lines changed)
- **EloquentMapDataRepository:** Shape-related query updates
- **PointDetailDialog:** Minor UI fix

### 🔐 Permissions
- **permissions.php config:** Added new permission entries (14 lines)
- **Price Manager role seeder (NEW):** `PriceManagerRoleSeeder`

### 🌍 Poland Contact Partners
- **New seeder:** `PolandContactPartnerSeeder` — added 4 contact partner images (Cezary, Magda, Marek, Pawel)

### 📋 Leads
- **Scheduled import test (NEW):** `ScheduledLeadImportTest` (26 lines)

### 🧹 Other
- **ScrollArea component:** Minor fix in `ScrollArea.vue`
- **Offer translations:** Added new keys for `de` and `en` (offers, pricing)
- **Production backfill scripts:** Added `BackfillProductionData.php` and `RunProductionBackfillScript.php` (old-style, later replaced)

---

## Feb 11 — Maps, Route Planner, Pricing & Leads

### 🗺️ Route Planner (NEW)

> Full route planning system integrated into the Maps page.

#### Backend
- **New entities:** `PlannedRoute`, `PlannedRouteStop` (Eloquent models with relationships)
- **New migration:** `planned_routes` + `planned_route_stops` tables
- **CQRS:** `SavePlannedRouteCommand/Handler`, `DeletePlannedRouteCommand/Handler`, `GetUserPlannedRoutesQuery/Handler`
- **Controller:** `PlannedRouteController` with full CRUD (store, index, show, update, destroy)
- **Routes:** Registered under `maps/routes/` with auth middleware

#### Frontend
- **New component:** `RoutePlannerPanel.vue` — draggable stops, route optimization, Google Directions integration
- **New composable:** `useRoutePlanner.ts` — route state management, API interactions, saved routes
- **Address display:** Street, city, postal code now shown for each stop
- **ScrollArea:** Custom styled scrollbar with proper text wrapping (no overflow)
- **Locales:** German and English translations added for route planner UI

#### Tests
- **`PlannedRouteControllerTest`** — 7 tests covering store, list, show, update, delete, auth, and access control

---

### 🗺️ Maps — Styling & Markers

- **Dark map theme:** Fixed by removing `mapId` from Map constructor (was conflicting with custom styles)
- **Location marker:** Replaced `AdvancedMarkerElement` with custom `google.maps.OverlayView`
  - Bright green (`#22c55e`) pulsing dot — 40px with 60px pulse ring
  - Staggered breathing animation for enhanced visibility
- **"My Location" button:** Self-contained button with crosshair icon
  - Requests geolocation on click, pans + zooms to location (zoom 14)
  - Visual feedback: spinner while locating, green glow when active
- **Address data in SQL queries:** Added `street`, `city`, `postalCode` to raw SQL for both customers and leads in `EloquentMapDataRepository`

---

### 🗺️ Maps — Performance & Stability

- **Raw SQL optimization:** Replaced Eloquent + spatie/laravel-data serialization with raw SQL in `GetMapDataHandler` to prevent timeouts
- **deck.gl rendering:** Fixed rendering issues with marker layers
- **Pulse animation:** Re-added with efficient separate blinking layer, using cached data to prevent flickering
- **Map pan suppression:** Pulse animation updates no longer triggered during map pan
- **Filtering performance:** Improved map data filtering speed
- **Map state persistence:** Added `useMapState` composable for persisting zoom/center/filters

---

### 📋 Leads & Territories

- **Workspace-based filtering:** Redesigned leads & territories UI with workspace-based filtering
- **Geocoding fix:** Workspace now resolved from country code instead of defaulting to "Deutschland"
- **SalesViewer import fix:** Updated `ImportSalesViewerLeadHandler` for improved reliability
- **Daily lead import (NEW):** Scheduled `FetchAndImportSalesViewerSessionsJob` to run daily at 00:00, importing previous day's leads automatically

---

### 💰 Pricing (Expanded)

- **Minimum price support (NEW):** Added `minimum_price` field to prices and custom products
- **Custom products integration:** New `CustomProductsSection.vue` component, `UpdateCustomProductPriceCommand/Handler`
- **Price Manager role:** New role with dedicated permissions
- **`delete-pricing` permission:** Added and restricted to Super Admin
- **Price list detail handler (NEW):** `GetPriceListDetailHandler` for expanded pricing views
- **Production backfill:** Steps 6-8 in `ProductionBackfillCommand` for minimum prices and permission sync
- **Tests:** `MinimumPriceTest`, `CustomProductPricingTest`, `PriceListAccessTest`

---

### 👥 Customers

- **Activate/Deactivate button (FIX):** Fixed the customer activate/deactivate functionality across all customer pages
  - Updated `CustomerController` with new activate/deactivate endpoint
  - Updated `Customers/Index.vue`, `Customers/Show.vue`, `Customers/Edit.vue` with working toggle buttons
  - Added customer route for status toggling in `CustomersManagement/routes/web.php`
  - Updated `customers.ts` locale with activation-related translations

---

### 👥 Users & Auth

- **Invite form redesign:** `InviteFormLeadsAccess.vue` redesigned for workspace-based lead access
- **Accept invitation:** Minor UI improvements to `AcceptInvitation.vue`
- **Fixed sellers:** Activate/deactivate button fix for sellers
- **Tests:** Extended `InviteUserTest` with additional scenarios

---

### 📄 Offers / PDF (Expanded)

- **Footer notes:** Fixed footer text display in offer PDFs
- **Contact partner (Ansprechpartner):** Now correctly shown in PDF output
- **Tests:** `FooterTextTest`, `PdfContactPartnerTest`

---

### 🔧 System & Infrastructure

- **Production backfill command (NEW):** `app:production-backfill` with 8 steps:
  1. Backfill external seller roles (3 → 5)
  2. Insert Price Manager role (id 6)
  3. Backfill shapes + is_external on map visits
  4. Assign workspaces from geocoded address country
  5. Re-geocode customers missing map coordinates
  6. Backfill minimum_price on prices
  7. Backfill minimum_price on custom_products
  8. Sync permissions and roles from config
- **Workspace reassignment service (NEW):** `WorkspaceReassignmentService` for country-based workspace assignment
- **Geocode jobs:** Improved `GeocodeCustomerAddressJob` and `GeocodeLeadAddressJob`
- **Sidebar:** UI improvements to `AppSidebar.vue`

---

## 🚀 Production Deployment Checklist

1. `php artisan migrate` — runs 3 new migrations:
   - `drop_redundant_customer_columns`
   - `add_footer_text_to_offers_table`
   - `add_minimum_price_to_prices_table`
   - `create_planned_routes_tables`
2. `php artisan app:production-backfill` — runs all 8 backfill steps
3. `php artisan schedule:work` or cron `* * * * * php artisan schedule:run` — enables daily lead import
4. `php artisan queue:work` — for processing import + geocoding jobs
5. `npm run build` — rebuild frontend assets
