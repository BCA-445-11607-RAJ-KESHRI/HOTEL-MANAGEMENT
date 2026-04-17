<?php
include("config/user_session.php");
include("config/db.php");

$user_id = $_SESSION['user_id'];

// 🔔 unread notification count
$unreadRes = mysqli_query($conn,
  "SELECT COUNT(*) AS total 
   FROM notifications 
   WHERE user_id='$user_id' AND is_read=0"
);
$unread = mysqli_fetch_assoc($unreadRes)['total'];

// 🔔 latest notifications
$notiRes = mysqli_query($conn,
  "SELECT * 
   FROM notifications 
   WHERE user_id='$user_id' 
   ORDER BY created_at DESC 
   LIMIT 5"
);
?>

<!DOCTYPE html>
<html>
<head>
  <title>User Dashboard | MyHotel</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body{overflow-x:hidden;background:#f8f9fa}

    /* ===== FACILITIES ===== */
    .facility-card{
      background:#fff;
      border-radius:18px;
      padding:35px 25px;
      text-align:center;
      box-shadow:0 15px 35px rgba(0,0,0,.08);
      transition:.4s;
      position:relative;
      overflow:hidden;
    }
    .facility-card::before{
      content:"";
      position:absolute;
      inset:0;
      background:linear-gradient(135deg,#0d6efd,#5a9bff);
      opacity:0;
      transition:.4s;
    }
    .facility-card:hover::before{opacity:1}
    .facility-card *{position:relative;z-index:2}
    .facility-card:hover{transform:translateY(-12px)}
    .facility-icon{
      width:85px;height:85px;
      border-radius:50%;
      background:rgba(13,110,253,.12);
      display:flex;
      align-items:center;
      justify-content:center;
      margin:0 auto 20px;
      font-size:36px;
      color:#0d6efd;
      transition:.4s;
    }
    .facility-card:hover .facility-icon{
      background:rgba(255,255,255,.2);
      color:#fff;
    }
    .facility-card:hover h5,
    .facility-card:hover p{color:#fff}

    /* ===== LOCATION ===== */
    .location-box{
      background:#fff;
      padding:35px;
      border-radius:18px;
      box-shadow:0 15px 40px rgba(0,0,0,.1);
    }
    .map iframe{width:100%;height:420px;border:0}

    /* ===== FOOTER ===== */
    .footer-rich{
      background:linear-gradient(135deg,#0f2027,#203a43,#2c5364);
      color:#fff;
    }
    .footer-icon{
      width:40px;height:40px;
      border-radius:50%;
      background:rgba(255,255,255,.15);
      display:inline-flex;
      align-items:center;
      justify-content:center;
      transition:.3s;
    }
    .footer-icon:hover{
      background:#ffc107;
      color:#000;
    }
    .footer-divider{border-color:rgba(255,255,255,.15)}
  </style>
</head>

<body>

<!-- ================= USER NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">MyHotel</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav ms-auto align-items-center">

        <li class="nav-item">
          <a class="nav-link active" href="dashboard.php">Home</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="rooms.php">Rooms</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="contact.php">Contact</a>
        </li>

        <!-- 🔔 NOTIFICATION BELL -->
<li class="nav-item dropdown me-3">
  <a class="nav-link position-relative"
     href="#"
     id="notificationDropdown"
     role="button"
     data-bs-toggle="dropdown"
     aria-expanded="false">

    <i class="bi bi-bell fs-5"></i>

    <?php if($unread > 0){ ?>
      <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
        <?php echo $unread; ?>
      </span>
    <?php } ?>
  </a>

  <ul class="dropdown-menu dropdown-menu-end shadow"
      style="width:320px;max-height:380px;overflow-y:auto;">

    <li class="dropdown-header fw-bold">
      Notifications
    </li>

    <?php if(mysqli_num_rows($notiRes) == 0){ ?>
      <li class="text-center text-muted small py-3">
        No notifications
      </li>
    <?php } ?>

    <?php while($n = mysqli_fetch_assoc($notiRes)){ ?>
      <li>
        <a href="mark_read.php?id=<?php echo $n['notification_id']; ?>"
           class="dropdown-item small <?php echo $n['is_read']==0?'fw-semibold':''; ?>">

          <div><?php echo $n['title']; ?></div>
          <div class="text-muted small">
            <?php echo $n['message']; ?>
          </div>
        </a>
      </li>
      <li><hr class="dropdown-divider"></li>
    <?php } ?>

    <li class="text-center">
      <a href="notifications.php" class="dropdown-item text-primary fw-semibold">
        View All
      </a>
    </li>

  </ul>
</li>

        

        <!-- 👤 USER PROFILE DROPDOWN -->
        <li class="nav-item dropdown ms-3">
          <a class="nav-link dropdown-toggle d-flex align-items-center"
             href="#"
             id="userDropdown"
             role="button"
             data-bs-toggle="dropdown"
             aria-expanded="false">

            <!-- PROFILE ICON -->
            <div class="me-2 d-flex align-items-center justify-content-center"
                 style="width:36px;height:36px;border-radius:50%;background:#ffc107;color:#000;font-weight:bold;">
              <?php echo strtoupper(substr($_SESSION['name'],0,1)); ?>
            </div>

            <span class="fw-semibold">
              <?php echo $_SESSION['name']; ?>
            </span>
          </a>

          <ul class="dropdown-menu dropdown-menu-end shadow">

            <li>
              <a class="dropdown-item" href="profile.php">
                <i class="bi bi-person me-2"></i> My Profile
              </a>
            </li>

            <li>
              <a class="dropdown-item" href="my_bookings.php">
                <i class="bi bi-calendar-check me-2"></i> My Bookings
              </a>
            </li>

            <li><hr class="dropdown-divider"></li>

            <li>
              <a class="dropdown-item text-danger" href="logout.php">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
              </a>
            </li>

          </ul>
        </li>

      </ul>
    </div>
  </div>
</nav>


<!-- ===== HERO ===== -->
<div class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="assets/image/hotel1.jpg" class="w-100" style="height:420px;object-fit:cover;">
      <div class="carousel-caption">
        <h2>Welcome, <?php echo $_SESSION['name']; ?> 👋</h2>
        <p>Luxury & comfort at one place</p>
      </div>
    </div>
  </div>
</div>

<!-- ===== COMPACT RICH DASHBOARD ACTIONS ===== -->
<section class="dashboard-rich py-4">

<style>
.dashboard-rich{
  background: linear-gradient(135deg,#f8f9fa,#eef3f9);
}

/* 🔥 CARD */
.dashboard-card{
  background: rgba(255,255,255,0.95);
  backdrop-filter: blur(10px);
  border-radius: 18px;
  padding: 28px 22px;   /* ⬅ reduced padding */
  text-align: center;
  box-shadow: 0 12px 30px rgba(0,0,0,.08);
  transition: .4s ease;
  position: relative;
  overflow: hidden;
  min-height: 250px;    /* ⬅ controlled height */
}

.dashboard-card::before{
  content:"";
  position:absolute;
  inset:0;
  background: linear-gradient(135deg,#0d6efd,#5a9bff);
  opacity:0;
  transition:.4s;
}

.dashboard-card.success::before{
  background: linear-gradient(135deg,#198754,#42c28a);
}
.dashboard-card.danger::before{
  background: linear-gradient(135deg,#dc3545,#ff6b6b);
}

.dashboard-card *{
  position:relative;
  z-index:2;
}

.dashboard-card:hover::before{opacity:1}

.dashboard-card:hover{
  transform: translateY(-8px); /* ⬅ less lift */
  box-shadow: 0 22px 45px rgba(0,0,0,.2);
}

/* 🔥 ICON */
.dashboard-icon{
  width:70px;           /* ⬅ smaller icon */
  height:70px;
  border-radius:50%;
  background: rgba(13,110,253,.15);
  display:flex;
  align-items:center;
  justify-content:center;
  margin:0 auto 16px;
  font-size:30px;
  color:#0d6efd;
  transition:.4s;
}

.dashboard-card.success .dashboard-icon{
  background: rgba(25,135,84,.15);
  color:#198754;
}
.dashboard-card.danger .dashboard-icon{
  background: rgba(220,53,69,.15);
  color:#dc3545;
}

.dashboard-card:hover .dashboard-icon{
  background: rgba(255,255,255,.25);
  color:#fff;
}

.dashboard-card h5{
  font-weight:700;
  margin-bottom:6px;   /* ⬅ tighter spacing */
}

.dashboard-card p{
  color:#6c757d;
  font-size:14px;      /* ⬅ smaller text */
  margin-bottom:14px;
}

.dashboard-card:hover h5,
.dashboard-card:hover p{
  color:#fff;
}

.dashboard-card a{
  font-weight:600;
  border-radius:25px;
  padding:8px 22px;    /* ⬅ smaller button */
}

.dashboard-card:hover a{
  background:#fff !important;
  color:#000 !important;
  border:none;
}
</style>

<div class="container">
  <div class="row g-4">

    <div class="col-md-4">
      <div class="dashboard-card">
        <div class="dashboard-icon">
          <i class="bi bi-door-open"></i>
        </div>
        <h5>Available Rooms</h5>
        <p>Browse & book rooms</p>
        <a href="rooms.php" class="btn btn-primary">Explore</a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="dashboard-card success">
        <div class="dashboard-icon">
          <i class="bi bi-calendar-check"></i>
        </div>
        <h5>My Bookings</h5>
        <p>Manage reservations</p>
        <a href="my_bookings.php" class="btn btn-success">View</a>
      </div>
    </div>

    <div class="col-md-4">
      <div class="dashboard-card danger">
        <div class="dashboard-icon">
          <i class="bi bi-box-arrow-right"></i>
        </div>
        <h5>Logout</h5>
        <p>Secure sign out</p>
        <a href="logout.php" class="btn btn-danger">Logout</a>
      </div>
    </div>

  </div>
</div>
</section>


 
<!-- ===== ULTRA RICH FACILITIES SECTION ===== -->
<section class="py-5 facilities-rich">

<style>
.facilities-rich{
  background: linear-gradient(135deg,#f8f9fa,#eef3f9);
}

.facility-card{
  background: rgba(255,255,255,0.9);
  backdrop-filter: blur(10px);
  border-radius: 22px;
  padding: 40px 25px;
  text-align: center;
  box-shadow: 0 20px 45px rgba(0,0,0,0.08);
  transition: all .5s ease;
  position: relative;
  overflow: hidden;
}

.facility-card::before{
  content:"";
  position:absolute;
  inset:0;
  background: linear-gradient(135deg,#0d6efd,#5a9bff);
  opacity:0;
  transition:.5s;
}

.facility-card:hover::before{
  opacity:1;
}

.facility-card *{
  position:relative;
  z-index:2;
}

.facility-card:hover{
  transform: translateY(-18px) scale(1.02);
  box-shadow: 0 35px 70px rgba(13,110,253,.35);
}

.facility-icon{
  width:95px;
  height:95px;
  border-radius:50%;
  background: linear-gradient(135deg,#0d6efd,#5a9bff);
  display:flex;
  align-items:center;
  justify-content:center;
  margin:0 auto 22px;
  font-size:40px;
  color:#fff;
  transition:.5s;
}

.facility-card:hover .facility-icon{
  background: rgba(255,255,255,.2);
  color:#fff;
  box-shadow: 0 0 0 12px rgba(255,255,255,.15);
}

.facility-card h5{
  font-weight:700;
  margin-bottom:10px;
}

.facility-card p{
  font-size:15px;
  color:#6c757d;
}

.facility-card:hover h5,
.facility-card:hover p{
  color:#fff;
}

.facility-badge{
  position:absolute;
  top:20px;
  right:20px;
  background:#ffc107;
  color:#000;
  font-size:12px;
  padding:4px 12px;
  border-radius:30px;
  font-weight:600;
}
</style>

<div class="container">

  <!-- TITLE -->
  <div class="text-center mb-5">
    <h2 class="fw-bold">Our Premium Facilities</h2>
    <p class="text-muted">
      Crafted for comfort • Designed for luxury • Powered by excellence
    </p>
  </div>

  <div class="row g-4">

    <div class="col-md-3">
      <div class="facility-card">
        <span class="facility-badge">Top Rated</span>
        <div class="facility-icon"><i class="bi bi-wifi"></i></div>
        <h5>High-Speed Wi-Fi</h5>
        <p>Ultra-fast internet across all rooms & public areas</p>
      </div>
    </div>

    <div class="col-md-3">
      <div class="facility-card">
        <span class="facility-badge">Luxury</span>
        <div class="facility-icon"><i class="bi bi-cup-hot"></i></div>
        <h5>Fine Dining</h5>
        <p>Multi-cuisine restaurant with premium ambience</p>
      </div>
    </div>

    <div class="col-md-3">
      <div class="facility-card">
        <span class="facility-badge">Secure</span>
        <div class="facility-icon"><i class="bi bi-car-front"></i></div>
        <h5>Secure Parking</h5>
        <p>24×7 CCTV monitored & valet parking facility</p>
      </div>
    </div>

    <div class="col-md-3">
      <div class="facility-card">
        <span class="facility-badge">Support</span>
        <div class="facility-icon"><i class="bi bi-headset"></i></div>
        <h5>24×7 Support</h5>
        <p>Dedicated concierge & customer assistance</p>
      </div>
    </div>

  </div>
</div>
</section>

<!-- ===== LOCATION ===== -->
<section class="py-5 bg-light">
  <div class="container-fluid px-0">
    <div class="row g-0 align-items-center">
      <div class="col-md-4 px-5">
        <div class="location-box">
          <h5 class="fw-bold"><i class="bi bi-geo-alt-fill text-danger"></i> MyHotel</h5>
          <p class="text-muted">City Center Road, New Delhi</p>
          <p>✈ 15 min from Airport</p>
          <p>🚆 10 min from Railway Station</p>
          <a href="https://www.google.com/maps?q=New+Delhi+India" target="_blank"
             class="btn btn-outline-primary w-100">View on Map</a>
        </div>
      </div>
      <div class="col-md-8 map">
        <iframe src="https://www.google.com/maps?q=New+Delhi+India&output=embed"></iframe>
      </div>
    </div>
  </div>
</section>

<!-- ===== FOOTER ===== -->
<footer class="footer-rich pt-5">
  <div class="container-fluid px-5">
    <div class="row text-center mb-4">
      <div class="col-md-4"><i class="bi bi-star-fill fs-2 text-warning"></i><h6>Premium</h6></div>
      <div class="col-md-4"><i class="bi bi-shield-check fs-2 text-warning"></i><h6>Secure</h6></div>
      <div class="col-md-4"><i class="bi bi-clock-history fs-2 text-warning"></i><h6>24×7 Support</h6></div>
    </div>

    <hr class="footer-divider">

    <div class="row mt-4">
      <div class="col-md-4">
        <h4>MyHotel</h4>
        <p class="small">Luxury • Comfort • Trust</p>
        <a href="#" class="footer-icon me-2"><i class="bi bi-facebook"></i></a>
        <a href="#" class="footer-icon me-2"><i class="bi bi-instagram"></i></a>
        <a href="#" class="footer-icon"><i class="bi bi-twitter"></i></a>
      </div>

      <div class="col-md-2">
        <h6>Links</h6>
        <a href="dashboard.php" class="text-white d-block">Home</a>
        <a href="rooms.php" class="text-white d-block">Rooms</a>
        <a href="my_bookings.php" class="text-white d-block">My Bookings</a>
      </div>

      <div class="col-md-3">
        <h6>Support</h6>
        <a href="#" class="text-white d-block">Privacy Policy</a>
        <a href="#" class="text-white d-block">Terms</a>
      </div>

      <div class="col-md-3">
        <h6>Newsletter</h6>
        <input class="form-control mb-2" placeholder="Email">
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
