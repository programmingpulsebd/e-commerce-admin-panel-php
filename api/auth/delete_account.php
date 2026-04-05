<?php
header('Content-Type: application/json');
include '../../admin_panel/includes/config.php'; // DB config

// Input data (POST)
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['token']) || empty($data['token'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Token is required'
    ]);
    exit;
}

$token = mysqli_real_escape_string($conn, $data['token']);

// Check if token exists
$userQuery = mysqli_query($conn, "SELECT id FROM users WHERE token='$token'");
if (mysqli_num_rows($userQuery) === 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid token or user not found'
    ]);
    exit;
}

// Get user id
$user = mysqli_fetch_assoc($userQuery);
$userId = $user['id'];

// Delete user
if (mysqli_query($conn, "DELETE FROM users WHERE id=$userId")) {
    echo json_encode([
        'status' => 'success', // Flutter কোডের সাথে match করতে
        'message' => 'Account deleted successfully'
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to delete account'
    ]);
}
?>
