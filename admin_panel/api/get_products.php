<?php
header('Content-Type: application/json');
include '../includes/config.php'; // নিশ্চিত করো path সঠিক

// Pagination
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int) $_GET['limit'] : 10;
$offset = ($page - 1) * $limit;

// Total products
$totalResult = mysqli_query($conn, "SELECT COUNT(*) as total FROM product");
$totalRow = mysqli_fetch_assoc($totalResult);
$total = $totalRow['total'];
$totalPages = ceil($total / $limit);

// Fetch products
$productsResult = mysqli_query($conn, "SELECT * FROM product ORDER BY id DESC LIMIT $offset, $limit");
$products = [];
while ($row = mysqli_fetch_assoc($productsResult)) {
  $products[] = [
    'id' => $row['id'],
    'name' => $row['name'],
    'description' => $row['description'],
    'price' => $row['price'],
    'discount_price' => $row['discount_price'],
    'stock' => $row['stock'],
    'category_id' => $row['category_id'],
    'category_name' => $row['category_name'],
    'image' => $row['image'] ? 'uploads/' . $row['image'] : null,
    'created_at' => $row['created_at']
  ];
}

echo json_encode([
  'page' => $page,
  'limit' => $limit,
  'total' => $total,
  'total_pages' => $totalPages,
  'data' => $products
]);
