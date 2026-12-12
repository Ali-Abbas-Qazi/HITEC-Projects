# GameLap Store: Database-Driven E-Commerce Site

**Course:** Database Systems (lab semester project and theory CCP), Semester 4 (Spring 2026) · **Stack:** PHP, MySQL (MariaDB), HTML, CSS, JavaScript · **Built with:** Talal

An online store for gaming laptops, built on a relational database designed from scratch. Customers browse products, add them to a cart and place orders. An admin panel manages products, orders and customers.

The database design was the lab semester project, and the working web application was the theory course's Complex Computing Problem.

## Database

Seven tables normalized to 3NF: `brands`, `categories`, `products`, `customers`, `orders`, `order_items` and `payments`. The pages use multi-table `JOIN`s and aggregates (`GROUP_CONCAT`, `COUNT`, `SUM`, `COALESCE`), and order placement inserts into four tables in one flow.

![ER diagram](docs/er_diagram.png)

## Features

- Product catalog and featured laptops, pulled from the database with joins
- Shopping cart kept in the browser (localStorage)
- Checkout handled server-side with prepared statements, which protects against SQL injection
- Order tracking page for customers
- Admin dashboard: orders, total revenue, today's orders and pending counts, with status updates and deletion
- Admin product management (create, read, update, delete) and a customer list with order history

## Run it locally

1. Install [XAMPP](https://www.apachefriends.org/download.html) and start **Apache** and **MySQL**.
2. Copy this folder into `htdocs` (for example `C:\xampp\htdocs\gamelap_store`).
3. Open phpMyAdmin (`http://localhost/phpmyadmin`) and import `schema.sql`. It creates the `laptop_store` database with sample data.
4. Visit `http://localhost/gamelap_store/`.

Database settings are in `config.php` (XAMPP defaults: user `root`, no password).

## Known limitations

This is a local coursework demo, not a production site. The admin login is hardcoded (`admin` / `admin123`) with no hashing, rate limiting or CSRF tokens, and the database runs as `root`. Before any real deployment those would need to change to hashed credentials in the database, a least-privilege database user and session hardening.

## Files

| Path | What it is |
|---|---|
| `*.php`, `includes/` | Storefront, checkout, order processing and admin pages |
| `schema.sql` | Database schema (DDL) and seed data |
| `style.css` | Site styling |
| `docs/er_diagram.png` | Entity-relationship diagram |
| `docs/order_payment_flow.png` | Order and payment flow diagram |
| `docs/DBS_Lab_Project_Report.pdf` | Lab report: schema design, normalization from UNF to 3NF, SQL and results |
| `docs/DBS_CCP_Report.pdf` | CCP report for the web application |
