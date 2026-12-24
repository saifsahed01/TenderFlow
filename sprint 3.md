# TenderFlow — Sprint 3 Log: Clients, Tender Projects & Tri-Document Engine

- **Dates:** [Start Date] – [End Date]
- **Status:** Completed
- **Git Tag:** `v0.3-sprint3`
- **Demo Video:** [Sprint 3 Walkthrough (~4m)](PASTE_YOUR_VIDEO_LINK_HERE)
- **Sprint Goal:** Build Client and Tender Project management hubs, implement the dynamic Alpine.js POS ordering interface, and deliver the full Tri-Document Engine (`QUOTATION` → `CHALLAN` → `BILL`) with document versioning, stage-defined serial reservation, immutable cancellations, and print-ready DomPDF serial manifests.

---

## Completed Deliverables

- [x] **Clients & Tender Projects Hub (FR-05):** Built `ClientController` and `ProjectController` with CRUD views (`/clients`, `/projects`, `/projects/{project}`) to group Quotations, Challans, Bills, and reserved serial units under centralized tender project hubs.
- [x] **Dynamic POS Interface (FR-01):** Built `resources/views/documents/create.blade.php` using Alpine.js for live cart calculations (multi-line item rows, automatic product price lookup, available stock display, line discounts, VAT/tax rate, and grand total).
- [x] **Tri-Document Engine (FR-02):** Built `DocumentController` workflows to convert **Approved Quotation** → **Delivery Challan** → **Final Bill/Invoice**, preserving parent links and line-item cost snapshots (`unit_cost_snapshot`).
- [x] **Document Versioning (FR-03):** Implemented `createRevision()` (`v1` → `v2`) using `replicate()`, preserving historical quotation versions intact while marking the newest revision `is_latest = true`.
- [x] **Stage-Defined Serial Tracking (FR-06):** Wired `StockService` transitions directly into document stages:
  - Approve Quotation → `SOFT_RESERVED`
  - Issue Challan → `DISPATCHED`
  - Finalize Bill → `SOLD` (sets 1-year warranty expiry + logs `ClientLedgerEntry` and increments `current_balance`)
- [x] **Immutable Cancellations & Reversals (FR-09):** Added `DocumentController@cancel` calling `StockService::reverseUnit()` to return linked serial units to `AVAILABLE` while appending permanent `RETURN_REVERSAL` ledger rows.
- [x] **Print-Ready PDF with Serial Manifest (FR-04):** Integrated `barryvdh/laravel-dompdf` (`DocumentController@exportPdf` and `resources/views/documents/pdf.blade.php`) to stream clean A4 PDFs with embedded `S/N` serial manifests, totals, terms, and signature blocks.
- [x] **Navigation Integration:** Added **Clients** and **Projects** links to `resources/views/layouts/navigation.blade.php`.

---

## Key Files Added / Modified

| Area | Files |
| :--- | :--- |
| **Controllers** | `app/Http/Controllers/ClientController.php`, `ProjectController.php`, `DocumentController.php` |
| **Routes** | `routes/web.php` (`/clients`, `/projects`, `/documents`, `/documents/{document}/pdf`) |
| **Views** | `resources/views/clients/*.blade.php`, `resources/views/projects/*.blade.php`, `resources/views/documents/create.blade.php`, `show.blade.php`, `pdf.blade.php` |
| **Layout** | `resources/views/layouts/navigation.blade.php` |

---

## Verification & Demo Evidence

- Created a Client and Tender Project, then generated a multi-item Quotation via the Alpine.js POS with live tax/discount calculation.
- Tested **Create v2** revision and verified `v1` remained preserved in the database with `is_latest = false`.
- Approved the Quotation (`SOFT_RESERVED`), issued a Delivery Challan (`DISPATCHED`), and generated a Final Bill (`SOLD` + 1-year warranty + `ClientLedgerEntry` created).
- Exported the A4 PDF via **Print / PDF** and confirmed all assigned `S/N` serial numbers appeared in the Serial Manifest.

### Screenshots
*(Optional: drop screenshots into `docs/sprints/` and uncomment below)*
<!-- ![POS Quotation](docs/sprints/sprint-3-pos.png) -->
<!-- ![PDF Serial Manifest](docs/sprints/sprint-3-pdf.png) -->

---

## Next Sprint Carryover (Sprint 4: Vendors, Procurement & Dual Ledgers)

- Build `VendorController` and `ProcurementController` wired to `CostingService::allocateLandedCosts()` for shipping/customs landed cost distribution and serialized batch intake.
- Build **Client Ledger** and **Vendor Ledger** views with payment recording and running balances.