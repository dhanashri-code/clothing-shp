<!-- Navbar -->
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="../css/navbar.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600&display=swap" rel="stylesheet">

</head>
<body>

<nav class="navbar navbar-expand-lg custom-navbar shadow-sm sticky-top">

  <div class="container-fluid">

    <a class="navbar-brand fw-bold text-white" href="index.php">🧥 Clothing Shop</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item">
          <a class="nav-link active" href="index.php">Home</a>
        </li>


        <li class="nav-item">
          <a class="nav-link" href="all-products.php">All Products</a>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
            Categories
          </a>
          <ul class="dropdown-menu">
            <?php
              $catQuery = "SELECT id, name FROM categories";
              $catResult = mysqli_query($conn, $catQuery);
              while ($cat = mysqli_fetch_assoc($catResult)) {
                echo '<li><a class="dropdown-item" href="single-category.php?id=' . $cat['id'] . '">' . $cat['name'] . '</a></li>';
              }
            ?>
          </ul>
        </li>

        <li class="nav-item">
    <a class="nav-link" href="cart.php">
        🛒 Cart 
        <?php if (!empty($_SESSION['cart'])): ?>
            <span class="badge bg-danger"><?= count($_SESSION['cart']) ?></span>
        <?php endif; ?>
    </a>
</li>


        <li class="nav-item">
          <a class="nav-link" href="manage-products.php">Manage Products</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="admin-dashboard.php">Dashboard</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="#contact">Contact</a>
        </li>

      </ul>
    </div>
  </div>
</nav>
            </body>
            </html>
