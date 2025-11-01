Final Roadside Assistant integrated package
Files have been merged. Key notes:
- Sidebar included as sidebar.php and injected into main pages.
- Auto-logout on inactivity after 15 seconds implemented in sidebar.php. Hovering the sidebar pauses timer.
- Images are taken from uploaded zips and placed into images/ folder.
- Mechanics SQL: kenya_mechanics_inserts.sql included at project root.
- Edit config.php to set DB and SMTP credentials.
Deployment:
1. Place this folder into your web server root.
2. Import kenya_mechanics_inserts.sql into the 'roadside' database (after creating DB and tables).
3. Ensure PHP extensions: pdo_mysql, gd, mbstring, openssl.
4. Visit login.php to start.
