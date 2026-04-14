# 🚗 Duy Thành Phát - Car Rental Website

**Production-Ready Self-Driving Car Rental Website**

---

## 📋 Tổng Quan Hệ Thống

Đây là một website cho thuê xe ô tô tự lái (Self-Driving Car Rental) đầy đủ chức năng, được xây dựng với:
- **Backend**: PHP 8.2
- **Database**: MySQL/MariaDB
- **Frontend**: Bootstrap 5 (Responsive Design)
- **Server**: XAMPP 8.2 (Apache + PHP + MySQL)

---

## 🚀 Hước dẫn Cài Đặt

### 1. **Yêu Cầu Hệ Thống**
- XAMPP 8.2 (hoặc PHP 8.2+, Apache, MySQL 5.7+)
- Windows/Mac/Linux
- Trình duyệt web hiện đại (Chrome, Firefox, Safari, Edge)

### 2. **Bước 1: Tải và Giải Nén Project**
```
C:\xampp\htdocs\duythanhphat\
```

### 3. **Bước 2: Tạo Database**

#### Option A: Dùng phpMyAdmin (Dễ nhất)
1. Mở phpMyAdmin: `http://localhost/phpmyadmin`
2. Tạo database mới: `duythanhphat_db`
3. Chọn database vừa tạo
4. Vào tab **SQL**
5. Dán nội dung file `db.sql` và chạy

#### Option B: Dùng Command Line
```bash
mysql -u root -p < db.sql
```

#### Option C: Dùng MySQL Client
```sql
mysql> source db.sql;
```

### 4. **Bước 3: Cấu Hình Database**

Chỉnh sửa file `includes/db_connect.php`:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'duythanhphat_db');
define('DB_USER', 'root');
define('DB_PASS', ''); // Nếu có password, nhập vào đây
```

### 5. **Bước 4: Phân Quyền Thư Mục (Quan Trọng!)**

Thư mục `uploads/` phải có quyền ghi:

**Windows (XAMPP):**
- Click chuột phải vào folder `uploads/`
- Chọn Properties → Security
- Đảm bảo NETWORK SERVICE có quyền Full Control

**Linux/Mac:**
```bash
chmod 755 uploads/
```

### 6. **Bước 5: Khởi Động Website**

Mở trình duyệt và truy cập:
- **Trang chủ**: `http://localhost/duythanhphat/`
- **Admin login**: `http://localhost/duythanhphat/admin/login.php`

---

## 🔐 Thông Tin Đăng Nhập Admin

**Username**: `admin`
**Password**: `admin123`

⚠️ **QUAN TRỌNG**: Thay đổi password ngay sau lần đăng nhập đầu tiên!

---

## 📁 Cấu Trúc Thư Mục

```
duythanhphat/
├── index.php                 # Trang chủ
├── cars.php                  # Danh sách xe
├── car-details.php          # Chi tiết xe & booking form
├── booking-success.php      # Trang xác nhận thành công
├── db.sql                   # SQL script tạo database
│
├── admin/                   # Admin Panel
│   ├── login.php           # Trang đăng nhập
│   ├── dashboard.php       # Dashboard chính
│   ├── manage-cars.php     # Quản lý xe (CRUD)
│   ├── manage-bookings.php # Quản lý booking
│   └── settings.php        # Cài đặt công ty
│
├── includes/               # File PHP dùng chung
│   ├── db_connect.php      # Kết nối database
│   ├── functions.php       # Các hàm dùng chung
│   └── admin_auth.php      # Quản lý authentication
│
├── uploads/                # Folder chứa ảnh xe
│   ├── car_xxxxx.jpg
│   └── car_yyyyy.png
│
└── assets/                 # CSS, JS, images (Bootstrap)
```

---

## 💻 Các Tính Năng Chính

### **Frontend (Khách Hàng)**
✅ Trang chủ với hero section  
✅ Danh sách xe với bộ lọc (4-chỗ, 7-chỗ, SUV, Van, Luxury)  
✅ Chi tiết xe đầy đủ với ảnh  
✅ Form đặt xe trực tuyến với tính toán giá tự động  
✅ Xác nhận booking ngay lập tức  
✅ Responsive design (Mobile, Tablet, Desktop)  

### **Admin Dashboard**
✅ Đăng nhập bảo mật  
✅ Dashboard với thống kê (tổng xe, booking chờ, booking xác nhận)  
✅ Quản lý xe:
  - Thêm xe mới
  - Sửa thông tin xe
  - Xóa xe
  - Upload ảnh xe
  - Cập nhật trạng thái (Available/Unavailable/Maintenance)

✅ Quản lý booking:
  - Xem danh sách booking
  - Cập nhật trạng thái (Pending/Confirmed/Done/Cancelled)
  - Xem chi tiết khách hàng

✅ Cài đặt & quản lý:
  - Cập nhật thông tin công ty
  - Quản lý địa chỉ, phone, email
  - Chỉnh sửa nội dung trang chủ từ giao diện

---

## 🔐 Tính Năng Bảo Mật

- **PDO Prepared Statements**: Phòng chống SQL Injection
- **Password Hashing**: Sử dụng bcrypt để mã hóa password
- **Session Management**: Quản lý session an toàn
- **Input Validation**: Kiểm tra và sanitize tất cả input
- **File Upload Security**: 
  - Kiểm tra loại file (JPG, PNG, WEBP)
  - Giới hạn kích thước (5MB)
  - Đổi tên file khi upload
  - Ngăn chặn upload các loại file nguy hiểm

---

## 📊 Schema Database

### **users**
```sql
id (INT) - ID admin
username (VARCHAR) - Tên đăng nhập
password_hash (VARCHAR) - Mật khẩu mã hóa
email (VARCHAR) - Email
created_at (TIMESTAMP)
updated_at (TIMESTAMP)
```

### **cars**
```sql
id (INT) - ID xe
name (VARCHAR) - Tên xe
brand (VARCHAR) - Hãng xe
type (ENUM) - Loại (4-seat, 7-seat, SUV, Van, Luxury)
price_per_day (DECIMAL) - Giá/ngày
transmission (ENUM) - Hộp số (Manual, Automatic)
fuel (ENUM) - Nhiên liệu (Petrol, Diesel, Electric, Hybrid)
description (LONGTEXT) - Mô tả
main_image (VARCHAR) - Ảnh chính
status (ENUM) - Trạng thái (Available, Unavailable, Maintenance)
created_at (TIMESTAMP)
updated_at (TIMESTAMP)
```

### **bookings**
```sql
id (INT) - ID booking
car_id (INT) - ID xe (Foreign Key)
customer_name (VARCHAR) - Tên khách hàng
phone (VARCHAR) - Số điện thoại
email (VARCHAR) - Email
pickup_date (DATE) - Ngày nhận
dropoff_date (DATE) - Ngày trả
total_price (DECIMAL) - Tổng giá
status (ENUM) - Trạng thái (Pending, Confirmed, Done, Cancelled)
created_at (TIMESTAMP)
updated_at (TIMESTAMP)
```

### **site_settings**
```sql
id (INT) - ID
company_name (VARCHAR) - Tên công ty
address (VARCHAR) - Địa chỉ
phone (VARCHAR) - Điện thoại
email (VARCHAR) - Email
logo_url (VARCHAR) - URL logo
homepage_text (LONGTEXT) - Nội dung trang chủ
updated_at (TIMESTAMP)
```

---

## 🖼️ Các Trang Web

### **Frontend**
| Trang | URL | Mô tả |
|-------|-----|-------|
| Trang chủ | `/` | Hero section, featured cars |
| Danh sách xe | `/cars.php` | Xe với bộ lọc |
| Chi tiết xe | `/car-details.php?id=1` | Thông tin chi tiết & booking form |
| Xác nhận booking | `/booking-success.php?booking_id=1` | Trang xác nhận thành công |

### **Admin**
| Trang | URL | Mô tả |
|-------|-----|-------|
| Đăng nhập | `/admin/login.php` | Admin login |
| Dashboard | `/admin/dashboard.php` | Thống kê chính |
| Quản lý xe | `/admin/manage-cars.php` | CRUD cars |
| Quản lý booking | `/admin/manage-bookings.php` | Quản lý bookings |
| Cài đặt | `/admin/settings.php` | Company info |

---

## 🎨 Customization

### **Thay đổi thông tin công ty**
1. Vào Admin → Cài đặt
2. Cập nhật:
   - Tên công ty
   - Địa chỉ
   - Số điện thoại
   - Email
   - Nội dung trang chủ

### **Thêm xe mới**
1. Vào Admin → Quản lý Xe
2. Điền thông tin xe
3. Upload ảnh
4. Nhấn "Thêm mới"

### **Cập nhật booking**
1. Vào Admin → Quản lý Booking
2. Chọn booking
3. Thay đổi trạng thái
4. Lưu thay đổi

---

## 🔧 Troubleshooting

### **Lỗi: "Connection Error"**
- Kiểm tra MySQL có chạy không
- Kiểm tra thông tin DB trong `db_connect.php`
- Đảm bảo database `duythanhphat_db` đã tạo

### **Lỗi: "Upload failed"**
- Kiểm tra thư mục `uploads/` có quyền ghi không
- Kiểm tra kích thước file < 5MB
- Kiểm tra loại file (JPG, PNG, WEBP)

### **Lỗi: "Session expired"**
- Xóa cookies của trình duyệt
- Đăng nhập lại admin

### **Không thấy ảnh xe**
- Kiểm tra thư mục `uploads/` có file không
- Kiểm tra đường dẫn URL `/duythanhphat/uploads/`

---

## 📝 Notes

- Project sử dụng **UTF-8** cho tất cả file
- Bootstrap 5 CDN (không cần tải)
- Compatible với PHP 8.0+
- Tested với XAMPP 8.2, MariaDB 10.4+

---

## 📞 Support & Contact

**Company**: Công ty TNHH Duy Thành Phát  
**Website**: www.duythanhphat.vn  
**Domain**: duythanhphat.vn

---

## ✨ Tính năng trong tương lai

- 🔄 Payment gateway integration
- 📱 Mobile app
- 🌍 Multi-language support
- 📧 Automated email notifications
- 📈 Advanced analytics & reports

---

**Version**: 1.0  
**Last Updated**: March 2024  
**License**: All Rights Reserved
