<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

include_once "../../config/database.php";
include_once "Product.php";

$db   = (new Database())->getConnection();
$prod = new Product($db);
$stmt = $prod->readAll();
$num  = $stmt->rowCount();
$arr  = [];

if ($num > 0) {
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $arr[] = [
            "id"       => $row["id"],
            "name"     => $row["name"],
            "category" => $row["category"],
            "price"    => $row["price"],
            "stock"    => $row["stock"],
            "status"   => $row["status"]
        ];
    }
}
http_response_code(200);
echo json_encode(["status" => "success", "total" => $num, "data" => $arr]);
?>
