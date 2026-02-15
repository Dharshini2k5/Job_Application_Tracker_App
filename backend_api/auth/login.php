<?php
header("Content-Type: application/json");
require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);
$email = trim($data['email'] ?? '');
$password = trim($data['password'] ?? '');

if (empty($email) || empty($password)) {
    echo json_encode(["status" => false, "message" => "Email and password required"]);
    exit;
}

$stmt = $conn->prepare("SELECT user_id, name, email, password FROM users WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    unset($user['password']);
    echo json_encode([
        "status" => true, 
        "message" => "Login successful", 
        "data" => $user
    ]);
} else {
    echo json_encode(["status" => false, "message" => "Invalid email or password"]);
}
?>