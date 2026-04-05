<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: index.php");
  exit;
}
include 'includes/config.php';

$id = $_GET['id'];

// Optional: delete image file
$category = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM category WHERE id='$id'"));
if ($category['image'] && file_exists("uploads/category/" . $category['image'])) {
  unlink("uploads/category/" . $category['image']);
}

mysqli_query($conn, "DELETE FROM category WHERE id='$id'");
header("Location: category.php");
?>