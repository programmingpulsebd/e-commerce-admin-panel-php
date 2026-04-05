<?php
header('Content-Type: application/json');
include '../../admin_panel/includes/config.php';

$result = mysqli_query($conn, "SELECT * FROM product ORDER BY id DESC");

$products = [];

while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

echo json_encode([
    'success' => true,
    'products' => $products
]);
