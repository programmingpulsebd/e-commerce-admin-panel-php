<?php
header('Content-Type: application/json');
include '../../admin_panel/includes/config.php'; // আপনার DB config

// JWT validation function
function validateJWT($jwt, $secretKey) {
    $parts = explode('.', $jwt);
    if(count($parts) !== 3) return false;

    list($header64, $payload64, $signature64) = $parts;

    $signatureCheck = hash_hmac('sha256', $header64 . '.' . $payload64, $secretKey, true);
    $signatureCheck64 = str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($signatureCheck));

    if($signatureCheck64 !== $signature64) return false;

    $payload = json_decode(base64_decode(str_replace(['-', '_'], ['+', '/'], $payload64)), true);
    if(!$payload || !isset($payload['user_id'], $payload['exp'])) return false;

    if(time() > $payload['exp']) return false; // token expired

    return $payload['user_id'];
}

// Secret key (must match your signup API)
$secretKey = "sUpeReCur3K3y123";

// Get token from GET or Authorization header
$token = '';
if(isset($_GET['token'])) {
    $token = $_GET['token'];
} elseif(isset($_SERVER['HTTP_AUTHORIZATION'])) {
    if(preg_match('/Bearer\s(\S+)/', $_SERVER['HTTP_AUTHORIZATION'], $matches)) {
        $token = $matches[1];
    }
}

if(!$token) {
    echo json_encode([
        'success' => false,
        'message' => 'Token not provided'
    ]);
    exit;
}

$userId = validateJWT($token, $secretKey);

if(!$userId) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid or expired token'
    ]);
    exit;
}

// Fetch user data
$query = mysqli_query($conn, "SELECT id, full_name, email, phone, profile_image, created_at FROM users WHERE id=$userId LIMIT 1");
if($query && mysqli_num_rows($query) > 0) {
    $userData = mysqli_fetch_assoc($query);
    echo json_encode([
        'success' => true,
        'user' => $userData
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'User not found'
    ]);
}
?>
