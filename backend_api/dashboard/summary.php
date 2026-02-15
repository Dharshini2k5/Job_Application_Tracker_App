<?php
require_once "../config/db.php";
require_once "../utils/response.php";

$user_id = $_GET['user_id'] ?? null;

if (!$user_id) {
    sendResponse(false, "User ID required");
}

$stats = [];
$statuses = ['Applied', 'Interview Scheduled', 'Interview Completed', 'Offered', 'Rejected'];

// Fetch Total Jobs - Must be 'total_jobs'
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM jobs WHERE user_id = ?");
$stmt->execute([$user_id]);
$stats['total_jobs'] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['count'];

// Count by status
foreach ($statuses as $status) {
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM jobs WHERE user_id = ? AND status = ?");
    $stmt->execute([$user_id, $status]);
    
    // Generates keys like 'applied', 'interview_scheduled'
    $key = strtolower(str_replace(' ', '_', $status));
    $stats[$key] = (int)$stmt->fetch(PDO::FETCH_ASSOC)['count'];
}

sendResponse(true, "Dashboard summary", $stats);
?>