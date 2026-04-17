<?php
include("config/user_session.php");
include("config/db.php");

$user_id = $_SESSION['user_id'];

/* FETCH ALL NOTIFICATIONS */
$notiRes = mysqli_query($conn,
  "SELECT * 
   FROM notifications 
   WHERE user_id='$user_id'
   ORDER BY created_at DESC"
);
?>
<!DOCTYPE html>
<html>
<head>
  <title>Notifications | MyHotel</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body{background:#f8f9fa}

    .notification-card{
      border-radius:14px;
      padding:18px 20px;
      background:#fff;
      box-shadow:0 8px 25px rgba(0,0,0,.08);
      transition:.3s;
    }
    .notification-card.unread{
      border-left:5px solid #0d6efd;
      background:#f1f6ff;
    }
    .notification-card:hover{
      transform:translateY(-4px);
      box-shadow:0 15px 35px rgba(0,0,0,.15);
    }
    .noti-time{
      font-size:13px;
      color:#6c757d;
    }
  </style>
</head>

<body>

<!-- ================= NAVBAR ================= -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">MyHotel</a>

    <ul class="navbar-nav ms-auto">
      <li class="nav-item">
        <a class="nav-link" href="dashboard.php">
          <i class="bi bi-arrow-left"></i> Dashboard
        </a>
      </li>
    </ul>
  </div>
</nav>

<!-- ================= PAGE ================= -->
<div class="container my-5">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="fw-bold">
      <i class="bi bi-bell-fill text-warning"></i> Notifications
    </h3>

    <a href="mark_all_read.php" class="btn btn-sm btn-outline-primary">
      Mark all as read
    </a>
  </div>

  <?php if(mysqli_num_rows($notiRes)==0){ ?>
    <div class="alert alert-info text-center">
      No notifications available
    </div>
  <?php } ?>

  <div class="row g-3">

    <?php while($n = mysqli_fetch_assoc($notiRes)){ ?>
      <div class="col-12">
        <div class="notification-card <?php echo $n['is_read']==0?'unread':''; ?>">

          <div class="d-flex justify-content-between align-items-start">
            <h6 class="fw-semibold mb-1">
              <?php echo htmlspecialchars($n['title']); ?>
            </h6>

            <?php if($n['is_read']==0){ ?>
              <span class="badge bg-primary">New</span>
            <?php } ?>
          </div>

          <p class="mb-2">
            <?php echo htmlspecialchars($n['message']); ?>
          </p>

          <div class="d-flex justify-content-between align-items-center">
            <span class="noti-time">
              <i class="bi bi-clock"></i>
              <?php echo date("d M Y, h:i A", strtotime($n['created_at'])); ?>
            </span>

            <?php if($n['is_read']==0){ ?>
              <a href="mark_read.php?id=<?php echo $n['notification_id']; ?>"
                 class="btn btn-sm btn-outline-success">
                Mark as read
              </a>
            <?php } ?>
          </div>

        </div>
      </div>
    <?php } ?>

  </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
