<?php
// अगर about page login ke baad hi dikhana hai
// include("config/user_session.php");
?>

<!DOCTYPE html>
<html>
<head>
    <title>About Us | MyHotel</title>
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
        <li class="nav-item"><a class="nav-link active" href="about.php">About Us</a></li>
        <li class="nav-item"><a class="nav-link" href="contact.php">Contact</a></li>
        <li class="nav-item"><a class="nav-link text-warning" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- ================= HERO SECTION ================= -->
<div class="bg-light py-5">
  <div class="container text-center">
    <h1 class="fw-bold">About MyHotel</h1>
    <p class="text-muted mt-2">
      Comfort • Luxury • Trust
    </p>
  </div>
</div>

<!-- ================= ABOUT CONTENT ================= -->
<div class="container my-5">

  <div class="row align-items-center mb-5">
    <div class="col-md-6">
      <img src="assets/image/myhotel.png" class="img-fluid rounded shadow">
    </div>
    <div class="col-md-6">
      <h3>Who We Are</h3>
      <p>
        MyHotel is a modern hotel booking platform designed to provide
        a seamless and comfortable experience for guests.  
        We focus on luxury, affordability, and customer satisfaction.
      </p>
      <p>
        Our system allows users to easily search, book, and manage hotel
        rooms with real-time availability and secure booking management.
      </p>
    </div>
  </div>

  <!-- ================= MISSION & VISION ================= -->
  <div class="row text-center mb-5">

    <div class="col-md-6">
      <div class="card shadow h-100">
        <div class="card-body">
          <i class="bi bi-bullseye fs-1 text-primary"></i>
          <h5 class="mt-3">Our Mission</h5>
          <p>
            To provide a simple, reliable, and user-friendly hotel booking
            experience with complete transparency and trust.
          </p>
        </div>
      </div>
    </div>

    <div class="col-md-6">
      <div class="card shadow h-100">
        <div class="card-body">
          <i class="bi bi-eye fs-1 text-primary"></i>
          <h5 class="mt-3">Our Vision</h5>
          <p>
            To become a leading hotel management and booking platform
            by integrating technology with hospitality excellence.
          </p>
        </div>
      </div>
    </div>

  </div>

  <!-- ================= WHY CHOOSE US ================= -->
  <h4 class="text-center mb-4">Why Choose MyHotel?</h4>

  <div class="row text-center mb-5">

    <div class="col-md-3">
      <i class="bi bi-shield-check fs-1 text-success"></i>
      <p class="mt-2">Secure Booking</p>
    </div>

    <div class="col-md-3">
      <i class="bi bi-clock-history fs-1 text-success"></i>
      <p class="mt-2">Real-Time Availability</p>
    </div>

    <div class="col-md-3">
      <i class="bi bi-star-fill fs-1 text-success"></i>
      <p class="mt-2">Quality Service</p>
    </div>

    <div class="col-md-3">
      <i class="bi bi-people-fill fs-1 text-success"></i>
      <p class="mt-2">Customer Friendly</p>
    </div>

  </div>

</div>

<!-- ================= FOOTER ================= -->
<footer class="bg-dark text-white p-4">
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
