<?php
/**
 * API: Update User Address
 * Method: POST
 * Content-Type: application/json
 * 
 * Input JSON:
 * {
 *   "token": "user_auth_token",           // Required
 *   "customer_name": "John Doe",
 *   "full_address": "House 12, Street 5",
 *   "upazila": "Dhanmondi",
 *   "district": "Dhaka",
 *   "postal_code": "1209",
 *   "phone": "+8801700000000"
 * }
 * 
 * Response JSON:
 * Success:
 * {
 *   "status": true,
 *   "message": "User address updated successfully"
 * }
 * Failure:
 * {
 *   "status": false,
 *   "message": "Error message"
 * }
 */

header('Content-Type: application/json; charset=utf-8');

include '../../admin_panel/includes/config.php';
// Read JSON input
$input = json_decode(file_get_contents("php://input"), true);

// Validate token
$token = isset($input['token']) ? trim($input['token']) : '';
if (!$token) {
    echo json_encode(['status'=>false,'message'=>'Token is required']);
    exit;
}

// Optional fields
$customer_name = $input['customer_name'] ?? '';
$full_address  = $input['full_address'] ?? '';
$upazila       = $input['upazila'] ?? '';
$district      = $input['district'] ?? '';
$postal_code   = $input['postal_code'] ?? '';
$phone         = $input['phone'] ?? '';

// Check if token exists
$stmt = $conn->prepare("SELECT id FROM users WHERE token = ? LIMIT 1");
$stmt->bind_param("s", $token);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo json_encode(['status'=>false,'message'=>'Invalid token']);
    exit;
}

// Update user info
$update = $conn->prepare("
    UPDATE users SET
        customer_name = ?,
        full_address  = ?,
        upazila       = ?,
        district      = ?,
        postal_code   = ?,
        phone         = ?,
        updated_at    = NOW()
    WHERE token = ?
");

$update->bind_param(
    "sssssss",
    $customer_name,
    $full_address,
    $upazila,
    $district,
    $postal_code,
    $phone,
    $token
);

if ($update->execute()) {
    echo json_encode(['status'=>true,'message'=>'User address updated successfully']);
} else {
    error_log("Update User Address Error: " . $conn->error);
    echo json_encode(['status'=>false,'message'=>'Database update failed']);
}

// Close connections
$stmt->close();
$update->close();
$conn->close();
