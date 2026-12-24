# TenderFlow — Sprint Log

## Sprint 1: Foundation, Security & Database Schema
- **Dates:** [Start Date] – [End Date]
- **Status:** Completed
- **Sprint Goal:** Initialize the Laravel monolith, configure MySQL, implement RBAC and audit logging, and migrate the full 20-feature schema.

### Completed Deliverables
- [x] **Project Setup:** Laravel initialized with Laragon, MySQL (`tenderflow`), and Vite (Tailwind CSS + Alpine.js).
- [x] **Auth & FR-19 (RBAC):** Installed Laravel Breeze and `spatie/laravel-permission`. Created `RoleSeeder` for `admin`, `sales`, and `storekeeper` roles with test accounts.
- [x] **FR-20 (Audit Trail):** Installed `owen-it/laravel-auditing`, published config/migrations, and attached `Auditable` to `User`.
- [x] **Database Schema:** Completed Batch 1 (`clients`, `projects`, `products`, `product_units`, `stock_movements`) and Batch 2 (`documents`, `document_items`, `document_item_serials`, `vendors`, `vendor_ledger_entries`, `client_ledger_entries`, `procurements`, `procurement_items`).
- [x] **Head Start (Service Layer):** Created `app/Services/StockService.php` and `app/Services/CostingService.php`.

### Evidence / Demo Notes
- Login works for all 3 seeded roles (`admin@tenderflow.test`, `sales@tenderflow.test`, `store@tenderflow.test`).
- All migrations pass via `php artisan migrate`.

### Next Sprint Carryover
- Add `$fillable`/`$guarded` arrays and Eloquent relationships to core models before starting Sprint 2 UI.

---

## Sprint 2: Inventory & Serial Core
- **Dates:** [Start Date] – [End Date]
- **Status:** In Progress
- **Sprint Goal:** Build Product CRUD, unique serial tracking, warranty/RMA lookup, defective stock isolation, and low-stock threshold alerts.

### Planned Tasks
- [ ] Add relationships & mass-assignment properties to all Eloquent models.
- [ ] **FR-07:** Product & Serial Unit (`product_units`) management UI.
- [ ] **FR-08:** Serial lifecycle & Warranty/RMA lookup screen.
- [ ] **FR-10:** Defective stock isolation action & low-stock threshold badges.
- [ ] Wire `StockService` into controllers.

### Evidence / Demo Notes
- (Add screenshots or GIFs in `docs/sprints/` after testing.)