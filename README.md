# CoreInventory

CoreInventory is a PHP-based inventory management application built for small warehouses and distribution centers. It provides product tracking, receipt and delivery management, internal transfers, stock adjustments, warehouse administration, audit logs, and user management.

## Languages & Technologies

- PHP 8+ (server-side business logic)
- MySQL / MariaDB (data storage)
- HTML5
- Tailwind CSS (UI styling via CDN)
- JavaScript (client-side interactions)
- Apache / XAMPP (local development environment)

## Core Components

- `pages/` - feature pages and endpoint logic
- `components/` - reusable UI components (`sidebar.php`, `favicon_off.php`)
- `assets/images/` - image assets used in the UI
- `pages/db.php` - centralized database connection
- `pages/mobile_inventory.sql` - database schema and seed data

## Main Features

- User authentication and role handling
- Dashboard with stock, receipt, delivery, and transfer metrics
- Product management with add/edit/delete workflows
- Receipt and delivery order registration
- Internal transfer tracking between warehouses
- Stock adjustment logging and audit trail
- Warehouse administration and settings
- Activity logs for accountability and traceability
- Responsive sidebar navigation across pages

## Setup

1. Clone the repository into your web server root.
2. Start Apache and MySQL using XAMPP.
<img width="1904" height="942" alt="image" src="https://github.com/user-attachments/assets/d667f849-c181-4713-83b9-a086a8625a48" />

4. Create a database named `mobile_inventory` or update `pages/db.php` to match your environment.
5. Import `pages/mobile_inventory.sql` into MySQL.
6. Open the project in your browser, for example:
   - `http://localhost/odoo_project/pages/login.php`

### Database environment

`pages/db.php` supports environment variables and defaults to:

- `DB_HOST=localhost`
- `DB_USER=root`
- `DB_PASSWORD=`
- `DB_NAME=mobile_inventory`

If you prefer not to use environment variables, update the fallback values directly in `pages/db.php`.

## Usage

- `pages/login.php` - login page
- `pages/dashboard.php` - main operations overview
- `pages/products.php` - product catalog
- `pages/receipts.php` - incoming stock receipts
- `pages/deliveries.php` - outgoing delivery orders
- `pages/transfers.php` - internal warehouse transfers
- `pages/adjustments.php` - stock count adjustments
- `pages/move_history.php` - movement history
- `pages/warehouses.php` - warehouse configuration
- `pages/activity_logs.php` - audit trail
- `pages/settings.php` - user and category management

## Notes

- The sidebar and favicon are included through reusable components to keep page templates consistent.
- Styling is delivered via Tailwind CDN and custom inline CSS.
- Application logic is intentionally simple for fast iteration and easier maintenance.
