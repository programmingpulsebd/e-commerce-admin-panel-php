<?php
header('Content-Type: application/json');
include '../../admin_panel/includes/config.php'; // তোমার DB config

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

// Secret key
$secretKey = "sUpeReCur3K3y123";

// Input JSON
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['email'], $data['password'])) {
    echo json_encode([
        'success' => false,
        'message' => 'All fields are required'
    ]);
    exit;
}

$email = mysqli_real_escape_string($conn, $data['email']);
$password = $data['password'];

// Check user
$query = mysqli_query($conn, "SELECT * FROM users WHERE email='$email' LIMIT 1");
if (mysqli_num_rows($query) == 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid email or password'
    ]);
    exit;
}

$user = mysqli_fetch_assoc($query);

// Verify password
if (!password_verify($password, $user['password'])) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid email or password'
    ]);
    exit;
}

// Generate JWT token
$token = generateJWT($user['id'], $secretKey);

// Save token in database
mysqli_query($conn, "UPDATE users SET token='$token', last_login=NOW() WHERE id=".$user['id']);

// Return response
echo json_encode([
    'success' => true,
    'message' => 'Login Successful',
    'token' => $token,
    'user' => [
        'id' => $user['id'],
        'full_name' => $user['full_name'],
        'email' => $user['email'],
        'phone' => $user['phone'],
        'profile_image' => $user['profile_image'] ?? null,
        'created_at' => $user['created_at']
    ]
]);
?>
