<?php
echo "✅ Server Working!<br>";
echo "PHP Version: " . phpversion() . "<br>";
echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
echo "Current File: " . __FILE_. "<br>";
echo "<br>";
echo "Checking database...";
require_once 'config.php';
try {
    if ($pdo) {
        echo "<br>✅ Database Connected!<br>";
        $result = $pdo->query("SELECT 1");
        echo "Query test: OK";
    }
} catch (Exception $e) {
    echo "<br>❌ Database Error: " . $e->getMessage();
}
?>
