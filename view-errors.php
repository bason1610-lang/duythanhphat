<?php
/**
 * Error Log Viewer - Safe Admin Page
 * Shows recent errors from error log
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/admin_auth.php';

try {
    requireLogin();
    getCurrentAdmin();
} catch (Exception $e) {
    die('❌ Unauthorized. Please <a href="admin/login.php">login to admin</a> first.');
}

$log_file = BASE_DIR . '/logs/errors.log';

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Error Log Viewer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f5f7fa; }
        .log-container { max-width: 900px; margin: 30px auto; background: white; border-radius: 8px; padding: 20px; }
        .log-entry { border-left: 4px solid #dc3545; padding: 10px; margin: 10px 0; background: #fff5f5; font-family: monospace; font-size: 12px; }
        .log-entry.info { border-left-color: #0d6efd; background: #f0f6ff; }
        .log-entry.success { border-left-color: #198754; background: #f1f5f0; }
    </style>
</head>
<body>
    <div class="log-container">
        <h2><i class="bi bi-bug"></i> Error Log Viewer</h2>
        <hr>
        
        <?php if (file_exists($log_file)): ?>
            <?php
                $log_contents = file_get_contents($log_file);
                if (!empty($log_contents)) {
                    $lines = array_reverse(explode("\n", trim($log_contents)));
                    $lines = array_slice($lines, 0, 50); // Show last 50 lines
                    ?>
                    <p class="text-muted">Hiển thị <strong><?php echo count($lines); ?></strong> dòng gần nhất:</p>
                    <div>
                        <?php foreach ($lines as $line): ?>
                            <?php if (!empty($line)): ?>
                                <div class="log-entry <?php echo strpos($line, 'Error') !== false ? 'error' : 'info'; ?>">
                                    <?php echo htmlspecialchars($line); ?>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    <?php
                } else {
                    echo '<p class="text-muted">Error log is empty</p>';
                }
            ?>
        <?php else: ?>
            <p class="text-muted">Error log file not found at: <?php echo htmlspecialchars($log_file); ?></p>
            <p><a href="#" onclick="createLog()">Create log directory</a></p>
        <?php endif; ?>
        
        <hr>
        <a href="admin/dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        <button class="btn btn-danger float-end" onclick="clearLog()">Clear Log</button>
    </div>

    <script>
        function clearLog() {
            if (confirm('Are you sure? This will permanently delete all log entries.')) {
                fetch(location.href, {
                    method: 'POST',
                    body: JSON.stringify({action: 'clear_log'}),
                    headers: {'Content-Type': 'application/json'}
                }).then(() => location.reload());
            }
        }
    </script>
</body>
</html>

<?php
// Handle clearing log
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    if ($data['action'] ?? null === 'clear_log') {
        if (file_exists($log_file)) {
            file_put_contents($log_file, '');
        }
        exit;
    }
}
?>
