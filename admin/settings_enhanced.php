<?php
/**
 * Admin Settings - Enhanced Company Info Management
 * PHP 8.2 Compatible - Professional & Modern
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/admin_auth.php';

requireLogin();
$admin = getCurrentAdmin();
$message = '';
$error = '';

// Function to ensure database columns exist
function ensureDatabaseColumns($pdo) {
    $columns_sql = [
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `company_short_name` VARCHAR(100) DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `city` VARCHAR(100) DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `website` VARCHAR(255) DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `logo_url` VARCHAR(255) DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `facebook_url` VARCHAR(255) DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `instagram_url` VARCHAR(255) DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `twitter_url` VARCHAR(255) DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `linkedin_url` VARCHAR(255) DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `youtube_url` VARCHAR(255) DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `zalo_url` VARCHAR(255) DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `messenger_url` VARCHAR(255) DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `primary_color` VARCHAR(7) DEFAULT '#667eea'",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `secondary_color` VARCHAR(7) DEFAULT '#764ba2'",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `meta_description` LONGTEXT DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `meta_keywords` VARCHAR(255) DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `contact_hours` VARCHAR(100) DEFAULT '8:00 - 20:00'",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `working_days` VARCHAR(100) DEFAULT 'Thứ 2 - Chủ nhật'",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `tax_id` VARCHAR(50) DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `business_registration` VARCHAR(100) DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `homepage_banner` LONGTEXT DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `about_text` LONGTEXT DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `footer_text` LONGTEXT DEFAULT ''",
        "ALTER TABLE `site_settings` ADD COLUMN IF NOT EXISTS `footer_copyright` VARCHAR(255) DEFAULT 'Công ty TNHH Duy Thành Phát'"
    ];
    
    try {
        foreach ($columns_sql as $sql) {
            $pdo->exec($sql);
        }
        return true;
    } catch (PDOException $e) {
        throw new Exception('Lỗi khi cập nhật cơ sở dữ liệu: ' . $e->getMessage());
    }
}

// Ensure all columns exist
try {
    ensureDatabaseColumns($pdo);
} catch (Exception $e) {
    $error = '⚠️ ' . $e->getMessage();
}

// Get current settings
$settings = null;
try {
    global $pdo;
    $stmt = $pdo->query("SELECT * FROM site_settings LIMIT 1");
    $settings = $stmt->fetch();
    if (!$settings) {
        // Insert default if none exist
        $pdo->exec("INSERT INTO site_settings (company_name, address, phone, email, homepage_text) 
                    VALUES ('Công ty TNHH Duy Thành Phát', '', '', '', '')");
        $stmt = $pdo->query("SELECT * FROM site_settings LIMIT 1");
        $settings = $stmt->fetch();
    }
} catch (PDOException $e) {
    $error = 'Lỗi: ' . $e->getMessage();
}

// Handle settings update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $company_name = trim($_POST['company_name'] ?? '');
        $company_short_name = trim($_POST['company_short_name'] ?? '');
        $address = trim($_POST['address'] ?? '');
        $city = trim($_POST['city'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $website = trim($_POST['website'] ?? '');
        $logo_url = $settings['logo_url'] ?? ''; // Default to existing
        
        // Handle logo file upload
        if (isset($_FILES['logo_file']) && $_FILES['logo_file']['error'] === UPLOAD_ERR_OK) {
            $allowed = ['image/png', 'image/jpeg', 'image/gif', 'image/svg+xml', 'image/webp'];
            if (in_array($_FILES['logo_file']['type'], $allowed)) {
                $upload_dir = __DIR__ . '/../uploads/';
                if (!is_dir($upload_dir)) {
                    mkdir($upload_dir, 0755, true);
                }
                $filename = 'logo_' . time() . '_' . basename($_FILES['logo_file']['name']);
                $filepath = $upload_dir . $filename;
                if (move_uploaded_file($_FILES['logo_file']['tmp_name'], $filepath)) {
                    $logo_url = 'uploads/' . $filename;
                } else {
                    throw new Exception('Không thể tải file logo!');
                }
            } else {
                throw new Exception('Chỉ chấp nhận hình ảnh (PNG, JPG, GIF, SVG, WebP)!');
            }
        }
        
        // Social Media
        $facebook_url = trim($_POST['facebook_url'] ?? '');
        $instagram_url = trim($_POST['instagram_url'] ?? '');
        $twitter_url = trim($_POST['twitter_url'] ?? '');
        $linkedin_url = trim($_POST['linkedin_url'] ?? '');
        $youtube_url = trim($_POST['youtube_url'] ?? '');
        $zalo_url = trim($_POST['zalo_url'] ?? '');
        $messenger_url = trim($_POST['messenger_url'] ?? '');
        
        // Branding
        $primary_color = trim($_POST['primary_color'] ?? '#667eea');
        $secondary_color = trim($_POST['secondary_color'] ?? '#764ba2');
        
        // SEO
        $meta_description = trim($_POST['meta_description'] ?? '');
        $meta_keywords = trim($_POST['meta_keywords'] ?? '');
        
        // Contact Info
        $contact_hours = trim($_POST['contact_hours'] ?? '8:00 - 20:00');
        $working_days = trim($_POST['working_days'] ?? 'Thứ 2 - Chủ nhật');
        
        // Content
        $about_text = $_POST['about_text'] ?? '';
        $homepage_banner = $_POST['homepage_banner'] ?? '';
        $footer_text = $_POST['footer_text'] ?? '';
        $footer_copyright = trim($_POST['footer_copyright'] ?? 'Công ty TNHH Duy Thành Phát');
        
        // Business Info
        $tax_id = trim($_POST['tax_id'] ?? '');
        $business_registration = trim($_POST['business_registration'] ?? '');

        if (empty($error)) {
            global $pdo;
            $stmt = $pdo->prepare(
                "UPDATE site_settings SET 
                 company_name = ?, company_short_name = ?, address = ?, city = ?, phone = ?, email = ?, website = ?, logo_url = ?,
                 facebook_url = ?, instagram_url = ?, twitter_url = ?, linkedin_url = ?, youtube_url = ?, zalo_url = ?, messenger_url = ?,
                 primary_color = ?, secondary_color = ?,
                 meta_description = ?, meta_keywords = ?,
                 contact_hours = ?, working_days = ?,
                 about_text = ?, homepage_banner = ?, footer_text = ?, footer_copyright = ?,
                 tax_id = ?, business_registration = ?
                 WHERE id = ?"
            );
            $stmt->execute([
                $company_name, $company_short_name, $address, $city, $phone, $email, $website, $logo_url,
                $facebook_url, $instagram_url, $twitter_url, $linkedin_url, $youtube_url, $zalo_url, $messenger_url,
                $primary_color, $secondary_color,
                $meta_description, $meta_keywords,
                $contact_hours, $working_days,
                $about_text, $homepage_banner, $footer_text, $footer_copyright,
                $tax_id, $business_registration,
                $settings['id']
            ]);
        }
        
        $message = '✅ Cập nhật thông tin thành công!';
        
        // Refresh settings
        $stmt = $pdo->prepare("SELECT * FROM site_settings WHERE id = ?");
        $stmt->execute([$settings['id']]);
        $settings = $stmt->fetch();
    } catch (Exception $e) {
        $error = '❌ Lỗi: ' . $e->getMessage();
    }
}

function sanitize($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cài đặt - Quản trị viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
        }
        
        body {
            background: linear-gradient(135deg, #667eea08 0%, #764ba208 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .page-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 30px 0;
            margin-bottom: 30px;
        }
        
        .page-header h1 {
            font-size: 28px;
            font-weight: 700;
        }
        
        .page-header .btn {
            font-size: 14px;
            padding: 8px 16px;
        }
        
        .section-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            border-left: 4px solid var(--primary);
        }
        
        .section-title {
            font-size: 18px;
            font-weight: 600;
            color: #333;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-title i {
            color: var(--primary);
            font-size: 22px;
        }
        
        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 8px;
        }
        
        .form-control, .form-select, textarea {
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            padding: 10px 15px;
            font-size: 14px;
            transition: 0.3s;
        }
        
        .form-control:focus, .form-select:focus, textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .color-input-group {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .color-input-group input[type="color"] {
            width: 60px;
            height: 40px;
            border-radius: 6px;
            cursor: pointer;
        }
        
        .form-text {
            font-size: 13px;
            color: #999;
            margin-top: 5px;
            display: block;
        }
        
        .btn-save {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            border: none;
            padding: 12px 40px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 20px;
        }
        
        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }
        
        .row-2col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 15px;
        }
        
        @media (max-width: 768px) {
            .row-2col {
                grid-template-columns: 1fr;
            }
        }
        
        .alert {
            border-radius: 8px;
            border: none;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
        }
        
        .alert-danger {
            background: #f8d7da;
            color: #721c24;
        }
        
        .form-section {
            margin-bottom: 10px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .form-section:last-child {
            border-bottom: none;
        }

        .social-input-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .social-input-group i {
            width: 30px;
            text-align: center;
            color: var(--primary);
            font-size: 18px;
        }

        .social-input-group input {
            flex: 1;
        }
    </style>
</head>
<body>
    <!-- Page Header -->
    <div class="page-header">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1><i class="bi bi-gear"></i> Cài đặt Hệ thống</h1>
                    <p class="mb-0">Quản lý thông tin công ty, mạng xã hội và cài đặt website</p>
                </div>
                <div>
                    <a href="settings.php" class="btn btn-outline-light btn-sm" style="margin-right: 8px;"><i class="bi bi-info-circle"></i> Cơ bản</a>
                    <a href="settings_enhanced.php" class="btn btn-light btn-sm"><i class="bi bi-sliders"></i> Nâng cao</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Sidebar for Mobile -->
    <div class="container mt-3">
        <a href="dashboard.php" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Quay lại Dashboard</a>
    </div>

    <!-- Main Content -->
    <div class="container mb-5">
        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($settings): ?>
            <form method="POST" enctype="multipart/form-data">
                <!-- 1. COMPANY INFO SECTION -->
                <div class="section-card">
                    <div class="section-title">
                        <i class="bi bi-building"></i>
                        Thông tin Công ty
                    </div>
                    
                    <div class="row-2col">
                        <div>
                            <label class="form-label">Tên công ty</label>
                            <input type="text" class="form-control" name="company_name" 
                                   value="<?php echo sanitize($settings['company_name'] ?? ''); ?>" required>
                            <small class="form-text">Tên đầy đủ của công ty</small>
                        </div>
                        <div>
                            <label class="form-label">Tên viết tắt</label>
                            <input type="text" class="form-control" name="company_short_name" 
                                   value="<?php echo sanitize($settings['company_short_name'] ?? ''); ?>">
                            <small class="form-text">VD: Duy Thành Phát</small>
                        </div>
                    </div>

                    <div class="row-2col">
                        <div>
                            <label class="form-label">Địa chỉ</label>
                            <input type="text" class="form-control" name="address" 
                                   value="<?php echo sanitize($settings['address'] ?? ''); ?>"
                                   placeholder="Số nhà, đường, phường">
                        </div>
                        <div>
                            <label class="form-label">Thành phố</label>
                            <input type="text" class="form-control" name="city" 
                                   value="<?php echo sanitize($settings['city'] ?? ''); ?>"
                                   placeholder="TP. Hồ Chí Minh">
                        </div>
                    </div>

                    <div class="row-2col">
                        <div>
                            <label class="form-label">Số điện thoại</label>
                            <input type="tel" class="form-control" name="phone" 
                                   value="<?php echo sanitize($settings['phone'] ?? ''); ?>" 
                                   placeholder="+84 9 1234 5678">
                        </div>
                        <div>
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" 
                                   value="<?php echo sanitize($settings['email'] ?? ''); ?>" 
                                   placeholder="info@company.vn">
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Website</label>
                        <input type="url" class="form-control" name="website" 
                               value="<?php echo sanitize($settings['website'] ?? ''); ?>"
                               placeholder="https://duythanhphat.vn">
                    </div>
                    
                    <div>
                        <label class="form-label">Logo Công Ty</label>
                        <input type="file" class="form-control" name="logo_file" 
                               accept="image/png,image/jpeg,image/gif,image/svg+xml,image/webp">
                        <small class="form-text">PNG, JPG, GIF, SVG, WebP (Tải lên logo mới hoặc để trống để giữ logo cũ)</small>
                        
                        <?php if ($settings['logo_url']): ?>
                            <div style="margin-top: 15px;">
                                <small class="form-text">Logo hiện tại:</small><br>
                                <img src="<?php echo htmlspecialchars($settings['logo_url']); ?>" 
                                     alt="Current Logo" style="height: 80px; margin-top: 10px; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- 2. BUSINESS INFO SECTION -->
                <div class="section-card">
                    <div class="section-title">
                        <i class="bi bi-file-text"></i>
                        Thông tin Kinh doanh
                    </div>

                    <div class="row-2col">
                        <div>
                            <label class="form-label">Mã số Thuế</label>
                            <input type="text" class="form-control" name="tax_id"
                                   value="<?php echo sanitize($settings['tax_id'] ?? ''); ?>"
                                   placeholder="VD: 0123456789">
                            <small class="form-text">Mã số thuế của công ty</small>
                        </div>
                        <div>
                            <label class="form-label">Số Đăng ký Kinh doanh</label>
                            <input type="text" class="form-control" name="business_registration"
                                   value="<?php echo sanitize($settings['business_registration'] ?? ''); ?>"
                                   placeholder="VD: 0123456789-001-01-01">
                        </div>
                    </div>
                </div>

                <!-- 3. CONTACT INFO SECTION -->
                <div class="section-card">
                    <div class="section-title">
                        <i class="bi bi-clock"></i>
                        Giờ làm việc & Khả dụng
                    </div>

                    <div class="row-2col">
                        <div>
                            <label class="form-label">Giờ làm việc</label>
                            <input type="text" class="form-control" name="contact_hours"
                                   value="<?php echo sanitize($settings['contact_hours'] ?? ''); ?>"
                                   placeholder="VD: 8:00 - 20:00">
                            <small class="form-text">Giờ mở cửa hàng ngày</small>
                        </div>
                        <div>
                            <label class="form-label">Ngày làm việc</label>
                            <input type="text" class="form-control" name="working_days"
                                   value="<?php echo sanitize($settings['working_days'] ?? ''); ?>"
                                   placeholder="VD: Thứ 2 - Chủ nhật">
                            <small class="form-text">Các ngày hoạt động</small>
                        </div>
                    </div>
                </div>

                <!-- 4. SOCIAL MEDIA SECTION -->
                <div class="section-card">
                    <div class="section-title">
                        <i class="bi bi-share"></i>
                        Mạng Xã Hội
                    </div>

                    <div class="social-input-group">
                        <i class="bi bi-facebook"></i>
                        <input type="url" class="form-control" name="facebook_url"
                               value="<?php echo sanitize($settings['facebook_url'] ?? ''); ?>"
                               placeholder="https://facebook.com/yourpage">
                    </div>

                    <div class="social-input-group">
                        <i class="bi bi-instagram"></i>
                        <input type="url" class="form-control" name="instagram_url"
                               value="<?php echo sanitize($settings['instagram_url'] ?? ''); ?>"
                               placeholder="https://instagram.com/yourprofile">
                    </div>

                    <div class="social-input-group">
                        <i class="bi bi-twitter"></i>
                        <input type="url" class="form-control" name="twitter_url"
                               value="<?php echo sanitize($settings['twitter_url'] ?? ''); ?>"
                               placeholder="https://twitter.com/yourprofile">
                    </div>

                    <div class="social-input-group">
                        <i class="bi bi-linkedin"></i>
                        <input type="url" class="form-control" name="linkedin_url"
                               value="<?php echo sanitize($settings['linkedin_url'] ?? ''); ?>"
                               placeholder="https://linkedin.com/company/yourcompany">
                    </div>

                    <div class="social-input-group">
                        <i class="bi bi-youtube"></i>
                        <input type="url" class="form-control" name="youtube_url"
                               value="<?php echo sanitize($settings['youtube_url'] ?? ''); ?>"
                               placeholder="https://youtube.com/@yourchannel">
                    </div>

                    <div class="social-input-group">
                        <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' width='18' height='18'%3E%3Cpath fill='%23667eea' d='M20.52 3.449C19.99 5.67 17.7 8 14.58 8v-2c1.95 0 3.64-1.195 4.477-2.91-.502.147-1.047.24-1.617.24-2.57 0-4.858-1.882-5.256-4.542-1.03-.03-2.047-.14-3.058-.366C9.7 3.37 12.05 5.5 14.58 5.5v2c-3.72 0-6.86-2.825-7.07-6.408C6.8.865 5.823.63 4.81.645c-.05.49-.08.98-.08 1.475 0 3.585 2.775 6.553 6.315 6.76-.33-1.52-.84-2.95-1.49-4.25l1.41-.35c.75 1.48 1.33 3.05 1.68 4.65 3.405-.155 6.434-2.505 7.29-5.735z'/%3E%3C/svg%3E" alt="Zalo" style="width: 18px; height: 18px; filter: hue-rotate(200deg);">
                        <input type="url" class="form-control" name="zalo_url"
                               value="<?php echo sanitize($settings['zalo_url'] ?? ''); ?>"
                               placeholder="Link Zalo (nếu có)">
                    </div>

                    <div class="social-input-group">
                        <i class="bi bi-chat-left-dots"></i>
                        <input type="url" class="form-control" name="messenger_url"
                               value="<?php echo sanitize($settings['messenger_url'] ?? ''); ?>"
                               placeholder="https://m.me/yourpage">
                    </div>
                </div>

                <!-- 5. BRANDING SECTION -->
                <div class="section-card">
                    <div class="section-title">
                        <i class="bi bi-palette"></i>
                        Màu sắc & Branding
                    </div>

                    <div class="row-2col">
                        <div>
                            <label class="form-label">Màu chính (Primary)</label>
                            <div class="color-input-group">
                                <input type="color" name="primary_color"
                                       value="<?php echo htmlspecialchars($settings['primary_color'] ?? '#667eea'); ?>">
                                <input type="text" class="form-control" 
                                       value="<?php echo htmlspecialchars($settings['primary_color'] ?? '#667eea'); ?>" readonly>
                            </div>
                            <small class="form-text">Màu sắc chính của website</small>
                        </div>
                        <div>
                            <label class="form-label">Màu phụ (Secondary)</label>
                            <div class="color-input-group">
                                <input type="color" name="secondary_color"
                                       value="<?php echo htmlspecialchars($settings['secondary_color'] ?? '#764ba2'); ?>">
                                <input type="text" class="form-control"
                                       value="<?php echo htmlspecialchars($settings['secondary_color'] ?? '#764ba2'); ?>" readonly>
                            </div>
                            <small class="form-text">Màu phụ dùng cho gradients</small>
                        </div>
                    </div>
                </div>

                <!-- 6. SEO SECTION -->
                <div class="section-card">
                    <div class="section-title">
                        <i class="bi bi-search"></i>
                        SEO & Meta Tags
                    </div>

                    <div>
                        <label class="form-label">Meta Description</label>
                        <textarea class="form-control" name="meta_description" rows="2"
                                  placeholder="Mô tả ngắn gọn về công ty (160 ký tự)"><?php echo htmlspecialchars($settings['meta_description'] ?? ''); ?></textarea>
                        <small class="form-text">Hiển thị trên kết quả tìm kiếm Google</small>
                    </div>

                    <div class="mt-3">
                        <label class="form-label">Meta Keywords</label>
                        <input type="text" class="form-control" name="meta_keywords"
                               value="<?php echo sanitize($settings['meta_keywords'] ?? ''); ?>"
                               placeholder="cho thuê xe, xe tự lái, Duy Thành Phát">
                        <small class="form-text">Từ khóa tìm kiếm (cách nhau bằng dấu phẩy)</small>
                    </div>
                </div>

                <!-- 7. CONTENT SECTION -->
                <div class="section-card">
                    <div class="section-title">
                        <i class="bi bi-file-earmark-text"></i>
                        Nội dung Trang web
                    </div>

                    <div>
                        <label class="form-label">Văn bản Banner Trang chủ</label>
                        <textarea class="form-control" name="homepage_banner" rows="3"
                                  placeholder="Nội dung của banner trên trang chủ"><?php echo htmlspecialchars($settings['homepage_banner'] ?? ''); ?></textarea>
                    </div>

                    <div class="mt-3">
                        <label class="form-label">Văn bản Giới thiệu</label>
                        <textarea class="form-control" name="about_text" rows="4"
                                  placeholder="Nội dung phần 'Về chúng tôi' trên trang web"><?php echo htmlspecialchars($settings['about_text'] ?? ''); ?></textarea>
                    </div>

                    <div class="mt-3">
                        <label class="form-label">Văn bản Footer</label>
                        <textarea class="form-control" name="footer_text" rows="3"
                                  placeholder="Nội dung chân trang website"><?php echo htmlspecialchars($settings['footer_text'] ?? ''); ?></textarea>
                    </div>

                    <div class="mt-3">
                        <label class="form-label">Copyright</label>
                        <input type="text" class="form-control" name="footer_copyright"
                               value="<?php echo sanitize($settings['footer_copyright'] ?? ''); ?>"
                               placeholder="&copy; 2024 Công ty TNHH Duy Thành Phát">
                        <small class="form-text">Text bản quyền ở footer</small>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-save">
                    <i class="bi bi-check-lg"></i> Lưu Cài đặt
                </button>
            </form>
        <?php else: ?>
            <div class="alert alert-danger">
                <i class="bi bi-exclamation-triangle"></i> Không thể tải cài đặt
            </div>
        <?php endif; ?>
    </div>

    <!-- Back Button -->
    <div class="container mb-4">
        <a href="dashboard.php" class="btn btn-outline-primary">
            <i class="bi bi-arrow-left"></i> Quay lại Dashboard
        </a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
