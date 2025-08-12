<?php include('../config/db.php'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/dashboard.css">
</head>
<body>

<!-- Navbar -->
<?php
$basePath = '';
include("navbar.php");
?>

<br/>
<div class="container-fluid">
  <h2 class="mb-4">Admin Dashboard</h2>

  <div class="row">
    <!-- Total Products -->
    <div class="col-md-4 mb-3">
      <div class="card text-white bg-primary">
        <div class="card-body">
          <h5 class="card-title">Total Products</h5>
          <p class="card-text">
            <?php
              $total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products"));
              echo $total['count'];
            ?>
          </p>
        </div>
      </div>
    </div>

    <!-- Top Wear Count -->
    <div class="col-md-4 mb-3">
      <div class="card text-white bg-success">
        <div class="card-body">
          <h5 class="card-title">Top Wear Products</h5>
          <p class="card-text">
            <?php
              $topWear = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products WHERE category_id = 1"));
              echo $topWear['count'];
            ?>
          </p>
        </div>
      </div>
    </div>

    <!-- Bottom Wear Count -->
    <div class="col-md-4 mb-3">
      <div class="card text-white bg-danger">
        <div class="card-body">
          <h5 class="card-title">Bottom Wear Products</h5>
          <p class="card-text">
            <?php
              $bottomWear = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products WHERE category_id = 2"));
              echo $bottomWear['count'];
            ?>
          </p>
        </div>
      </div>
    </div>
  </div>
 
  <?php
$revenue = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(price * sold) as total FROM products"))['total'];
$stockLeft = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(stock) as stock FROM products"))['stock'];
?>
<div class="row mt-4">
  <div class="col-md-4">
    <div class="card bg-warning text-white">
      <div class="card-body">
        <h5 class="card-title">Total Revenue (₹)</h5>
        <p class="card-text h4"><?= $revenue ?? 0 ?></p>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="card bg-secondary text-white">
      <div class="card-body">
        <h5 class="card-title">Total Stock Left</h5>
        <p class="card-text h4"><?= $stockLeft ?? 0 ?></p>
      </div>
    </div>
  </div>
</div>

  <div class="card mt-4">
  <div class="card-header bg-info text-white">
    Products by Category (Chart)
  </div>
  <div class="card-body">
    <canvas id="categoryChart" height="100"></canvas>
  </div>
</div>


  <!-- Recent Products Table -->
  <div class="card mt-4">
    <div class="card-header bg-dark text-white">
      Recently Added Products
    </div>
    <div class="card-body">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>Name</th>
            <th>Category</th>
            <th>Price (₹)</th>
            <th>Image</th>
            <th>Added On</th>
          </tr>
        </thead>
        <tbody>
          <?php
            $recent = mysqli_query($conn, "SELECT * FROM products ORDER BY created_at DESC LIMIT 5");
            while ($row = mysqli_fetch_assoc($recent)) {
              $catRes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT name FROM categories WHERE id = {$row['category_id']}"));
              echo "<tr>
                <td>{$row['name']}</td>
                <td>{$catRes['name']}</td>
                <td>{$row['price']}</td>
                <td><img src='../assets/images/{$row['image']}' width='50'></td>
                <td>{$row['created_at']}</td>
              </tr>";
            }
          ?>
        </tbody>
      </table>
    </div>
  </div>

</div>
</body>
<?php
// Get counts again
$topWearCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products WHERE category_id = 1"))['count'];
$bottomWearCount = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM products WHERE category_id = 2"))['count'];
?>
<script>
const ctx = document.getElementById('categoryChart').getContext('2d');
const categoryChart = new Chart(ctx, {
  type: 'bar',
  data: {
    labels: ['Top Wear', 'Bottom Wear'],
    datasets: [{
      label: 'No. of Products',
      data: [<?= $topWearCount ?>, <?= $bottomWearCount ?>],
      backgroundColor: ['#007bff', '#dc3545']
    }]
  },
  options: {
    responsive: true,
    scales: {
      y: {
        beginAtZero: true,
        ticks: {
          stepSize: 1
        }
      }
    }
  }
});
</script>

</html>
