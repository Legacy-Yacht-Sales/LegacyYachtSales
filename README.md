# Legacy Yacht Sales

Production-ready PHP + MySQL yacht brokerage website.

## Features
- Public pages: Home, Inventory, Listing Detail, Sold, Sell, About, Reviews, Contact, Legal
- Admin dashboard: Listings, Team, Testimonials, Inquiries
- MySQL-backed persistence (listings, listing images, inquiries, testimonials, team, login attempts)
- CSRF protection and admin session auth
- Brute-force login lockout protection

## Requirements
- PHP 8.1+ with extensions:
  - `pdo`
  - `pdo_mysql`
  - `mbstring`
  - `json`
- MySQL 8+ (or MariaDB compatible)
- Apache/Nginx PHP hosting

## Deployment setup

### 1) Upload project
Upload the project to your PHP hosting account (public web root or subdirectory).

### 2) Create database
Create a MySQL database/user in your hosting panel.

### 3) Import schema
Import:

- `database/schema.sql`

into your new database.

### 4) Configure app
Edit `config.php`:

- `base_path`:
  - `''` if deployed at domain root
  - `'/subfolder'` if deployed under a subdirectory
- `db_host`, `db_port`, `db_name`, `db_user`, `db_pass`
- brand/contact fields (`site_name`, `email`, `phone`, etc.)
- admin credentials (`admin_user`, `admin_pass_hash`)

To generate a secure admin password hash:
```bash
php -r "echo password_hash('YourStrongPasswordHere', PASSWORD_BCRYPT), PHP_EOL;"
```

### 5) Migrate existing JSON data (one-time, optional)
If you are upgrading from older JSON-based data, migrate records into MySQL before go-live.

### 6) File permissions
Ensure upload directories are writable by PHP:
- `assets/img/listings/`
- `assets/img/team/`

### 7) Email behavior
Inquiry notifications use PHP `mail()`.  
For reliable production delivery, configure server mail transport or switch to SMTP provider integration (recommended).

## Security checklist before go-live
- Change default admin username/password
- Use HTTPS
- Keep PHP and MySQL patched
- Restrict database user to least privileges for this app database
- Disable display_errors in production
- Keep regular DB backups

## Quick verification after deployment
- Public pages load
- Inventory and Sold listings show boats/images
- Admin login works
- Create/edit/delete listing in admin
- Submit inquiry forms and confirm records are saved in DB
