# Sprint 6: RBAC, Deficit Detection, Advanced Analytics & UI Polish

**Project:** TenderFlow — B2B Tender POS & Serialized Inventory ERP  
**Version Tag:** `v0.6-sprint6` (Release Candidate `v1.0-final`)  
**Status:** Completed (20/20 SRS Features)

---

## 1. Sprint Objectives
Sprint 6 completed all remaining SRS requirements, locked down access control via role-based permissions, added automated buying lists, integrated interactive Chart.js analytics across both `/reports` and `/dashboard`, and polished the public-facing landing page.

---

## 2. Features Delivered

| SRS ID | Feature | Description | Key Files |
| :--- | :--- | :--- | :--- |
| **FR-11** | Automated Deficit Detection & Buying Lists | Compares `AVAILABLE` serialized stock against required quantities in active `DRAFT` / `APPROVED` Quotations, flagging `SHORTAGE` and `LOW STOCK` items with a quick link to create a Procurement. | `DeficitController`, `deficits/index.blade.php` |
| **FR-17** | Project Profitability Analytics | Interactive **Chart.js** bar chart comparing **Revenue**, **Cost**, and **Gross Profit** per project on `/reports`. | `ReportController`, `reports/index.blade.php` |
| **FR-18** | Product Velocity Reporting | Classifies products as **Fast-Moving**, **Moderate**, or **Dead Stock** over a selectable `30 / 60 / 90 / 365`-day window. | `ReportController`, `reports/index.blade.php` |
| **FR-19** | Strict Role-Based Access Control (RBAC) | Implemented `spatie/laravel-permission` with `admin`, `sales`, and `storekeeper` roles. Restricted `/audits` and `/reports` routes and navbar links to `admin` only. | `User`, `routes/web.php`, `navigation.blade.php`, `bootstrap/app.php` |
| **UI Polish** | Custom Landing Page & Dashboard Charts | Replaced default Laravel welcome page with a branded Tailwind landing page; added **Inventory Status Doughnut**, **Projects by Status Pie**, and **6-Month Revenue vs. Procurement Bar** charts to the Executive Dashboard. | `welcome.blade.php`, `DashboardController`, `dashboard.blade.php` |
| **Bug Fix** | User Mass-Assignment Fix | Restored `$fillable` (`name`, `email`, `password`) and `$hidden` on `App\Models\User` so new user registration works cleanly. | `app/Models/User.php` |

---

## 3. Verification Checklist
- [x] Logging in as `sales` hides **Audit Log** and **Reports** from the navbar and blocks direct access (`403`).
- [x] Logging in as `admin` grants full access to `/audits` and `/reports`.
- [x] `/deficits` accurately calculates required quotation quantities vs. available units and flags shortages.
- [x] `/reports` displays the Chart.js **Project Profitability** bar chart and **Product Velocity** table with working day-window selector.
- [x] `/` renders the custom **TenderFlow** Tailwind landing page.
- [x] New users can register at `/register` without `MassAssignmentException`.
- [x] `/dashboard` renders live **Doughnut**, **Pie**, and **Bar** Chart.js analytics.

---

