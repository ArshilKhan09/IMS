# 📦 Inventory Management System
### Final Year Project — HTML, CSS, PHP, MySQL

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
define('DB_USER', 'root');       // Your MySQL username
define('DB_PASS', '');           // Your MySQL password
define('DB_NAME', 'inventory_db');
```

### 5. Open in browser
Navigate to: `http://localhost/inventory_system/`

---

## 🔐 Default Login Credentials

| Field    | Value                  |
|----------|------------------------|
| Email    | admin@inventory.com    |
| Password | password               |
| Role     | Admin                  |

---

## ✨ Features

| Module              | Features                                              |
|---------------------|-------------------------------------------------------|
| **Dashboard**       | Stats cards, low stock alerts, recent transactions    |
| **Products**        | Add, Edit, Delete, Search, SKU, status management     |
| **Stock**           | Stock In, Stock Out, Adjustment transactions          |
| **Categories**      | Full CRUD with product count                          |
| **Suppliers**       | Full CRUD with contact info                           |
| **Reports**         | Category-wise report, top products, low stock report  |
| **Users (Admin)**   | Add users, reset passwords, role management           |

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
