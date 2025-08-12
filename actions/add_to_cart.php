<?php
session_start();
include('../config/db.php');

if (!isset($_POST['id']) || !isset($_POST['quantity'])) {
    die("Invalid request");
}

$product_id = intval($_POST['id']);
$quantity = intval($_POST['quantity']);

// Fetch product details from DB
$res = mysqli_query($conn, "SELECT name, price, image FROM products WHERE id = $product_id");
if (!$res || mysqli_num_rows($res) === 0) {
    die("Product not found");
}
$product = mysqli_fetch_assoc($res);

// Store in session
if (!isset($_SESSION['cart'][$product_id])) {
    $_SESSION['cart'][$product_id] = [
        'name' => $product['name'],
        'price' => $product['price'],
        'image' => $product['image'],
        'quantity' => $quantity
    ];
} else {
    $_SESSION['cart'][$product_id]['quantity'] += $quantity;
}

header("Location: ../pages/cart.php");
exit;
?>

