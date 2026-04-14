# ⚡ Quick Start Guide - Duy Thành Phát

## 🚀 5 Phút Setup & Chạy

### **Step 1: Tạo Database (1 phút)**
```bash
# Mở phpMyAdmin: http://localhost/phpmyadmin
# 1. Tạo database: duythanhphat_db
# 2. Import file db.sql vào database này
# Xong!
```

### **Step 2: Chạy Website (30 giây)**
```
http://localhost/duythanhphat/
```

### **Step 3: Admin Dashboard**
```
http://localhost/duythanhphat/admin/login.php

Username: admin
Password: admin123
```

---

## 📝 Công Việc Cần Làm Ngay

### **1. Thay đổi Admin Password** ⚠️ QUAN TRỌNG
- Đăng nhập Admin
- Lưu ý: File `admin_auth.php` xử lý auth, password được lưu hash

### **2. Cập nhật Company Info**
- Admin → Cài đặt
- Điền: Tên công ty, Địa chỉ, Phone, Email

### **3. Thêm Xe Cho Thuê**
- Admin → Quản lý Xe
- Nhấn "Thêm Xe Mới"
- Điền thông tin + Upload ảnh

### **4. Test Booking**
- Vào `cars.php`
- Chọn xe
- Điền form booking
- Kiểm tra Admin → Quản lý Booking

---

## 🎯 Tính Năng Đã Hoàn Thành

✅ **Database & Backend**
- ✅ MySQL schema (5 tables)
- ✅ PDO connection secure
- ✅ Utility functions
- ✅ Admin authentication

✅ **Admin Features**
- ✅ Admin login/logout
- ✅ Dashboard stats
- ✅ Manage Cars (CRUD)
- ✅ Manage Bookings
- ✅ Site Settings

✅ **Customer Frontend**
- ✅ Homepage with hero section
- ✅ Cars listing with filters
- ✅ Car details page
- ✅ Booking form with auto price calculation
- ✅ Booking success confirmation

✅ **Security**
- ✅ SQL Injection prevention (PDO)
- ✅ Password hashing (bcrypt)
- ✅ Input validation & sanitization
- ✅ Secure file upload

✅ **Frontend Design**
- ✅ Responsive (Mobile/Tablet/Desktop)
- ✅ Bootstrap 5
- ✅ Modern UI with gradients
- ✅ Smooth animations

---

## 📂 File Structure

```
duythanhphat/
├── index.php                      # Homepage
├── cars.php                       # Cars listing
├── car-details.php               # Car details & booking
├── booking-success.php           # Success page
├── db.sql                        # Database schema
├── README.md                     # Full documentation
│
├── admin/
│   ├── login.php                 # Admin login
│   ├── dashboard.php             # Dashboard
│   ├── manage-cars.php          # CRUD cars
│   ├── manage-bookings.php      # Manage bookings
│   └── settings.php             # Settings
│
├── includes/
│   ├── db_connect.php           # DB connection
│   ├── functions.php            # Utility functions
│   └── admin_auth.php           # Auth functions
│
└── uploads/                      # Car images (auto-created)
```

---

## 🔗 Important URLs

| Page | URL |
|------|-----|
| Home | `http://localhost/duythanhphat/` |
| Cars | `http://localhost/duythanhphat/cars.php` |
| Admin Login | `http://localhost/duythanhphat/admin/login.php` |
| Admin Panel | `http://localhost/duythanhphat/admin/dashboard.php` |

---

## 🛠️ Development Tips

### **Add New Pages**
```php
<?php
require_once __DIR__ . '/includes/functions.php';
require_once __DIR__ . '/includes/db_connect.php';

// Your code here
?>
```

### **Query Database**
```php
$cars = getAllCars();  // Get all cars
$car = getCarById(1);  // Get specific car
$bookings = getAllBookings();  // Get all bookings
```

### **Format Price**
```php
echo formatCurrency(500000);  // Output: 500.000 đ
```

### **Calculate Days**
```php
$days = calculateDays('2024-03-20', '2024-03-25');  // Output: 5
```

---

## 🐛 Common Issues & Fixes

| Issue | Solution |
|-------|----------|
| Template not found | Check file path matches URL |
| Upload fails | Chmod uploads/ to 755 |
| 404 on admin | Check includes/ paths |
| Booking not saved | Check database connection |

---

## 📧 When You Go Live

1. **Change admin password** (Use strong password)
2. **Update DB credentials** in `db_connect.php`
3. **Set error reporting** to development mode
4. **Enable HTTPS** on hosting
5. **Backup database** regularly
6. **Update company info** in Admin Settings

---

## 💡 Next Steps

- Add payment gateway integration
- Setup email notifications
- Add SMS notifications
- Create admin report section
- Add customer reviews
- Implement rating system

---

**Last Updated**: March 2024  
**Version**: 1.0  
**Status**: Production Ready ✅
