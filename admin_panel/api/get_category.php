<?php
header('Content-Type: application/json');
include '../includes/config.php'; // path ঠিক আছে কিনা চেক করো

// Pagination
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$page  = isset($_GET['page']) ? (int)$_GET['page'] : 1;

if ($page < 1) $page = 1;
if ($limit < 1) $limit = 10;

$offset = ($page - 1) * $limit;

// Search
$where = "";
if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where = "WHERE name LIKE '%$search%'";
}

// Total count
$totalRes = mysqli_query($conn, "SELECT COUNT(*) AS total FROM category $where");
$total = (int)mysqli_fetch_assoc($totalRes)['total'];

// Fetch data
$res = mysqli_query(
    $conn,
    "SELECT id, name FROM category 
     $where 
     ORDER BY id DESC 
     LIMIT $offset, $limit"
);

$data = [];
while ($row = mysqli_fetch_assoc($res)) {
    $data[] = $row;
}

// Response
echo json_encode([
    'success' => true,
    'page' => $page,
    'limit' => $limit,
    'total' => $total,
    'categories' => $data
]);
