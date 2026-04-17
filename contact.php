<?php
include("config/db.php");

// SUCCESS / ERROR messages
$success = "";
$error = "";

// FORM SUBMIT LOGIC
if (isset($_POST['send'])) {

    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);

    if ($name != "" && $email != "" && $message != "") {

        $query = "INSERT INTO contact_messages (name, email, message)
                  VALUES ('$name', '$email', '$message')";

        if (mysqli_query($conn, $query)) {
            $success = "Thank you! Your message has been sent successfully.";
        } else {
            $error = "Something went wrong. Please try again.";
        }

    } else {
        $error = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Contact Us | MyHotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">MyHotel</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="dashboard.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="rooms.php">Rooms</a></li>
        <li class="nav-item"><a class="nav-link" href="about.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link active" href="contact.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- ================= HERO ================= -->
<div class="bg-light py-5">
  <div class="container text-center">
    <h1 class="fw-bold">Contact Us</h1>
    <p class="text-muted">We are here to help you</p>
  </div>
</div>

<!-- ================= CONTACT SECTION ================= -->
<div class="container my-5">

  <div class="row">

    <!-- CONTACT FORM -->
    <div class="col-md-6 mb-4">
      <h4>Get in Touch</h4>

      <!-- SUCCESS / ERROR MESSAGE -->
      <?php if ($success != "") { ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
      <?php } ?>

      <?php if ($error != "") { ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
      <?php } ?>

      <form method="POST">

        <div class="mb-3">
          <label>Name</label>
          <input type="text" name="name" class="form-control" placeholder="Your Name" required>
        </div>

        <div class="mb-3">
          <label>Email</label>
          <input type="email" name="email" class="form-control" placeholder="Your Email" required>
        </div>

        <div class="mb-3">
          <label>Message</label>
          <textarea name="message" rows="4" class="form-control" placeholder="Your Message" required></textarea>
        </div>

        <button type="submit" name="send" class="btn btn-primary">
          Send Message
        </button>

      </form>
    </div>

    <!-- CONTACT DETAILS -->
    <div class="col-md-6 mb-4">
      <h4>Contact Information</h4>

      <p>
        <i class="bi bi-geo-alt-fill text-primary"></i>
        MyHotel, City Center Road,<br>
        New Delhi, India
      </p>

      <p>
        <i class="bi bi-telephone-fill text-primary"></i>
        +91 98765 43210
      </p>

      <p>
        <i class="bi bi-envelope-fill text-primary"></i>
        support@myhotel.com
      </p>

      <p>
        <i class="bi bi-clock-fill text-primary"></i>
        24×7 Customer Support
      </p>
    </div>

  </div>

  <!-- ================= MAP ================= -->
  <div class="row mt-4">
    <div class="col-md-12">
      <h4 class="mb-3">Find Us on Map</h4>

      <iframe
        src="https://www.google.com/maps?q=New%20Delhi&t=&z=13&ie=UTF8&iwloc=&output=embed"
        width="100%"
        height="300"
        style="border:0;"
        allowfullscreen
        loading="lazy">
      </iframe>
    </div>
  </div>

</div>

<!-- ================= FOOTER ================= -->
<footer class="bg-dark text-white p-4 mt-5">
  <div class="container text-center">
    <h5>MyHotel</h5>
    <p>Luxury • Comfort • Trust</p>

    <div class="mb-3">
      <a href="#" class="text-white me-3"><i class="bi bi-facebook fs-4"></i></a>
      <a href="#" class="text-white me-3"><i class="bi bi-instagram fs-4"></i></a>
      <a href="#" class="text-white me-3"><i class="bi bi-twitter fs-4"></i></a>
      <a href="#" class="text-white"><i class="bi bi-youtube fs-4"></i></a>
    </div>

    <p class="mb-0">© 2026 MyHotel. All Rights Reserved.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
