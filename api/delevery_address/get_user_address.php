<?php
/**
 * API: Get User Address by Token
 * Method: GET
 * Content-Type: application/json
 * 
 * Input: token (GET parameter)
 * Example: get_user_address.php?token=your_user_token
 * 
 * Response JSON:
 * Success:
 * {
 *   "status": true,
 *   "data": {
 *     "customer_name": "John Doe",
 *     "full_address": "House 12, Street 5",
 *     "upazila": "Dhanmondi",
 *     "district": "Dhaka",
 *     "postal_code": "1209",
 *     "phone": "+8801700000000"
 *   }
 * }
 * Failure:
 * {
 *   "status": false,
 *   "message": "Invalid token"
 * }
 */

header('Content-Type: application/json; charset=utf-8');

include '../../admin_panel/includes/config.php';

// Get token from GET parameters
$token = isset($_GET['token']) ? trim($_GET['token']) : '';
if (!$token) {
    echo json_encode(['status'=>false,'message'=>'Token is required']);
    exit;
}

// Fetch user info
$stmt = $conn->prepare("SELECT customer_name, full_address, upazila, district, postal_code, phone FROM users WHERE token = ? LIMIT 1");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
    echo json_encode([
        'status' => true,
        'data' => $user
    ]);
} else {
    echo json_encode([
        'status' => false,
        'message' => 'Invalid token'
    ]);
}

// Close connections
$stmt->close();
$conn->close();
