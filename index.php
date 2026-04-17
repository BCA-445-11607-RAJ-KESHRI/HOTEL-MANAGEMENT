<?php
session_start();
include("config/db.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>MyHotel | Home</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
      body {
        overflow-x: hidden; /* 🔥 IMPORTANT: remove horizontal scroll */
      }

      /* LOCATION */
      .location-info-box {
        background: #ffffff;
        border-radius: 14px;
        padding: 30px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
      }
      .map-clean iframe {
        width: 100%;
        height: 420px;
        border: 0;
      }

      /* FOOTER */
      .footer-rich {
        background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
      }
      .footer-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: rgba(255,255,255,0.12);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        transition: 0.3s;
      }
      .footer-icon:hover {
        background: #ffc107;
        color: #000;
      }
      .footer-divider {
        border-color: rgba(255,255,255,0.15);
      }
    </style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">MyHotel</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto">

        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>

        <?php if(isset($_SESSION['user_id'])){ ?>
          <li class="nav-item"><a class="nav-link" href="rooms.php">Rooms</a></li>
          <li class="nav-item"><a class="nav-link text-warning" href="logout.php">Logout</a></li>
        <?php } else { ?>
          <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
          <li class="nav-item"><a class="nav-link text-warning" href="login.php">Login</a></li>
        <?php } ?>
      
        <li class="nav-item"><a class="nav-link text-info" href="admin/login.php">Admin</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- ================= HERO ================= -->
<div id="hotelSlider" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">

    <div class="carousel-item active">
      <img src="assets/image/hotel1.jpg" class="d-block w-100" style="height:420px;object-fit:cover;">
      <div class="carousel-caption">
        <h2>Luxury Stay</h2>
        <p>Experience comfort like never before</p>
      </div>
    </div>

    <div class="carousel-item">
      <img src="assets/image/hotel2.jpg" class="d-block w-100" style="height:420px;object-fit:cover;">
      <div class="carousel-caption">
        <h2>Modern Amenities</h2>
        <p>Designed for your relaxation</p>
      </div>
    </div>

  </div>
</div>

<!-- ================= MAIN ================= -->
<div class="container my-5">

  <div class="card shadow text-center mb-5">
    <div class="card-body">
      <h4>Available Rooms</h4>
      <p>Check and book rooms easily</p>

      <?php if(isset($_SESSION['user_id'])){ ?>
        <a href="rooms.php" class="btn btn-primary">View Rooms</a>
      <?php } else { ?>
        <a href="login.php" class="btn btn-warning">Login to View Rooms</a>
      <?php } ?>
    </div>
  </div>

  <!-- ================= PREMIUM FACILITIES ================= -->
<section class="py-5" style="background:linear-gradient(180deg,#f8f9fa,#ffffff);">

<style>
.facility-card {
  background: #ffffff;
  border-radius: 20px;
  padding: 40px 25px;
  height: 100%;
  box-shadow: 0 15px 35px rgba(0,0,0,0.08);
  transition: all 0.4s ease;
  position: relative;
  overflow: hidden;
}

.facility-card::before {
  content: "";
  position: absolute;
  inset: 0;
  background: linear-gradient(135deg,#0d6efd,#5a9bff);
  opacity: 0;
  transition: 0.4s;
}

.facility-card:hover::before {
  opacity: 1;
}

.facility-card * {
  position: relative;
  z-index: 2;
}

.facility-card:hover {
  transform: translateY(-12px);
  box-shadow: 0 25px 55px rgba(0,0,0,0.15);
}

.facility-icon {
  width: 90px;
  height: 90px;
  border-radius: 50%;
  background: rgba(13,110,253,0.12);
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 25px;
  font-size: 38px;
  color: #0d6efd;
  transition: 0.4s;
}

.facility-card:hover .facility-icon {
  background: rgba(255,255,255,0.2);
  color: #fff;
}

.facility-title {
  font-weight: 700;
  margin-bottom: 10px;
  transition: 0.4s;
}

.facility-text {
  font-size: 15px;
  color: #6c757d;
  transition: 0.4s;
}

.facility-card:hover .facility-title,
.facility-card:hover .facility-text {
  color: #fff;
}
</style>

<div class="container">

  <div class="text-center mb-5">
    <h2 class="fw-bold">Our Facilities</h2>
    <p class="text-muted">
      Crafted for comfort • Designed for luxury • Trusted by guests
    </p>
  </div>

  <div class="row g-4">

    <div class="col-md-3">
      <div class="facility-card text-center">
        <div class="facility-icon">
          <i class="bi bi-wifi"></i>
        </div>
        <h5 class="facility-title">High-Speed Wi-Fi</h5>
        <p class="facility-text">
          Seamless internet across rooms & public spaces
        </p>
      </div>
    </div>

    <div class="col-md-3">
      <div class="facility-card text-center">
        <div class="facility-icon">
          <i class="bi bi-cup-hot"></i>
        </div>
        <h5 class="facility-title">Fine Dining</h5>
        <p class="facility-text">
          Multi-cuisine restaurant with premium chefs
        </p>
      </div>
    </div>

    <div class="col-md-3">
      <div class="facility-card text-center">
        <div class="facility-icon">
          <i class="bi bi-car-front"></i>
        </div>
        <h5 class="facility-title">Secure Parking</h5>
        <p class="facility-text">
          Spacious & CCTV-monitored parking area
        </p>
      </div>
    </div>

    <div class="col-md-3">
      <div class="facility-card text-center">
        <div class="facility-icon">
          <i class="bi bi-headset"></i>
        </div>
        <h5 class="facility-title">24×7 Support</h5>
        <p class="facility-text">
          Dedicated team available round-the-clock
        </p>
      </div>
    </div>

  </div>

</div>
</section>


</div>

<!-- ================= LOCATION (FULL WIDTH) ================= -->
<section class="bg-light py-5">
  <div class="container-fluid px-0">
    <div class="row g-0 align-items-center">

      <div class="col-md-4 ps-5 pe-4">
        <div class="location-info-box">
          <h5 class="fw-bold"><i class="bi bi-geo-alt-fill text-danger"></i> MyHotel</h5>
          <p class="text-muted">
            City Center Road,<br>New Delhi, India
          </p>
          <p>✈ 15 min from Airport</p>
          <p>🚆 10 min from Railway Station</p>
          <p>🛍 Near Shopping Mall</p>

          <a href="https://www.google.com/maps?q=New+Delhi+India"
             target="_blank"
             class="btn btn-outline-primary w-100">
             View on Google Maps
          </a>
        </div>
      </div>

      <div class="col-md-8">
        <div class="map-clean">
          <iframe
            src="https://www.google.com/maps?q=New+Delhi+India&output=embed"
            loading="lazy">
          </iframe>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ================= FOOTER (FULL WIDTH) ================= -->
<footer class="footer-rich text-white">
  <div class="container-fluid px-5 pt-5">

    <div class="row text-center mb-4">
      <div class="col-md-4">
        <i class="bi bi-star-fill fs-2 text-warning"></i>
        <h6>Premium Experience</h6>
      </div>
      <div class="col-md-4">
        <i class="bi bi-shield-check fs-2 text-warning"></i>
        <h6>Safe & Secure</h6>
      </div>
      <div class="col-md-4">
        <i class="bi bi-clock-history fs-2 text-warning"></i>
        <h6>24×7 Support</h6>
      </div>
    </div>

    <hr class="footer-divider">

    <div class="row mt-4">

      <div class="col-md-4">
        <h4>MyHotel</h4>
        <p class="small">Luxury, comfort & trust at one place.</p>

        <a href="#" class="footer-icon me-2"><i class="bi bi-facebook"></i></a>
        <a href="#" class="footer-icon me-2"><i class="bi bi-instagram"></i></a>
        <a href="#" class="footer-icon me-2"><i class="bi bi-twitter"></i></a>
        <a href="#" class="footer-icon"><i class="bi bi-youtube"></i></a>
      </div>

      <div class="col-md-2">
        <h6>Links</h6>
        <a href="index.php" class="text-white d-block">Home</a>
        <a href="rooms.php" class="text-white d-block">Rooms</a>
        <a href="contact.php" class="text-white d-block">Contact</a>
      </div>

      <div class="col-md-3">
        <h6>User</h6>
        <a href="login.php" class="text-white d-block">Login</a>
        <a href="register.php" class="text-white d-block">Register</a>
        <a href="my_bookings.php" class="text-white d-block">My Bookings</a>
      </div>

      <div class="col-md-3">
        <h6>Newsletter</h6>
        <input type="email" class="form-control mb-2" placeholder="Email">
        <button class="btn btn-warning w-100">Subscribe</button>
      </div>

    </div>

    <hr class="footer-divider">

    <div class="text-center pb-3 small">
      © 2026 <strong>MyHotel</strong>. All Rights Reserved.
    </div>

  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
