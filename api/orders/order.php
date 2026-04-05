<?php
include '../../admin_panel/includes/config.php';

// Fetch all orders
$result = $conn->query("SELECT * FROM orders ORDER BY id DESC");

$orders = [];

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        // Decode JSON fields to arrays
        $row['order_item'] = json_decode($row['order_item'], true);
        $row['delivery_address'] = json_decode($row['delivery_address'], true);
        $orders[] = $row;
    }
}

echo json_encode([
    "status" => true,
    "orders" => $orders
]);
