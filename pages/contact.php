<?php 
// Database connection
$conn = mysqli_connect("localhost", "root", "", "clothing_shop");

// Handle form submission
if (isset($_POST['submit'])) {
  $name = $_POST['name'];
  $email = $_POST['email'];
  $message = $_POST['message'];

  $sql = "INSERT INTO contact_messages (name, email, message) VALUES ('$name', '$email', '$message')";
  $result = mysqli_query($conn, $sql);

  if ($result) {
    echo "<script>alert('Thank you for contacting us!'); window.location.href='index.php#contact';</script>";
  } else {
    echo "<script>alert('Something went wrong. Please try again!');</script>";
  }
}
?>

<!-- Contact Form Section -->
<section class="py-5 bg-light" id="contact">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="card shadow">
          <div class="card-body p-4">

            <h3 class="card-title text-center mb-4">Contact Us</h3>

            <form method="POST" action="contact.php">

              <div class="mb-3">
                <label for="name" class="form-label">Your Name</label>
                <input type="text" name="name" class="form-control" id="name" required>
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Your Email</label>
                <input type="email" name="email" class="form-control" id="email" required>
              </div>

              <div class="mb-3">
                <label for="message" class="form-label">Your Message</label>
                <textarea name="message" class="form-control" id="message" rows="4" required></textarea>
              </div>

              <div class="text-center">
                <button type="submit" name="submit" class="btn btn-dark px-4">Send Message</button>
              </div>
              
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
