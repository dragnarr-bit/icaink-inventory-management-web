# ICA Ink

ICA Ink is a PHP and MySQL admin app for managing print products, product types, staff accounts, and customer orders.

## Requirements

- XAMPP with Apache, MySQL/MariaDB, and PHP
- PHP `mysqli`, PDO MySQL, and GD extensions
- A modern browser with internet access for Chart.js and Google Fonts loaded from CDNs

## Local setup

1. Copy or clone this project into `C:\xampp\htdocs\IcaInk`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Open phpMyAdmin at `http://localhost/phpmyadmin` and create a database named `icaink_db`.
4. Select `icaink_db`, choose **Import**, and import `icaink_db.sql`.
5. Check the database connection values in `config/config.php` and the class files under `classes/`. The defaults are `localhost`, user `root`, an empty password, and database `icaink_db`.
6. Visit `http://localhost/IcaInk/`.

The included SQL file creates and seeds the user, product, product type, order, and order item tables. A seeded account can be used for local setup: `shutofukushima@email.com` with password `1`.

## Main areas

- **Overview** — order totals and a monthly order chart
- **Orders** — create orders, add products, and mark orders complete
- **Settings → Users** — manage staff accounts and access levels
- **Settings → Products** — manage products, images, and product types

Product images are stored in `img/`. Uploaded images use PHP GD to resize the image before saving.
