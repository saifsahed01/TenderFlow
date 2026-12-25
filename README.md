# TenderFlow — B2B Tender POS & Serialized Inventory ERP

**TenderFlow** is a full-stack B2B Tender Point-of-Sale (POS) and Serialized Inventory ERP built with Laravel, MySQL, Tailwind CSS, and Chart.js. It unifies the entire tender lifecycle—from **Quotation** to **Challan** to **Final Bill**—alongside serial-level unit tracking, landed-cost procurement, dual-sided accounting ledgers, automated deficit detection, RBAC, and executive analytics.

## Key Features (20/20 SRS Requirements)

### 1. Tri-Document Tender POS Engine

* **Quotation → Challan → Final Bill** sequential workflow with versioning (`is_latest` tracking).

* Support for line-item quantities, VAT/tax controls, unit cost snapshots, and PDF serial manifests.

* Automated status progression across projects (`OPEN`, `WON`, `LOST`, `FULFILLED`).

### 2. Serialized Inventory Management

* Tracks every individual physical unit by serial number through its full lifecycle: `AVAILABLE`, `SOFT_RESERVED`, `DISPATCHED`, `SOLD`, and `DEFECTIVE`.

* Instant warranty and serial lifecycle lookup.

* Immutable movement logging (`stock_movements`) including return reversals.

### 3. Procurement, Landed Cost & Automated Deficit Detection

* **Deficit Detection & Buying Lists (FR-11):** Automatically compares `AVAILABLE` serialized stock against required quantities in active `DRAFT` / `APPROVED` Quotations, flagging `SHORTAGE` and `LOW STOCK` items with one-click procurement creation.

* **Landed-Cost Allocation:** Allocates procurement overhead into unit landed cost and Weighted Average Cost (WAC) inventory valuation.

### 4. Dual-Sided Accounting Ledgers & Audit Trail

* **Client Ledger (FR-13):** Records billed invoices (`+amount`) and incoming payments (`-amount`) with real-time running balances.

* **Vendor Ledger (FR-14):** Records procurement liabilities (`+amount`) and outgoing vendor payouts (`-amount`) with running balance reconciliation.

* **System Audit Logging (FR-16):** Automated before/after state tracking (`old_values` / `new_values`) on critical models using `owen-it/laravel-auditing`.

### 5. Analytics, Executive Dashboard & Reporting

* **Executive Dashboard:** Live **Chart.js** visualizations including:

  * *Inventory Unit Status* (Doughnut Chart)

  * *Projects by Status* (Pie Chart)

  * *Revenue vs. Procurement — Last 6 Months* (Bar Chart)

* **Financial Summary Reports (FR-15):** Date-filterable KPIs for Billed Revenue, Collections, Procurement Spend, Payouts, Net Cash Flow, Receivables, Payables, and Inventory Valuation.

* **Project Profitability Analytics (FR-17):** Interactive Chart.js bar chart comparing **Revenue**, **Cost**, and **Gross Profit** per project.

* **Product Velocity Reporting (FR-18):** Classifies inventory as **Fast-Moving**, **Moderate**, or **Dead Stock** over selectable `30 / 60 / 90 / 365`-day windows.

### 6. Role-Based Access Control (RBAC)

* Powered by `spatie/laravel-permission` with three SRS roles:

  * **`admin`**: Full access to all modules including **Audit Log** (`/audits`) and **Reports** (`/reports`).

  * **`sales`**: Manages clients, projects, quotations, challans, and bills (restricted from `/audits` and `/reports`).

  * **`storekeeper`**: Manages inventory units, serial dispatch, procurements, and stock deficits (restricted from `/audits` and `/reports`).

## Tech Stack

| Layer | Technology | 
| ----- | ----- | 
| **Backend** | Laravel 11 / 13, PHP 8.3+ | 
| **Database** | MySQL | 
| **Frontend** | Blade, Tailwind CSS, Alpine.js, Chart.js | 
| **Authentication & RBAC** | Laravel Breeze, `spatie/laravel-permission` | 
| **Auditing** | `owen-it/laravel-auditing` | 
| **Build Tool** | Vite | 

## Local Setup & Installation

### Prerequisites

* PHP >= 8.3 with required Laravel extensions

* Composer

* Node.js & NPM

* MySQL 8.0+

### 1. Clone the Repository

```
git clone https://github.com/your-username/tenderflow.git
cd tenderflow

```

### 2. Install Dependencies

```
composer install
npm install

```

### 3. Configure Environment

```
cp .env.example .env
php artisan key:generate

```

Update your `.env` file with your MySQL database credentials:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tenderflow
DB_USERNAME=root
DB_PASSWORD=

```

### 4. Run Migrations & Build Assets

```
php artisan migrate
npm run build

```

*(For active development, run `npm run dev` in a separate terminal.)*

### 5. Set Up Roles & Assign Admin User

Run Tinker to seed the three RBAC roles and assign `admin` to your first registered account:

```
php artisan tinker

```

```
use Spatie\Permission\Models\Role;
use App\Models\User;

Role::firstOrCreate(['name' => 'admin']);
Role::firstOrCreate(['name' => 'sales']);
Role::firstOrCreate(['name' => 'storekeeper']);

User::find(1)?->assignRole('admin');
exit

```

### 6. Start the Application

```
php artisan optimize:clear
php artisan serve

```

Visit **`http://localhost:8000`** in your browser.

## Key Routes

| Route | Access | Description | 
| ----- | ----- | ----- | 
| `/` | Public | Branded TenderFlow landing page | 
| `/dashboard` | Authenticated | Executive dashboard with live Chart.js analytics | 
| `/deficits` | Authenticated | Automated stock deficit detection & buying list | 
| `/procurements` | Authenticated | Vendor procurement & landed-cost allocation | 
| `/reports` | `admin` only | Financial KPIs, Project Profitability chart & Product Velocity | 
| `/audits` | `admin` only | System-wide audit trail with before/after diffs | 

## Sprint & Release History

* **Sprints 1–4:** Core database schema, serialized inventory, procurement workflow with landed-cost allocation, and tri-document engine (Quotation, Challan, Bill).

* **Sprint 5 (`v0.5-sprint5`):** Dual-sided Client & Vendor ledgers, financial summary reports foundation, and automated audit logging.

* **Sprint 6 (`v0.6-sprint6` / `v1.0-final`):** Strict RBAC (`spatie/laravel-permission`), automated deficit detection, Chart.js profitability & product velocity reports, custom landing page, `User` model `$fillable` fix, and dashboard charts.

