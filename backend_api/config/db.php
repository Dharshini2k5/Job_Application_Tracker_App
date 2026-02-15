<?php
header("Content-Type: application/json");

// Adjust port to 3306 or 3307 based on your XAMPP MySQL settings
$host = "127.0.0.1";
$port = 3307; 
$dbname = "job_tracker";
$username = "root";
$password = "";

try {
    $conn = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    echo json_encode([
        "status" => false,
        "message" => "Database connection failed",
        "error" => $e->getMessage()
    ]);
    exit;
}
?>