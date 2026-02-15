<?php
header("Content-Type: application/json");
require_once "../config/db.php";

$data = json_decode(file_get_contents("php://input"), true);
$job_id = $data['job_id'] ?? null;
$note = $data['note_text'] ?? null;

if (!$job_id || !$note) {
    echo json_encode(["status" => false, "message" => "Job ID and Note text required"]);
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO notes (job_id, note_text) VALUES (?, ?)");
    $stmt->execute([$job_id, $note]);
    echo json_encode(["status" => true, "message" => "Note added successfully"]);
} catch (PDOException $e) {
    echo json_encode(["status" => false, "message" => "Failed to add note: " . $e->getMessage()]);
}
?>