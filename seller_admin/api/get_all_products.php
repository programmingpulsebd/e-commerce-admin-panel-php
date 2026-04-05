<?php
header("Content-Type: application/json");

// Correct path to config.php
include __DIR__ . "/../../admin_panel/includes/config.php";

// ===== Fetch All Products with Seller Info =====
$query = mysqli_query($conn, "
    SELECT p.id, p.category_id, p.category_name, p.name, p.description, 
           p.price, p.quantity, p.product_image, p.status, p.created_at, p.updated_at,
           s.id AS seller_id, s.name AS seller_name, s.shop_name, s.shop_image
    FROM products p
    INNER JOIN seller_user s ON p.seller_id = s.id
    WHERE p.status = 'active'
    ORDER BY p.created_at DESC
");

$products = [];
while ($row = mysqli_fetch_assoc($query)) {
  // Full Image URL
  $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https" : "http";

  $row['product_image'] = $row['product_image']
    ? $protocol . "://" . $_SERVER['HTTP_HOST'] . "/seller_admin/uploads/products/" . $row['product_image']
    : null;

  $row['shop_image'] = $row['shop_image']
    ? $protocol . "://" . $_SERVER['HTTP_HOST'] . "/seller_admin/uploads/shop/" . $row['shop_image']
    : null;

  $products[] = $row;
}

echo json_encode([
  "status" => "success",
  "total_products" => count($products),
  "products" => $products
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
