<?php
// DB connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "clothing_shop";

$conn = mysqli_connect($host, $user, $pass, $dbname);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch latest 6 products
$query = "SELECT * FROM products LIMIT 6";
$result = mysqli_query($conn, $query);
?>

<?php
$conn = mysqli_connect("localhost", "root", "", "clothing_shop");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Clothing Shop | Home</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Font Awesome CDN -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

  <style>
    .hero {
      background: linear-gradient(135deg, #fceabb, #f8b500);
      padding: 80px 0;
      text-align: center;
      color: #333;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: bold;
    }

    .hero p {
      font-size: 1.2rem;
    }

    .product-card img {
      height: 250px;
      object-fit: cover;
    }

  </style>
</head>
<body>

<!-- Navbar -->
<?php
$basePath = '';
include("navbar.php");
?>


<!-- Hero Section -->
<section class="hero">
  <div class="container">
    <h1>Welcome to Cloth Shop</h1>
    <p>Discover the latest trends in fashion and shop your style!</p>
    <a href="all-products.php" class="btn btn-dark mt-3">Shop Now</a>
  </div>
</section>

<!-- Latest Products -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Latest Products</h2>
    <div class="row">
      <?php
      $result = mysqli_query($conn, "SELECT * FROM products ORDER BY id DESC LIMIT 6");

      while ($row = mysqli_fetch_assoc($result)) {
        echo '
          <div class="col-md-4 mb-4">
            <div class="card product-card shadow-sm h-100">
              <img src="../assets/images/' . $row['image'] . '" class="card-img-top" alt="' . $row['name'] . '" style="height: 200px; object-fit: cover;">
                <div class="card-body text-center">
                <h5 class="card-title">' . $row['name'] . '</h5>
                <p class="card-text">₹' . $row['price'] . '</p>
                <a href="single-product.php?id=' . $row['id'] . '" class="btn btn-outline-primary">View Details</a>
              </div>
            </div>
          </div>';
      }
      ?>
    </div>
  </div>
</section>

<!-- Contact Form Section -->
<?php include 'contact.php'; ?>

<!-- Footer -->
<?php
include("footer.php");
?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
