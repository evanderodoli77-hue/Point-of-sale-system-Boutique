# POS Boutique — Minimal starter

This is a minimal POS system for a boutique (clothes & shoes). It includes basic authentication, product management, simple sales flow, customers, and reports.

## Setup
1. Create a MySQL database and import `sql/pos_schema.sql`.
2. Replace `REPLACE_PASSWORD_HASH` in the SQL file with a real hash (see next step), or create a user manually.
3. Optionally adjust `includes/db.php` to match your DB credentials.
4. Place the folder in your PHP server (e.g. XAMPP `htdocs`) and open `index.php`.

## Create admin password (example in PHP):
```php
echo password_hash('admin123', PASSWORD_DEFAULT);
```

Default admin credentials suggested after setup: `admin` / `admin123` (create by inserting hashed password into users table).
