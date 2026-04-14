<?php
/**
 * Admin Manage Cars - CRUD Operations
 * PHP 8.2 Compatible
 */

require_once __DIR__ . '/../includes/admin_auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
$admin = getCurrentAdmin();
$cars = getAllCars();
$message = '';
$error = '';

// Handle car operations (Add, Update, Delete)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    // Add or Update Car
    if ($action === 'save') {
        global $pdo;
        
        $car_id = $_POST['car_id'] ?? null;
        $name = sanitize($_POST['name'] ?? '');
        $brand = sanitize($_POST['brand'] ?? '');
        $type = $_POST['type'] ?? '';
        $price_per_day = (float)($_POST['price_per_day'] ?? 0);
        $transmission = $_POST['transmission'] ?? '';
        $fuel = $_POST['fuel'] ?? '';
        $description = $_POST['description'] ?? '';
        $status = $_POST['status'] ?? 'Available';
        
        // Validation
        if (empty($name) || empty($brand) || empty($type) || $price_per_day <= 0) {
            $error = 'Vui lòng điền đầy đủ thông tin bắt buộc';
        } else {
            try {
                $main_image = null;
                
                // Handle image upload
                if (!empty($_FILES['main_image']['tmp_name'])) {
                    $upload_result = uploadCarImage($_FILES['main_image']);
                    if (!$upload_result['success']) {
                        $error = $upload_result['error'];
                    } else {
                        $main_image = $upload_result['filename'];
                    }
                }
                
                if (empty($error)) {
                    if ($car_id) {
                        // Update existing car
                        $sql = "UPDATE cars SET name = ?, brand = ?, type = ?, price_per_day = ?, transmission = ?, fuel = ?, description = ?, status = ?";
                        $params = [$name, $brand, $type, $price_per_day, $transmission, $fuel, $description, $status];
                        
                        if ($main_image) {
                            $sql .= ", main_image = ?";
                            $params[] = $main_image;
                        }
                        
                        $sql .= " WHERE id = ?";
                        $params[] = $car_id;
                        
                        $stmt = $pdo->prepare($sql);
                        $stmt->execute($params);
                        $message = 'Cập nhật xe thành công!';
                    } else {
                        // Add new car
                        if (!$main_image) {
                            $error = 'Vui lòng chọn ảnh xe';
                        } else {
                            $stmt = $pdo->prepare(
                                "INSERT INTO cars (name, brand, type, price_per_day, transmission, fuel, description, main_image, status) 
                                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
                            );
                            $stmt->execute([$name, $brand, $type, $price_per_day, $transmission, $fuel, $description, $main_image, $status]);
                            $message = 'Thêm xe mới thành công!';
                        }
                    }
                    
                    // Refresh car list
                    $cars = getAllCars();
                }
            } catch (PDOException $e) {
                $error = 'Lỗi: ' . $e->getMessage();
            }
        }
    }
    
    // Delete Car
    elseif ($action === 'delete') {
        $car_id = (int)($_POST['car_id'] ?? 0);
        if ($car_id > 0) {
            try {
                global $pdo;
                $stmt = $pdo->prepare("DELETE FROM cars WHERE id = ?");
                $stmt->execute([$car_id]);
                $message = 'Xóa xe thành công!';
                $cars = getAllCars();
            } catch (PDOException $e) {
                $error = 'Lỗi: ' . $e->getMessage();
            }
        }
    }
}

// Get car for editing
$edit_car = null;
if ($_GET['edit'] ?? false) {
    $edit_car = getCarById((int)$_GET['edit']);
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý Xe - Duy Thành Phát</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f5f7fa;
        }
        .sidebar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 12px 15px;
            border-radius: 5px;
            margin-bottom: 10px;
            transition: 0.3s;
        }
        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.2);
        }
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.3);
            font-weight: 600;
        }
        .navbar-top {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 15px 30px;
        }
        .content-wrapper {
            background: white;
            border-radius: 8px;
            padding: 30px;
            margin: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
        }
        .table-wrapper {
            overflow-x: auto;
        }
        .table {
            margin: 0;
        }
        .table img {
            max-width: 50px;
            border-radius: 3px;
        }
        .btn-small {
            padding: 5px 10px;
            font-size: 12px;
        }
        .form-section {
            background: #f9f9f9;
            padding: 20px;
            border-radius: 5px;
            margin-bottom: 30px;
        }
        .badge-status {
            padding: 5px 10px;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <h4 class="text-white mb-4"><i class="bi bi-speedometer2"></i> Admin Panel</h4>
                <a href="dashboard.php"><i class="bi bi-house-fill"></i> Dashboard</a>
                <a href="manage-cars.php" class="active"><i class="bi bi-car-front-fill"></i> Quản lý Xe</a>
                <a href="manage-bookings.php"><i class="bi bi-calendar-check"></i> Quản lý Booking</a>
                <a href="settings.php"><i class="bi bi-gear-fill"></i> Cài đặt</a>
            </div>
            
            <!-- Main Content -->
            <div class="col-md-9 col-lg-10">
                <!-- Top Navbar -->
                <div class="navbar-top">
                    <h5 class="mb-0">Quản lý Xe</h5>
                </div>
                
                <div class="content-wrapper">
                    <?php if (!empty($message)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($message); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Add/Edit Car Form -->
                    <div class="form-section">
                        <h5><?php echo $edit_car ? 'Chỉnh sửa Xe' : 'Thêm Xe Mới'; ?></h5>
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="save">
                            <?php if ($edit_car): ?>
                                <input type="hidden" name="car_id" value="<?php echo $edit_car['id']; ?>">
                            <?php endif; ?>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Tên Xe *</label>
                                    <input type="text" class="form-control" name="name" 
                                           value="<?php echo $edit_car['name'] ?? ''; ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Hãng Xe *</label>
                                    <input type="text" class="form-control" name="brand" 
                                           value="<?php echo $edit_car['brand'] ?? ''; ?>" required>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Loại Xe *</label>
                                    <select class="form-control" name="type" required>
                                        <option value="">Chọn loại</option>
                                        <option value="4-seat" <?php echo ($edit_car['type'] ?? '') === '4-seat' ? 'selected' : ''; ?>>4 Chỗ</option>
                                        <option value="7-seat" <?php echo ($edit_car['type'] ?? '') === '7-seat' ? 'selected' : ''; ?>>7 Chỗ</option>
                                        <option value="SUV" <?php echo ($edit_car['type'] ?? '') === 'SUV' ? 'selected' : ''; ?>>SUV</option>
                                        <option value="Van" <?php echo ($edit_car['type'] ?? '') === 'Van' ? 'selected' : ''; ?>>Van</option>
                                        <option value="Luxury" <?php echo ($edit_car['type'] ?? '') === 'Luxury' ? 'selected' : ''; ?>>Luxury</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Giá/Ngày (VNĐ) *</label>
                                    <input type="number" class="form-control" name="price_per_day" step="1000"
                                           value="<?php echo $edit_car['price_per_day'] ?? ''; ?>" required>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Hộp số *</label>
                                    <select class="form-control" name="transmission" required>
                                        <option value="">Chọn</option>
                                        <option value="Manual" <?php echo ($edit_car['transmission'] ?? '') === 'Manual' ? 'selected' : ''; ?>>Manual</option>
                                        <option value="Automatic" <?php echo ($edit_car['transmission'] ?? '') === 'Automatic' ? 'selected' : ''; ?>>Automatic</option>
                                    </select>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label class="form-label">Nhiên liệu *</label>
                                    <select class="form-control" name="fuel" required>
                                        <option value="">Chọn</option>
                                        <option value="Petrol" <?php echo ($edit_car['fuel'] ?? '') === 'Petrol' ? 'selected' : ''; ?>>Xăng</option>
                                        <option value="Diesel" <?php echo ($edit_car['fuel'] ?? '') === 'Diesel' ? 'selected' : ''; ?>>Diesel</option>
                                        <option value="Electric" <?php echo ($edit_car['fuel'] ?? '') === 'Electric' ? 'selected' : ''; ?>>Điện</option>
                                        <option value="Hybrid" <?php echo ($edit_car['fuel'] ?? '') === 'Hybrid' ? 'selected' : ''; ?>>Hybrid</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Mô tả</label>
                                <textarea class="form-control" name="description" rows="3" 
                                          placeholder="Nhập mô tả chi tiết về xe..."><?php echo $edit_car['description'] ?? ''; ?></textarea>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Ảnh Chính <?php echo !$edit_car ? '*' : ''; ?></label>
                                    <input type="file" class="form-control" name="main_image" 
                                           accept="image/jpeg,image/png,image/webp" 
                                           <?php echo !$edit_car ? 'required' : ''; ?>>
                                    <small class="form-text text-muted">JPG, PNG, WEBP (Max 5MB)</small>
                                    <?php if ($edit_car && $edit_car['main_image']): ?>
                                        <small class="d-block mt-2">Ảnh hiện tại: <img src="/duythanhphat/uploads/<?php echo htmlspecialchars($edit_car['main_image']); ?>" style="max-width: 100px;"></small>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Trạng thái</label>
                                    <select class="form-control" name="status">
                                        <option value="Available" <?php echo ($edit_car['status'] ?? 'Available') === 'Available' ? 'selected' : ''; ?>>Có sẵn</option>
                                        <option value="Unavailable" <?php echo ($edit_car['status'] ?? '') === 'Unavailable' ? 'selected' : ''; ?>>Không có</option>
                                        <option value="Maintenance" <?php echo ($edit_car['status'] ?? '') === 'Maintenance' ? 'selected' : ''; ?>>Bảo dưỡng</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> <?php echo $edit_car ? 'Cập nhật' : 'Thêm mới'; ?>
                                </button>
                                <?php if ($edit_car): ?>
                                    <a href="manage-cars.php" class="btn btn-secondary">Hủy</a>
                                <?php endif; ?>
                            </div>
                        </form>
                    </div>
                    
                    <!-- Cars List -->
                    <h5 class="mb-3">Danh sách Xe (<?php echo count($cars); ?>)</h5>
                    <div class="table-wrapper">
                        <table class="table table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th>Ảnh</th>
                                    <th>Tên Xe</th>
                                    <th>Loại</th>
                                    <th>Giá/Ngày</th>
                                    <th>Hộp số</th>
                                    <th>Trạng thái</th>
                                    <th>Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($cars as $car): ?>
                                <tr>
                                    <td>
                                        <?php if ($car['main_image']): ?>
                                            <img src="/duythanhphat/uploads/<?php echo htmlspecialchars($car['main_image']); ?>" alt="<?php echo htmlspecialchars($car['name']); ?>">
                                        <?php else: ?>
                                            <span class="text-muted">N/A</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?php echo htmlspecialchars($car['name']); ?></strong><br>
                                        <small><?php echo htmlspecialchars($car['brand']); ?></small>
                                    </td>
                                    <td><?php echo htmlspecialchars($car['type']); ?></td>
                                    <td><?php echo formatCurrency($car['price_per_day']); ?></td>
                                    <td><?php echo htmlspecialchars($car['transmission']); ?></td>
                                    <td>
                                        <span class="badge badge-status 
                                            <?php echo $car['status'] === 'Available' ? 'bg-success' : ($car['status'] === 'Unavailable' ? 'bg-danger' : 'bg-warning'); ?>">
                                            <?php echo htmlspecialchars($car['status']); ?>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="?edit=<?php echo $car['id']; ?>" class="btn btn-sm btn-warning btn-small">
                                            <i class="bi bi-pencil-square"></i> Sửa
                                        </a>
                                        <form method="POST" style="display:inline;" 
                                              onsubmit="return confirm('Bạn có chắc muốn xóa?');">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="car_id" value="<?php echo $car['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-danger btn-small">
                                                <i class="bi bi-trash"></i> Xóa
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
