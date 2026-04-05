<?php
header('Content-Type: application/json');
include '../../admin_panel/includes/config.php'; // আপনার DB config

// JWT generator (pure PHP, composer ছাড়া)
function generateJWT($userId, $secretKey, $expiry = 31536000) {
    $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
    $payload = json_encode([
        'user_id' => $userId,
        'exp' => time() + $expiry
    ]);

    $base64UrlHeader = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($header));
    $base64UrlPayload = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($payload));
    $signature = hash_hmac('sha256', $base64UrlHeader . "." . $base64UrlPayload, $secretKey, true);
    $base64UrlSignature = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signature));

    return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
}

// আপনার Secret Key
$secretKey = "sUpeReCur3K3y123";

// Read JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['full_name'], $data['email'], $data['password'], $data['phone'])) {
    echo json_encode([
        'success' => false,
        'message' => 'All fields are required'
    ]);
    exit;
}

$full_name = mysqli_real_escape_string($conn, $data['full_name']);
$email = mysqli_real_escape_string($conn, $data['email']);
$password = password_hash($data['password'], PASSWORD_DEFAULT);
$phone = mysqli_real_escape_string($conn, $data['phone']);

// Check if email exists
$check = mysqli_query($conn, "SELECT id FROM users WHERE email='$email'");
if (mysqli_num_rows($check) > 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Email already registered'
    ]);
    exit;
}

// Insert user
$sql = "INSERT INTO users (full_name, email, password, phone) VALUES ('$full_name', '$email', '$password', '$phone')";
if (mysqli_query($conn, $sql)) {
    $userId = mysqli_insert_id($conn);
    $token = generateJWT($userId, $secretKey);

    // Update token in DB
    mysqli_query($conn, "UPDATE users SET token='$token' WHERE id=$userId");

    // Fetch user data
    $userData = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id, full_name, email, phone, profile_image, created_at FROM users WHERE id=$userId"));

    echo json_encode([
        'success' => true,
        'message' => 'Signup Successful',
        'token' => $token,
        'user' => $userData
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Signup Failed'
    ]);
}
?>
