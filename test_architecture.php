<?php
// require __DIR__ . '/vendor/autoload.php';

// use App\Database\Database;

require_once 'App/Core/Database.php';

$pdo = Database::getConnection();
$result = $pdo->query("SELECT 'Hello' as test");
$data = $result->fetch();
echo $data['test'];