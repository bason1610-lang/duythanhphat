<?php
/**
 * Database Initialization & Repair Script
 * For troubleshooting and fixing database issues
 * Requires authentication
 */

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/admin_auth.php';

try {
    requireLogin();
    $admin = getCurrentAdmin();
} catch (Exception $e) {
    die('❌ Unauthorized. Please <a href="login.php">login</a> first.');
}

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    try {
        global $pdo;
        
        if ($_POST['action'] === 'create_tables') {
            // Read and execute db.sql
            $sql_file = __DIR__ . '/../db.sql';
            if (!file_exists($sql_file)) {
                throw new Exception('db.sql file not found!');
            }
            
            $sql_content = file_get_contents($sql_file);
            $statements = array_filter(array_map('trim', explode(';', $sql_content)));
            
            $count = 0;
            foreach ($statements as $statement) {
                if (!empty($statement) && strpos($statement, '--') !== 0) {
                    try {
                        $pdo->exec($statement);
                        $count++;
                    } catch (PDOException $e) {
                        // Skip if table/index already exists
                        if (strpos($e->getMessage(), 'already exists') === false) {
                            throw $e;
                        }
                    }
                }
            }
            $message = "✅ Created/verified {$count} database objects!";
        }
        
        if ($_POST['action'] === 'upgrade_enhanced') {
            // Run upgrade_db.sql
            $sql_file = __DIR__ . '/../upgrade_db.sql';
            if (!file_exists($sql_file)) {
                throw new Exception('upgrade_db.sql file not found!');
            }
            
            $sql_content = file_get_contents($sql_file);
            $statements = array_filter(array_map('trim', explode(';', $sql_content)));
            
            $count = 0;
            foreach ($statements as $statement) {
                if (!empty($statement) && strpos($statement, '--') !== 0) {
                    try {
                        $pdo->exec($statement);
                        $count++;
                    } catch (PDOException $e) {
                        if (strpos($e->getMessage(), 'already exists') === false) {
                            throw $e;
                        }
                    }
                }
            }
            $message = "✅ Added/verified {$count} enhanced columns!";
        }
    } catch (Exception $e) {
        $error = '❌ Error: ' . $e->getMessage();
    }
}

// Check database status
$status = [
    'users_table' => false,
    'cars_table' => false,
    'bookings_table' => false,
    'site_settings_table' => false,
    'enhanced_columns' => false
];

try {
    global $pdo;
    
    foreach (['users', 'cars', 'bookings', 'site_settings'] as $table) {
        $stmt = $pdo->query("SHOW TABLES LIKE '{$table}'");
        $status["{$table}_table"] = $stmt->rowCount() > 0;
    }
    
    // Check for enhanced columns
    if ($status['site_settings_table']) {
        $stmt = $pdo->query("DESCRIBE site_settings");
        $columns = $stmt->fetchAll(PDO::FETCH_COLUMN);
        $status['enhanced_columns'] = in_array('messenger_url', $columns);
    }
} catch (Exception $e) {
    // Ignore
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Initialization</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background: #f5f7fa; }
        .status-item { display: flex; align-items: center; gap: 10px; margin-bottom: 15px; }
        .status-icon { font-size: 20px; }
        .btn-group-custom { display: flex; gap: 10px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container mt-5 mb-5" style="max-width: 600px;">
        <h2><i class="bi bi-database-gear"></i> Database Initialization</h2>
        
        <?php if ($message): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="bi bi-check-circle"></i> <?php echo htmlspecialchars($message); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="bi bi-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h5><i class="bi bi-heart-pulse"></i> Database Status:</h5>
            
            <div class="status-item">
                <span class="status-icon"><?php echo $status['users_table'] ? '✅' : '❌'; ?></span>
                <span>Users Table</span>
            </div>
            
            <div class="status-item">
                <span class="status-icon"><?php echo $status['cars_table'] ? '✅' : '❌'; ?></span>
                <span>Cars Table</span>
            </div>
            
            <div class="status-item">
                <span class="status-icon"><?php echo $status['bookings_table'] ? '✅' : '❌'; ?></span>
                <span>Bookings Table</span>
            </div>
            
            <div class="status-item">
                <span class="status-icon"><?php echo $status['site_settings_table'] ? '✅' : '❌'; ?></span>
                <span>Site Settings Table</span>
            </div>
            
            <div class="status-item">
                <span class="status-icon"><?php echo $status['enhanced_columns'] ? '✅' : '❌'; ?></span>
                <span>Enhanced Settings Columns</span>
            </div>
        </div>
        
        <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h5><i class="bi bi-tools"></i> Database Repair Options:</h5>
            
            <?php if (!$status['bookings_table']): ?>
                <form method="POST" style="margin-bottom: 15px;">
                    <p class="text-danger"><strong>⚠️ Bookings table is missing!</strong></p>
                    <p>This is likely causing the "Lỗi khi lưu booking" error.</p>
                    <input type="hidden" name="action" value="create_tables">
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-arrow-repeat"></i> Create All Tables
                    </button>
                </form>
            <?php endif; ?>
            
            <?php if (!$status['enhanced_columns']): ?>
                <form method="POST">
                    <p class="text-warning"><strong>⚠️ Enhanced settings columns are missing!</strong></p>
                    <p>Add new columns for social media, branding, and business info.</p>
                    <input type="hidden" name="action" value="upgrade_enhanced">
                    <button type="submit" class="btn btn-warning">
                        <i class="bi bi-arrow-repeat"></i> Add Enhanced Columns
                    </button>
                </form>
            <?php endif; ?>
            
            <?php if ($status['bookings_table'] && $status['enhanced_columns']): ?>
                <p class="text-success"><strong>✅ Database looks good!</strong></p>
                <p>All tables and columns are properly set up.</p>
            <?php endif; ?>
        </div>
        
        <div style="margin-top: 20px;">
            <a href="dashboard.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
