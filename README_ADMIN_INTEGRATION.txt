PHONE FUSION — ADMIN + STOREFRONT DATABASE INTEGRATION

FOLDER SETUP
1. Extract this ZIP into C:\xampp\htdocs\p (or your actual XAMPP htdocs project folder).
2. Keep the website files in p\ and admin files in p\adp\.
3. Keep ONE connectdatabase.php in p\ (project root). It must connect to database pf_db and create mysqli variable $conn. Do NOT copy it into adp\. adp\admin_config.php already loads ../connectdatabase.php.
4. Start Apache and MySQL in the XAMPP Control Panel. If MySQL is not Running, the database connection will be refused.

DATABASE SETUP (phpMyAdmin)
1. Open http://localhost/phpmyadmin
2. Select/create database pf_db.
3. Import adp/products_table.sql first (or ensure the products table exists).
4. Do NOT import products_seed.sql if you want an admin-only catalogue.
5. To remove the old seeded catalogue rows already in your database, back up pf_db and run remove_data_js_catalog.sql.
6. Keep your existing order table setup/import unchanged (pf_db_order_table.sql is included).

OPEN
- Storefront: http://localhost/p/home.html
- Product catalogue: http://localhost/p/product.html
- Admin login: http://localhost/p/adp/admin_login.php
- Admin username: admin
- Admin password: Admin@123 (change this in adp/admin_config.php before any real/public deployment)

HOW IT WORKS
- The storefront calls products_api.php to load the products table from MySQL.
- Admin add/edit/delete actions therefore affect the same catalogue shown on the storefront after refresh.
- data.js no longer contains static products and does not fall back to old catalogue data. If the API/database is unavailable, the storefront will show no products until the database connection is fixed.
- This is a local student/demo setup. Do not expose the default admin password or this demo login to the public internet.

TROUBLESHOOTING
- “actively refused” means MySQL is not running or is listening on a different port. Start MySQL first and verify phpMyAdmin opens.
- If your XAMPP folder is C:\xamppp instead of C:\xampp, use the actual installation path; the project still belongs under that installation's htdocs.
- If product API says table not found, import both SQL files in the order listed above.


ADMIN ORDER MANAGEMENT (NEW)
- Open http://localhost/p/adp/admin.php?view=orders after logging in.
- The Orders tab reads order_id, product, price, qty, payment, status, and created_at from the existing `order` table.
- Change a row to Pending, Confirmed, Processing, Shipped, Delivered, or Cancelled, then click Save.
- The change is written to the same `order.status` column that orders.php displays, so refresh the customer Orders page to see the updated status.
- If the order table is missing, import pf_db_order_table.sql into database pf_db.
- Existing schema stores one row per cart item, so a checkout with multiple items may appear as multiple order records. Customer name/address/phone are not shown because those columns are not in the current order table.


SPECIAL SALE (NEW)
1. Import adp/products_special_sale_upgrade.sql in phpMyAdmin after selecting database pf_db. This safely adds original_price and is_special_sale columns to an existing products table.
2. In Admin > Products & Pricing, edit a mobile or add one. Set Current / Discounted Price to the selling price, Original Price / MRP to the crossed-out price, and tick “Show in Home Page Special Sale”.
3. MRP must be higher than the discounted price. Special Sale is only for mobile products.
4. Save. The homepage’s Special Sale section displays only mobiles marked for sale. It shows the original price with a strikethrough, discount percentage, current price, and savings. Refresh home.html to see updates.
5. The current price is the selling price used by cart/payment; original_price is display-only reference MRP. Accessories are not included in the homepage special-sale section.


LATEST UPDATE (logo/login/dashboard):
- Website header logo is centered.
- Customers must login before Buy Now / Place Order; save_order.php also checks the server session.
- Admin dashboard: open adp/admin.php?view=dashboard after admin login.
- Import adp/products_cost_price_upgrade.sql into pf_db to add cost_price to an existing products table.
- Enter each product's purchase/cost price on the product form. Dashboard profit is an estimate and only includes products with cost price > 0.
- Customer login is still demo-mode: any non-empty username/password creates a session, matching the prior project behavior. Set up real credential validation before public deployment.
