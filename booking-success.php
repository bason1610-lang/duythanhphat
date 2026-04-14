<?php
/**
 * Booking Success Page
 * PHP 8.2 Compatible
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

$site_settings = getSiteSettings();
$booking_id = (int)($_GET['booking_id'] ?? 0);
$booking = $booking_id ? getBookingById($booking_id) : null;

if (!$booking) {
    die('
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Booking không hợp lệ</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <div class="container mt-5">
            <div class="alert alert-danger">
                <h4>Booking không hợp lệ</h4>
                <p>Vui lòng kiểm tra lại booking của bạn.</p>
                <a href="cars.php" class="btn btn-primary">Quay lại danh sách xe</a>
            </div>
        </div>
    </body>
    </html>
    ');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">    <meta name="description" content="<?php echo htmlspecialchars($site_settings['meta_description'] ?? '\u0110ặt xe thành công'); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($site_settings['meta_keywords'] ?? 'cho thuê xe, xe tự lái'); ?>">
    <title>Đặt xe thành công - <?php echo htmlspecialchars($site_settings['company_name'] ?? 'Duy Thành Phát'); ?></title>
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
            background: linear-gradient(135deg, #667eea15 0%, #764ba215 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .success-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 600px;
            text-align: center;
        }
        
        .success-icon {
            font-size: 80px;
            color: #51cf66;
            margin-bottom: 20px;
            animation: bounce 0.6s ease-in-out;
        }
        
        @keyframes bounce {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .success-title {
            font-size: 32px;
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }
        
        .success-subtitle {
            font-size: 16px;
            color: #666;
            margin-bottom: 30px;
        }
        
        .booking-details {
            background: #f9f9f9;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
            text-align: left;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            font-weight: 600;
            color: #666;
        }
        
        .detail-value {
            color: var(--primary);
            font-weight: 600;
        }
        
        .total-price {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        
        .total-price-label {
            font-size: 14px;
            opacity: 0.9;
        }
        
        .total-price-value {
            font-size: 36px;
            font-weight: 700;
            margin-top: 10px;
        }
        
        .btn-custom {
            display: inline-block;
            padding: 12px 30px;
            margin: 10px 5px;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: 0.3s;
        }
        
        .btn-primary-custom {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary-custom:hover {
            background: var(--secondary);
        }
        
        .btn-secondary-custom {
            background: #e0e0e0;
            color: #333;
        }
        
        .btn-secondary-custom:hover {
            background: #d0d0d0;
        }
        
        .message-box {
            background: #d4edda;
            border-left: 4px solid #51cf66;
            padding: 15px;
            border-radius: 5px;
            margin-top: 30px;
            text-align: left;
        }
        
        .message-box strong {
            color: #155724;
        }
        
        .message-box p {
            margin: 5px 0;
            color: #155724;
        }
    </style>
</head>
<body>
    <div class="success-container">
        <!-- Success Icon -->
        <div class="success-icon">
            ✅
        </div>
        
        <!-- Title -->
        <h1 class="success-title">Đặt Xe Thành Công!</h1>
        <p class="success-subtitle">Cảm ơn bạn đã tin tưởng chúng tôi</p>
        
        <!-- Booking Details -->
        <div class="booking-details">
            <div class="detail-row">
                <span class="detail-label">Mã Booking:</span>
                <span class="detail-value">#<?php echo $booking['id']; ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Xe:</span>
                <span class="detail-value"><?php echo htmlspecialchars($booking['car_name']); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Khách hàng:</span>
                <span class="detail-value"><?php echo htmlspecialchars($booking['customer_name']); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Ngày nhận:</span>
                <span class="detail-value"><?php echo date('d/m/Y', strtotime($booking['pickup_date'])); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Ngày trả:</span>
                <span class="detail-value"><?php echo date('d/m/Y', strtotime($booking['dropoff_date'])); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Số điện thoại:</span>
                <span class="detail-value"><?php echo htmlspecialchars($booking['customer_phone']); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Email:</span>
                <span class="detail-value"><?php echo htmlspecialchars($booking['customer_email']); ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Trạng thái:</span>
                <span class="detail-value">
                    <span class="badge bg-warning">Chờ xác nhận</span>
                </span>
            </div>
        </div>
        
        <!-- Total Price -->
        <div class="total-price">
            <div class="total-price-label">Tổng Tiền</div>
            <div class="total-price-value"><?php echo formatCurrency($booking['total_price']); ?></div>
        </div>
        
        <!-- Message Box -->
        <div class="message-box">
            <strong>📢 Thông báo quan trọng</strong>
            <p>✅ Booking của bạn đã được ghi nhận</p>
            <p>✅ Chúng tôi sẽ liên hệ xác nhận trong vòng 2 giờ</p>
            <p>✅ Hãy kiểm tra email hoặc SMS để nhận xác nhận</p>
            <p>❌ Có thể hủy booking miễn phí trước 24 giờ</p>
        </div>
        
        <!-- Action Buttons -->
        <div style="text-align: center; margin-top: 30px;">
            <a href="cars.php" class="btn-custom btn-primary-custom">
                <i class="bi bi-car-front-fill"></i> Xem thêm xe
            </a>
            <a href="index.php" class="btn-custom btn-secondary-custom">
                <i class="bi bi-house-fill"></i> Trang chủ
            </a>
        </div>
        
        <!-- Footer Note -->
        <p style="font-size: 12px; color: #999; margin-top: 30px;">
            Nếu bạn không nhận được xác nhận, vui lòng liên hệ:<br>
            <strong><?php echo htmlspecialchars($site_settings['phone'] ?? 'N/A'); ?></strong> | 
            <strong><?php echo htmlspecialchars($site_settings['email'] ?? 'N/A'); ?></strong>
        </p>
    </div>
</body>
</html>
