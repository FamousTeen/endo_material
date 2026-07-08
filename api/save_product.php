<?php

require_once "../config/database.php";

/*
========================================

CREATE & UPDATE PRODUCT

Jika id kosong
↓

INSERT

Jika id ada
↓

UPDATE

========================================
*/

// ===============================
// Ambil Data
// ===============================

$id            = $_POST["id"] ?? "";
$nama_barang   = trim($_POST["nama_barang"]);
$stok          = trim($_POST["stok"]);
$harga         = trim($_POST["harga"]);
$expired_date  = trim($_POST["expired_date"]);
$category_id   = trim($_POST["category_id"]);

// ===============================
// Validation
// ===============================

if (
    empty($nama_barang) ||
    empty($stok) ||
    empty($harga) ||
    empty($expired_date) ||
    empty($category_id)
) {

    die("Semua field wajib diisi.");
}

// ===============================
// CREATE
// ===============================

if ($id == "") {

    $sql = "

    INSERT INTO products

    (

        nama_barang,

        stok,

        harga,

        expired_date,

        category_id

    )

    VALUES

    (

        ?,

        ?,

        ?,

        ?,

        ?

    )

    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(

        $stmt,

        "sidsi",

        $nama_barang,

        $stok,

        $harga,

        $expired_date,

        $category_id

    );

    mysqli_stmt_execute($stmt);

}

// ===============================
// UPDATE
// ===============================

else {

    $sql = "

    UPDATE products

    SET

        nama_barang = ?,

        stok = ?,

        harga = ?,

        expired_date = ?,

        category_id = ?

    WHERE id = ?

    ";

    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param(

        $stmt,

        "sidsii",

        $nama_barang,

        $stok,

        $harga,

        $expired_date,

        $category_id,

        $id

    );

    mysqli_stmt_execute($stmt);

}

mysqli_stmt_close($stmt);

mysqli_close($conn);

// ===============================
// Kembali ke Home
// ===============================

header("Location: ../index.php");

exit;