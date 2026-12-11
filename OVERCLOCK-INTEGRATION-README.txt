OVERCLOCK INTEGRATION NOTES

Login URLs:
- Customer: /TechHub-Ecommerce/account_management/login.php
- Administrator: /TechHub-Ecommerce/account_management/admin-login.php

The two login screens use the existing account_management/config.php PDO connection,
which reads the same database/config.php settings as the MySQLi store pages.
Both authenticate against the users table. Customer login rejects admin accounts;
admin login only queries accounts whose role is admin.

The Overclock UI files remain in /overclock(UI)/ because the client and admin pages
share assets, includes, and relative paths. The account_management folder is the
public entry point for authentication; moving the entire UI folder would break
relative paths and duplicate shared assets.

Product navigation:
- Keyboards, Mice, Headsets, Monitors filter the products table by category.
- Components includes PC Cases, Cooling, Memory, and Streaming.
- Deals displays products where old_price is set and greater than price.

Database setup:
- Configure database/config.local.php using database/config.local.php.example.
- The SQL migration database/upgrade_overclock.sql must create store_settings and
  add the delivery columns used by checkout. Run it against ecommerce_db.
- Do not place TiDB credentials in public source files. Rotate any credentials
  previously committed or shared.

Logout behavior:
- Customer logout clears the session and returns to /account_management/login.php.
- Administrator logout clears the session and returns to /account_management/admin-login.php.
- The generic /account_management/logout.php also detects the active role before clearing
  the session and sends the user to the matching login page.
