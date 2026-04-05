<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: index.php");
  exit;
}

include 'includes/config.php';

// Check if ID is provided
if (!isset($_GET['id'])) {
  header("Location: users.php");
  exit;
}

$id = intval($_GET['id']);

// Fetch user to delete image if exists
$user_result = mysqli_query($conn, "SELECT profile_image FROM users WHERE id=$id");
if (mysqli_num_rows($user_result) > 0) {
  $user = mysqli_fetch_assoc($user_result);

  // Delete profile image from uploads folder
  if ($user['profile_image'] && file_exists('uploads/' . $user['profile_image'])) {
    unlink('uploads/' . $user['profile_image']);
  }

  // Delete user from database
  mysqli_query($conn, "DELETE FROM users WHERE id=$id");
}

// Redirect back to users page
header("Location: users.php");
exit;
?>