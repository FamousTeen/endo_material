<?php

require_once "../config/database.php";

header("Content-Type: application/json");

if (!isset($_GET["id"])) {

    echo json_encode([
        "success" => false,
        "message" => "Product ID is required"
    ]);

    exit;
}

$id = $_GET["id"];

$sql = "

SELECT

products.id,
products.nama_barang,
products.stok,
products.harga,
products.expired_date,
products.category_id,
categories.nama AS category_name

FROM products

LEFT JOIN categories

ON products.category_id = categories.id

WHERE products.id = ?

";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "i", $id);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$product = mysqli_fetch_assoc($result);

if (!$product) {

    echo json_encode([
        "success" => false,
        "message" => "Product not found"
    ]);

    exit;
}

echo json_encode([
    "success" => true,
    "data" => $product
]);

mysqli_stmt_close($stmt);
mysqli_close($conn);