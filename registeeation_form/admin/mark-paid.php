<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once '../config/db.php';

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$student_id = (int)($_POST['student_id'] ?? 0);

// Validate input
if ($student_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid student ID']);
    exit;
}

// Update payment status
$stmt = $conn->prepare("UPDATE students SET payment_status = 'paid' WHERE id = ?");

if ($stmt) {
    $stmt->bind_param('i', $student_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Payment marked successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating payment status']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}

$conn->close();
?>
