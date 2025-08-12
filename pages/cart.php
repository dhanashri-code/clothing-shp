<?php
session_start();
include('../config/db.php');
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Cart</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body>

<?php include("navbar.php"); ?>

<div class="container mt-5">
    <h2 class="mb-4">🛒 My Cart</h2>
    <?php if (!empty($_SESSION['cart'])): ?>
        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    <th>Product</th>
                    <th>Image</th>
                    <th>Price (₹)</th>
                    <th>Quantity</th>
                    <th>Total</th>
                    <th>Remove</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $grand_total = 0;
                foreach ($_SESSION['cart'] as $id => $item): 
                    $total_price = $item['price'] * $item['quantity'];
                    $grand_total += $total_price;
                ?>
                    <tr>
                        <td><?= $item['name'] ?></td>
                        <td><img src="../assets/images/<?= $item['image'] ?>" width="60"></td>
                        <td><?= $item['price'] ?></td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= $total_price ?></td>
                        <td>
                            <a href="../actions/remove_from_cart.php?id=<?= $id ?>" 
                               onclick="return confirm('Remove item from cart?');" 
                               class="btn btn-danger btn-sm">Remove</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="4" align="right"><strong>Grand Total:</strong></td>
                    <td colspan="2"><strong>₹<?= $grand_total ?></strong></td>
                </tr>
            </tbody>
        </table>
        <a href="#" class="btn btn-success">Proceed to Checkout</a>
    <?php else: ?>
        <p>Your cart is empty.</p>
    <?php endif; ?>
</div>

</body>
</html>
