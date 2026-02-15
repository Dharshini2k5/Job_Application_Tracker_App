<?php
header("Content-Type: application/json");
require_once("../config/db.php");

$data = json_decode(file_get_contents("php://input"), true);

$name = trim($data['name'] ?? '');
$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');

if (empty($name) || empty($email) || empty($password)) {
    echo json_encode(["status" => false, "message" => "All fields are required"]);
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_BCRYPT);

try {
    $stmt = $conn->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $hashedPassword]);

    echo json_encode([
        "status" => true,
        "message" => "User registered successfully",
        "data" => ["user_id" => $conn->lastInsertId()]
    ]);
} catch (PDOException $e) {
    echo json_encode(["status" => false, "message" => "Email already exists"]);
}
?>