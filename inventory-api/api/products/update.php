<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: PUT");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once "../../config/database.php";
include_once "Product.php";

$db   = (new Database())->getConnection();
$prod = new Product($db);
$data = json_decode(file_get_contents("php://input"));

if (empty($data->id)||empty($data->name)||empty($data->category)||empty($data->price)||!isset($data->stock)||empty($data->status)) {
    http_response_code(400);
    echo json_encode(["status"=>"error","message"=>"All fields required."]);
    exit();
}

$prod->id       = $data->id;
$prod->name     = $data->name;
$prod->category = $data->category;
$prod->price    = $data->price;
$prod->stock    = $data->stock;
$prod->status   = $data->status;

if ($prod->update()) {
    http_response_code(200);
    echo json_encode(["status"=>"success","message"=>"Product updated."]);
} else {
    http_response_code(500);
    echo json_encode(["status"=>"error","message"=>"Failed to update."]);
}
?>
