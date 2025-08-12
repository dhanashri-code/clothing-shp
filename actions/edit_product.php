<?php
include '../config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $name = $_POST["name"];
    $price = $_POST["price"];
    $desc = $_POST["description"];
    $cat_id = $_POST["category_id"];
    $stock = $_POST["stock"];


    // Check if new image is uploaded
    if ($_FILES["image"]["name"]) {
        $image = $_FILES["image"]["name"];
        $tmp = $_FILES["image"]["tmp_name"];
        $uploadDir = "../assets/uploads/";
        $target = $uploadDir . basename($image);

        // Remove old image
        $old = mysqli_fetch_assoc(mysqli_query($conn, "SELECT image FROM products WHERE id = $id"));
        if ($old && file_exists($uploadDir . $old['image'])) {
            unlink($uploadDir . $old['image']);
        }

        move_uploaded_file($tmp, $target);

        $sql = "UPDATE products SET 
                    name='$name',
                    price='$price',
                    description='$desc',
                    category_id='$cat_id',
                     stock = '$stock',
                    image='$image'
                WHERE id=$id";
    } else {
        $sql = "UPDATE products SET 
                    name='$name',
                    price='$price',
                    description='$desc',
                    category_id='$cat_id',
                     stock = '$stock'
                WHERE id=$id";
    }

    if (mysqli_query($conn, $sql)) {
        header("Location: ../pages/manage-products.php?updated=1");
    } else {
        echo "Failed to update: " . mysqli_error($conn);
    }
}
?>
