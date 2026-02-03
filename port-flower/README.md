# LAVENDER - Flower Shop E-Commerce

A PHP/MySQL flower shop web application with modern design, CRUD operations, and security features.

## Features

### Public Site
- **Homepage** - Hero, featured products, reviews
- **Products** - Search, category/price filters
- **Product Detail** - View product with features
- **Cart** - AJAX-powered (login required)
- **Checkout** - Order with delivery info
- **Orders** - Order history and status

### User Authentication
- Modal-based login/registration with AJAX
- Phone validation (10 digits)
- Password hashing with `password_hash()`

### Admin Panel
- **Dashboard** - Statistics overview
- **Categories** - Full CRUD
- **Products** - Full CRUD (image URLs)
- **Orders** - View and update status

### Security
- PDO prepared statements
- XSS prevention (`htmlspecialchars`)
- CSRF token protection
- Role-based access control

## Installation

### Database
```sql
SOURCE /path/to/database/schema.sql;
SOURCE /path/to/database/sample_data.sql;
```

### Configuration
Edit `config/database.php`:
```php
private $host = 'localhost';
private $db_name = 'flower_shop';
private $username = 'root';
private $password = '';
```

### Web Server
Place in web root (e.g., `htdocs/port-flower/`)
Access: `http://localhost/port-flower/public/`

## Credentials

**Admin:**  
URL: `/admin/` | Email: `admin@flowershop.com` | Password: `password`

**User:**  
Email: `user@example.com` | Password: `password`

## Structure
```
port-flower/
├── admin/         # Admin panel (CRUD)
├── assets/css,js  # Stylesheets & scripts
├── config/        # Database config
├── database/      # SQL schema & data
├── includes/      # Shared components
└── public/        # Public pages & API
```

## Tech Stack
- PHP 7.4+, MySQL 5.7+
- HTML5, CSS3, Vanilla JS
- PDO, CSRF tokens, password hashing

## Known Issues
- Images use URL links only (no upload)
- No payment gateway
- Contact form shows success only (no email/DB)

---
© 2024 LAVENDER Flower Shop
