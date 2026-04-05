<?php
header('Content-Type: application/json');

include '../../admin_panel/includes/config.php';

// category_id required
if (!isset($_GET['category_id']) || !is_numeric($_GET['category_id'])) {
    echo json_encode([
        'status' => false,
        'message' => 'category_id is required'
    ]);
    exit;
}

$category_id = (int) $_GET['category_id'];

// Fetch products
$sql = "
    SELECT 
        id,
        name,
        description,
        price,
        discount_price,
        stock,
        category_id,
        category_name,
        image,
        created_at
    FROM product
    WHERE category_id = $category_id
    ORDER BY id DESC
";

$result = mysqli_query($conn, $sql);

$products = [];
while ($row = mysqli_fetch_assoc($result)) {
    $products[] = $row;
}

// Response
echo json_encode([
    'status' => true,
    'category_id' => $category_id,
    'total' => count($products),
    'products' => $products
]);
