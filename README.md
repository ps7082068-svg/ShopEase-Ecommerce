# ShopEase — PHP & MySQL E-commerce Website

A beginner-friendly Amazon-inspired shopping website built using **HTML, CSS, JavaScript, PHP and MySQL**. This is a learning/demo project, not a production marketplace.

## Features

- User registration and login with hashed passwords
- Logout
- User dashboard with account details
- Product catalogue with categories
- Search products by name or description
- Product detail pages
- Session-based shopping cart
- Add, remove and update cart quantities
- Responsive navigation bar and mobile-friendly layout
- Prepared SQL statements, output escaping and CSRF tokens for forms

## Requirements

- XAMPP (Apache + MySQL/MariaDB)
- PHP 8.0 or newer
- MySQL / MariaDB
- Web browser

## Installation on Windows with XAMPP

1. Extract the `ShopEase_Ecommerce` folder.
2. Copy it into your XAMPP web directory, usually `C:\\xampp\\htdocs\\`.
3. Start **Apache** and **MySQL** from the XAMPP Control Panel.
4. Open phpMyAdmin: `http://localhost/phpmyadmin`.
5. Choose **Import**, select the included `database.sql` file and run the import.
   - The SQL file creates the `shopease` database, tables, categories and sample products.
6. Open `config/database.php` and confirm the database settings:
   - Host: `127.0.0.1`
   - Port: `3307` (change to `3306` if your MySQL uses the default port)
   - Database: `shopease`
   - Username: `root`
   - Password: blank by default in a standard local XAMPP setup
7. Visit `http://localhost/ShopEase_Ecommerce/`.

## How to test

1. Open **Register** and create an account.
2. Log in using that email and password.
3. Browse categories or search for a product.
4. Open a product and add it to the cart.
5. Update quantities or remove products from the cart.
6. Open **My Account** to view the dashboard.
7. Use **Logout** to end the session.

## Project structure

```text
ShopEase_Ecommerce/
├── assets/
│   ├── css/style.css
│   └── js/app.js
├── config/
│   └── database.php
├── includes/
│   ├── functions.php
│   ├── header.php
│   └── footer.php
├── cart.php
├── cart_action.php
├── dashboard.php
├── database.sql
├── index.php
├── login.php
├── logout.php
├── product.php
├── register.php
└── README.md
```

## Important notes

- The checkout button is a demonstration only. It does not process orders or payments.
- Product images are loaded from Unsplash URLs and therefore need an internet connection. You can replace the URLs in the `products` table with your own image paths.
- This project is intended for local learning. Before public deployment, add production-grade configuration, HTTPS, rate limiting, stronger session/cookie settings, order processing, payment integration, logging, and additional validation.
- Never use a real payment card or sensitive personal information in this demo.
