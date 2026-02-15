<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

require_once "../config/db.php";

/*
 Example:
 GET /api/jobs/list.php?user_id=1
*/

$user_id = $_GET['user_id'] ?? null;

if (empty($user_id)) {
    echo json_encode([
        "status" => false,
        "message" => "User ID is required",
        "data" => null
    ]);
    exit;
}

try {
    $stmt = $conn->prepare(
        "SELECT 
            job_id,
            company_name,
            job_title,
            status,
            created_at,
            updated_at
         FROM jobs
         WHERE user_id = :user_id
         ORDER BY created_at DESC"
    );

    $stmt->bindParam(":user_id", $user_id);
    $stmt->execute();

    $jobs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => true,
        "message" => "Jobs fetched successfully",
        "data" => $jobs
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage(),
        "data" => null
    ]);
}