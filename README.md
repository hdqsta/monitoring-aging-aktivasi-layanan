# SIMONA — Service Activation Aging Monitor

[![Laravel](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-%3E%3D%208.2-blue.svg)](https://php.net)
[![License: MIT](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

**SIMONA** (*Sistem Monitoring Aging Aktivasi Layanan*) tracks how long each service activation project has been open, makes missing or stale data visible, and records who changed what. It was built during an internship at **PT PLN Icon Plus SBU Regional Sumbagsel** (Southern Sumatra).

![Manager dashboard](screenshots/02-manager-dashboard.png)

---

## The Problem

Activation projects were tracked in Excel exports:

- **Aging was calculated by hand.** Someone had to compute "days since created" for every row, so overdue projects were noticed late.
- **The data was dirty.** Exports contained impossible status combinations (e.g. *READY TO BILL* with installation still *OPEN*), typos in region names and over-long IDs.
- **Nobody knew who changed what.** A field could be blank or edited with no trace of who did it or when, so follow-ups had no owner.

SIMONA replaces that spreadsheet workflow with a role-based web app built around one idea: make data gaps impossible to hide.

---

## The Triple-Layer Audit Trap

| Layer | What it does | Where in the code |
|---|---|---|
| **1. Automated aging** | Project age is computed from `created_on` in the database query (`DATEDIFF`), so it is always current. Projects are classed *On Track / Warning / Critical / Overdue* against thresholds the Admin can configure (default 30 / 90 / 180 days). A daily scheduled command (`aging:update`) notifies PTLs when a project moves to a worse level. | `Project::scopeWithAging`, `Project::getAgingLevelAttribute`, `app/Console/Commands/UpdateAging.php` |
| **2. Workflow lock** | A PTL cannot save a weekly progress update without filling in the PA constraint (`pa_constraint`). "No constraint" has to be stated explicitly, so it can't be left blank by accident. | `app/Http/Requests/UpdateProgressRequest.php`, `StoreNoteWeeklyRequest.php` |
| **3. Anomaly escalation** | The Manager dashboard lists active projects with a missing PA constraint or missing RFS target. Each one shows who last edited it, is grouped per PTL, and can be escalated with one click. | `DashboardController` (Manager panel), `ManagerEscalationNotification` |

Every project change is also written to an activity log by `ProjectObserver`, with the field, old value, new value and the user who made the change. The Manager can additionally export a PDF report.

![Anomaly panel](screenshots/07-anomaly-panel.png)

---

## Roles

| Role | Access |
|---|---|
| **Admin** | Everything: user management, Excel import, project cleanup and backups, region mapping dictionary, aging thresholds, activity log. |
| **Officer** | Excel import (with preview and validation) and the project list. |
| **PTL** (field team lead) | Only the projects assigned to them (by `ptl_id` or PTL disposition). Updates weekly progress and constraints. Receives aging notifications. |
| **Manager** | Read-only access to all projects and dashboards, the anomaly and overdue panels, escalation to PTLs, and PDF reports. |

Access is enforced by `RoleMiddleware` on routes and `ProjectPolicy` per project.

---

## Business Rules

**Aging levels** (configurable by Admin)

| Level | Default range |
|---|---|
| On Track | ≤ 30 days |
| Warning | 31–90 days |
| Critical | 91–180 days |
| Overdue | > 180 days |

Projects with status *Selesai* (done) stop aging.

**Import validation: PA status × installation status**

| PA status | Allowed installation status |
|---|---|
| AKTIVASI | OPEN, ON PROGRESS, BAI |
| READY TO BILL | BAI, DONE |
| PA CANCEL | CANCEL |

Rows with any other combination are skipped and reported in the import summary. Rows whose region is not in the region mapping dictionary are also skipped. The import shows a preview that compares incoming rows with existing data before anything is written.

---

## Screenshots

| | |
|---|---|
| ![Admin dashboard](screenshots/03-admin-dashboard.png) Admin dashboard | ![Excel import](screenshots/04-officer-import.png) Officer: Excel import |
| ![PTL projects](screenshots/05-ptl-projects.png) PTL: assigned projects | ![Activity log](screenshots/06-activity-log.png) Activity log (audit trail) |

Screenshots use generated demo data.

---

## Tech Stack

- **Backend:** Laravel 11, PHP 8.2, MySQL
- **Auth:** Laravel Breeze
- **Frontend:** Blade, Tailwind CSS, Alpine.js, Chart.js
- **Libraries:** `maatwebsite/excel` (import/export), `barryvdh/laravel-dompdf` (PDF reports)
- **Background work:** Laravel Scheduler (daily aging notifications, report cleanup), queue worker (retroactive region remapping)

---

## Getting Started

**Requirements:** PHP ≥ 8.2, Composer, Node.js & npm, MySQL/MariaDB (e.g. via Laragon or XAMPP).

```bash
git clone https://github.com/hdqsta/monitoring-aging-aktivasi-layanan.git
cd monitoring-aging-aktivasi-layanan

composer install
npm install

cp .env.example .env
php artisan key:generate
```

Set the database in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=monitoring_aging_aktivasi_layanan
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed
npm run build          # or: npm run dev
php artisan serve
```

Background processes:

```bash
php artisan schedule:work   # daily aging notifications
php artisan queue:work      # retroactive region remapping after a mapping change
```

PDF reports are generated synchronously and do not need the queue worker.

### Demo accounts

Created by `php artisan migrate --seed`. Password for all: `password`.

| Role | Email |
|---|---|
| Admin | `admin@example.com` |
| Officer | `officer@example.com` |
| Manager | `manager@example.com` |
| PTL | `ptl@example.com` |

PTL accounts are also created automatically during Excel import for PTL names that don't exist yet.

---

## Tests

The migrations use MySQL-specific SQL, so the tests run against a MySQL database:

```bash
mysql -u root -e "CREATE DATABASE monitoring_aging_testing"
php artisan test
```

`tests/Feature/BusinessRulesTest.php` covers the core rules: aging thresholds, the workflow lock, PTL data scoping, read-only Manager access, and import status-combination validation. Other feature tests cover the audit trail, project backups and authentication.

---

## License

[MIT](LICENSE)
