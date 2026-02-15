<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

require_once "../config/db.php";

/*
 POST JSON:
 {
   "job_id": 1,
   "round_title": "Technical Round",
   "interview_date": "2026-02-15",
   "interview_time": "10:30",
   "mode": "Online",
   "location": "Google Meet",
   "notes": "DSA and OOP questions"
 }
*/

$data = json_decode(file_get_contents("php://input"), true);

$job_id          = $data['job_id'] ?? null;
$round_title     = $data['round_title'] ?? null;
$interview_date  = $data['interview_date'] ?? null;
$interview_time  = $data['interview_time'] ?? null;
$mode            = $data['mode'] ?? null;
$location        = $data['location'] ?? null;
$notes           = $data['notes'] ?? null;

if (empty($job_id) || empty($round_title) || empty($interview_date)) {
    echo json_encode([
        "status" => false,
        "message" => "Required fields missing",
        "data" => null
    ]);
    exit;
}

try {
    $stmt = $conn->prepare("
        INSERT INTO interviews 
        (job_id, round_title, interview_date, interview_time, mode, location, notes)
        VALUES
        (:job_id, :round_title, :interview_date, :interview_time, :mode, :location, :notes)
    ");

    $stmt->bindParam(":job_id", $job_id);
    $stmt->bindParam(":round_title", $round_title);
    $stmt->bindParam(":interview_date", $interview_date);
    $stmt->bindParam(":interview_time", $interview_time);
    $stmt->bindParam(":mode", $mode);
    $stmt->bindParam(":location", $location);
    $stmt->bindParam(":notes", $notes);

    $stmt->execute();

    echo json_encode([
        "status" => true,
        "message" => "Interview added successfully",
        "data" => [
            "interview_id" => $conn->lastInsertId()
        ]
    ]);
} catch (PDOException $e) {
    echo json_encode([
        "status" => false,
        "message" => $e->getMessage(),
        "data" => null
    ]);
}