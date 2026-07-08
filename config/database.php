<?php 

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "endo_inventory"
);

if (!$conn) {

    die(

        "Database Connection Failed : "

        . mysqli_connect_error()

    );

}