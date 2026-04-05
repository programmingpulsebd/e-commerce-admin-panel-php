<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

include '../../admin_panel/includes/config.php';

function getOrdersByStatus($status){
    global $conn;

    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['token'])) {
        echo json_encode(["status"=>false,"message"=>"Token required"]);
        exit;
    }

    $token = $conn->real_escape_string($data['token']);

    $user = $conn->prepare("SELECT email FROM users WHERE token=?");
    $user->bind_param("s",$token);
    $user->execute();
    $res = $user->get_result();

    if($res->num_rows==0){
        echo json_encode(["status"=>false,"message"=>"Invalid token"]);
        exit;
    }

    $email = $res->fetch_assoc()['email'];

    $stmt = $conn->prepare(
        "SELECT * FROM orders WHERE email=? AND order_status=? ORDER BY id DESC"
    );
    $stmt->bind_param("ss",$email,$status);
    $stmt->execute();

    $result = $stmt->get_result();
    $orders=[];

    while($row=$result->fetch_assoc()){
        $row['order_item']=json_decode($row['order_item'],true);
        $row['delivery_address']=json_decode($row['delivery_address'],true);
        $row['payment_status'] = isset($row['payment_status']) ? $row['payment_status'] : null;

        $orders[]=$row;
    }

    echo json_encode([
        "status"=>true,
        "order_status"=>$status,
        "total_orders"=>count($orders),
        "orders"=>$orders
    ]);
}
