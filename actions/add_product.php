<?php
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $price = $_POST["price"];
    $desc = $_POST["description"];
    $cat_id = $_POST["category_id"];
    $stock = $_POST["stock"];


    // Image handling
    $image = $_FILES["image"]["name"];
    $tmp = $_FILES["image"]["tmp_name"];
    $uploadDir = "../assets/images/";
    $target = $uploadDir . basename($image);

    if (move_uploaded_file($tmp, $target)) {
        $sql = "INSERT INTO products (name, price, description, category_id, image, stock)
        VALUES ('$name', '$price', '$desc', '$cat_id', '$image', '$stock')";



        if (mysqli_query($conn, $sql)) {
            header("Location: ../pages/manage-products.php?success=1");
        } else {
            echo "Error: " . mysqli_error($conn);
        }
    } else {
        echo "Image upload failed!";
    }
}
?>
