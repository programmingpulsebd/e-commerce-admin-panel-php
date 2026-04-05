<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: index.php");
  exit;
}

include 'includes/config.php';

if (!isset($_GET['id'])) {
  header("Location: product.php");
  exit;
}

$id = intval($_GET['id']);

// Fetch product to delete image
$product_result = mysqli_query($conn, "SELECT * FROM product WHERE id=$id");
if ($product_result && mysqli_num_rows($product_result) > 0) {
  $product = mysqli_fetch_assoc($product_result);

  // Delete image file if exists
  if (!empty($product['image']) && file_exists('uploads/' . $product['image'])) {
    unlink('uploads/' . $product['image']);
  }

  // Delete product from database
  mysqli_query($conn, "DELETE FROM product WHERE id=$id");
}

header("Location: product.php");
exit;
?>