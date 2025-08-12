<?php
$conn = mysqli_connect("localhost", "root", "", "clothing_shop");

// Handle form submission
if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Insert data into users table
    $sql = "INSERT INTO users (username, email, password) VALUES ('$username', '$email', '$password')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo "<script>alert('Login Successful!'); window.location.href='index.php';</script>";
    } else {
        echo "<script>alert('Error: Could not Login user.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register | Clothing Shop</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: linear-gradient(135deg, #e0c3fc, #8ec5fc);
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
    }
    .login-card {
      background-color: white;
      border-radius: 20px;
      padding: 40px 30px;
      box-shadow: 0 15px 30px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 400px;
    }
    .login-card h2 {
      text-align: center;
      margin-bottom: 30px;
      font-weight: bold;
      color: #d7891cff;
    }
    .btn-custom {
      background-color: #5e35b1;
      color: white;
    }
    .btn-custom:hover {
      background-color: #4527a0;
    }
  </style>
</head>
<body>

  <div class="login-card">
    <h1>Login Page</h1>

    <form method="POST">

      <div class="mb-3">
        <label class="form-label">Username</label>
        <input type="text" name="username" class="form-control" placeholder="Enter your username" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
      </div>

      <div class="mb-4">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
      </div>

      <div class="d-grid">
        <button type="submit" name="submit" class="btn btn-custom">Submit</button>
      </div>
      
    </form>
  </div>

</body>
</html>
