<?php
session_start();
if (!isset($_SESSION['admin'])) {
  header("Location: index.php");
  exit;
}

include 'includes/config.php';

if (isset($_GET['id'])) {
  $id = intval($_GET['id']);
  $delete = mysqli_query($conn, "DELETE FROM orders WHERE id='$id'");
  if ($delete) {
    header("Location: orders.php");
    exit;
  } else {
    echo "অর্ডার মুছতে সমস্যা হয়েছে!";
  }
} else {
  header("Location: orders.php");
  exit;
}
?>