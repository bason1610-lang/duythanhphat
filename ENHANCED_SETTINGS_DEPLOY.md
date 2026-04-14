# Enhanced Admin Settings Panel - Deployment Guide 🚀

Complete guide to deploy the new professional admin settings panel on 1Panel hosting.

---

## STEP 1: Execute Database Upgrade Script ⚙️

The database needs 15 new columns to support the enhanced admin panel.

### Option A: Via 1Panel Web Interface (Recommended)

1. **Login to 1Panel Control Panel**
   - URL: http://103.75.185.25:7200
   - Username/Password: Your 1Panel credentials

2. **Navigate to MySQL Manager**
   - Go to **Services** → **MySQL** (or Database Manager)
   - Or follow path: **Container** → **MySQL**

3. **Select Your Database**
   - Database: `culk1ykkhosting_duythanhphat`

4. **Access SQL Query Tool**
   - Look for **"SQL Editor"** or **"Query"** button
   - Or click **"Exec SQL"** tab

5. **Copy and Execute SQL Query**
   ```sql
   ALTER TABLE `site_settings` ADD COLUMN `facebook_url` VARCHAR(255) DEFAULT '' AFTER `website`;
   ALTER TABLE `site_settings` ADD COLUMN `instagram_url` VARCHAR(255) DEFAULT '' AFTER `facebook_url`;
   ALTER TABLE `site_settings` ADD COLUMN `twitter_url` VARCHAR(255) DEFAULT '' AFTER `instagram_url`;
   ALTER TABLE `site_settings` ADD COLUMN `linkedin_url` VARCHAR(255) DEFAULT '' AFTER `twitter_url`;
   ALTER TABLE `site_settings` ADD COLUMN `youtube_url` VARCHAR(255) DEFAULT '' AFTER `linkedin_url`;
   ALTER TABLE `site_settings` ADD COLUMN `zalo_url` VARCHAR(255) DEFAULT '' AFTER `youtube_url`;
   ALTER TABLE `site_settings` ADD COLUMN `primary_color` VARCHAR(7) DEFAULT '#667eea' AFTER `favicon_url`;
   ALTER TABLE `site_settings` ADD COLUMN `secondary_color` VARCHAR(7) DEFAULT '#764ba2' AFTER `primary_color`;
   ALTER TABLE `site_settings` ADD COLUMN `meta_description` VARCHAR(160) DEFAULT '' AFTER `secondary_color`;
   ALTER TABLE `site_settings` ADD COLUMN `meta_keywords` VARCHAR(255) DEFAULT '' AFTER `meta_description`;
   ALTER TABLE `site_settings` ADD COLUMN `contact_hours` VARCHAR(100) DEFAULT '8:00 - 20:00' AFTER `meta_keywords`;
   ALTER TABLE `site_settings` ADD COLUMN `working_days` VARCHAR(100) DEFAULT 'Thứ 2 - Chủ nhật' AFTER `contact_hours`;
   ALTER TABLE `site_settings` ADD COLUMN `footer_text` LONGTEXT DEFAULT '' AFTER `working_days`;
   ALTER TABLE `site_settings` ADD COLUMN `footer_copyright` VARCHAR(255) DEFAULT 'Công ty TNHH Duy Thành Phát' AFTER `footer_text`;
   ```

6. **Click Execute / Run Query**
   - Wait for success message: "Query executed successfully"
   - ✅ Database is now upgraded!

### Option B: Via phpMyAdmin (If Available)

1. Go to phpMyAdmin in 1Panel
2. Select database: `culk1ykkhosting_duythanhphat`
3. Click **SQL** tab at top
4. Paste the SQL query from above
5. Click **Go** to execute

### Option C: Via File Upload (File Manager in 1Panel)

1. Upload `upgrade_db.sql` file to your hosting
2. Use 1Panel's file manager to navigate and execute
3. Or use terminal if you have SSH access

---

## STEP 2: Upload New Settings File 📤

Replace the old settings.php with the enhanced version.

### File to Upload
```
LOCAL:  c:\xampp\htdocs\duythanhphat\admin\settings_enhanced.php
UPLOAD: /admin/settings.php  (on server - overwrite existing)
```

### Upload Methods

**Method A: Via 1Panel File Manager**
1. Login to 1Panel
2. Go to **File Manager** → Navigate to `/admin/` folder
3. Upload `admin/settings_enhanced.php` file
4. Rename to `settings.php` (replacing old version)
5. Make sure permissions are `644` (readable)

**Method B: Via FTP Client**
1. Connect to your hosting via FTP
2. Navigate to `/public_html/admin/` or `/admin/` folder
3. Upload `admin/settings_enhanced.php`
4. Rename/overwrite existing `settings.php`

**Method C: Via SSH (If Terminal Available)**
```bash
# Connect via SSH
ssh user@103.75.185.25

# Navigate to admin folder
cd /path/to/public_html/admin

# Remove old file and upload new one
rm settings.php
# (Then upload admin/settings_enhanced.php)
mv settings_enhanced.php settings.php
chmod 644 settings.php
```

---

## STEP 3: Update Admin Dashboard Link 🔗

Update the dashboard to link to the new settings page.

### File to Edit on Server
**File:** `/admin/dashboard.php`

**Find this line (around line 100-150):**
```php
<a href="settings.php" class="...">
```

**Should already work** - the link automatically points to `settings.php`

If the link doesn't exist, add this button in the dashboard:
```html
<a href="settings.php" class="btn btn-primary">
    <i class="bi bi-gear"></i> Cài đặt
</a>
```

---

## STEP 4: Verify Installation ✅

### Test 1: Check Database Columns

1. Go to 1Panel → MySQL
2. Select database: `culk1ykkhosting_duythanhphat`
3. Look at `site_settings` table structure
4. Verify these columns exist:
   - ✅ facebook_url
   - ✅ instagram_url
   - ✅ twitter_url
   - ✅ linkedin_url
   - ✅ youtube_url
   - ✅ zalo_url
   - ✅ primary_color
   - ✅ secondary_color
   - ✅ meta_description
   - ✅ meta_keywords
   - ✅ contact_hours
   - ✅ working_days
   - ✅ footer_text
   - ✅ footer_copyright

### Test 2: Access Settings Page

1. Go to https://duythanhphat.vn/admin/login.php
2. Login with admin credentials
3. Navigate to **Cài đặt** or **Settings**
4. You should see all the new sections:
   - [✓] Thông tin Công ty
   - [✓] Thông tin Kinh doanh
   - [✓] Giờ làm việc & Khả dụng
   - [✓] Mạng Xã Hội (6 platforms)
   - [✓] Màu sắc & Branding (color pickers)
   - [✓] SEO & Meta Tags
   - [✓] Nội dung Trang web

### Test 3: Save Data

1. Fill in some test data in each section
2. Click **Lưu Cài đặt** (Save Settings)
3. Look for success message: "✅ Cập nhật thông tin thành công!"
4. Refresh page and verify data persists

### Test 4: Check Color Picker

1. In Branding section, click on color input
2. Select a different color
3. Save settings
4. Verify color hex code updated

---

## STEP 5: Optional - Frontend Integration 🎨

To make the custom colors and social media links appear on the website:

### 5A: Update Homepage to Show Social Links

**Edit:** `/index.php` (find footer section)

Add social media section:
```php
<?php
global $pdo;
$settings = $pdo->query("SELECT * FROM site_settings LIMIT 1")->fetch();
?>
<footer class="footer mt-5">
    <div class="social-links">
        <?php if ($settings['facebook_url']): ?>
            <a href="<?php echo htmlspecialchars($settings['facebook_url']); ?>" target="_blank">
                <i class="bi bi-facebook"></i>
            </a>
        <?php endif; ?>
        <?php if ($settings['instagram_url']): ?>
            <a href="<?php echo htmlspecialchars($settings['instagram_url']); ?>" target="_blank">
                <i class="bi bi-instagram"></i>
            </a>
        <?php endif; ?>
        <!-- Add other social platforms similarly -->
    </div>
    <p><?php echo htmlspecialchars($settings['footer_copyright']); ?></p>
</footer>
```

### 5B: Apply Custom Colors

**Edit:** Style sections in PHP files or create `/assets/custom-theme.php`

```php
<?php
global $pdo;
$settings = $pdo->query("SELECT * FROM site_settings LIMIT 1")->fetch();
$primaryColor = htmlspecialchars($settings['primary_color'] ?? '#667eea');
$secondaryColor = htmlspecialchars($settings['secondary_color'] ?? '#764ba2');
?>
<style>
    :root {
        --primary: <?php echo $primaryColor; ?>;
        --secondary: <?php echo $secondaryColor; ?>;
    }
    .btn-primary, .navbar, .hero { background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); }
</style>
```

---

## STEP 6 (Advanced): Add Settings Link to All Pages

If you want easier access to settings from public pages:

**Edit files:** `index.php`, `cars.php`, `car-details.php`

Add link in navbar:
```html
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
        <i class="bi bi-gear"></i> Admin
    </a>
    <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="admin/dashboard.php">Dashboard</a></li>
        <li><a class="dropdown-item" href="admin/settings.php">Cài đặt</a></li>
        <li><hr class="dropdown-divider"></li>
        <li><a class="dropdown-item" href="admin/logout.php">Đăng xuất</a></li>
    </ul>
</li>
```

---

## Troubleshooting 🔧

### Problem: "Column already exists" error
**Solution:** The column may already exist. Continue to next step - it's fine.

### Problem: Settings page shows blank/error
**Solution:**
1. Check config.php is included at top of file
2. Verify database credentials in config.php
3. Check error logs in 1Panel

### Problem: Changes don't save
**Solution:**
1. Check file permissions (should be 644 for settings.php)
2. Verify database user has UPDATE privilege
3. Check that PDO connection is working

### Problem: "Access Denied" when running SQL
**Solution:**
1. Use 1Panel's native SQL tool (not SSH)
2. Or ask 1Panel support for SUPER privilege

---

## What's New in Enhanced Settings Panel 🎯

| Feature | Status | Location |
|---------|--------|----------|
| Company Info (Name, Address, Contact) | ✅ New | Section 1 |
| Business Registration & Tax ID | ✅ New | Section 2 |
| Working Hours & Business Days | ✅ New | Section 3 |
| Social Media Links (6 platforms) | ✅ New | Section 4 |
| Custom Colors (Primary & Secondary) | ✅ New | Section 5 |
| SEO Meta Description & Keywords | ✅ New | Section 6 |
| Content Pages (Banner, About, Footer) | ✅ New | Section 7 |

---

## Quick Rollback (If Needed) 🔄

If you need to go back to the basic settings:

1. **Restore Old File:**
   - Upload original `settings.php` back to `/admin/`

2. **Database Columns Won't Hurt:**
   - Extra columns in database won't break anything
   - You can safely keep them

---

## File Checklist ✓

- [x] `upgrade_db.sql` - Database migration script
- [x] `admin/settings_enhanced.php` - New settings form
- [x] `admin/dashboard.php` - Link to settings
- [x] `admin/login.php` - Authentication gate
- [x] `config.php` - Database connection

---

## Next Steps 📋

1. ✅ Execute `upgrade_db.sql` on 1Panel MySQL
2. ✅ Upload `admin/settings_enhanced.php` as `settings.php`
3. ✅ Test by logging in and accessing settings
4. ✅ Fill in some social media URLs and colors
5. (Optional) Integrate custom colors into website template

---

**Questions?** Check the admin dashboard or contact hosting support.

**Last Updated:** 2024
**Version:** Enhanced Settings v1.0
**Compatibility:** PHP 8.2+, MySQL 5.7+, 1Panel 3.0+
