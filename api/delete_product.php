<?php

require_once "../config/database.php";

/*
========================================

DELETE PRODUCT

Method : POST

Parameter :

id

========================================
*/

if (!isset($_POST["id"])) {

    die("Product ID is required.");

}

$id = $_POST["id"];

// ===========================
// Delete
// ===========================

$sql = "

DELETE FROM products

WHERE id = ?

";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(

    $stmt,

    "i",

    $id

);

mysqli_stmt_execute($stmt);

mysqli_stmt_close($stmt);

mysqli_close($conn);

// ===========================
// Redirect
// ===========================

header("Location: ../index.php");

exit;