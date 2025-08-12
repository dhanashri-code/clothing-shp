<?php  
include('../config/db.php');

// Get product ID
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($conn, $query);
    $product = mysqli_fetch_assoc($result);
} else {
    echo "<script>alert('Product not found'); window.location.href='all-products.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $product['name']; ?> | Clothing Shop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: #f5f5f5;
      font-family: 'Poppins', sans-serif;
    }

    .product-container {
      background: #ffffff;
      border-radius: 16px;
      padding: 30px;
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
      transition: all 0.3s ease;
    }

    .product-container:hover {
      transform: scale(1.01);
    }

    h2.product-title {
      font-weight: 700;
      font-size: 2rem;
      color: #343a40;
    }

    .product-price {
      color: #00b894;
      font-size: 1.8rem;
      font-weight: 600;
      margin-bottom: 15px;
    }

    .product-desc {
      font-size: 1rem;
      color: #6c757d;
      line-height: 1.6;
    }

    .stock-info {
      color: #555;
      font-weight: 500;
      margin-top: 15px;
      font-size: 1.1rem;
    }

    .btn-buy {
      background-color: #ff6b6b;
      border: none;
      padding: 10px 25px;
      font-size: 1rem;
      font-weight: 600;
      color: white;
      transition: all 0.3s ease;
    }

    .btn-buy:hover {
      background-color: #ff4757;
      transform: translateY(-2px);
    }

    .btn-back {
      font-weight: 500;
    }

    .img-fluid {
      border-radius: 12px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<?php
$basePath = '';
include("navbar.php");
?>

<!-- Product Detail -->
<div class="container my-5">
  <div class="row product-container align-items-center">
    <div class="col-md-4">
      <img src="../assets/images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" class="img-fluid shadow-sm">
    </div>
    <div class="col-md-7">
      <h2 class="product-title mb-3"><?php echo $product['name']; ?></h2>
      <p class="product-price">₹<?php echo $product['price']; ?></p>
      <p class="product-desc"><?php echo $product['description']; ?></p>
      <p class="stock-info">Stock Available: <strong><?php echo $product['stock']; ?></strong></p>

      <div class="mt-4">

    <form action="../actions/add_to_cart.php" method="POST" class="d-inline">
    <input type="hidden" name="id" value="<?= $product['id'] ?>">
    <label for="quantity">Quantity:</label>
    <select name="quantity" id="quantity">
        <?php for ($i = 1; $i <= 10; $i++): ?>
            <option value="<?= $i ?>"><?= $i ?></option>
        <?php endfor; ?>
    </select>
    <button type="submit" class="btn btn-warning">Add to Cart</button>
</form>


    <button class="btn btn-buy btn-success btn-lg">🛒 Buy Now</button>
    <a href="all-products.php" class="btn btn-outline-dark me-3 btn-back">← Back to Products</a>
</div>


    </div>
  </div>
</div>

<!-- Footer -->
<?php include("footer.php"); ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
