<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // CORS enable

include '../includes/config.php'; // path ঠিক আছে কিনা চেক করো

// Pagination parameters
$page = max(1, isset($_GET['page']) ? (int)$_GET['page'] : 1);
$limit = max(1, isset($_GET['limit']) ? (int)$_GET['limit'] : 10);
$offset = ($page - 1) * $limit;

// Search parameter
$where = ["status=1"]; // Active banners only
if (!empty($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    $where[] = "title LIKE '%$search%'";
}
$whereSQL = count($where) ? "WHERE " . implode(" AND ", $where) : "";

// Total count
$totalResult = mysqli_query($conn, "SELECT COUNT(*) as total FROM banner $whereSQL");
if (!$totalResult) {
    http_response_code(500);
    echo json_encode(['error' => mysqli_error($conn)]);
    exit;
}
$totalRow = mysqli_fetch_assoc($totalResult);
$total = $totalRow['total'] ?? 0;
$totalPages = ceil($total / $limit);

// Fetch banners
$result = mysqli_query($conn, "SELECT * FROM banner $whereSQL ORDER BY id DESC LIMIT $offset, $limit");
if (!$result) {
    http_response_code(500);
    echo json_encode(['error' => mysqli_error($conn)]);
    exit;
}

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $imageURL = $row['image'] ? 
        (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://{$_SERVER['HTTP_HOST']}/uploads/{$row['image']}" 
        : null;

    $data[] = [
        'id' => $row['id'],
        'title' => $row['title'],
        'link' => $row['link'],
        'status' => (int)$row['status'],
        'image' => $imageURL,
        'created_at' => $row['created_at']
    ];
}

// JSON response
$response = [
    'page' => $page,
    'limit' => $limit,
    'total' => $total,
    'total_pages' => $totalPages,
    'data' => $data
];

echo json_encode($response, JSON_PRETTY_PRINT);
