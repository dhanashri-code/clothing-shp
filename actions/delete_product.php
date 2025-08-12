<?php
include '../config/db.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // First, delete the image file if needed
    $getImage = mysqli_query($conn, "SELECT image FROM products WHERE id = $id");
    $imageRow = mysqli_fetch_assoc($getImage);
    if ($imageRow && file_exists("../assets/uploads/" . $imageRow['image'])) {
        unlink("../assets/uploads/" . $imageRow['image']);
    }

    // Now delete the product
    $delete = mysqli_query($conn, "DELETE FROM products WHERE id = $id");

    if ($delete) {
        header("Location: ../pages/manage-products.php?deleted=1");
    } else {
        echo "Failed to delete product!";
    }
} else {
    echo "Invalid product ID.";
}
?>
