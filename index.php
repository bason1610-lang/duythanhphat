<?php
/**
 * Homepage - Customer Facing
 * PHP 8.2 Compatible
 */

// Include config FIRST
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/functions.php';

$site_settings = getSiteSettings();
$featured_cars = array_slice(getAvailableCars(), 0, 6);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($site_settings['meta_description'] ?? 'Cho thuê xe tự lái uy tín, giá rẻ, chất lượng cao'); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($site_settings['meta_keywords'] ?? 'cho thuê xe, xe tự lái'); ?>">
    <title>Cho thuê xe tự lái - <?php echo htmlspecialchars($site_settings['company_name'] ?? 'Duy Thành Phát'); ?></title>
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
            color: #333;
        }
        
        /* Navbar */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 24px;
            color: var(--primary) !important;
        }
        
        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 80px 0;
            text-align: center;
        }
        
        .hero h1 {
            font-size: 48px;
            font-weight: 700;
            margin-bottom: 20px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }
        
        .hero p {
            font-size: 20px;
            margin-bottom: 30px;
            opacity: 0.95;
        }
        
        .btn-hero {
            background: white;
            color: var(--primary);
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            margin: 0 10px;
            transition: 0.3s;
        }
        
        .btn-hero:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }
        
        /* Section */
        .section {
            padding: 60px 0;
        }
        
        .section h2 {
            margin-bottom: 40px;
            font-size: 36px;
            font-weight: 700;
            text-align: center;
            color: #333;
        }
        
        /* About Section */
        .about {
            background: #f9f9f9;
        }
        
        .about-content {
            line-height: 1.8;
            font-size: 16px;
        }
        
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 30px;
        }
        
        .feature-item {
            background: white;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .feature-item i {
            font-size: 40px;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .feature-item h4 {
            margin-bottom: 10px;
            color: #333;
        }
        
        /* Featured Cars Section */
        .featured-cars {
            background: white;
        }
        
        .car-card {
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
            transition: 0.3s;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        
        .car-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        
        .car-image {
            width: 100%;
            height: 200px;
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
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .car-info {
            padding: 20px;
        }
        
        .car-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }
        
        .car-brand {
            color: #999;
            font-size: 14px;
            margin-bottom: 15px;
        }
        
        .car-specs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .spec {
            font-size: 12px;
            color: #666;
        }
        
        .spec strong {
            display: block;
            color: var(--primary);
            margin-bottom: 3px;
        }
        
        .car-price {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 15px;
        }
        
        .car-footer {
            display: flex;
            gap: 10px;
        }
        
        .btn-primary-custom {
            flex: 1;
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px;
            border-radius: 5px;
            text-decoration: none;
            text-align: center;
            font-weight: 600;
            transition: 0.3s;
            cursor: pointer;
        }
        
        .btn-primary-custom:hover {
            background: var(--secondary);
            color: white;
        }
        
        /* Footer */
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
        
        .footer a {
            color: #bbb;
            text-decoration: none;
            transition: 0.3s;
        }
        
        .footer a:hover {
            color: white;
        }
        
        .footer-info {
            margin-bottom: 10px;
            color: #bbb;
        }
        
        .footer-info strong {
            color: white;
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
    
    <!-- Organization Schema for Google Search -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Organization",
        "name": "<?php echo htmlspecialchars($settings['company_name'] ?? 'Công ty TNHH Duy Thành Phát', ENT_QUOTES, 'UTF-8'); ?>",
        "url": "https://duythanhphat.vn",
        "logo": "<?php echo htmlspecialchars($settings['logo_url'] ?? '', ENT_QUOTES, 'UTF-8'); ?>",
        "telephone": "<?php echo htmlspecialchars($settings['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>",
        "email": "<?php echo htmlspecialchars($settings['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>",
        "description": "<?php echo htmlspecialchars($settings['meta_description'] ?? '', ENT_QUOTES, 'UTF-8'); ?>",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "<?php echo htmlspecialchars($settings['address'] ?? '', ENT_QUOTES, 'UTF-8'); ?>",
            "addressCountry": "VN"
        },
        "contactPoint": {
            "@type": "ContactPoint",
            "contactType": "Customer Service",
            "telephone": "<?php echo htmlspecialchars($settings['phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
        }
    }
    </script>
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
                    <li class="nav-item"><a class="nav-link" href="cars.php">Xe cho thuê</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Về chúng tôi</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">Liên hệ</a></li>
                    <li class="nav-item"><a href="admin/login.php" class="btn btn-sm btn-primary ms-2" style="color: white;"><i class="bi bi-box-arrow-in-right"></i> Đăng nhập Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <div class="hero">
        <div class="container">
            <h1>Duy Thành Phát</h1>
            <p><?php echo nl2br(htmlspecialchars($site_settings['homepage_banner'] ?? 'Giá rẻ, uy tín, chất lượng cao')); ?></p>
            <a href="cars.php" class="btn-hero">Xem danh sách xe</a>
            <a href="#contact" class="btn-hero" style="background: transparent; color: white; border: 2px solid white;">Liên hệ ngay</a>
        </div>
    </div>
    
    <!-- About Section -->
    <section class="section about" id="about">
        <div class="container">
            <h2>Về Duy Thành Phát</h2>
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <p class="about-content">
                        <?php 
                        $text = $site_settings['about_text'] ?? $site_settings['homepage_text'] ?? 'Công ty TNHH Duy Thành Phát là đơn vị cho thuê xe ô tô tự lái hàng đầu với đội ngũ xe hiện đại, bảo dưỡng kỹ lưỡng và giá cạnh tranh. Chúng tôi cam kết mang đến trải nghiệm cho thuê xe tuyệt vời cho khách hàng.';
                        echo nl2br(htmlspecialchars($text));
                        ?>
                    </p>
                </div>
            </div>
            
            <!-- Features -->
            <div class="features">
                <div class="feature-item">
                    <i class="bi bi-car-front-fill"></i>
                    <h4>💯 Xe Hiện Đại</h4>
                    <p>Những chiếc xe mới nhất, được bảo dưỡng định kỳ</p>
                </div>
                <div class="feature-item">
                    <i class="bi bi-shield-check"></i>
                    <h4>🛡️ An Toàn Tuyệt Đối</h4>
                    <p>Hệ thống an toàn tiên tiến, bảo hiểm đầy đủ</p>
                </div>
                <div class="feature-item">
                    <i class="bi bi-wallet2"></i>
                    <h4>💰 Giá Cạnh Tranh</h4>
                    <p>Giá rẻ nhất thị trường, không phí ẩn</p>
                </div>
                <div class="feature-item">
                    <i class="bi bi-people-fill"></i>
                    <h4>👥 Hỗ Trợ 24/7</h4>
                    <p>Đội ngũ hỗ trợ khách hàng luôn sẵn sàng</p>
                </div>
                <div class="feature-item">
                    <i class="bi bi-geo-alt-fill"></i>
                    <h4>📍 Nhiều Địa Điểm</h4>
                    <p>Giao nhận xe tại nhiều vị trí tiện lợi</p>
                </div>
                <div class="feature-item">
                    <i class="bi bi-lightning-fill"></i>
                    <h4>⚡ Nhanh Chóng</h4>
                    <p>Thủ tục cho thuê nhanh gọn, không tốn thời gian</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Featured Cars Section -->
    <section class="section featured-cars">
        <div class="container">
            <h2>🏆 Xe Nổi Bật</h2>
            <div class="row">
                <?php foreach ($featured_cars as $car): ?>
                <div class="col-md-6 col-lg-4 mb-4">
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
                            
                            <div class="car-specs">
                                <div class="spec">
                                    <strong><i class="bi bi-gear"></i> Hộp số</strong>
                                    <?php echo htmlspecialchars($car['transmission']); ?>
                                </div>
                                <div class="spec">
                                    <strong><i class="bi bi-fuel-pump"></i> Nhiên liệu</strong>
                                    <?php echo htmlspecialchars($car['fuel']); ?>
                                </div>
                            </div>
                            
                            <div class="car-price"><?php echo formatCurrency($car['price_per_day']); ?>/ngày</div>
                            
                            <div class="car-footer">
                                <a href="car-details.php?id=<?php echo $car['id']; ?>" class="btn-primary-custom">
                                    <i class="bi bi-eye"></i> Xem chi tiết
                                </a>
                                <a href="car-details.php?id=<?php echo $car['id']; ?>#booking" class="btn-primary-custom" style="background: #51cf66;">
                                    <i class="bi bi-calendar-check"></i> Đặt xe
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div style="text-align: center; margin-top: 40px;">
                <a href="cars.php" class="btn-hero">Xem tất cả xe</a>
            </div>
        </div>
    </section>
    
    <!-- Contact Section -->
    <section class="section" style="background: #f9f9f9;" id="contact">
        <div class="container">
            <h2>📞 Liên Hệ</h2>
            <div class="row">
                <div class="col-md-6 mx-auto">
                    <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);">
                        <div style="margin-bottom: 20px;">
                            <strong><i class="bi bi-telephone"></i> Điện thoại:</strong><br>
                            <a href="tel:<?php echo htmlspecialchars($site_settings['phone'] ?? ''); ?>" style="color: var(--primary); font-size: 18px;">
                                <?php echo htmlspecialchars($site_settings['phone'] ?? 'N/A'); ?>
                            </a>
                        </div>
                        <div style="margin-bottom: 20px;">
                            <strong><i class="bi bi-envelope"></i> Email:</strong><br>
                            <a href="mailto:<?php echo htmlspecialchars($site_settings['email'] ?? ''); ?>" style="color: var(--primary); font-size: 18px;">
                                <?php echo htmlspecialchars($site_settings['email'] ?? 'N/A'); ?>
                            </a>
                        </div>
                        <div>
                            <strong><i class="bi bi-geo-alt"></i> Địa chỉ:</strong><br>
                            <p><?php echo htmlspecialchars($site_settings['address'] ?? 'N/A'); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <h5>Về chúng tôi</h5>
                    <p class="footer-info">
                        <?php if ($site_settings['footer_text']): ?>
                            <?php echo nl2br(htmlspecialchars($site_settings['footer_text'])); ?>
                        <?php else: ?>
                            <strong><?php echo htmlspecialchars($site_settings['company_name'] ?? 'Duy Thành Phát'); ?></strong> - Công ty cho thuê xe tự lái uy tín, chuyên nghiệp.
                        <?php endif; ?>
                    </p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Thông tin</h5>
                    <p class="footer-info">
                        <strong>Địa chỉ:</strong> <?php echo htmlspecialchars($site_settings['address'] ?? 'N/A'); ?><br>
                        <strong>Điện thoại:</strong> <?php echo htmlspecialchars($site_settings['phone'] ?? 'N/A'); ?><br>
                        <strong>Email:</strong> <?php echo htmlspecialchars($site_settings['email'] ?? 'N/A'); ?>
                    </p>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Dịch vụ</h5>
                    <ul style="list-style: none; padding: 0;">
                        <li><a href="cars.php">Danh sách xe</a></li>
                        <li><a href="#about">Về chúng tôi</a></li>
                        <li><a href="#contact">Liên hệ</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5>Kết nối</h5>
                    <div style="display: flex; gap: 10px; margin-top: 15px;">
                        <?php if ($site_settings['facebook_url']): ?>
                            <a href="<?php echo htmlspecialchars($site_settings['facebook_url']); ?>" target="_blank" title="Facebook" style="color: white; font-size: 20px; transition: 0.3s;">
                                <i class="bi bi-facebook"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($site_settings['instagram_url']): ?>
                            <a href="<?php echo htmlspecialchars($site_settings['instagram_url']); ?>" target="_blank" title="Instagram" style="color: white; font-size: 20px; transition: 0.3s;">
                                <i class="bi bi-instagram"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($site_settings['twitter_url']): ?>
                            <a href="<?php echo htmlspecialchars($site_settings['twitter_url']); ?>" target="_blank" title="Twitter" style="color: white; font-size: 20px; transition: 0.3s;">
                                <i class="bi bi-twitter"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($site_settings['youtube_url']): ?>
                            <a href="<?php echo htmlspecialchars($site_settings['youtube_url']); ?>" target="_blank" title="YouTube" style="color: white; font-size: 20px; transition: 0.3s;">
                                <i class="bi bi-youtube"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($site_settings['zalo_url']): ?>
                            <a href="<?php echo htmlspecialchars($site_settings['zalo_url']); ?>" target="_blank" title="Zalo" style="color: white; font-size: 20px; transition: 0.3s;">
                                <i class="bi bi-chat-dots"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <hr style="opacity: 0.2;">
            <div class="text-center">
                <small>
                    <?php 
                    if (!empty($site_settings['footer_copyright'])) {
                        echo htmlspecialchars($site_settings['footer_copyright']);
                    } else {
                        echo '&copy; 2024 ' . htmlspecialchars($site_settings['company_name'] ?? 'Duy Thành Phát') . '. All rights reserved.';
                    }
                    ?>
                </small>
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
