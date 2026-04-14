# ✅ PRODUCTION DEPLOYMENT CHECKLIST FOR 1PANEL

**Công ty TNHH Duy Thành Phát - Car Rental Website**  
**Hosting:** iNET + 1Panel v3.8.22  
**Domain:** duythanhphat.vn  
**IP:** 103.75.185.25

---

## 📋 PRE-DEPLOYMENT VERIFICATION

Print this checklist and complete each item before deploying to production.

### ✅ ENVIRONMENT READINESS
- [ ] Access to 1Panel Control Panel confirmed
- [ ] MySQL/MariaDB running in 1Panel
- [ ] PHP 8.2+ configured
- [ ] mod_rewrite enabled (for .htaccess)
- [ ] SSL Certificate ready (Let's Encrypt or purchased)
- [ ] Domain DNS pointing to server (103.75.185.25)
- [ ] FTP credentials documented
- [ ] Have backup storage solution (external drive, cloud)

### ✅ SOURCE CODE PREPARATION
- [ ] All 20+ files downloaded and organized
- [ ] `config.php` updated with 1Panel credentials:
  - [ ] DB_NAME: `duythanhphat_prod`
  - [ ] DB_USER: `dtp_user` (or your choice)
  - [ ] DB_PASS: Strong password set
  - [ ] DB_HOST: `localhost`
  - [ ] APP_ENV: `production`
  - [ ] APP_DEBUG: `false`
- [ ] `.htaccess` file present
- [ ] `/uploads/` directory exists and is empty
- [ ] `/logs/` directory exists and is empty
- [ ] No development/test files included

---

## 🗄️ DATABASE SETUP (1PANEL)

### STEP 1: Create Database
- [ ] Log into 1Panel → Databases → MySQL
- [ ] Click **Create Database**
- [ ] Database name: `duythanhphat_prod`
- [ ] Character set: `utf8mb4`
- [ ] Click **Create**

### STEP 2: Create Database User
- [ ] In 1Panel, click **Manage Users**
- [ ] Click **Create User**
- [ ] Username: `dtp_user`
- [ ] Password: Set strong password (save it!)
- [ ] Grant all privileges on `duythanhphat_prod`
- [ ] Click **Create**

### STEP 3: Import Database Schema
- [ ] Go to Database: `duythanhphat_prod`
- [ ] Click **SQL Query** or **Import**
- [ ] Copy entire `database.sql` file
- [ ] Paste into 1Panel SQL editor
- [ ] Click **Execute**
- [ ] Verify tables created:
  - [ ] users (should have admin user)
  - [ ] cars (should have 5 sample cars)
  - [ ] bookings (empty initially)
  - [ ] site_settings (company info)
  - [ ] audit_log (empty initially)

### STEP 4: Verify Database Credentials
- [ ] Test connection with phpMyAdmin:
  - [ ] Host: `localhost`
  - [ ] User: `dtp_user`
  - [ ] Pass: Your password
  - [ ] Database: `duythanhphat_prod`
- [ ] Connection successful ✅

---

## 📁 FILE UPLOAD (1PANEL FILE MANAGER)

### STEP 1: Upload Files Structure
- [ ] Log into 1Panel → Files
- [ ] Navigate to document root (usually `/www/duythanhphat`)
- [ ] Create folder structure if needed:

```
Document Root/
├── public/
├── admin/
├── includes/
├── assets/
├── uploads/      ← Empty folder
├── logs/         ← Empty folder
├── config.php
├── database.sql
├── .htaccess
└── [other files]
```

### STEP 2: Upload All Files
- [ ] Upload all PHP files
- [ ] Upload CSS/JS files
- [ ] Upload image assets
- [ ] Upload .htaccess file
- [ ] Verify no upload errors

### STEP 3: Set File Permissions

Use 1Panel Files → Right-click file → Permissions:

| File/Folder | Permission | Notes |
|---|---|---|
| Public files (PHP) | 644 | Readable |
| Directories | 755 | Executable |
| `uploads/` | 755 | **Must be writable!** |
| `logs/` | 755 | **Must be writable!** |
| `config.php` | 644 | Readable by web server |
| `.htaccess` | 644 | Readable |
| `admin/` files | 644 | Readable |

**Verify:**
- [ ] `uploads/` folder is 755
- [ ] `logs/` folder is 755
- [ ] `config.php` is readable
- [ ] `.htaccess` is uploaded and readable

---

## 🔧 CONFIGURATION VERIFICATION

### config.php
- [ ] File exists at: `/config.php` in document root
- [ ] Contains correct database credentials:
  ```php
  define('DB_HOST', 'localhost');
  define('DB_NAME', 'duythanhphat_prod');
  define('DB_USER', 'dtp_user');
  define('DB_PASS', '[YOUR_PASSWORD_HERE]');
  ```
- [ ] Environment set correctly:
  ```php
  define('APP_ENV', 'production');
  define('APP_DEBUG', false);
  ```

### .htaccess
- [ ] File exists in document root
- [ ] Contains mod_rewrite rules
- [ ] Contains security headers
- [ ] Contains HTTPS redirect (if SSL ready)

### Directory Permissions
- [ ] `uploads/` → 755 (checked twice!)
- [ ] `logs/` → 755 (checked twice!)

---

## 🔐 SECURITY HARDENING

### STEP 1: Disable Direct File Access
- [ ] Verify `.htaccess` blocks:
  - `config.php`
  - `database.sql`
  - `.env` (if present)
  - `.log` files

### STEP 2: Enable HTTPS/SSL
- [ ] Go to 1Panel → Websites → Your domain
- [ ] Click **SSL Certificates**
- [ ] Choose **Let's Encrypt** (free)
- [ ] Enable auto-renewal
- [ ] Force HTTPS in `.htaccess`

### STEP 3: Secure Admin Access
- [ ] Admin panel at: `https://duythanhphat.vn/admin/login.php` (HTTPS!)
- [ ] Test login works with credentials: `admin` / `admin123`
- [ ] Immediately change admin password:
  1. Log in to admin panel
  2. Click **Settings**
  3. Change password to something else
  4. Save changes
- [ ] Verify new password works

### STEP 4: Database Security
- [ ] MySQL user `dtp_user` doesn't have admin rights
- [ ] Only has privileges on `duythanhphat_prod`
- [ ] Strong password set (16+ chars, mixed case/numbers/symbols)

### STEP 5: Error Logging
- [ ] `APP_DEBUG` is `false` in `config.php`
- [ ] Errors logged to `/logs/errors.log`, not displayed to users
- [ ] No `phpinfo.php` exposed on server
- [ ] No git `.git/` folder in document root

---

## ✅ FUNCTIONALITY TESTING

### STEP 1: Basic Access
- [ ] Homepage loads: `https://duythanhphat.vn/`
- [ ] No 404 errors
- [ ] No MySQL errors displayed
- [ ] Images load correctly
- [ ] CSS/JS applied (not just plain HTML)

### STEP 2: Car Listing
- [ ] Visit: `https://duythanhphat.vn/cars.php`
- [ ] 5 sample cars display
- [ ] Car filtering works (click "4-seat", "7-seat", etc.)
- [ ] Click "View Details" button

### STEP 3: Car Details & Booking
- [ ] Car details page loads
- [ ] Car image displays
- [ ] Specifications visible
- [ ] Booking form present
- [ ] Date picker works
- [ ] Price calculation updates when date changes
- [ ] Fill form and submit:
  - [ ] Name: Test Name
  - [ ] Phone: 0987654321
  - [ ] Email: test@example.com
  - [ ] Pickup/Dropoff dates selected
  - [ ] Submit
- [ ] Redirects to booking confirmation page
- [ ] Shows "Booking successful" message

### STEP 4: Admin Dashboard
- [ ] Visit: `https://duythanhphat.vn/admin/login.php`
- [ ] Login with: `admin` / `[NEW_PASSWORD]`
- [ ] Redirects to dashboard
- [ ] Dashboard shows:
  - [ ] Total cars count
  - [ ] Total bookings count
  - [ ] Links to manage cars/bookings/settings

### STEP 5: Admin - Manage Cars
- [ ] Click **Manage Cars**
- [ ] Display list of 5 sample cars
- [ ] Click **Edit** on any car
- [ ] Edit form loads with current data
- [ ] Make a change, click Save
- [ ] Returns to list with success message
- [ ] Change appears in list

### STEP 6: Admin - Manage Bookings
- [ ] Click **Manage Bookings**
- [ ] Shows booking from Step 3
- [ ] Status: "Pending"
- [ ] Click **Confirm** or change status
- [ ] Status updates successfully

### STEP 7: Admin - Settings
- [ ] Click **Settings**
- [ ] Edit company name
- [ ] Edit company phone
- [ ] Click **Save**
- [ ] Changes saved successfully
- [ ] Go to homepage, verify updated info

### STEP 8: Admin - Logout
- [ ] Click **Logout** button
- [ ] Redirects to login page
- [ ] Trying to access admin/dashboard.php redirects to login

---

## 🔍 SECURITY & PERFORMANCE VERIFICATION

### Database Connection
- [ ] Verify with test script (delete after):
  ```php
  <?php require 'config.php'; echo 'DB OK'; ?>
  ```

### File Uploads
- [ ] Upload test image in Manage Cars
- [ ] File saves to `/uploads/` without error
- [ ] Image displays on car details page
- [ ] File has correct permissions (644)

### Error Logging
- [ ] Check `/logs/errors.log` exists
- [ ] Is writable by web server
- [ ] Any errors properly logged (not displayed)

### HTTPS/SSL
- [ ] `https://duythanhphat.vn/` works
- [ ] `http://duythanhphat.vn/` redirects to `https://`
- [ ] Browser shows secure lock icon 🔒
- [ ] Certificate valid (not self-signed)

### Performance
- [ ] Homepage loads in < 2 seconds
- [ ] No console errors in browser DevTools
- [ ] No 404 requests for images/CSS/JS
- [ ] Database queries complete quickly

---

## 🔄 BACKUP & RECOVERY

### STEP 1: Database Backup
- [ ] In 1Panel → Databases → `duythanhphat_prod`
- [ ] Click **Backup**
- [ ] Backup created successfully
- [ ] Set automatic daily backups
- [ ] Test restore from backup

### STEP 2: File Backup
- [ ] In 1Panel → Files
- [ ] Right-click domain folder → **Backup**
- [ ] Download to local computer
- [ ] Test extraction of backup

### STEP 3: Recovery Plan
- [ ] Document restore procedure
- [ ] Store backup location
- [ ] Test recovery on test environment

---

## 📊 MONITORING & MAINTENANCE

### STEP 1: Error Monitoring
- [ ] Weekly check of `/logs/errors.log`
- [ ] Address any logged errors
- [ ] Empty log file after review

### STEP 2: Database Monitoring
- [ ] In 1Panel, check database size
- [ ] Ensure space available
- [ ] Delete old test data if needed

### STEP 3: Uptime Monitoring
- [ ] Set up uptime monitoring (optional):
  - Pingdom
  - UptimeRobot
  - Google Analytics
- [ ] Alert if site goes down

---

## 📋 FINAL SIGN-OFF

**Deployment Checklist Complete When:**

All boxes are checked ✅

**Deployed By:** ___________________  
**Date:** ___________________  
**Admin Password Changed:** ✅ Yes / ☐ No  
**Database Backed Up:** ✅ Yes / ☐ No  
**All Tests Passed:** ✅ Yes / ☐ No  

---

## 🎯 POST-DEPLOYMENT TASKS (First Week)

- [ ] Monitor site 24/7 for errors
- [ ] Test all functionality multiple times
- [ ] Monitor `/logs/errors.log` daily
- [ ] Check database backups completed
- [ ] Verify SSL certificate auto-renewal
- [ ] Test on mobile devices
- [ ] Get feedback from company staff
- [ ] Fix any issues immediately
- [ ] Document any customizations

---

## 📞 TROUBLESHOOTING DURING DEPLOYMENT

### "Database connection refused"
```
Solution:
1. Verify MySQL running in 1Panel
2. Check credentials in config.php match 1Panel
3. Test with phpMyAdmin
4. Restart MySQL service
```

### "Permission denied" on file upload
```
Solution:
1. Check uploads folder permissions: chmod 755
2. Verify web server user can write
3. Check disk space available
4. Restart Apache
```

### "404 Not Found" errors
```
Solution:
1. Verify .htaccess uploaded
2. Check mod_rewrite enabled (phpinfo.php)
3. Verify file permissions (644 for files)
4. Check file paths are correct
5. Restart Apache
```

### "Admin login fails"
```
Solution:
1. Verify MySQL running
2. Check admin user in database
3. Verify config.php database credentials
4. Check session permissions
5. Clear browser cookies/cache
```

---

## 🎉 DEPLOYMENT SUCCESS INDICATORS

When site is ready for production:
✅ Homepage loads quickly  
✅ All pages accessible  
✅ Admin login works  
✅ Bookings can be created  
✅ Admin can manage cars/bookings  
✅ HTTPS/SSL working  
✅ No database errors  
✅ No permission errors  
✅ Backups configured  
✅ Error logging working  

**Status: READY FOR PRODUCTION** 🚀

---

**Document Version:** 1.0  
**Last Updated:** March 2026  
**For Support:** Contact iNET/1Panel support or dev-team

