<?php 
include('../config/db.php'); // Use external DB file

if (!$conn) {
  echo "<p class='text-danger'>Database connection failed!</p>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>All Products - Clothing Shop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap 5 CDN -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<!-- navbar -->
<?php
$basePath = '';
include("navbar.php");
?>


<!-- ✅ ALL PRODUCTS SECTION -->
<div class="container py-5">
  <h2 class="text-center mb-4">All Products</h2>
  <div class="row g-4">

    <?php
$result = mysqli_query($conn, "SELECT * FROM products");
while ($row = mysqli_fetch_assoc($result)) {
  $stockBadge = '';
  $stock = $row['stock'];
  if ($stock == 0) {
      $stockBadge = '<span class="badge bg-danger">Out of Stock</span>';
  } elseif ($stock <= 5) {
      $stockBadge = '<span class="badge bg-warning text-dark">Low Stock (' . $stock . ')</span>';
  } else {
      $stockBadge = '<span class="badge bg-success">In Stock (' . $stock . ')</span>';
  }

  echo '
    <div class="col-12 col-sm-6 col-md-4 col-lg-3">
      <div class="card h-100 shadow-sm border-0">
        <img src="../assets/images/' . $row['image'] . '" class="card-img-top" alt="' . $row['name'] . '" style="height: 200px; object-fit: cover;">
        <div class="card-body text-center">
          <h5 class="card-title">' . $row['name'] . '</h5>
          <p class="card-text text-success fw-bold">₹' . $row['price'] . '</p>
          <h5 class="card-text ">' . $stockBadge . '</h5>
          <a href="single-product.php?id=' . $row['id'] . '" class="btn btn-outline-primary ">View</a>
        </div>
      </div>
    </div>';
}
?>

  </div>
</div>

<!-- Footer -->
<?php include("footer.php"); ?>

<!-- ✅ Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
