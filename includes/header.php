<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Admin Panel</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
  <div class="container-fluid">
    <a class="navbar-brand fw-bold" href="dashboard.php">
    
    </a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="adminNav">
      <ul class="navbar-nav ms-auto align-items-center">

        <li class="nav-item">
          <a class="nav-link" href="register.php">
            <i class="bi bi-person-plus"></i> Register
          </a>
        </li>

        <?php if (isset($_SESSION['admin_id'])) { ?>
          <!-- 🔴 LOGOUT -->
          <li class="nav-item ms-2">
            <a class="btn btn-outline-danger btn-sm"
               href="logout.php"
               onclick="return confirm('Are you sure you want to logout?');">
              <i class="bi bi-box-arrow-right"></i> Logout
            </a>
          </li>
        <?php } else { ?>
          <!-- 🟢 LOGIN -->
          <li class="nav-item ms-2">
            <a class="btn btn-outline-success btn-sm" href="login.php">
              <i class="bi bi-box-arrow-in-right"></i> Login
            </a>
          </li>
        <?php } ?>

      </ul>
    </div>
  </div>
</nav>
