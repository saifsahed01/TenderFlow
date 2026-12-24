# TenderFlow — Sprint 2 Log: Inventory & Serial Core

- **Dates:** [Start Date] – [End Date]
- **Status:** Completed
- **Git Tag:** `v0.2-sprint2`
- **Demo Video:** [Sprint 2 Walkthrough (~3m)](PASTE_YOUR_VIDEO_LINK_HERE)
- **Sprint Goal:** Wire up all Eloquent model relationships and build the core Inventory & Serial management UI—supporting unique serial tracking, warranty/RMA lifecycle lookup, defective stock isolation, and low-stock threshold alerts.

---

## Completed Deliverables

- [x] **Eloquent Models & Relationships:** Added `$guarded = []` and relationships across all core models (`Client`, `Project`, `Product`, `ProductUnit`, `StockMovement`, `Document`, `DocumentItem`, `DocumentItemSerial`, `Vendor`, `VendorLedgerEntry`, `ClientLedgerEntry`, `Procurement`, `ProcurementItem`).
- [x] **Audit Trail Integration (FR-20):** Attached `owen-it/laravel-auditing` (`Auditable`) to high-value models (`Client`, `Project`, `Product`, `ProductUnit`, `Document`, `Vendor`, `Procurement`). Kept `StockMovement` and ledger models append-only (`$timestamps = false`).
- [x] **FR-07 — Unique Serial Tracking:** Built `ProductController` and Blade views (`/products`, `/products/create`, `/products/{product}`) to create products and register batches of unique serial numbers with duplicate-serial validation, automatic `current_wac` recalculation via `CostingService`, and `PURCHASE_IN` logging.
- [x] **FR-08 — Warranty / RMA & Serial Lifecycle Lookup:** Built `/serial-lookup` (`ProductController@lookupSerial` and `products/lookup.blade.php`) displaying a serial unit's live status, landed cost, warranty status, assigned project/client, and full immutable `stock_movements` history timeline.
- [x] **FR-10 — Defective Stock Isolation & Threshold Alerts:** Added `LOW STOCK (≤ min_threshold)` badges on the inventory list and a `Mark Defective` action on individual units using `StockService::markDefective()` to isolate damaged units and append `MARK_DEFECTIVE` entries.
- [x] **Navigation Integration:** Added **Inventory** and **Serial Lookup** links to `resources/views/layouts/navigation.blade.php` (desktop and responsive views).

---

## Key Files Added / Modified

| Area | Files |
| :--- | :--- |
| **Models** | `app/Models/*.php` (13 core models) |
| **Controller** | `app/Http/Controllers/ProductController.php` |
| **Routes** | `routes/web.php` (`/products`, `/products/{product}/serials`, `/units/{unit}/defective`, `/serial-lookup`) |
| **Views** | `resources/views/products/index.blade.php`, `create.blade.php`, `show.blade.php`, `lookup.blade.php` |
| **Layout** | `resources/views/layouts/navigation.blade.php` |

---

## Verification & Demo Evidence

- Created a product with `min_threshold = 5` and registered 3 serial units; verified `LOW STOCK` badge triggered and WAC updated automatically.
- Marked a unit `DEFECTIVE` with a damage reason; verified status changed to `DEFECTIVE`, available count decremented, and a `MARK_DEFECTIVE` row appeared in `stock_movements`.
- Searched the serial on `/serial-lookup` and confirmed both `PURCHASE_IN` (`+1`) and `MARK_DEFECTIVE` (`-1`) appear in the immutable movement ledger.

### Screenshots
*(Optional: drop screenshots into `docs/sprints/` and uncomment below)*
<!-- ![Inventory List](docs/sprints/sprint-2-inventory.png) -->
<!-- ![Serial Lookup](docs/sprints/sprint-2-lookup.png) -->

---

## Next Sprint Carryover (Sprint 3: POS & Tri-Document Engine)

- Build `ClientController` and `ProjectController` to create Tender Projects.
- Build the dynamic POS ordering interface (Alpine.js) and Tri-Document Engine (`QUOTATION`, `CHALLAN`, `BILL`) with versioning (`v1` → `v2`) and DomPDF serial manifests.