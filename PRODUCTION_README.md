# 🚗 Duy Thành Phát - Car Rental Website

**Professional Car Rental Management System**  
For: Công ty TNHH Duy Thành Phát  
Domain: https://duythanhphat.vn

---

## 📦 WHAT'S INCLUDED

This is a **complete, production-ready** car rental website with:

### Backend Features
✅ Secure Admin Dashboard with session management  
✅ Car Management (Add/Edit/Delete/Upload images)  
✅ Booking Management (View/Confirm/Update status)  
✅ Site Settings (Company info, contact details)  
✅ User Authentication with bcrypt password hashing  
✅ Audit Logging for security tracking  
✅ PDO database with SQL injection protection  

### Frontend Features
✅ Professional Homepage with company info  
✅ Car Listing with type filtering  
✅ Detailed Car Pages with images & specifications  
✅ Interactive Booking Form with price calculation  
✅ Booking Confirmation Page  
✅ Fully Responsive (Mobile, Tablet, Desktop)  
✅ Bootstrap 5 UI Framework  

### Security Features
✅ HTTPS/SSL enforced  
✅ PDO prepared statements (SQL injection prevention)  
✅ Password hashing with bcrypt  
✅ Session timeout protection  
✅ CSRF token protection  
✅ Input validation & sanitization  
✅ File upload validation  
✅ Error logging (not displayed to users)  

---

## 🗂️ FILE STRUCTURE

```
duythanhphat/
├── public/                    # Public-facing pages
│   ├── index.php             # Homepage
│   ├── cars.php              # Car listing
│   ├── car-details.php       # Car details & booking
│   └── booking-success.php   # Confirmation page
│
├── admin/                    # Admin dashboard (protected)
│   ├── login.php             # Admin login
│   ├── dashboard.php         # Admin dashboard
│   ├── manage-cars.php       # Add/Edit/Delete cars
│   ├── manage-bookings.php   # Manage bookings
│   └── settings.php          # Site settings
│
├── includes/                 # PHP utilities
│   ├── config.php            # 📝 DATABASE CREDENTIALS (UPDATE THIS!)
│   ├── db_connect.php        # PDO database connection
│   ├── admin_auth.php        # Authentication & sessions
│   └── functions.php         # Utility functions
│
├── assets/                   # CSS, JS, Images
│   ├── css/
│   ├── js/
│   └── images/
│
├── uploads/                  # 📝 Car images (must be writable: chmod 755)
├── logs/                     # 📝 Error logs (auto-created)
│
├── config.php                # 🔑 PRODUCTION CONFIG (UPDATE THIS!)
├── database.sql              # Database schema (import this)
├── .htaccess                 # URLs rewriting & security
│
└── Documentation
    ├── README.md              # This file
    ├── 1PANEL_DEPLOYMENT_GUIDE.md  # 1Panel setup instructions
    ├── QUICKSTART.md          # Quick setup steps
    └── FILE_MANIFEST.md       # Complete file listing

```

---

## 🚀 QUICK START FOR 1PANEL HOSTING

### STEP 1: Update Database Credentials
Edit `config.php`:
```php
define('DB_NAME', 'duythanhphat_prod');   // Your database name
define('DB_USER', 'dtp_user');            // Your database user
define('DB_PASS', 'your_password_here');  // Your password
```

### STEP 2: Import Database
1. Log into 1Panel → Databases → duythanhphat_prod
2. Click **SQL Query**
3. Copy all content from `database.sql`
4. Paste and **Execute**

### STEP 3: Upload Files
1. Log into 1Panel → Files
2. Upload all files to document root
3. Set permissions:
   - `uploads/` → 755
   - `logs/` → 755

### STEP 4: Test Installation
1. Visit: https://duythanhphat.vn/
2. Admin panel: https://duythanhphat.vn/admin/login.php
3. Login: admin / admin123

### STEP 5: Change Admin Password
1. Log into admin panel
2. Go to Settings
3. Change password immediately!

✅ **DONE! Your site is live!**

---

## 🔐 DEFAULT CREDENTIALS

| Item | Value |
|---|---|
| Admin Username | admin |
| Admin Password | admin123 |
| Database | duythanhphat_prod |
| Database User | dtp_user |

⚠️ **CHANGE THESE IMMEDIATELY** after first login!

---

## 📋 FULL DEPLOYMENT GUIDE

For detailed 1Panel deployment instructions, see:
### → [`1PANEL_DEPLOYMENT_GUIDE.md`](1PANEL_DEPLOYMENT_GUIDE.md)

This includes:
- Database setup in 1Panel
- File uploading & permissions
- SSL/HTTPS configuration
- Security hardening
- Troubleshooting
- Backup procedures

---

## 🔧 CONFIGURATION

### Database Connection
File: `config.php`

```php
define('DB_HOST', 'localhost');           // MySQL host
define('DB_NAME', 'duythanhphat_prod');   // Database name
define('DB_USER', 'dtp_user');            // Database user
define('DB_PASS', 'password');            // Database password
define('DB_PORT', 3306);                  // MySQL port
```

### Environment Settings
```php
define('APP_ENV', 'production');          // 'production' or 'development'
define('APP_DEBUG', false);               // false in production
define('APP_URL', 'https://duythanhphat.vn');
```

### Upload Settings
```php
define('UPLOAD_DIR', '/uploads');         // Where images are stored
define('MAX_FILE_SIZE', 5242880);         // 5MB max
define('ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif']);
```

---

## 🗄️ DATABASE SCHEMA

### Tables Created:
1. **users** - Admin accounts
2. **cars** - Vehicle inventory
3. **bookings** - Customer rental requests
4. **site_settings** - Company configuration
5. **audit_log** - Security tracking

All tables use:
- ✅ InnoDB engine
- ✅ utf8mb4 character set
- ✅ Indexed columns for performance
- ✅ Foreign keys for referential integrity

---

## 👤 ADMIN FUNCTIONS

### Dashboard
- View total cars, bookings, revenue stats
- Quick access to all admin features

### Manage Cars
- ✅ Add new cars (with image upload)
- ✅ Edit car details
- ✅ Delete inactive cars
- ✅ Set car status (Available/Unavailable/Maintenance)

### Manage Bookings
- ✅ View all customer bookings
- ✅ Update booking status
- ✅ Mark as Completed
- ✅ Cancel bookings

### Site Settings
- ✅ Update company name & logo
- ✅ Set contact phone & email
- ✅ Edit company address
- ✅ Manage homepage banner text

---

## 🌐 PUBLIC WEBSITE

### Homepage (index.php)
- Hero section with CTA
- Featured cars display
- Company description
- Contact information

### Cars Page (cars.php)
- Car listing with filters
- Search by type (4-seat, 7-seat, SUV, Van, Luxury)
- View car details button

### Car Details (car-details.php)
- Full car specifications
- Image gallery
- Daily price display
- Booking form with date picker
- Real-time price calculation

### Booking Form
- Customer name & contact
- Date/time selection
- Automatic price calculation
- Form validation
- Database storage

### Success Page
- Booking confirmation
- Order details summary
- Next steps information

---

## 🔒 SECURITY FEATURES

### Authentication
- ✅ Secure password hashing (bcrypt)
- ✅ Session-based authentication
- ✅ Login attempt limiting
- ✅ Session timeout (1 hour)
- ✅ CSRF token protection

### Database
- ✅ PDO prepared statements
- ✅ SQL injection prevention
- ✅ Input validation
- ✅ Data sanitization

### File Upload
- ✅ File type validation
- ✅ MIME type checking
- ✅ File size limits
- ✅ Renamed uploaded files
- ✅ Stored outside webroot (if possible)

### HTTP/SSL
- ✅ HTTPS enforced
- ✅ Security headers
- ✅ X-Frame-Options (clickjacking prevention)
- ✅ X-Content-Type-Options
- ✅ X-XSS-Protection

---

## 🛠️ MAINTENANCE

### Regular Tasks
- [ ] Monitor `logs/errors.log` for issues
- [ ] Backup database weekly (via 1Panel)
- [ ] Review bookings and confirm status
- [ ] Update car information as needed
- [ ] Monitor disk space (1Panel dashboard)

### Database Backups
In 1Panel:
1. Databases → duythanhphat_prod
2. Click **Backup**
3. Set automatic daily backups

### File Backups
In 1Panel:
1. Files → Your domain folder
2. Right-click → **Backup**
3. Download regularly to your computer

---

## 🐛 TROUBLESHOOTING

### "Database connection refused"
- Check MySQL is running in 1Panel
- Verify credentials in `config.php`
- Ensure database user exists in 1Panel

### "Permission denied" on file upload
- Set `uploads/` permissions to 755
- Ensure web server user owns the directory
- Check disk space is available

### "Page not found" errors
- Verify `.htaccess` is uploaded
- Check `mod_rewrite` is enabled
- Restart Apache in 1Panel

### "Admin login fails"
- Check MySQL is running
- Verify admin user exists in database
- Reset password using debug script

---

## 📞 SUPPORT

For issues visit your 1Panel:
1. **Websites** → Check domain status
2. **Databases** → MySQL health
3. **Logs** → System logs
4. **Terminal** → SSH access (if available)

Contact your hosting provider if:
- MySQL crashed
- Disk full
- File permissions issues
- SSL certificate problems

---

## 📄 LICENSE & USAGE

This system is custom-built for Công ty TNHH Duy Thành Phát.
- ✅ Licensed for production use
- ✅ Includes full source code
- ✅ Modify as needed for your business
- ❌ Do not resell or redistribute

---

## ✅ DEPLOYMENT CHECKLIST

Before going live on 1Panel:
- [ ] Database imported successfully
- [ ] `config.php` updated with credentials
- [ ] File permissions set (uploads: 755)
- [ ] Admin login works
- [ ] Homepage loads without errors
- [ ] Booking form functions
- [ ] SSL/HTTPS active
- [ ] Admin password changed from default
- [ ] Database backups configured
- [ ] Error logging working

---

**Last Updated:** March 2026  
**Version:** 1.0 Production  
**Built with:** PHP 8.2 + MySQL + Bootstrap 5

🎉 **Your car rental website is ready for production!**

