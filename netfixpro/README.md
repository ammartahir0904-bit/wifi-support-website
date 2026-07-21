# NetFix Pro – Production Setup

## Folder Structure
- `frontend/` : all HTML, CSS, JS (place on your web root)
- `api/` : PHP API endpoints (place at same level as frontend, so that `/api/login.php` works)
- `config.php` : database & settings (place one level above `api/`)
- `sql/database.sql` : import this into MySQL
- `cron/` : cron job scripts

## Local Testing
1. Import `sql/database.sql` into MySQL.
2. Update credentials in `config.php`.
3. From project root, run:  
   `php -S localhost:8000 -t frontend`
4. Open `http://localhost:8000` in browser.

## Production Deployment
1. Upload the entire `netfixpro` folder to your hosting (public_html).
2. Ensure `frontend` is your document root (or move its contents to public_html and place `api/` and `config.php` outside but accessible).
3. Update `config.php` with live DB credentials.
4. Set cron job for `cron/send-reminders.php` if needed.
5. Change WhatsApp number in `assets/js/utils.js` and Google Meet link in `config.php` & `meet.js`.

Admin login: admin@netfixpro.pk / admin123