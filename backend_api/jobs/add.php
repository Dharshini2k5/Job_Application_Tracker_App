<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once "../config/db.php";

/*
 Expected JSON:
 {
   "user_id": 1,
   "company_name": "Google",
   "job_title": "Software Engineer",
   "status": "Applied"
 }
*/

$data = json_decode(file_get_contents("php://input"), true);

if (
    empty($data['user_id']) ||
    empty($data['company_name']) ||
    empty($data['job_title'])
) {
    echo json_encode([
        "status" => false,
        "message" => "All fields are required"
    ]);
    exit;
}

$user_id = $data['user_id'];
$company_name = trim($data['company_name']);
$job_title = trim($data['job_title']);
$status = $data['status'] ?? "Applied";

try {
    // 🔐 Validate job ownership (user exists)
    $checkUser = $conn->prepare(
        "SELECT user_id FROM users WHERE user_id = :user_id"
    );
    $checkUser->bindParam(":user_id", $user_id);
    $checkUser->execute();

    if ($checkUser->rowCount() === 0) {
        echo json_encode([
            "status" => false,
            "message" => "Invalid user"
        ]);
        exit;
    }

    $stmt = $conn->prepare(
        "INSERT INTO jobs (user_id, company_name, job_title, status)
         VALUES (:user_id, :company_name, :job_title, :status)"
    );

    $stmt->bindParam(":user_id", $user_id);
    $stmt->bindParam(":company_name", $company_name);
    $stmt->bindParam(":job_title", $job_title);
    $stmt->bindParam(":status", $status);

    $stmt->execute();

    echo json_encode([
        "status" => true,
        "message" => "Job added successfully"
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}