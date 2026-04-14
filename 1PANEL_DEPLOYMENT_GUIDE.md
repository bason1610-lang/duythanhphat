# 🚀 PRODUCTION DEPLOYMENT GUIDE FOR 1PANEL (iNET Hosting)

**Website:** Công ty TNHH Duy Thành Phát (duythanhphat.vn)  
**Hosting:** iNET Cloud Hosting + 1Panel v3.8.22  
**Tech Stack:** PHP 8.2 + MySQL/MariaDB  
**Domain IP:** 103.75.185.25

---

## 📋 PRE-DEPLOYMENT CHECKLIST

Before you start, ensure you have:
- [ ] Access to 1Panel Control Panel
- [ ] MySQL database credentials from 1Panel
- [ ] FTP or File Manager access
- [ ] SSH access (optional but recommended)
- [ ] All source files ready for upload
- [ ] Domain already pointed to server (DNS configured)

---

## STEP 1️⃣: CREATE DATABASE IN 1PANEL

### 1.1 Access 1Panel MySQL Management
1. Log into **1Panel Control Panel** → Dashboard
2. Navigate to **Databases** → **MySQL**
3. Click **Create Database**

### 1.2 Create Production Database
- **Database Name:** `duythanhphat_prod`
- **Character Set:** `utf8mb4`
- **Collation:** `utf8mb4_unicode_ci`
- Click **Create**

### 1.3 Create Database User
1. Click **Manage Users** or **Create User**
2. **Username:** `dtp_user` (or your choice)
3. **Password:** Set a strong password (save it!)
4. **Permissions:** Select `duythanhphat_prod` and grant all privileges
5. Click **Create**

📝 **Save these credentials:**
```
Database: duythanhphat_prod
User: dtp_user
Password: [YOUR_PASSWORD]
Host: localhost
Port: 3306
```

---

## STEP 2️⃣: IMPORT DATABASE SCHEMA

### 2.1 Via 1Panel Web Interface
1. In 1Panel, go to **Databases** → **duythanhphat_prod**
2. Click **Import** or **SQL Query**
3. Copy entire content from `database.sql` file
4. Paste into the SQL query box
5. Click **Execute** or **Import**
6. Verify: You should see tables: `users`, `cars`, `bookings`, `site_settings`, `audit_log`

### 2.2 Verify Database Created
1. Click on `duythanhphat_prod` database
2. Verify tables created:
   - ✅ users
   - ✅ cars
   - ✅ bookings
   - ✅ site_settings
   - ✅ audit_log

---

## STEP 3️⃣: PREPARE SOURCE FILES

### 3.1 Update config.php
Edit `config.php` with your 1Panel database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'duythanhphat_prod');
define('DB_USER', 'dtp_user');              // ← Update
define('DB_PASS', 'your_password_here');   // ← Update with Step 1.3 password
```

### 3.2 Directory Structure
Ensure your files are organized:

```
duythanhphat/
├── public/
│   ├── index.php
│   ├── cars.php
│   ├── car-details.php
│   └── booking-success.php
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── manage-cars.php
│   ├── manage-bookings.php
│   └── settings.php
├── includes/
│   ├── config.php
│   ├── db_connect.php
│   ├── admin_auth.php
│   └── functions.php
├── assets/
│   ├── css/
│   ├── js/
│   └── images/
├── uploads/
│   └── (empty - will store car images)
├── logs/
│   └── (empty - will store error logs)
├── .htaccess
├── config.php
├── database.sql
└── README.md
```

---

## STEP 4️⃣: UPLOAD FILES TO 1PANEL

### 4.1 Via 1Panel File Manager
1. Log into 1Panel → **Files**
2. Navigate to your domain's document root (usually `/www/duythanhphat` or `/public_html`)
3. Upload all files **except** `.git`, `node_modules`, `*.log`

### 4.2 Via FTP (Alternative)
```
Host: 103.75.185.25 (or your 1Panel IP)
Username: FTP user from 1Panel
Password: FTP password from 1Panel
Directory: /www/duythanhphat/ or /public_html/
```

Upload all files to the document root.

### 4.3 Set File Permissions
1. **Back to 1Panel Files**
2. Find each directory → **Right-click** → **Permissions**

| File/Folder | Permissions | Notes |
|---|---|---|
| `config.php` | 644 | Readable by web server |
| `includes/` | 755 | Executable (PHP files) |
| `uploads/` | 755 | **Writable for images** |
| `logs/` | 755 | **Writable for error logs** |
| `admin/` | 755 | Executable |
| `.htaccess` | 644 | Readable |

**⚠️ Critical:** `uploads/` and `logs/` must be **writable** (755 or 777)

---

## STEP 5️⃣: CONFIGURE .HTACCESS FOR CLEAN URLS

### 5.1 Create/Update `.htaccess`
Create file `.htaccess` in document root:

```apache
# Enable mod_rewrite
<IfModule mod_rewrite.c>
    RewriteEngine On
    RewriteBase /

    # Prevent access to hidden files and directories
    RewriteRule "^\." - [F]

    # Redirect non-www to www (optional)
    # RewriteCond %{HTTP_HOST} !^www\.
    # RewriteRule ^(.*)$ https://www.%{HTTP_HOST}/$1 [R=301,L]

    # Force HTTPS (recommended for production)
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]

    # Unless file or directory exists, route to index.php
    RewriteCond %{REQUEST_FILENAME} !-f
    RewriteCond %{REQUEST_FILENAME} !-d
    RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
</IfModule>

# Security headers
<IfModule mod_headers.c>
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-XSS-Protection "1; mode=block"
</IfModule>

# Disable access to sensitive files
<FilesMatch "\.config\.php$|database\.sql|\.env|\.htaccess$">
    Order Allow,Deny
    Deny from all
</FilesMatch>

# Set PHP memory limit and timeout
php_value memory_limit 256M
php_value max_execution_time 300
php_value upload_max_filesize 50M
php_value post_max_size 50M
```

---

## STEP 6️⃣: VERIFY INSTALLATION

### 6.1 Check PHP Configuration
Create temporary file `phpinfo.php` in document root:

```php
<?php
phpinfo();
?>
```

Access: `https://duythanhphat.vn/phpinfo.php`

Verify:
- ✅ PHP Version: 8.2.x
- ✅ PDO MySQL: Enabled
- ✅ Mod Rewrite: Enabled

**Delete `phpinfo.php` after verification!**

### 6.2 Test Database Connection
Create `test_db.php`:

```php
<?php
require_once 'config.php';

try {
    $result = $pdo->query("SELECT 1");
    echo "✅ Database connection successful!";
    echo "<br>Database: " . DB_NAME;
    echo "<br>User: " . DB_USER;
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
```

Access: `https://duythanhphat.vn/test_db.php`

**Delete `test_db.php` after verification!**

### 6.3 Test Admin Login
1. Visit: `https://duythanhphat.vn/admin/login.php`
2. Login with:
   - **Username:** admin
   - **Password:** admin123

✅ Should redirect to dashboard

### 6.4 Test Homepage
Visit: `https://duythanhphat.vn/`

Should load successfully with no errors.

---

## STEP 7️⃣: SECURE THE INSTALLATION

### 7.1 Protect config.php
Ensure `config.php` contains:
```php
define('APP_ENV', 'production');
define('APP_DEBUG', false);
```

### 7.2 Create .htaccess in root (prevent direct access to sensitive files)
```apache
<FilesMatch "^config\.php$|database\.sql$|.*\.log$">
    Order Allow,Deny
    Deny from all
</FilesMatch>
```

### 7.3 Set Up Error Logging
In `config.php`, ensure:
```php
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors publicly
ini_set('log_errors', 1);
ini_set('error_log', BASE_DIR . '/logs/errors.log');
```

### 7.4 Change Admin Password Immediately
1. Log into admin panel
2. Go to **Settings** or **Admin Management**
3. Change password from `admin123` to a strong password
4. Update database credentials regularly

---

## STEP 8️⃣: SSL/HTTPS SETUP (CRITICAL)

### 8.1 Enable SSL in 1Panel
1. **Websites** → Your domain
2. Click **SSL Certificates**
3. Choose:
   - **Let's Encrypt** (Free, automatic renewal)
   - **Custom SSL** (If you have your own cert)
4. Configure auto-renewal

### 8.2 Force HTTPS
Your `.htaccess` already includes:
```apache
RewriteCond %{HTTPS} off
RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
```

---

## STEP 9️⃣: BACKUP & MAINTENANCE

### 9.1 Database Backups
In 1Panel:
1. **Databases** → `duythanhphat_prod`
2. Click **Backup** or **Export**
3. Set auto-backup (Daily recommended)

### 9.2 File Backups
1. **Files** → Right-click folder → **Backup**
2. Or use FTP to regularly download files

### 9.3 Monitor Logs
Watch for errors in:
- `/logs/errors.log`
- 1Panel System Logs

---

## 🔟 TROUBLESHOOTING

### Issue: "Database connection refused"
**Solution:**
1. Verify DB credentials in `config.php`
2. Check 1Panel → Databases → Verify user exists
3. Ensure user has privileges on `duythanhphat_prod`

### Issue: "Permission denied" on uploads
**Solution:**
1. Go to 1Panel Files
2. Select `uploads/` folder
3. Right-click → **Permissions**
4. Set to **755** or **777**

### Issue: "File not found" on admin pages
**Solution:**
1. Verify `.htaccess` is uploaded
2. Check `mod_rewrite` is enabled: `phpinfo.php` → look for "Loaded Modules"
3. Restart Apache in 1Panel

### Issue: "Class 'PDO' not found"
**Solution:**
1. Check PHP version in phpinfo.php
2. Ensure PDO MySQL is enabled
3. Contact 1Panel support if missing

---

## 🔐 PRODUCTION SECURITY CHECKLIST

Before going live:
- [ ] Database user password is strong (16+ characters, mixed case/numbers/symbols)
- [ ] `config.php` has production credentials
- [ ] `APP_ENV` set to `production`
- [ ] `APP_DEBUG` set to `false`
- [ ] Admin password changed from default
- [ ] SSL/HTTPS enabled
- [ ] `.htaccess` protects sensitive files
- [ ] Uploads folder permissions set to 755
- [ ] Error logging configured (not displayed publicly)
- [ ] Database backups automated
- [ ] File backups configured
- [ ] Firewall/DDoS protection enabled (if available)

---

## 📞 QUICK REFERENCE

| Item | Value |
|---|---|
| Domain | duythanhphat.vn |
| Server IP | 103.75.185.25 |
| Database | duythanhphat_prod |
| DB User | dtp_user |
| Admin URL | https://duythanhphat.vn/admin/login.php |
| Admin User | admin |
| Admin Pass | (change from admin123) |
| Document Root | /www/duythanhphat or /public_html |
| PHP Version | 8.2+ |

---

## ✅ DEPLOYMENT COMPLETE!

Once all steps are completed:
1. ✅ Database is imported and configured
2. ✅ Files are uploaded with correct permissions
3. ✅ Config is updated with credentials
4. ✅ SSL is enabled
5. ✅ Admin panel is accessible
6. ✅ Homepage loads correctly
7. ✅ Bookings can be created and saved

**Your car rental website is live!** 🎉

---

**Need help?** Check logs in 1Panel or contact support at admin@duythanhphat.vn

