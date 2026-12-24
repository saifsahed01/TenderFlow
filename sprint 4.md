# TenderFlow — Sprint 4 Log: Vendors, Procurement, Landed Cost Allocation & Dual Ledgers

- **Dates:** [Start Date] – [End Date]
- **Status:** Completed
- **Git Tag:** `v0.4-sprint4`
- **Demo Video:** [Sprint 4 Walkthrough (~3.5m)](PASTE_YOUR_VIDEO_LINK_HERE)
- **Sprint Goal:** Build Vendor management, serialized Procurement order intake with proportional landed cost allocation (shipping, customs, and extra charges), automatic WAC recalculation, and immutable dual-sided Client & Vendor ledgers with payment recording.

---

## Completed Deliverables

- [x] **Vendor Management:** Built `VendorController` and Blade views (`/vendors`, `/vendors/create`, `/vendors/{vendor}`) to register suppliers, track procurement counts, and monitor live payable balances.
- [x] **Procurement Order Intake & Landed Cost Allocation:** Built `ProcurementController` and the live Alpine.js calculator (`/procurements/create`) to distribute **shipping**, **customs**, and **other** costs proportionally across line items by value share, calculating exact `unit_landed_cost`.
- [x] **Serialized Batch Receiving & WAC Update:** Wired `CostingService::receiveSerializedBatch()` into procurement intake with strict validation (exact serial count match against quantity, duplicate checks both inside the batch and against `product_units`).
- [x] **Vendor Ledger & Payment Recording:** Added immutable `VendorLedgerEntry` logging (`PURCHASE` on procurement receipt, `PAYMENT` on payment recording) with automatic `current_balance` increments/decrements.
- [x] **Client Ledger & Payment Recording:** Extended `ClientController@show` and added `recordPayment()` (`POST /clients/{client}/payments`) to display immutable `BILL` / `PAYMENT` ledger history and record payments received against general or specific tender projects.
- [x] **Navigation Integration:** Added **Vendors** and **Procurements** links to `resources/views/layouts/navigation.blade.php`.

---

## Key Files Added / Modified

| Area | Files |
| :--- | :--- |
| **Controllers** | `app/Http/Controllers/VendorController.php`, `ProcurementController.php`, `ClientController.php` (updated) |
| **Routes** | `routes/web.php` (`/vendors`, `/vendors/{vendor}/payments`, `/procurements`, `/clients/{client}/payments`) |
| **Views** | `resources/views/vendors/*.blade.php`, `resources/views/procurements/*.blade.php`, `resources/views/clients/show.blade.php` (updated) |
| **Layout** | `resources/views/layouts/navigation.blade.php` |

---

## Verification & Demo Evidence

- Created a vendor and submitted a procurement order with shipping and customs extras; verified Alpine.js calculated proportional `unit_landed_cost` live and created matching `product_units` records in inventory.
- Verified `vendor_ledger_entries` logged the `PURCHASE` debit and increased the vendor's payable balance; recorded a partial payment and confirmed the balance decremented cleanly.
- Verified `client_ledger_entries` displayed the `BILL` debit from Sprint 3 and recorded a `PAYMENT` on `/clients/{id}`, reducing the client's receivable balance.

### Screenshots
*(Optional: drop screenshots into `docs/sprints/` and uncomment below)*
<!-- ![Procurement Landed Cost](docs/sprints/sprint-4-procurement.png) -->
<!-- ![Dual Ledger](docs/sprints/sprint-4-ledger.png) -->

---

## Next Sprint Carryover (Sprint 5: Dashboard, Reports & Audit Log)

- Build executive Dashboard KPIs (stock valuation, low-stock alerts, receivables vs. payables, active tender projects).
- Add an Audit Log viewer (`owen-it/laravel-auditing`) and financial/profitability summary reports.