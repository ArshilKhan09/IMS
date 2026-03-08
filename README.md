
# 📦 Inventory Management System

## Final Year Project — HTML, CSS, PHP, MySQL
---
## 🚀 About the Project
The Inventory Management System is a web-based application designed to help businesses efficiently manage their product inventory. It provides a centralized platform to track stock levels, manage suppliers and categories, record every stock movement, and generate insightful reports — all through a clean and modern interface.
This project was developed as a Final Year Undergraduate Project and demonstrates the use of core web technologies including PHP, MySQL, HTML, CSS, and JavaScript to build a fully functional, secure, and user-friendly CRUD application.

---

## 🗂️ Project Structure

```
inventory_system/
├── index.php                  ← Login page (entry point)
├── database.sql               ← Database schema + seed data
├── css/
│   └── style.css              ← Main stylesheet
├── js/
│   └── main.js                ← Shared JavaScript
├── includes/
│   ├── config.php             ← DB connection settings
│   ├── auth.php               ← Session / login helpers
│   ├── functions.php          ← Shared utility functions
│   └── sidebar.php            ← Sidebar navigation partial
├── pages/
│   ├── dashboard.php          ← Dashboard with stats
│   ├── products.php           ← Product management (CRUD)
│   ├── stock.php              ← Stock transactions page
│   ├── categories.php         ← Categories management (CRUD)
│   ├── suppliers.php          ← Suppliers management (CRUD)
│   ├── reports.php            ← Reports & analytics
│   └── users.php              ← User management (admin only)
└── php/
    ├── products_handler.php   ← Products POST handler
    ├── stock_handler.php      ← Stock transactions handler
    └── logout.php             ← Logout handler
```

---

## ⚙️ Setup Instructions

### 1. Requirements
- PHP 7.4+ (or 8.x)
- MySQL 5.7+ (or MariaDB)
- Apache / XAMPP / WAMP / LAMP

### 2. Place project files
Copy the `inventory_system/` folder to your web server root:
- XAMPP: `C:/xampp/htdocs/inventory_system/`
- WAMP: `C:/wamp64/www/inventory_system/`
- Linux: `/var/www/html/inventory_system/`

### 3. Create the database
Open **phpMyAdmin** or MySQL CLI and run:
```sql
SOURCE /path/to/inventory_system/database.sql;
```
Or paste the contents of `database.sql` into phpMyAdmin's SQL tab.

### 4. Configure database credentials
Edit `includes/config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'admin@inventory.com');      
define('DB_PASS', 'admin.123');           
define('DB_NAME', 'inventory_db');
```

### 5. Open in browser
Navigate to: `http://localhost/inventory_system/`

---

## 🔐 Default Login Credentials

| Field    | Value                  |
|----------|------------------------|
| Email    | admin@inventory.com    |
| Password | admin.123               |
| Role     | Admin                  |

---

## ✨ Features

🔐 Authentication & Access Control

    Secure login with bcrypt password hashing
    Role-based access control — Admin and Staff roles
    Session-based authentication on every page
    Admin-only user management panel

📦 Product Management

    Add, Edit, Delete products
    Assign products to categories and suppliers
    Track SKU (Stock Keeping Unit) for each product
    Set minimum stock alert levels
    Mark products as Active / Inactive
    Live search across all products

🔄 Stock Transactions

    Stock In — record incoming inventory
    Stock Out — record outgoing inventory
    Adjustment — manually correct stock levels
    Full transaction history with timestamps
    Prevents stock-out below zero with validation

🗂️ Category Management

    Full CRUD for product categories
    View product count per category

🏭 Supplier Management

    Full CRUD for supplier records
    Store contact info — email, phone, address
    View number of products per supplier

📊 Reports & Analytics

    Total inventory value (MRP vs Cost)
    Potential profit calculation
    Inventory breakdown by category
    Top 10 products by inventory value
    Low stock report
    Stock transaction summary (last 30 days)
    Printable reports

👥 User Management (Admin Only)

    Add new staff or admin users
    Reset user passwords
    Delete users

---

## 🛡️ Security Features
- Password hashing with `password_hash()` (bcrypt)
- Prepared statements (SQL injection prevention)
- Session-based authentication
- Role-based access control (Admin / Staff)
- Input sanitization with `htmlspecialchars()`

---

## 🎨 Tech Stack
- **Frontend**: HTML5, CSS3 (Custom), Vanilla JavaScript
- **Backend**: PHP 8.x
- **Database**: MySQL
- **Fonts**: Google Fonts (Syne + DM Sans)

---

## 👨‍💻 Author
Arshil Khan

GitHub: @ArshilKhan09<br>
LinkedIn: https://www.linkedin.com/in/arshilkhanofficial/<br>
Email: arshilkhan529@gmail.com