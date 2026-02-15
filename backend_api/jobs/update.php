<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

require_once "../config/db.php";

// Read JSON input from Flutter
$data = json_decode(file_get_contents("php://input"), true);

$job_id  = $data['job_id'] ?? null;
$user_id = $data['user_id'] ?? null;
$status  = $data['status'] ?? null;

// Validate required fields
if (empty($job_id) || empty($user_id) || empty($status)) {
    echo json_encode([
        "status" => false,
        "message" => "Required fields missing"
    ]);
    exit;
}

try {

    // Update status securely (ownership included in query)
    $stmt = $conn->prepare(
        "UPDATE jobs SET status = ? WHERE job_id = ? AND user_id = ?"
    );

    $stmt->execute([$status, $job_id, $user_id]);

    if ($stmt->rowCount() > 0) {
        echo json_encode([
            "status" => true,
            "message" => "Status updated successfully"
        ]);
    } else {
        echo json_encode([
            "status" => false,
            "message" => "Job not found or unauthorized"
        ]);
    }

} catch (PDOException $e) {
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage()
    ]);
}
?>