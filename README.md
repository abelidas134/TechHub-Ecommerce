# TechHub E-Commerce

# Run locally
Start Apache in XAMPP and open `http://localhost/TechHub-Ecommerce/checkout.html`. Purchases are written to `purchases/purchases.json` through the PHP endpoint; browser local storage is used only for the cart.

# Features
- Select cart items and adjust quantities with a live total.
- Shipping form with browser validation.
- Cash on delivery and simulated GCash payment.
- Purchases appended to the shared JSON file and shown in recent order history.
- Payment dashboard with revenue summaries, transaction details, payment-method counts, and CSV export.

# Required files
- `checkout.html` and `payments.html` contain the pages and their functionality.
- `README.md` documents how to run the demo.
- `save-purchase/save-purchase.php` validates purchases and reads/writes `purchases/purchases.json`.
- `purchases/purchases.json` stores purchase records for both pages.
- `purchases/.htaccess` blocks direct web access to the JSON file.

# Demonstrator
- This system is a demonstrator / groundwork build, so certain features are fixed to preserve present-state functionality.
- The products currently used in the system (Poco X8 Pro and Poco X8 Pro Max) exist only for function validation and testing; they are not final catalog data.
