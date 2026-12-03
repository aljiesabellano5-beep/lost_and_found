LOST AND FOUND MANAGEMENT SYSTEM (PHP + MySQL)

HOW TO RUN (XAMPP / WAMP / Laragon)
1. Copy the "lost_and_found" folder into htdocs (XAMPP) or www (WAMP).
2. Start Apache and MySQL.
3. Open http://localhost/phpmyadmin, click "Import", choose database.sql, click Go.
4. If your MySQL has a password, edit config.php.
5. Open http://localhost/lost_and_found/

FILES
config.php        database connection and small helper functions
header.php        top of every page (sidebar)     footer.php  bottom of every page
style.css         all styling
index.php         Dashboard
users.php         list users          user_form.php (add/edit)   user_view.php   user_delete.php
items.php         list lost items     item_form.php (add/edit)   item_view.php   item_delete.php
claims.php        list claims         claim_form.php (add/edit)  claim_view.php  claim_delete.php
database.sql      creates the database, tables, and sample data
