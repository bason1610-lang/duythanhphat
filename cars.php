<?php
/**
 * Cars Listing Page - Customer Facing
 * PHP 8.2 Compatible
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

$site_settings = getSiteSettings();
$filter_type = $_GET['type'] ?? 'all';
$cars = getCarsByFilter($filter_type !== 'all' ? $filter_type : null);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($site_settings['meta_description'] ?? 'Danh sách xe cho thuê với giá rẻ và chất lượng cao'); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($site_settings['meta_keywords'] ?? 'cho thuê xe, xe tự lái'); ?>">
    <title>Danh sách xe - <?php echo htmlspecialchars($site_settings['company_name'] ?? 'Duy Thành Phát'); ?></title>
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
        
        .page-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 40px 0;
            text-align: center;
        }
        
        .filter-section {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        
        .filter-btn {
            display: inline-block;
            padding: 8px 20px;
            margin: 5px;
            border: 2px solid #ddd;
            border-radius: 5px;
            text-decoration: none;
            color: #333;
            transition: 0.3s;
            cursor: pointer;
        }
        
        .filter-btn:hover,
        .filter-btn.active {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        .car-card {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            transition: 0.3s;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }
        
        .car-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        
        .car-image {
            width: 100%;
            height: 250px;
            background: #f0f0f0;
            overflow: hidden;
            position: relative;
        }
        
        .car-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .car-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--primary);
            color: white;
            padding: 5px 15px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .car-info {
            padding: 25px;
        }
        
        .car-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }
        
        .car-brand {
            color: #999;
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .car-description {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
            margin-bottom: 15px;
        }
        
        .car-specs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid #e0e0e0;
        }
        
        .spec {
            font-size: 13px;
        }
        
        .spec strong {
            display: block;
            color: var(--primary);
            margin-bottom: 3px;
        }
        
        .car-price {
            font-size: 28px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .car-footer {
            display: flex;
            gap: 10px;
        }
        
        .btn-custom {
            flex: 1;
            padding: 12px;
            border-radius: 5px;
            text-decoration: none;
            text-align: center;
            font-weight: 600;
            transition: 0.3s;
            cursor: pointer;
            border: none;
            font-size: 14px;
        }
        
        .btn-primary-custom {
            background: var(--primary);
            color: white;
        }
        
        .btn-primary-custom:hover {
            background: var(--secondary);
            color: white;
        }
        
        .btn-success-custom {
            background: #51cf66;
            color: white;
        }
        
        .btn-success-custom:hover {
            background: #40c057;
        }
        
        .no-cars {
            background: white;
            padding: 40px;
            text-align: center;
            border-radius: 8px;
        }
        
        .container-custom {
            padding: 40px 0;
        }
        
        .footer {
            background: #333;
            color: white;
            padding: 40px 0;
            margin-top: 60px;
        }
        
        .footer h5 {
            margin-bottom: 15px;
            font-weight: 600;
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
                    <li class="nav-item"><a class="nav-link" href="index.php#about">Về chúng tôi</a></li>
                    <li class="nav-item"><a class="nav-link" href="index.php#contact">Liên hệ</a></li>
                    <li class="nav-item"><a href="admin/login.php" class="btn btn-sm btn-primary ms-2" style="color: white;"><i class="bi bi-box-arrow-in-right"></i> Đăng nhập Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <h1>🚗 Danh Sách Xe Cho Thuê</h1>
            <p>Chọn chiếc xe yêu thích của bạn</p>
        </div>
    </div>
    
    <!-- Cars Listing -->
    <div class="container container-custom">
        <!-- Filter Section -->
        <div class="filter-section">
            <h5 class="mb-3">Bộ lọc</h5>
            <a href="cars.php" class="filter-btn <?php echo $filter_type === 'all' ? 'active' : ''; ?>">
                Tất cả
            </a>
            <a href="cars.php?type=4-seat" class="filter-btn <?php echo $filter_type === '4-seat' ? 'active' : ''; ?>">
                📍 4 Chỗ
            </a>
            <a href="cars.php?type=7-seat" class="filter-btn <?php echo $filter_type === '7-seat' ? 'active' : ''; ?>">
                👥 7 Chỗ
            </a>
            <a href="cars.php?type=SUV" class="filter-btn <?php echo $filter_type === 'SUV' ? 'active' : ''; ?>">
                🏎️ SUV
            </a>
            <a href="cars.php?type=Van" class="filter-btn <?php echo $filter_type === 'Van' ? 'active' : ''; ?>">
                🚍 Van
            </a>
            <a href="cars.php?type=Luxury" class="filter-btn <?php echo $filter_type === 'Luxury' ? 'active' : ''; ?>">
                💎 Luxury
            </a>
        </div>
        
        <!-- Cars Grid -->
        <?php if (empty($cars)): ?>
            <div class="no-cars">
                <i class="bi bi-inbox" style="font-size: 48px; color: #ccc;"></i>
                <h4 class="mt-3">Không có xe nào</h4>
                <p class="text-muted">Hiện tại chưa có xe nào cho loại xe này. Vui lòng thử lại sau.</p>
                <a href="cars.php" class="btn btn-primary">Quay lại danh sách</a>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($cars as $car): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="car-card">
                        <div class="car-image">
                            <?php if ($car['main_image']): ?>
                                <img src="uploads/<?php echo htmlspecialchars($car['main_image']); ?>" alt="<?php echo htmlspecialchars($car['name']); ?>">
                            <?php else: ?>
                                <div style="display: flex; align-items: center; justify-content: center; height: 100%; background: #ddd; color: #999;">Không có ảnh</div>
                            <?php endif; ?>
                            <span class="car-badge"><?php echo htmlspecialchars($car['type']); ?></span>
                        </div>
                        <div class="car-info">
                            <h3 class="car-title"><?php echo htmlspecialchars($car['name']); ?></h3>
                            <p class="car-brand"><?php echo htmlspecialchars($car['brand']); ?></p>
                            
                            <?php if ($car['description']): ?>
                                <p class="car-description"><?php echo substr(htmlspecialchars($car['description']), 0, 100) . '...'; ?></p>
                            <?php endif; ?>
                            
                            <div class="car-specs">
                                <div class="spec">
                                    <strong>🔧 Hộp số</strong>
                                    <?php echo htmlspecialchars($car['transmission']); ?>
                                </div>
                                <div class="spec">
                                    <strong>⛽ Nhiên liệu</strong>
                                    <?php echo htmlspecialchars($car['fuel']); ?>
                                </div>
                                <div class="spec">
                                    <strong>🟩 Loại</strong>
                                    <?php echo htmlspecialchars($car['type']); ?>
                                </div>
                                <div class="spec">
                                    <strong>✅ Trạng thái</strong>
                                    Có sẵn
                                </div>
                            </div>
                            
                            <div class="car-price"><?php echo formatCurrency($car['price_per_day']); ?>/ngày</div>
                            
                            <div class="car-footer">
                                <a href="car-details.php?id=<?php echo $car['id']; ?>" class="btn-custom btn-primary-custom">
                                    <i class="bi bi-eye"></i> Xem chi tiết
                                </a>
                                <a href="car-details.php?id=<?php echo $car['id']; ?>#booking" class="btn-custom btn-success-custom">
                                    <i class="bi bi-calendar-check"></i> Đặt ngay
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5>Về chúng tôi</h5>
                    <p><?php echo htmlspecialchars($site_settings['company_name'] ?? 'Duy Thành Phát'); ?> - Cho thuê xe tự lái uy tín.</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Liên hệ</h5>
                    <p>
                        <strong>Điện thoại:</strong> <?php echo htmlspecialchars($site_settings['phone'] ?? 'N/A'); ?><br>
                        <strong>Email:</strong> <?php echo htmlspecialchars($site_settings['email'] ?? 'N/A'); ?>
                    </p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Dịch vụ</h5>
                    <a href="index.php">Trang chủ</a> | 
                    <a href="cars.php">Xe cho thuê</a> | 
                    <a href="index.php#contact">Liên hệ</a>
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
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
