<?php
include './config/database.php';

// var_dump($conn);

$sql = "Select * From products";
$result = mysqli_query($conn, $sql);
// var_dump($result);

$result_row = mysqli_fetch_assoc($result);

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link rel="stylesheet" href="./css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <?php include "./includes/header.php" ?>
    <div class="container-fluid px-5 py-5">
        <div class="d-flex justify-content-end mb-2">
            <button type="button" class="btn btn-warning" id="addButton" data-bs-toggle="modal" data-bs-target="#addModal"><i class="fa-solid fa-plus"></i></button>
        </div>
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Id</th>
                    <th scope="col">Nama</th>
                    <th scope="col">Stok</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Expired Date</th>
                    <th scope="col">Category</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $tableResult = mysqli_query($conn, "SELECT products.*, categories.nama AS category_name FROM products LEFT JOIN categories ON products.category_id = categories.id");
                while ($row = mysqli_fetch_assoc($tableResult)) { ?>
                    <tr>
                        <th scope="row"><?php echo $row["id"] ?></th>
                        <td><?php echo $row["nama_barang"] ?></td>
                        <td><?php echo $row["stok"] ?></td>
                        <td><?php echo $row["harga"] ?></td>
                        <td><?php echo $row["expired_date"] ?></td>
                        <!-- <td><?php //echo $row["category_id"] != null ? $row["nama"] : "NULL" 
                                    ?></td> -->
                        <td><?php echo $row["category_name"] ?></td>
                        <td>

                            <button

                                class="btn btn-warning btn-sm"

                                onclick="editProduct(<?= $row["id"] ?>)">

                                <i class="fa-solid fa-pen"></i>

                            </button>

                            <form

                                action="api/delete_product.php"

                                method="POST"

                                class="d-inline">

                                <input

                                    type="hidden"

                                    name="id"

                                    value="<?= $row["id"] ?>">

                                <button

                                    class="btn btn-danger btn-sm"

                                    onclick="return confirm('Delete this product?')">

                                    <i class="fa-solid fa-trash"></i>

                                </button>

                            </form>

                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>

        <div class="modal" id="addModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Product</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" id="closeModal2" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="productForm" action="api/save_product.php" method="POST">
                            <div class="mb-3">
                                <label for="inputName" class="form-label">Nama Produk</label>
                                <input type="text" class="form-control" id="inputName" name="nama_barang" required>
                            </div>
                            <div class="mb-3">
                                <label for="inputStock" class="form-label">Stok Produk</label>
                                <input type="number" class="form-control" min="0" id="inputStock" name="stok" required>
                            </div>
                            <div class="mb-3">
                                <label for="inputHarga" class="form-label">Harga Produk</label>
                                <input type="number" step="0.01" min="0" class="form-control" id="inputHarga" name="harga" required>
                            </div>
                            <div class="mb-3">
                                <label for="inputTanggal" class="form-label">Tanggal Kadaluwarsa</label>
                                <input type="date" step="0.01" min="0" class="form-control" id="inputTanggal" name="expired_date" required>
                            </div>
                            <div class="mb-3">
                                <?php
                                $queryCategories = "Select * From categories";
                                $categoriesResult = mysqli_query($conn, $queryCategories);
                                ?>
                                <label for="inputKategori" class="form-label">Pilih Kategori</label>
                                <select class="form-select" id="inputKategori" name="category_id" required>
                                    <option selected value="0">Open this select menu</option>
                                    <?php
                                    while ($row = mysqli_fetch_assoc($categoriesResult)) { ?>
                                        <option value="<?php echo $row["id"] ?>"><?php echo $row["nama"] ?></option>
                                    <?php
                                    }
                                    ?>
                                </select>
                            </div>
                            <input type="hidden" name="id" id="productId">
                            <div class="alert alert-warning d-none" id="kategoriKosong" role="alert">
                                Kategori belum dipilih
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" id="closeModal" data-bs-dismiss="modal">Close</button>
                                <button type="submit" id="submitButton" class="btn btn-warning">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://kit.fontawesome.com/e45f290fa0.js" crossorigin="anonymous"></script>
    <script>
        const addButton = document.getElementById("addButton");
        const productID = document.getElementById("productId");
        const modalTitle = document.querySelector(".modal-title");
        let mode = null;
        const closeModalButtons = document.querySelectorAll("#closeModal, #closeModal2");
        const alert = document.getElementById("kategoriKosong")

        addButton.onclick = function() {
            mode = "create";

            modalTitle.textContent = "Add Product";

            document.getElementById("submitButton").textContent = "Submit";
            document.getElementById("inputName").value = null;
            document.getElementById("inputStock").value = null;
            document.getElementById("inputHarga").value = null;
            document.getElementById("inputTanggal").value = null;
            document.getElementById("inputKategori").value = "0";
            productID.value = ""
            modalTitle.textContent = "Add Product";
        }

        async function editProduct(id) {

            mode = "edit";

            modalTitle.textContent = "Edit Product";

            document.getElementById("submitButton").textContent = "Update";

            const response = await fetch(

                "./api/get_product.php?id=" + id

            );

            const result = await response.json();

            if (!result.success) {

                alert(result.message);

                return;

            }

            const product = result.data;

            productID.value = product.id;

            document.getElementById("inputName").value = product.nama_barang;

            document.getElementById("inputStock").value = product.stok;

            document.getElementById("inputHarga").value = product.harga;

            document.getElementById("inputTanggal").value = product.expired_date;

            document.getElementById("inputKategori").value = product.category_id;

            const modal = new bootstrap.Modal(

                document.getElementById("addModal")

            );

            modal.show();

        }

        closeModalButtons.forEach(button => {
            button.onclick = function() {
                alert.classList.add("d-none");
                document.getElementById("inputName").value = null;
                document.getElementById("inputStock").value = null;
                document.getElementById("inputHarga").value = null;
                document.getElementById("inputTanggal").value = null;
                document.getElementById("inputKategori").value = "0";
            };
        });
    </script>
</body>

</html>