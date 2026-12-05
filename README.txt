Phone Fusion - PHP/MySQL Orders Integration

1. Put the project folder inside XAMPP htdocs (e.g. htdocs/Phone_Fusion).
2. Put your existing connectdatabase.php in the same folder as save_order.php and orders.php.
3. connectdatabase.php should connect to pf_db on localhost using root and an empty password, and expose a mysqli connection variable named $conn or $con.
4. Run pf_db_order_table.sql in phpMyAdmin.
5. Open http://localhost/Phone_Fusion/index.html. Do not double-click files; PHP needs Apache.
6. Each product in an order is saved as one row in `order`. Table name is wrapped in backticks because ORDER is a SQL keyword.

7. Account/theme page: click the profile icon on the home page. Login redirects to account.html and shows login success; theme changes are saved in localStorage. This is a demo login only, not database-backed authentication.


Special Sale setup: import adp/products_special_sale_upgrade.sql into pf_db for an existing installation. In the admin product form, enter current discounted price and MRP, then tick the Home Page Special Sale checkbox. Only marked mobile products appear in the homepage Special Sale section.


ADMIN-ONLY CATALOGUE UPDATE
- Static products have been removed from data.js. The storefront loads only rows returned by products_api.php from pf_db.products.
- Do not import products_seed.sql if you want products created only through the admin panel.
- If the seed catalogue was already imported, back up the database and run remove_data_js_catalog.sql.
