# 📦 CashColis — Parcel & Delivery Management System

**CashColis** is a web-based **parcel and delivery management** application built with **Laravel**. It provides an internal **admin dashboard** for monitoring shipments, managing clients, tracking statuses, and visualizing operational metrics—ideal for logistics teams, courier operations, or academic portfolio projects.

---

## 📌 Project Overview

### Goal

CashColis centralizes **parcel lifecycle data** in one place: from registration and assignment to status updates and delivery history. Operators can work from a **responsive admin UI** without juggling spreadsheets or disconnected tools.

### Business problem solved

Small and mid-sized logistics workflows often struggle with:

- Fragmented shipment records (email, spreadsheets, paper).
- Poor visibility into **pending vs. in-transit vs. delivered** volume.
- Limited **audit-style history** when a customer asks “where is my parcel?”.

CashColis addresses this by offering a **single source of truth** for parcels, linked **clients**, and a **chronological event timeline** per shipment.

### How the system works

1. **Clients** represent businesses or accounts that send parcels (optional link per parcel).
2. **Parcels** store sender and receiver details, service metadata, and a unique **tracking number**.
3. **Status** is stored on each parcel (`pending`, `in_transit`, `delivered`, `returned`). Updates can generate **parcel events** for the timeline.
4. The **dashboard** aggregates counts and charts from the database; list views support **search** and **filters**.
5. The interface is **Blade + Bootstrap 5** (with **Font Awesome** icons and Chart.js for analytics), served as a classic **server-rendered** Laravel app.

> **Note:** Admin routes are currently open (no login middleware). For production, add authentication and authorization (e.g. Laravel Breeze/Fortify and `auth` middleware on the `admin` route group).

---

## ✨ Features

| Area | Description |
|------|-------------|
| **Parcel management** | Full **CRUD** for parcels: create, read, update, delete with validation (`StoreParcelRequest`, `UpdateParcelRequest`). |
| **Parcel tracking** | Unique **tracking numbers** per parcel; detail page highlights tracking ID and progress. |
| **Client management** | Directory of clients with search; **client profile** page with recent **parcel history**. |
| **Dashboard statistics** | Cards for **total**, **delivered**, **pending**, and **returned** parcels; **Chart.js** analytics (e.g. new vs. delivered over time). |
| **Search & filters** | Parcels: search by tracking, names, city; filter by **status**. Clients: search across name, email, phone, city, company. |
| **Parcel status management** | Status field with defined lifecycle constants; progress UI on the parcel detail view. |
| **Delivery tracking timeline** | **`parcel_events`** table powers a **chronological timeline** (titles, descriptions, timestamps). |
| **Responsive admin dashboard** | Fixed/collapsible sidebar, top bar, cards, tables, modals, and mobile-friendly layout. |
| **Demo data** | `CashColisSeeder` seeds realistic clients and parcels for demos and internships. |

---

## 🛠 Technologies Used

| Technology | Role |
|------------|------|
| **Laravel 10** | PHP framework, routing, MVC, validation, Eloquent ORM. |
| **Blade** | Server-side templating for all admin pages. |
| **Bootstrap 5** | Layout, grid, forms, tables, modals, utilities. |
| **MySQL** | Relational storage for parcels, clients, and events. |
| **Font Awesome 6** | Icons across navigation, actions, and status UI. |
| **Chart.js** (CDN) | Dashboard delivery analytics chart. |
| **Composer** | PHP dependency management. |

---

## 📁 Project Structure

High-level layout of the Laravel application (CashColis domain files emphasized):

```text
project_gestion_colis/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/              # CashColis admin controllers
│   │   │   │   ├── ClientController.php
│   │   │   │   ├── DashboardController.php
│   │   │   │   └── ParcelController.php
│   │   │   └── Controller.php
│   │   └── Requests/               # Form requests (parcel validation)
│   └── Models/                     # Eloquent models (Parcel, Client, ParcelEvent, User)
├── bootstrap/
├── config/
├── database/
│   ├── migrations/                 # Schema (clients, parcels, parcel_events, + Laravel defaults)
│   └── seeders/
│       ├── CashColisSeeder.php     # Demo dataset
│       └── DatabaseSeeder.php
├── public/                         # Web server document root (index.php, assets)
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── admin.blade.php     # Main admin shell (sidebar, navbar, design system)
│       └── admin/                  # Feature views (dashboard, parcels, clients)
├── routes/
│   └── web.php                     # `/` redirect + `admin/*` routes
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
└── README.md
```

---

## 🗄 Database

The CashColis domain uses **three main tables** (plus standard Laravel tables such as `users`, `migrations`, `failed_jobs`, etc.).

### `clients`

| Concept | Details |
|---------|---------|
| **Purpose** | Business or individual **accounts** linked to parcels. |
| **Key fields** | `name`, `email` (unique), `phone`, optional `company`, `address_line`, `city`, `postal_code`. |

### `parcels`

| Concept | Details |
|---------|---------|
| **Purpose** | Core **shipment** record: parties, package data, status, timestamps. |
| **Key fields** | `tracking_number` (unique), `client_id` (nullable FK), `status`, full **sender** and **receiver** columns, `weight_kg`, `dimensions`, `service_type`, `description`, `notes`, `delivered_at`, timestamps. |
| **Statuses** | `pending`, `in_transit`, `delivered`, `returned` (see `App\Models\Parcel`). |

### `parcel_events`

| Concept | Details |
|---------|---------|
| **Purpose** | **Delivery / logistics timeline** entries (not a separate “deliveries” table). |
| **Key fields** | `parcel_id` (FK, cascade delete), `title`, optional `description`, `happened_at`. |

**Relationships (simplified):**

- `Client` **has many** `Parcel`.
- `Parcel` **belongs to** `Client` (optional).
- `Parcel` **has many** `ParcelEvent` (ordered for timeline display).

---

## 🚀 Installation Guide

### Prerequisites

- **PHP** ≥ 8.1 with common extensions (`openssl`, `pdo`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`).
- **Composer** 2.x
- **MySQL** (or MariaDB) and a created **empty database**
- Optional: **Node.js** if you later add Vite/npm builds (this README focuses on the current Blade/CDN UI).

### Steps

1. **Clone the repository**

   ```bash
   git clone <YOUR_REPOSITORY_URL> cashcolis
   cd cashcolis
   ```

2. **Install PHP dependencies**

   ```bash
   composer install
   ```

3. **Environment file**

   ```bash
   copy .env.example .env
   ```

   On Linux/macOS:

   ```bash
   cp .env.example .env
   ```

4. **Application key**

   ```bash
   php artisan key:generate
   ```

5. **Configure the database** in `.env`

   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=cashcolis
   DB_USERNAME=root
   DB_PASSWORD=
   ```

6. **Run migrations (and optional seed)**

   ```bash
   php artisan migrate
   ```

   Load **demo data** (recommended for internships / portfolio demos):

   ```bash
   php artisan db:seed
   ```

   Or reset everything in development:

   ```bash
   php artisan migrate:fresh --seed
   ```

7. **Serve the application**

   ```bash
   php artisan serve
   ```

   Open **`http://127.0.0.1:8000`** — the root URL redirects to **`/admin`**.

### Using XAMPP (Windows)

Point the Apache document root to the `public/` folder, or access the app via:

`http://localhost/<your-folder>/public/admin`

(Adjust the path to match your `htdocs` layout.)

---

## 🖼 Screenshots

> Add your own images under `docs/screenshots/` (create the folder if needed) and update the paths below.

| Screen | Placeholder |
|--------|-------------|
| **Dashboard** | ![Dashboard](docs/screenshots/dashboard.png) |
| **Parcels list** | ![Parcels](docs/screenshots/parcels.png) |
| **Parcel tracking / detail** | ![Tracking](docs/screenshots/parcel-detail.png) |
| **Add parcel** | ![Add parcel](docs/screenshots/add-parcel.png) |

*Until images exist, you may see broken image icons in some Markdown viewers—replace files or remove rows as needed.*

---

## 📖 Usage

1. **Open the admin app** at `/admin` after installation (root `/` redirects there).
2. **Dashboard** — Review KPI cards, analytics chart, activity feed, and recent parcels; use quick links to create parcels or open lists.
3. **Parcels** — Browse all parcels; use **search** and **status** filter; open **View** for details, **Edit** to update, **Delete** (confirmation modal) to remove.
4. **Add parcel** — Fill **sender**, **receiver**, and **parcel** sections; submit to generate a tracking number and initial events where applicable.
5. **Parcel detail** — Read tracking ID, **progress**, sender/receiver blocks, package attributes, and **timeline** from `parcel_events`.
6. **Clients** — Search the directory; open a client to see **profile** and **parcel history**; use links to cross-navigate to parcel detail.

---

## 🔮 Future Improvements

- **Authentication & roles** — Secure admin with Laravel auth, policies, and role-based access (operator vs. supervisor).
- **Public tracking page** — Read-only tracking by `tracking_number` for end customers (no admin access).
- **Notifications** — Email/SMS/webhooks on status changes (delivered, failed attempt, return).
- **Barcode / label PDF** — Generate printable shipping labels from parcel data.
- **API layer** — REST or Laravel Sanctum API for mobile drivers or partner integrations.
- **Auditing** — Model history (who changed what and when) for compliance-heavy logistics.
- **Queues & jobs** — Async exports (CSV), bulk imports, and scheduled reports.
- **Tests** — Feature tests for parcel CRUD, filters, and client flows (PHPUnit).

---

## 👤 Author

**CashColis** was developed as a **professional internship / academic portfolio** project demonstrating Laravel MVC practices, relational modeling, and a polished admin UI.

- Replace this section with your name, GitHub profile, LinkedIn, and institution if applicable.

---

## 📄 License

**MIT License**

Copyright (c) 2026 CashColis contributors

Permission is hereby granted, free of charge, to any person obtaining a copy of this software and associated documentation files (the “Software”), to deal in the Software without restriction, including without limitation the rights to use, copy, modify, merge, publish, distribute, sublicense, and/or sell copies of the Software, and to permit persons to whom the Software is furnished to do so, subject to the following conditions:

The above copyright notice and this permission notice shall be included in all copies or substantial portions of the Software.

THE SOFTWARE IS PROVIDED “AS IS”, WITHOUT WARRANTY OF ANY KIND, EXPRESS OR IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY, FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM, OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN THE SOFTWARE.

Third-party packages (for example **Laravel** and dependencies installed via Composer) remain under their respective licenses.

---

<p align="center">
  <b>CashColis</b> — Ship smarter. Track clearer.
</p>
