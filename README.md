# RoadAssist — Live Integration (v2)

This package adds live fuel prices (EPRA) and petrol-station locations (OpenStreetMap) to your existing RoadAssist project, plus a ready-to-use `signup_live.php` page.

## What was added
- `signup_live.php` — enhanced signup page that:
  - stores users into MySQL (`road_assist.users`)
  - displays national pump prices (from EPRA)
  - shows petrol stations on an interactive Leaflet map (from OpenStreetMap via Overpass, data stored in `petrol_stations`)
  - redirects to your existing `dashboard.php` after successful signup
- `config.php` — PDO DB connection (already present)
- `create_tables.sql` + `create_tables.php` — database schema & helper
- `load_stations.php` — imports petrol stations from Overpass API
- `load_fuel_prices.php` — scrapes EPRA pump prices and inserts into DB
- `stations_json.php` — JSON endpoint for the map
- This README with setup steps and XAMPP instructions

## Quick install (Linux / macOS / Windows WSL)
1. Place project into your web server root (e.g., `/var/www/html/roadassist`).
2. Create DB and tables:
   - Option A: Run `php create_tables.php`
   - Option B: Import `create_tables.sql` into MySQL (e.g., using phpMyAdmin)
3. Populate initial data:
   - `php load_stations.php`  (may take a few minutes)
   - `php load_fuel_prices.php`
4. Visit `http://localhost/yourproject/signup_live.php`

## XAMPP local setup (Windows) — step-by-step
1. Download & install XAMPP: https://www.apachefriends.org/index.html
2. Start **Apache** and **MySQL** via XAMPP Control Panel.
3. Copy the project folder into `C:\\xampp\\htdocs\\roadassist`
4. Open phpMyAdmin: `http://localhost/phpmyadmin`
5. Create database:
   - Click **New**, enter `road_assist`, click **Create`
6. Import tables:
   - In phpMyAdmin, open `road_assist`, go to **Import**, choose `create_tables.sql`, then **Go**.
   - Alternatively, open a shell and run:
     ```
     cd C:\\xampp\\htdocs\\roadassist
     php create_tables.php
     ```
7. Populate data:
   - Open a command prompt:
     ```
     cd C:\\xampp\\htdocs\\roadassist
     php load_stations.php
     php load_fuel_prices.php
     ```
   - Note: `load_stations.php` queries the Overpass API and may take several minutes.
8. Open the page:
   - `http://localhost/roadassist/signup_live.php`

## Cron / Task Scheduler
- Linux crontab example:
  ```
  30 2 * * * /usr/bin/php /path/to/project/load_fuel_prices.php >> /var/log/roadass/fuel_prices.log 2>&1
  0 3 * * 0 /usr/bin/php /path/to/project/load_stations.php >> /var/log/roadass/stations.log 2>&1
  ```
- Windows Task Scheduler: schedule `php.exe` with arguments `C:\\xampp\\htdocs\\roadassist\\load_fuel_prices.php` etc.

## Notes & Troubleshooting
- EPRA site HTML can change; if `load_fuel_prices.php` fails, open `https://www.epra.go.ke/pump-prices` and adapt parsing.
- Overpass rate-limits heavy queries; do not run full-country queries too frequently.
- Store DB credentials securely for production (use environment variables).
- If the map looks off, ensure `stations_json.php` is accessible and returns JSON.


## Auto-update (v3) — Nightly automatic updates at midnight

This version includes `auto_update.php` which refreshes both fuel prices and petrol station data and logs output to `logs/update_log.txt`.

### Linux / macOS (cron)
To run nightly at midnight, add to crontab (edit via `crontab -e`):
```
0 0 * * * /usr/bin/php /path/to/your/project/auto_update.php >> /path/to/your/project/logs/auto_cron_run.log 2>&1
```

### Windows (Task Scheduler with XAMPP)
- Create a new basic task in Task Scheduler.
- Trigger: Daily, Recur every 1 day, Start: 00:00.
- Action: Start a program.
  - Program/script: `C:\xampp\php\php.exe`
  - Add arguments: `C:\xampp\htdocs\yourproject\auto_update.php`
  - Start in: `C:\xampp\htdocs\yourproject`
- The script writes logs to `logs/update_log.txt`.

### Manual trigger via dashboard
A manual "Refresh now" button was added to your `dashboard.php` (if present). It POSTs to `trigger_update.php` and displays the result. The manual trigger also logs the run in `logs/update_log.txt`.

Note: Protect `trigger_update.php` with authentication in production if needed.
