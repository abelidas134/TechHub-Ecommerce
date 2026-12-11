# TechHub E-Commerce

A PHP and MySQL/TiDB e-commerce web application deployed with Apache and Docker on Render.

## Live Demo & Repository
- **Live URL:** [https://techstore-lc3r.onrender.com](https://techstore-lc3r.onrender.com/overclock(UI)/admin/reviews.php)
- **Repository:** (https://github.com/abelidas134/TechHub-Ecommerce.git)

## Project Structure
- `account_management/` — Login, registration, profile, and password recovery
- `public_catalog/` & `shopping/` — Product browsing, product details, and shopping cart
- `checkout_payment/` & `order_management/` — Checkout, payment handling, and order history
- `inventory_admin/` & `admin_dashboard/` — Inventory and store administration
- `wishlist_reviews/` — Wishlists and product reviews
- `database/` & `ecommerce_db.sql` — Database connection files, SQL schema, and setup notes (`TIDB-SETUP.txt`)
- `docker/` & `Dockerfile` — Apache and Render container configuration

## Local Setup Instructions
1. **Clone the repository** into your local server directory (e.g., `htdocs/TechHub-Ecommerce`).
2. **Create the database & import schema:**
   - Create a MySQL/TiDB database and import `ecommerce_db.sql`.
3. **Configure database settings:**
   - Copy `database/config.local.php.example` (or check `database/config.php` and `database/connection.php`) and set your local host, database name, username, and password.
4. **Run the app:**

## Render Deployment Notes
- Built using `Dockerfile` and `docker/render-entrypoint.sh`.
- Environment variables for database connection are configured in the Render Dashboard rather than hardcoded in Git.

