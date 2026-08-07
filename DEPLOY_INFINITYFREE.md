InfinityFree deployment steps (production checklist)

1) Create hosting account and domain
- Log in to InfinityFree client area.
- Create a hosting account.
- Use a free subdomain or connect your custom domain.

2) Create MySQL database
- Open Control Panel -> MySQL Databases.
- Create one database and one database user.
- Copy these values exactly:
  - MySQL Host Name (example: sql201.epizy.com)
  - Database Name (example: epiz_12345678_bgp)
  - Username (example: epiz_12345678)
  - Password

3) Configure app secrets
- Open db_config.php.
- Set real values for:
  - DB_HOST
  - DB_NAME
  - DB_USER
  - DB_PASS
- Set ADMIN_KEY to a long random value.
- Keep placeholders out. If placeholders remain, RSVP endpoints now return a setup error intentionally.

4) Upload to htdocs
- Upload all project files to htdocs, including:
  - index.html
  - rsvp.php
  - rsvp_admin.php
  - db_config.php
  - .htaccess

5) Verify homepage and RSVP API
- Open your site homepage.
- Submit a test RSVP.
- Expected result: "Thank you. Your RSVP has been saved."

6) Open admin dashboard
- Visit:
  - /rsvp_admin.php?key=YOUR_ADMIN_KEY
- Example:
  - https://yourdomain.infinityfreeapp.com/rsvp_admin.php?key=YOUR_ADMIN_KEY

7) Troubleshoot quickly
- If RSVP submission fails:
  - Recheck DB_HOST, DB_NAME, DB_USER, DB_PASS in db_config.php.
  - Confirm the DB user is assigned to the same database.
  - Confirm files are in htdocs.
- If admin page says "Forbidden":
  - The ?key= value does not match ADMIN_KEY.
- If admin/API says server not configured:
  - A placeholder value is still present in db_config.php.

Security notes
- .htaccess disables directory listing and blocks direct web access to db_config.php.
- Keep db_config.php and ADMIN_KEY private.
- Rotate ADMIN_KEY if it is shared accidentally.
