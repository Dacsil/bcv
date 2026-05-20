# 🏍️ Bike Concept Vault — PHP + MySQL Version

## Requirements
- PHP 8.0+
- MySQL 5.7+ / MariaDB 10.3+
- Apache / Nginx with mod_rewrite (or PHP built-in server for local dev)

---

## Setup Instructions

### 1. Import the Database
```bash
mysql -u root -p < database.sql
```
Or open **phpMyAdmin** → Import → select `database.sql`

### 2. Configure Database Credentials
Open `config.php` and update:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'bike_concept_vault');
define('DB_USER', 'root');       // ← your MySQL username
define('DB_PASS', '');           // ← your MySQL password
```

### 3. Deploy Files
Copy the entire folder to your web server root, e.g.:
- **XAMPP / WAMP**: `htdocs/bike-concept-vault/`
- **LAMP**: `/var/www/html/bike-concept-vault/`
- **Local PHP server**: run `php -S localhost:8000` inside the folder

### 4. Set Upload Permissions
Make sure the `uploads/` folder is writable:
```bash
chmod 755 uploads/
```

### 5. Open in Browser
```
http://localhost/bike-concept-vault/
```

---

## File Structure
```
bike-concept-vault/
├── index.php       ← Main frontend (dark UI)
├── api.php         ← REST API (all CRUD endpoints)
├── config.php      ← DB credentials & helpers
├── database.sql    ← Schema + sample data
├── uploads/        ← Uploaded bike images (auto-created)
└── README.md
```

## API Endpoints (api.php)
| Method | Params | Action |
|--------|--------|--------|
| GET | `?action=list` | List all bikes |
| GET | `?action=list&category=Pinoy` | Filter by category |
| GET | `?action=list&search=suzuki` | Search by name/brand |
| GET | `?action=get&id=1` | Get single bike |
| POST | `action=create` (multipart) | Create new bike |
| POST | `action=update` (multipart) | Update existing bike |
| POST | `action=delete` (JSON `{id}`) | Delete bike |

## Features
- ✅ Full CRUD with MySQL persistence
- ✅ Image upload (PNG/JPG/WEBP, max 5 MB)
- ✅ Dynamic color variant management
- ✅ Category filtering (Pinoy, Indo, Malay, Thai, Vans)
- ✅ Search by name or brand
- ✅ Swipe / arrow navigation
- ✅ Color thumbnail preview with glow effect
- ✅ Delete confirmation modal
- ✅ Responsive dark futuristic UI
