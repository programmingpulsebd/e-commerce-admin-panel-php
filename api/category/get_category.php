<?php
header('Content-Type: application/json');
include '../../admin_panel/includes/config.php';


$query = "SELECT id, name FROM category ORDER BY id DESC";
$result = mysqli_query($conn, $query);

$categories = [];

while ($row = mysqli_fetch_assoc($result)) {
    $categories[] = [
        'id' => (int)$row['id'],
        'name' => $row['name']
    ];
}

echo json_encode([
    'success' => true,
    'categories' => $categories
]);
