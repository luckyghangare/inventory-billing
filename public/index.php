<?php
$config = require __DIR__ . '/../config/config.php';
require __DIR__ . '/../src/Database.php';

$db = new Database($config);
$pdo = $db->getConnection();

$stmt = $pdo->query("SELECT * FROM products LIMIT 10");
$rows = $stmt->fetchAll();

echo "<pre>";
print_r($rows);
echo "</pre>";

?>