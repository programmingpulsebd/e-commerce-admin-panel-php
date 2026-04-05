<?php
header('Content-Type: application/json');
include '../../admin_panel/includes/config.php'; // DB config

// Get POST data
$token = $_POST['token'] ?? '';
$full_name = $_POST['full_name'] ?? '';
$phone = $_POST['phone'] ?? '';
$email = $_POST['email'] ?? '';

// Validate token
if (!$token) {
    echo json_encode([
        'success' => false,
        'message' => 'Token is required'
    ]);
    exit;
}

// Find user by token
$userResult = mysqli_query($conn, "SELECT * FROM users WHERE token='$token' LIMIT 1");
if (!$userResult || mysqli_num_rows($userResult) == 0) {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid token or user not found'
    ]);
    exit;
}

$user = mysqli_fetch_assoc($userResult);
$userId = $user['id'];

// Optional: handle profile image upload
$profile_image_name = $user['profile_image']; // keep existing if no new file

if (isset($_FILES['profile_image']) && $_FILES['profile_image']['name'] != '') {
    $uploadDir = '../../admin_panel/uploads/profile_image/';
    $fileName = time() . '_' . basename($_FILES['profile_image']['name']);
    $targetFile = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetFile)) {
        $profile_image_name = $fileName;
    }
}

// Update user data
$full_name = mysqli_real_escape_string($conn, $full_name);
$phone = mysqli_real_escape_string($conn, $phone);
$email = mysqli_real_escape_string($conn, $email);
$profile_image_name = mysqli_real_escape_string($conn, $profile_image_name);

$updateSql = "UPDATE users SET full_name='$full_name', phone='$phone', email='$email', profile_image='$profile_image_name' WHERE id=$userId";

if (mysqli_query($conn, $updateSql)) {
    // Fetch updated data
    $updatedUser = mysqli_fetch_assoc(mysqli_query($conn, "SELECT id, full_name, email, phone, profile_image, created_at FROM users WHERE id=$userId"));
    
    echo json_encode([
        'success' => true,
        'message' => 'Profile updated successfully',
        'user' => $updatedUser
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Failed to update profile'
    ]);
}
?>
