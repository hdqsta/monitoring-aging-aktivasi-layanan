# Project Instructions: Monitoring Aging Aktivasi Layanan

This document contains the foundational mandates, architecture, and workflows for the Monitoring Aging Aktivasi Layanan project. Adhere to these instructions for all development tasks.

## 1. Overview

A system for **eliminating information asymmetry** and establishing an **absolute audit trail** for service activation projects at PT PLN ICON PLUS SBU Regional Sumbagsel.

## 2. Tech Stack

- **Framework:** Laravel 11
- **Auth:** Laravel Breeze
- **Frontend:** Blade, Tailwind CSS, Alpine.js
- **Database:** MySQL (Eloquent ORM)
- **Key Libraries:** `maatwebsite/excel` (Import/Export), `ApexCharts` (Visualizations), `barryvdh/laravel-dompdf` (PDF Reporting)
- **Task Runner:** Laravel Scheduler (Aging calculations)

## 3. Core Architecture (The Triple-Layer Audit Trap)

The system is designed to prevent "blind spots" in project monitoring:

1.  **Lapis 1 — Otomasi (Aging):** Automated daily calculations of aging based on `CREATEDON`.
2.  **Lapis 2 — Workflow Lock (FormRequest):** Data integrity validation. Example: `UpdateProgressRequest` blocks progress updates if `kendala_pa` is NULL.
3.  **Lapis 3 — Eskalasi Audit (Dashboard GM):** Exposing anomalies with identity attribution (User ID, Timestamp) to ensure accountability.
4.  **Lapis 4 — Proses 8.0 (Manager PDF):** Synchronous PDF reporting for Manager-level audit trails and decision support.

## 4. Roles & Permissions

- **Admin:** Full system access, User Management, Excel Import, System Config.
- **Staff Aktivasi (PTL/Staff):** Regional access based on `kpnode`. Can update status and record issues for their assigned projects.
- **General Manager (GM):** Read-only access to all dashboards and reports across all regions. Has access to the **Panel Anomali Audit Trail**.

## 5. Key Business Logic

### 5.1 Aging Calculation & Thresholds

`AGING = DATEDIFF(TODAY(), CREATEDON, 'day')`

- 0–30 days: 🟢 Green (Normal)
- 31–90 days: 🟡 Yellow (Needs Attention)
- 91–180 days: 🟠 Orange (Critical)
- > 180 days: 🔴 Red (Very Critical)

### 5.2 Status Validation (Import Logic)

The system must validate combinations of `statusPA` and `statusInstalasiKorporat` during import:

- **Valid:** (AKTIVASI, OPEN), (AKTIVASI, ON PROGRESS), (AKTIVASI, BAI), (READY TO BILL, BAI), (READY TO BILL, DONE), (PA CANCEL, CANCEL)
- **Invalid:** (READY TO BILL, ON PROGRESS/OPEN), (PA CANCEL, any but CANCEL), (AKTIVASI, DONE/CANCEL)

## 6. Key Conventions

### 6.1 Authorization (Geographic Isolation)

- Use `app/Policies/ProyekPolicy.php` to isolate project access.
- Staff must only access projects where `user->kpnode === proyek->kpnode`.

### 6.2 Data Integrity (Workflow Lock)

- **Field `kendala_pa` is MANDATORY.**
- `NOTE WEEKLY PROGRESS` is locked (disabled) if `kendala_pa` is NULL.
- Valid values for `kendala_pa`: `Tidak Ada Kendala`, `Sesuai SLA`, `Menunggu Investigasi Lapangan`, or specific descriptive issues.

### 6.3 UI/UX Standards

- **Font:** Inter (primary).
- **Colors:**
    - Primary Text: `Slate-900`
    - Action/Primary Color: `Blue-600`
- **Modals:** Use the standard Blade/Alpine.js modal component for management forms.

## 7. Recent Changes

- **Region Management:** Redesigned with a modern UI (Inter font, Slate-900, Blue-600) and a comprehensive management modal. Data logic in `RegionController` optimized for efficiency.
