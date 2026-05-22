# MediSync Setup Instructions

## Prerequisites

- **XAMPP** (or WAMP/LAMP) with Apache, PHP 8.0+, MySQL
- Web browser (Chrome recommended)
- phpMyAdmin (included with XAMPP)

## Installation Steps

### 1. Copy Project Files

Copy the entire `medisync` folder to your web server directory:

```
C:\xampp\htdocs\medisync
```

### 2. Create Database

1. Start **Apache** and **MySQL** from XAMPP Control Panel
2. Open **phpMyAdmin**: http://localhost/phpmyadmin
3. Click **Import** → Choose `database/medisync.sql` → Click **Go**

Alternatively via command line:

```bash
mysql -u root -p < database/medisync.sql
```

### 3. Configure Database Connection

Edit `config/database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'medisync');
define('DB_USER', 'root');
define('DB_PASS', '');  // Your MySQL password
define('APP_URL', 'http://localhost/medisync');
```

### 4. Set Upload Permissions

Ensure these folders are writable by Apache:

- `assets/uploads/profiles/`
- `assets/uploads/reports/`
- `assets/uploads/prescriptions/`

On Windows with XAMPP, this usually works by default.

### 5. Optional API Keys

**OpenWeatherMap** (health weather alerts on home page):

1. Register at https://openweathermap.org/api
2. Add key in `config/database.php`:
   ```php
   define('OPENWEATHER_API_KEY', 'your_api_key_here');
   ```

**Google Maps:** The home page uses embedded Google Maps (no API key required).

### 6. Access the Application

| Page | URL |
|------|-----|
| Home | http://localhost/medisync/ |
| Login | http://localhost/medisync/auth/login.php |
| Admin | http://localhost/medisync/admin/ |

## Troubleshooting

| Issue | Solution |
|-------|----------|
| Database connection failed | Verify MySQL is running and credentials in `config/database.php` |
| CSS/JS not loading | Check `APP_URL` matches your actual folder path |
| Upload fails | Check folder permissions and file size (max 5MB) |
| Blank page / PHP errors | Enable errors in `php.ini`: `display_errors = On` |


```
