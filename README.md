# Event Registration and Management (XAMPP PHP + MySQL)

## Setup
1. Copy this folder to `C:\xampp\htdocs\event-registration`.
2. Start Apache and MySQL in XAMPP.
3. Create database and tables:
   - Open `http://localhost/phpmyadmin`.
   - Import `sql/schema.sql` (creates DB `event_manager`).
4. Configure DB if needed in `config/config.php`.

## Run
- Public site: `http://localhost/event-registration/public/`
- Admin: `http://localhost/event-registration/admin/login.php`
  - Email: `freddiescaria20@gmail.com`
  - Password: `123` (change after login by updating the `users` table or add UI later)

## Features
- Public: list events, view details, register (capacity respected if set)
- Admin: login, create/edit/delete events, view registrations, export CSV

## Notes
- Unique email per event enforced by `(event_id, email)` unique key.
- Update `assets/styles.css` to customize the look.
