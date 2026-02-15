<?php
// Simple check to ensure user_id is passed in requests
if (!isset($_POST['user_id']) && !isset($_GET['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode([
        "status" => false,
        "message" => "Unauthorized access: User ID missing"
    ]);
    exit;
}
?>