<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "Product.php";

$db   = (new Database())->getConnection();
$prod = new Product($db);
$prod->id = isset($_GET["id"]) ? $_GET["id"] : null;

if (!$prod->id) { http_response_code(400); echo json_encode(["status"=>"error","message"=>"Missing ID."]); exit(); }

if ($prod->readOne()) {
    http_response_code(200);
    echo json_encode(["status"=>"success","data"=>[
        "id"=>$prod->id,"name"=>$prod->name,"category"=>$prod->category,
        "price"=>$prod->price,"stock"=>$prod->stock,"status"=>$prod->status
    ]]);
} else {
    http_response_code(404);
    echo json_encode(["status"=>"error","message"=>"Product not found."]);
}
?>
