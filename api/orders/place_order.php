<?php
// Get raw POST data
$data = json_decode(file_get_contents("php://input"), true);

include '../../admin_panel/includes/config.php';

// Check JSON
if (!$data) {
    echo json_encode(["status"=>false, "message"=>"No JSON received"]);
    exit;
}

// Required fields
$required = [
    'token','email','order_item','delivery_address',
    'total_amount','payment_status','order_status','order_date'
];

foreach($required as $field){
    if(!isset($data[$field])){
        echo json_encode(["status"=>false, "message"=>"Missing $field"]);
        exit;
    }
}

// Validate / sanitize
$token = $conn->real_escape_string($data['token']);
$email = filter_var($data['email'], FILTER_VALIDATE_EMAIL);
$order_item = json_encode($data['order_item'], JSON_UNESCAPED_UNICODE);
$delivery_address = json_encode($data['delivery_address'], JSON_UNESCAPED_UNICODE);
$total_amount = floatval($data['total_amount']);
$payment_status = $conn->real_escape_string($data['payment_status']);
$order_status = $conn->real_escape_string($data['order_status']);
$order_date = $conn->real_escape_string($data['order_date']);

// Insert
$stmt = $conn->prepare(
    "INSERT INTO orders (token,email,order_item,delivery_address,total_amount,payment_status,order_status,order_date)
     VALUES (?,?,?,?,?,?,?,?)"
);
$stmt->bind_param("ssssdsss",$token,$email,$order_item,$delivery_address,$total_amount,$payment_status,$order_status,$order_date);

if($stmt->execute()){
    echo json_encode(["status"=>true,"message"=>"Order placed"]);
} else {
    echo json_encode(["status"=>false,"message"=>$stmt->error]);
}
