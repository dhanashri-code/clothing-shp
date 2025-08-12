<?php  
include('../config/db.php'); // use centralized DB config

// Get category ID from URL
if (isset($_GET['id'])) {
    $catId = $_GET['id'];

    // Get category name
    $catQuery = "SELECT name FROM categories WHERE id = $catId";
    $catResult = mysqli_query($conn, $catQuery);
    $category = mysqli_fetch_assoc($catResult);

    // Get products in this category
    $productQuery = "SELECT * FROM products WHERE category_id = $catId";
    $productResult = mysqli_query($conn, $productQuery);
} else {
    echo "<script>alert('Category not specified'); window.location.href='all-products.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title><?php echo $category['name']; ?> | Clothing Shop</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome CDN -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    body {
      background-color: #f5f7fa;
      font-family: 'Segoe UI', sans-serif;
    }

    h2.section-title {
      color: #5e35b1;
      font-weight: bold;
      margin-bottom: 30px;
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 20px rgba(0,0,0,0.1);
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    }

    .card:hover {
      transform: translateY(-8px);
      box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    }

    .card-title {
      color: #333;
      font-weight: 600;
    }

    .btn-view {
      background-color: #5e35b1;
      border: none;
      transition: background-color 0.3s ease;
    }

    .btn-view:hover {
      background-color: #4527a0;
    }

    footer {
      background-color: #000;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<?php
$basePath = '';
include("navbar.php");
?>

<!-- Product Grid -->
<div class="container py-5">
  <h2 class="text-center section-title">Category: <?php echo $category['name']; ?></h2>

  <div class="row g-4">
    <?php
    if (mysqli_num_rows($productResult) > 0) {
      while ($row = mysqli_fetch_assoc($productResult)) { ?>
        <div class="col-12 col-sm-6 col-md-4 col-lg-3">
          <div class="card h-100">
            <img src="../assets/images/<?php echo $row['image']; ?>" class="card-img-top" alt="<?php echo $row['name']; ?>" style="height: 220px; object-fit: cover;">
            <div class="card-body text-center">
              <h5 class="card-title"><?php echo $row['name']; ?></h5>
              <p class="text-success fw-bold mb-2">₹<?php echo $row['price']; ?></p>
              <a href="single-product.php?id=<?php echo $row['id']; ?>" class="btn btn-info btn-sm px-4">View</a>
            </div>
          </div>
        </div>
      <?php }
    } else {
      echo "<p class='text-center text-muted'>No products found in this category.</p>";
    }
    ?>
  </div>
</div>

<!-- Footer -->
<?php include("footer.php"); ?>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
