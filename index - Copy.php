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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: <?php echo htmlspecialchars($site_settings['primary_color'] ?? '#667eea'); ?>;
            --secondary: <?php echo htmlspecialchars($site_settings['secondary_color'] ?? '#764ba2'); ?>;
            --dark: #1a1a2e;
            --light-bg: #f8f9fc;
            --text-muted: #6c757d;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Helvetica Neue', sans-serif;
            background: white;
            color: #333;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        .container {
            max-width: 1200px;
        }

        /* Navbar Styling */
        .navbar {
            background: white;
            box-shadow: 0 2px 12px rgba(0, 0, 0, 0.06);
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 999;
            transition: all 0.3s ease;
        }

        .navbar:hover {
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary) !important;
            font-size: 26px;
            letter-spacing: -0.5px;
        }

        .nav-link {
            font-weight: 500;
            margin: 0 12px;
            color: #555 !important;
            transition: all 0.3s ease;
            position: relative;
            font-size: 15px;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }

        .nav-link:hover {
            color: var(--primary) !important;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Hero Section - Modern Design */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 120px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
            min-height: 600px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 600px;
            height: 600px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
            animation: float 6s ease-in-out infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -5%;
            width: 400px;
            height: 400px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 50%;
            animation: float 8s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(30px); }
        }

        .hero .container {
            position: relative;
            z-index: 2;
        }

        .hero h1 {
            font-size: 56px;
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: -1px;
            line-height: 1.2;
            text-shadow: 0 3px 15px rgba(0, 0, 0, 0.2);
            animation: slideInDown 0.8s ease;
        }

        .hero p {
            font-size: 22px;
            margin-bottom: 40px;
            opacity: 0.95;
            font-weight: 300;
            animation: slideInUp 0.8s ease 0.2s both;
        }

        @keyframes slideInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn-hero {
            display: inline-block;
            padding: 14px 50px;
            background: white;
            color: var(--primary);
            border-radius: 50px;
            text-decoration: none;
            margin: 0 12px;
            font-weight: 700;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
            position: relative;
            z-index: 2;
            font-size: 16px;
            border: 3px solid white;
            animation: slideInUp 0.8s ease 0.4s both;
        }

        .btn-hero:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
            background: rgba(255, 255, 255, 0.95);
        }

        /* Sections */
        .section {
            padding: 100px 20px;
            background: white;
        }

        .section h2 {
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 60px;
            text-align: center;
            color: var(--dark);
            letter-spacing: -1px;
        }

        /* About Section */
        .about {
            background: linear-gradient(180deg, var(--light-bg) 0%, white 100%);
        }

        .about-content {
            font-size: 18px;
            line-height: 1.9;
            color: #555;
            text-align: center;
            margin-bottom: 60px;
        }

        /* Features Grid */
        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 35px;
            margin-top: 0;
        }

        .feature-item {
            background: white;
            padding: 40px;
            border-radius: 14px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.06);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 3px solid transparent;
            position: relative;
        }

        .feature-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 14px 14px 0 0;
            transform: scaleX(0);
            transform-origin: left;
            transition: transform 0.4s ease;
        }

        .feature-item:hover::before {
            transform: scaleX(1);
        }

        .feature-item:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.12);
            border-color: rgba(102, 126, 234, 0.1);
        }

        .feature-item i {
            font-size: 50px;
            color: var(--primary);
            margin-bottom: 20px;
            display: inline-block;
            transition: all 0.4s ease;
            background: rgba(102, 126, 234, 0.1);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .feature-item:hover i {
            transform: scale(1.15) rotateZ(10deg);
            background: rgba(102, 126, 234, 0.2);
        }

        .feature-item h4 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 15px;
            color: var(--dark);
            letter-spacing: -0.5px;
        }

        .feature-item p {
            color: #777;
            font-size: 15px;
            line-height: 1.7;
        }

        /* Featured Cars */
        .featured-cars {
            background: white;
        }

        .car-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            height: 100%;
            display: flex;
            flex-direction: column;
            border: 2px solid transparent;
        }

        .car-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
            border-color: rgba(102, 126, 234, 0.2);
        }

        .car-image {
            position: relative;
            width: 100%;
            height: 280px;
            overflow: hidden;
            background: linear-gradient(135deg, var(--light-bg), #e9ecef);
            border-bottom: 3px solid var(--light-bg);
        }

        .car-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .car-card:hover .car-image img {
            transform: scale(1.15) rotate(2deg);
        }

        .car-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 8px 18px;
            border-radius: 25px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .car-info {
            padding: 35px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .car-title {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 8px;
            color: var(--dark);
            letter-spacing: -0.5px;
        }

        .car-brand {
            color: #999;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .car-specs {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 25px;
            padding: 20px;
            background: var(--light-bg);
            border-radius: 10px;
            font-size: 13px;
        }

        .spec {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #666;
        }

        .spec i {
            color: var(--primary);
            font-weight: bold;
        }

        .spec strong {
            display: block;
            color: var(--dark);
            font-weight: 700;
            font-size: 14px;
        }

        .car-price {
            font-size: 32px;
            font-weight: 800;
            color: var(--primary);
            margin-bottom: 25px;
            letter-spacing: -0.5px;
        }

        .car-price small {
            font-size: 14px;
            color: #999;
            font-weight: 400;
        }

        .car-footer {
            display: flex;
            gap: 12px;
            margin-top: auto;
        }

        .btn-primary-custom {
            flex: 1;
            padding: 12px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            text-align: center;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-primary-custom:nth-child(2) {
            background: linear-gradient(135deg, #51cf66, #37b24d);
            box-shadow: 0 4px 12px rgba(81, 207, 102, 0.3);
        }

        .btn-primary-custom:nth-child(2):hover {
            box-shadow: 0 8px 20px rgba(81, 207, 102, 0.4);
        }

        /* Footer */
        .footer {
            background: linear-gradient(180deg, #1a1a2e 0%, #252d47 100%);
            color: #ccc;
            padding: 80px 20px 30px;
            border-top: 3px solid var(--primary);
        }

        .footer h5 {
            font-weight: 800;
            margin-bottom: 25px;
            color: white;
            border-bottom: 3px solid var(--primary);
            padding-bottom: 12px;
            display: inline-block;
            font-size: 16px;
            letter-spacing: -0.5px;
        }

        .footer-info {
            color: #aaa;
            line-height: 2;
            font-size: 14px;
        }

        .footer a {
            color: #aaa;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer a:hover {
            color: var(--primary);
            transform: translateX(3px);
            display: inline-block;
        }

        .footer ul {
            list-style: none;
            padding: 0;
        }

        .footer ul li {
            margin-bottom: 12px;
        }

        .footer small {
            color: #777;
            font-weight: 500;
        }

        /* Floating Contact Buttons */
        .floating-contact {
            position: fixed;
            right: 25px;
            bottom: 25px;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .floating-btn {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            text-decoration: none;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(5px);
        }

        .floating-btn:hover {
            transform: scale(1.15) translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .floating-btn-zalo {
            background: linear-gradient(135deg, #0a7cff 0%, #054ba0 100%);
            z-index: 1001;
        }

        .floating-btn-phone {
            background: linear-gradient(135deg, #34a853 0%, #188038 100%);
            z-index: 1001;
        }

        .floating-btn-messenger {
            background: linear-gradient(135deg, #006aff 0%, #0084ff 100%) !important;
            z-index: 1002;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero {
                padding: 80px 20px;
                min-height: auto;
            }

            .hero h1 {
                font-size: 36px;
                margin-bottom: 15px;
            }

            .hero p {
                font-size: 18px;
                margin-bottom: 25px;
            }

            .btn-hero {
                display: block;
                margin: 8px auto;
                width: calc(100% - 40px);
                max-width: 100%;
            }

            .section h2 {
                font-size: 32px;
                margin-bottom: 35px;
            }

            .features {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .feature-item {
                padding: 30px 20px;
            }

            .car-footer {
                flex-direction: column;
                gap: 8px;
            }

            .car-specs {
                grid-template-columns: 1fr;
                gap: 12px;
                padding: 15px;
            }

            .floating-contact {
                right: 15px;
                bottom: 15px;
                gap: 10px;
            }

            .floating-btn {
                width: 50px;
                height: 50px;
                font-size: 20px;
            }

            .footer {
                padding: 50px 20px 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <?php if ($site_settings['logo_url']): ?>
                    <img src="<?php echo htmlspecialchars($site_settings['logo_url']); ?>" alt="Logo" style="height: 40px; margin-right: 10px;">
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
                    <li class="nav-item"><a href="admin/login.php" class="btn btn-sm btn-primary ms-2" style="color: white;"><i class="bi bi-box-arrow-in-right"></i> Admin</a></li>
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
    <section class="section" style="background: linear-gradient(135deg, #1a1a2e 0%, #252d47 100%); color: white;" id="contact">
        <div class="container">
            <h2 style="color: white;">📞 Liên Hệ</h2>
            <div class="row mt-5">
                <div class="col-md-4 mb-4">
                    <div style="text-align: center; padding: 35px; background: rgba(255, 255, 255, 0.1); border-radius: 14px; border: 2px solid rgba(255, 255, 255, 0.15); transition: all 0.3s ease; backdrop-filter: blur(10px);" onmouseover="this.style.background='rgba(255, 255, 255, 0.15)'; this.style.borderColor='var(--primary)'; this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 40px rgba(0, 0, 0, 0.2)'" onmouseout="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.borderColor='rgba(255, 255, 255, 0.15)'; this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                        <i class="bi bi-telephone-fill" style="font-size: 36px; color: var(--primary); margin-bottom: 15px;"></i>
                        <strong style="display: block; margin-bottom: 10px; font-size: 16px;">Điện thoại</strong>
                        <a href="tel:<?php echo htmlspecialchars($site_settings['phone'] ?? ''); ?>" style="color: white; text-decoration: none; font-size: 18px; font-weight: 700; transition: color 0.3s ease;">
                            <?php echo htmlspecialchars($site_settings['phone'] ?? 'N/A'); ?>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div style="text-align: center; padding: 35px; background: rgba(255, 255, 255, 0.1); border-radius: 14px; border: 2px solid rgba(255, 255, 255, 0.15); transition: all 0.3s ease; backdrop-filter: blur(10px);" onmouseover="this.style.background='rgba(255, 255, 255, 0.15)'; this.style.borderColor='var(--primary)'; this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 40px rgba(0, 0, 0, 0.2)'" onmouseout="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.borderColor='rgba(255, 255, 255, 0.15)'; this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                        <i class="bi bi-envelope-fill" style="font-size: 36px; color: var(--primary); margin-bottom: 15px;"></i>
                        <strong style="display: block; margin-bottom: 10px; font-size: 16px;">Email</strong>
                        <a href="mailto:<?php echo htmlspecialchars($site_settings['email'] ?? ''); ?>" style="color: white; text-decoration: none; font-size: 18px; font-weight: 700; transition: color 0.3s ease;">
                            <?php echo htmlspecialchars($site_settings['email'] ?? 'N/A'); ?>
                        </a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div style="text-align: center; padding: 35px; background: rgba(255, 255, 255, 0.1); border-radius: 14px; border: 2px solid rgba(255, 255, 255, 0.15); transition: all 0.3s ease; backdrop-filter: blur(10px);" onmouseover="this.style.background='rgba(255, 255, 255, 0.15)'; this.style.borderColor='var(--primary)'; this.style.transform='translateY(-5px)'; this.style.boxShadow='0 15px 40px rgba(0, 0, 0, 0.2)'" onmouseout="this.style.background='rgba(255, 255, 255, 0.1)'; this.style.borderColor='rgba(255, 255, 255, 0.15)'; this.style.transform='translateY(0)'; this.style.boxShadow='none'">
                        <i class="bi bi-geo-alt-fill" style="font-size: 36px; color: var(--primary); margin-bottom: 15px;"></i>
                        <strong style="display: block; margin-bottom: 10px; font-size: 16px;">Địa chỉ</strong>
                        <p style="color: white; font-size: 14px; margin: 0;">
                            <?php echo htmlspecialchars($site_settings['address'] ?? 'N/A'); ?>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row mb-5">
                <div class="col-md-3 mb-4">
                    <h5>Về Công Ty</h5>
                    <p class="footer-info">
                        <?php if ($site_settings['footer_text']): ?>
                            <?php echo nl2br(htmlspecialchars($site_settings['footer_text'])); ?>
                        <?php else: ?>
                            <strong><?php echo htmlspecialchars($site_settings['company_name'] ?? 'Duy Thành Phát'); ?></strong><br>Công ty cho thuê xe tự lái uy tín, chuyên nghiệp.
                        <?php endif; ?>
                    </p>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Thông Tin</h5>
                    <p class="footer-info">
                        <strong style="color: white;">📍 Địa chỉ:</strong><br>
                        <?php echo htmlspecialchars($site_settings['address'] ?? 'N/A'); ?><br><br>
                        <strong style="color: white;">☎️ Điện thoại:</strong><br>
                        <a href="tel:<?php echo htmlspecialchars($site_settings['phone'] ?? ''); ?>" style="color: #aaa;">
                            <?php echo htmlspecialchars($site_settings['phone'] ?? 'N/A'); ?>
                        </a>
                    </p>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Dịch Vụ</h5>
                    <ul style="list-style: none; padding: 0;">
                        <li style="margin-bottom: 12px;"><a href="index.php" style="color: #aaa; text-decoration: none; transition: all 0.3s ease;">🏠 Trang chủ</a></li>
                        <li style="margin-bottom: 12px;"><a href="cars.php" style="color: #aaa; text-decoration: none; transition: all 0.3s ease;">🚗 Xe cho thuê</a></li>
                        <li style="margin-bottom: 12px;"><a href="#about" style="color: #aaa; text-decoration: none; transition: all 0.3s ease;">ℹ️ Về chúng tôi</a></li>
                        <li><a href="#contact" style="color: #aaa; text-decoration: none; transition: all 0.3s ease;">📞 Liên hệ</a></li>
                    </ul>
                </div>
                <div class="col-md-3 mb-4">
                    <h5>Kết Nối</h5>
                    <div style="display: flex; gap: 15px; margin-top: 20px; flex-wrap: wrap;">
                        <?php if ($site_settings['facebook_url']): ?>
                            <a href="<?php echo htmlspecialchars($site_settings['facebook_url']); ?>" target="_blank" title="Facebook" style="width: 45px; height: 45px; background: rgba(102, 126, 234, 0.2); border: 2px solid rgba(102, 126, 234, 0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary); transition: all 0.3s ease;">
                                <i class="bi bi-facebook"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($site_settings['instagram_url']): ?>
                            <a href="<?php echo htmlspecialchars($site_settings['instagram_url']); ?>" target="_blank" title="Instagram" style="width: 45px; height: 45px; background: rgba(102, 126, 234, 0.2); border: 2px solid rgba(102, 126, 234, 0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary); transition: all 0.3s ease;">
                                <i class="bi bi-instagram"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($site_settings['zalo_url']): ?>
                            <a href="<?php echo htmlspecialchars($site_settings['zalo_url']); ?>" target="_blank" title="Zalo" style="width: 45px; height: 45px; background: rgba(102, 126, 234, 0.2); border: 2px solid rgba(102, 126, 234, 0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary); transition: all 0.3s ease;">
                                <i class="bi bi-chat-dots"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($site_settings['youtube_url']): ?>
                            <a href="<?php echo htmlspecialchars($site_settings['youtube_url']); ?>" target="_blank" title="YouTube" style="width: 45px; height: 45px; background: rgba(102, 126, 234, 0.2); border: 2px solid rgba(102, 126, 234, 0.3); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--primary); transition: all 0.3s ease;">
                                <i class="bi bi-youtube"></i>
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <hr style="opacity: 0.2; margin: 30px 0;">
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
