<?php
/**
 * Car Details Page with Booking Form
 * PHP 8.2 Compatible
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

$site_settings = getSiteSettings();
$car_id = (int)($_GET['id'] ?? 0);
$car = getCarById($car_id);

if (!$car) {
    die('
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Xe không tìm thấy</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container mt-5">
            <div class="alert alert-danger">
                <h4>Xe không tìm thấy</h4>
                <p>Vui lòng kiểm tra lại ID xe.</p>
                <a href="cars.php" class="btn btn-primary">Quay lại danh sách</a>
            </div>
        </div>
    </body>
    </html>
    ');
}

$message = '';
$error = '';

// Handle booking form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get raw input for validation
    $customer_name_raw = trim($_POST['customer_name'] ?? '');
    $phone_raw = trim($_POST['phone'] ?? '');
    $email_raw = trim($_POST['email'] ?? '');
    $pickup_date = $_POST['pickup_date'] ?? '';
    $dropoff_date = $_POST['dropoff_date'] ?? '';
    
    // Validation on raw input
    if (empty($customer_name_raw) || empty($phone_raw) || empty($email_raw) || empty($pickup_date) || empty($dropoff_date)) {
        $error = 'Vui lòng điền đầy đủ thông tin!';
    } elseif (!isValidEmail($email_raw)) {
        $error = 'Email không hợp lệ!';
    } elseif (!isValidPhone($phone_raw)) {
        $error = 'Số điện thoại không hợp lệ!';
    } elseif (!isValidDate($pickup_date) || !isValidDate($dropoff_date)) {
        $error = 'Ngày tháng không hợp lệ!';
    } elseif (strtotime($dropoff_date) <= strtotime($pickup_date)) {
        $error = 'Ngày trả phải sau ngày nhận!';
    } else {
        // Data is valid, now sanitize for storage
        $customer_name = sanitize($customer_name_raw);
        $phone = sanitize($phone_raw);
        $email = sanitize($email_raw);
        
        $total_price = calculateTotalPrice($car['price_per_day'], $pickup_date, $dropoff_date);
        $booking_id = saveBooking($car_id, $customer_name, $phone, $email, $pickup_date, $dropoff_date, $total_price);
        
        if ($booking_id) {
            header('Location: booking-success.php?booking_id=' . $booking_id);
            exit;
        } else {
            $error = 'Lỗi khi lưu booking. Vui lòng thử lại! Nếu lỗi vẫn tiếp tục, vui lòng liên hệ với chúng tôi.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($site_settings['meta_description'] ?? 'Chi tiết xe và đặt xe cho thuê'); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($site_settings['meta_keywords'] ?? 'cho thuê xe, xe tự lái'); ?>">
    <title><?php echo htmlspecialchars($car['name']); ?> - <?php echo htmlspecialchars($site_settings['company_name'] ?? 'Duy Thành Phát'); ?></title>
    <!-- Favicon -->
    <?php if (!empty($site_settings['logo_url'])): ?>
        <link rel="icon" type="image/png" href="<?php echo htmlspecialchars($site_settings['logo_url'], ENT_QUOTES, 'UTF-8'); ?>">
        <link rel="apple-touch-icon" href="<?php echo htmlspecialchars($site_settings['logo_url'], ENT_QUOTES, 'UTF-8'); ?>">
    <?php endif; ?>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: <?php echo htmlspecialchars($site_settings['primary_color'] ?? '#667eea'); ?>;
            --secondary: <?php echo htmlspecialchars($site_settings['secondary_color'] ?? '#764ba2'); ?>;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f7fa;
        }
        
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 24px;
            color: var(--primary) !important;
        }
        
        .detail-header {
            background: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        
        .detail-container {
            padding: 40px 0;
        }
        
        .car-image-main {
            width: 100%;
            height: 400px;
            background: #f0f0f0;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 20px;
        }
        
        .car-image-main img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .car-specs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }
        
        .spec-card {
            background: white;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        
        .spec-card .icon {
            font-size: 30px;
            color: var(--primary);
            margin-bottom: 10px;
        }
        
        .spec-card .label {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
        }
        
        .spec-card .value {
            font-size: 16px;
            font-weight: 600;
            color: #333;
            margin-top: 5px;
        }
        
        .booking-form {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            position: sticky;
            top: 100px;
        }
        
        .booking-form h4 {
            margin-bottom: 20px;
            color: #333;
            font-weight: 600;
        }
        
        .price-display {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .price-display .price {
            font-size: 32px;
            font-weight: 700;
        }
        
        .price-display .duration {
            font-size: 14px;
            opacity: 0.9;
            margin-top: 5px;
        }
        
        .form-control, .form-select {
            border-radius: 5px;
        }
        
        .btn-book {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            font-weight: 600;
            width: 100%;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 15px;
        }
        
        .btn-book:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }
        
        .description {
            background: white;
            padding: 30px;
            border-radius: 8px;
            margin-bottom: 30px;
            line-height: 1.8;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        
        .footer {
            background: #333;
            color: white;
            padding: 40px 0;
            margin-top: 60px;
        }
        
        /* Floating Contact Buttons */
        .floating-contact {
            position: fixed;
            bottom: 20px;
            left: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            z-index: 1000;
        }
        
        .floating-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-decoration: none;
            font-size: 24px;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            border: none;
            cursor: pointer;
        }
        
        .floating-btn-zalo {
            background: linear-gradient(135deg, #0084ff 0%, #0099ff 100%);
        }
        
        .floating-btn-zalo:hover {
            transform: scale(1.15);
            box-shadow: 0 6px 20px rgba(0, 132, 255, 0.4);
        }
        
        .floating-btn-phone {
            background: linear-gradient(135deg, #25d366 0%, #20a853 100%);
        }
        
        .floating-btn-phone:hover {
            transform: scale(1.15);
            box-shadow: 0 6px 20px rgba(37, 211, 102, 0.4);
        }
        
        @media (max-width: 768px) {
            .floating-contact {
                bottom: 15px;
                left: 15px;
            }
            
            .floating-btn {
                width: 45px;
                height: 45px;
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <?php if ($site_settings['logo_url']): ?>
                    <img src="<?php echo htmlspecialchars($site_settings['logo_url']); ?>" alt="Logo" style="height: 40px; margin-right: 10px;">
                <?php else: ?>
                    🚗
                <?php endif; ?>
                <?php echo htmlspecialchars($site_settings['company_name'] ?? 'Car Rental'); ?>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link active" href="cars.php">Xe cho thuê</a></li>
                    <li class="nav-item"><a href="admin/login.php" class="btn btn-sm btn-primary ms-2" style="color: white;"><i class="bi bi-box-arrow-in-right"></i> Đăng nhập Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Detail Header -->
    <div class="detail-header">
        <div class="container">
            <h1><?php echo htmlspecialchars($car['name']); ?></h1>
            <p class="text-muted mb-0">
                <strong><?php echo htmlspecialchars($car['brand']); ?></strong> | 
                <span class="badge bg-primary"><?php echo htmlspecialchars($car['type']); ?></span>
            </p>
        </div>
    </div>
    
    <!-- Detail Content -->
    <div class="detail-container">
        <div class="container">
            <div class="row">
                <!-- Left Column - Car Details -->
                <div class="col-lg-8">
                    <!-- Car Image -->
                    <div class="car-image-main">
                        <?php if ($car['main_image']): ?>
                            <img src="uploads/<?php echo htmlspecialchars($car['main_image']); ?>" alt="<?php echo htmlspecialchars($car['name']); ?>">
                        <?php else: ?>
                            <div style="display: flex; align-items: center; justify-content: center; height: 100%; background: #ddd; color: #999; font-size: 48px;">
                                📷 Không có ảnh
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Car Specs Grid -->
                    <div class="car-specs-grid">
                        <div class="spec-card">
                            <div class="icon">🔧</div>
                            <div class="label">Hộp số</div>
                            <div class="value"><?php echo htmlspecialchars($car['transmission']); ?></div>
                        </div>
                        <div class="spec-card">
                            <div class="icon">⛽</div>
                            <div class="label">Nhiên liệu</div>
                            <div class="value"><?php echo htmlspecialchars($car['fuel']); ?></div>
                        </div>
                        <div class="spec-card">
                            <div class="icon">👥</div>
                            <div class="label">Loại</div>
                            <div class="value"><?php echo htmlspecialchars($car['type']); ?></div>
                        </div>
                        <div class="spec-card">
                            <div class="icon">💰</div>
                            <div class="label">Giá/Ngày</div>
                            <div class="value"><?php echo formatCurrency($car['price_per_day']); ?></div>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <?php if ($car['description']): ?>
                    <div class="description">
                        <h4>📝 Mô tả</h4>
                        <p><?php echo nl2br(htmlspecialchars($car['description'])); ?></p>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Features -->
                    <div class="description">
                        <h4>✨ Đặc điểm nổi bật</h4>
                        <ul>
                            <li>✅ Được bảo dưỡng định kỳ, máy gầm vô cùng bền</li>
                            <li>✅ Nội thất sạch sẽ, thoải mái</li>
                            <li>✅ Hệ thống an toàn tiên tiến</li>
                            <li>✅ Bảo hiểm đầy đủ</li>
                            <li>✅ Hỗ trợ 24/7</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Right Column - Booking Form -->
                <div class="col-lg-4">
                    <div class="booking-form" id="booking">
                        <h4><i class="bi bi-calendar-check"></i> Đặt xe</h4>
                        
                        <?php if (!empty($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        <?php endif; ?>
                        
                        <form method="POST" id="bookingForm" onsubmit="return calculatePrice();">
                            <div class="mb-3">
                                <label class="form-label">Họ tên *</label>
                                <input type="text" class="form-control" name="customer_name" placeholder="Nhập họ tên của bạn" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Số điện thoại *</label>
                                <input type="tel" class="form-control" name="phone" placeholder="0123456789" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Email *</label>
                                <input type="email" class="form-control" name="email" placeholder="email@example.com" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Ngày nhận xe *</label>
                                <input type="date" class="form-control" name="pickup_date" id="pickupDate" 
                                       min="<?php echo date('Y-m-d'); ?>" required onchange="calculatePrice();">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Ngày trả xe *</label>
                                <input type="date" class="form-control" name="dropoff_date" id="dropoffDate" 
                                       min="<?php echo date('Y-m-d', strtotime('+1 day')); ?>" required onchange="calculatePrice();">
                            </div>
                            
                            <!-- Price Display -->
                            <div class="price-display">
                                <div class="duration" id="duration">Chọn ngày để tính giá</div>
                                <div class="price" id="totalPrice">--</div>
                            </div>
                            
                            <button type="submit" class="btn-book">
                                <i class="bi bi-check-circle"></i> Xác Nhận Đặt Xe
                            </button>
                            
                            <p style="font-size: 12px; color: #999; margin-top: 15px; text-align: center;">
                                💳 Thanh toán khi nhận xe<br>
                                ❌ Có thể hủy booking miễn phí trước 24h<br>
                                ✅ Bảo hiểm toàn diện có sẵn
                            </p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5>Về chúng tôi</h5>
                    <p><?php echo htmlspecialchars($site_settings['company_name'] ?? 'Duy Thành Phát'); ?></p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Liên hệ</h5>
                    <p><?php echo htmlspecialchars($site_settings['phone'] ?? 'N/A'); ?></p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Dịch vụ</h5>
                    <a href="cars.php">Xe cho thuê</a>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Kết nối</h5>
                    <div style="display: flex; gap: 10px; margin-top: 10px;">
                        <?php if ($site_settings['facebook_url']): ?>
                            <a href="<?php echo htmlspecialchars($site_settings['facebook_url']); ?>" target="_blank" title="Facebook" style="color: var(--primary); font-size: 18px;">
                                <i class="bi bi-facebook"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($site_settings['instagram_url']): ?>
                            <a href="<?php echo htmlspecialchars($site_settings['instagram_url']); ?>" target="_blank" title="Instagram" style="color: var(--primary); font-size: 18px;">
                                <i class="bi bi-instagram"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($site_settings['twitter_url']): ?>
                            <a href="<?php echo htmlspecialchars($site_settings['twitter_url']); ?>" target="_blank" title="Twitter" style="color: var(--primary); font-size: 18px;">
                                <i class="bi bi-twitter"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($site_settings['youtube_url']): ?>
                            <a href="<?php echo htmlspecialchars($site_settings['youtube_url']); ?>" target="_blank" title="YouTube" style="color: var(--primary); font-size: 18px;">
                                <i class="bi bi-youtube"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($site_settings['zalo_url']): ?>
                            <a href="<?php echo htmlspecialchars($site_settings['zalo_url']); ?>" target="_blank" title="Zalo" style="color: var(--primary); font-size: 18px;">
                                <i class="bi bi-chat-dots"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function calculatePrice() {
            const pickupDate = document.getElementById('pickupDate').value;
            const dropoffDate = document.getElementById('dropoffDate').value;
            const pricePerDay = <?php echo (int)$car['price_per_day']; ?>;
            
            if (!pickupDate || !dropoffDate) {
                document.getElementById('totalPrice').textContent = '--';
                document.getElementById('duration').textContent = 'Chọn ngày để tính giá';
                return;
            }
            
            const pickup = new Date(pickupDate);
            const dropoff = new Date(dropoffDate);
            const days = Math.max(1, Math.ceil((dropoff - pickup) / (1000 * 60 * 60 * 24)));
            const totalPrice = pricePerDay * days;
            
            document.getElementById('duration').textContent = `${days} ngày`;
            document.getElementById('totalPrice').textContent = new Intl.NumberFormat('vi-VN', {
                style: 'currency',
                currency: 'VND'
            }).format(totalPrice);
            
            return true;
        }
        
        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            const tomorrow = new Date(Date.now() + 24 * 60 * 60 * 1000).toISOString().split('T')[0];
            document.getElementById('pickupDate').value = today;
            document.getElementById('dropoffDate').value = tomorrow;
            calculatePrice();
        });
    </script>
    
    <!-- Floating Contact Buttons -->
    <div class="floating-contact">
        <?php if ($site_settings['messenger_url']): ?>
            <a href="<?php echo htmlspecialchars($site_settings['messenger_url']); ?>" 
               class="floating-btn floating-btn-messenger" 
               target="_blank" 
               title="Chat Messenger"
               style="background: linear-gradient(135deg, #006aff 0%, #0084ff 100%); z-index: 1002;">
                <i class="bi bi-chat-left-dots-fill"></i>
            </a>
        <?php endif; ?>
        <?php if ($site_settings['zalo_url']): ?>
            <a href="<?php echo htmlspecialchars($site_settings['zalo_url']); ?>" 
               class="floating-btn floating-btn-zalo" 
               target="_blank" 
               title="Chat Zalo">
                <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRF2nwXSDgL7dO_A2Xv1ojnyiIif9lSOZfOEA&s" alt="Zalo" style="width: 28px; height: 28px; object-fit: contain;">
            </a>
        <?php endif; ?>
        <?php if ($site_settings['phone']): ?>
            <a href="tel:<?php echo htmlspecialchars($site_settings['phone']); ?>" 
               class="floating-btn floating-btn-phone" 
               title="Gọi điện">
                <i class="bi bi-telephone-fill"></i>
            </a>
        <?php endif; ?>
    </div>
</body>
</html>
