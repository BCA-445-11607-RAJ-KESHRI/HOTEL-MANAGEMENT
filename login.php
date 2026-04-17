<?php
session_start();
include("config/db.php");
include("includes/header.php");

/* 🔁 SAVE REDIRECT URL */
if (isset($_GET['redirect'])) {
    $_SESSION['redirect_after_login'] = $_GET['redirect'];
}

$error = "";
$success = "";

/* ✅ PASSWORD CHANGED MESSAGE */
if (isset($_GET['msg']) && $_GET['msg'] == "password_changed") {
    $success = "Password changed successfully. Please login again.";
}

if (isset($_POST['login'])) {

    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']); // existing system

    $query = "SELECT * FROM users WHERE email='$email' AND password='$password' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);
        $_SESSION['user_id'] = $row['user_id'];
        $_SESSION['name']    = $row['name'];

        if (isset($_SESSION['redirect_after_login'])) {
            $redirect = $_SESSION['redirect_after_login'];
            unset($_SESSION['redirect_after_login']);
            header("Location: $redirect");
            exit();
        } else {
            header("Location: dashboard.php");
            exit();
        }

    } else {
        $error = "Invalid email or password!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>User Login | MyHotel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(to right, #141e30, #243b55);
            min-height: 100vh;
        }
        .login-card {
            border-radius: 12px;
            overflow: hidden;
        }
        .login-left {
            background: url('assets/image/hotel1.jpg') center/cover no-repeat;
        }
        .overlay {
            background: rgba(0,0,0,0.6);
            height: 100%;
            color: #fff;
            padding: 40px;
        }
    </style>
</head>
<body>

<div class="container d-flex align-items-center justify-content-center" style="min-height:80vh;">
  <div class="row shadow-lg login-card" style="max-width:900px; width:100%; background:#fff;">

    <!-- LEFT IMAGE -->
    <div class="col-md-6 d-none d-md-block login-left">
      <div class="overlay d-flex flex-column justify-content-center">
        <h2 class="fw-bold">Welcome Back</h2>
        <p class="mt-2">
          Login to manage your bookings,<br>
          explore luxury rooms and enjoy comfort.
        </p>
      </div>
    </div>

    <!-- RIGHT FORM -->
    <div class="col-md-6 p-4 p-md-5">

      <h3 class="fw-bold text-center mb-2">User Login</h3>
      <p class="text-center text-muted mb-4">Sign in to continue</p>

      <?php if ($success != "") { ?>
        <div class="alert alert-success text-center">
          <?php echo $success; ?>
        </div>
      <?php } ?>

      <?php if ($error != "") { ?>
        <div class="alert alert-danger text-center">
          <?php echo $error; ?>
        </div>
      <?php } ?>

      <form method="POST">

        <!-- EMAIL -->
        <div class="mb-3">
          <label class="form-label">Email Address</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" name="email" class="form-control" placeholder="you@example.com" required>
          </div>
        </div>

        <!-- PASSWORD -->
        <div class="mb-4">
          <label class="form-label">Password</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" name="password" id="password" class="form-control" required>
            <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
              <i class="bi bi-eye" id="eyeIcon"></i>
            </button>
          </div>
        </div>

        <button type="submit" name="login" class="btn btn-success w-100 py-2">
          <i class="bi bi-box-arrow-in-right"></i> Login
        </button>

      </form>

      <div class="text-center mt-3">
        <small>
          Don’t have an account?
          <a href="register.php" class="fw-semibold">Register</a>
        </small>
      </div>

    </div>
  </div>
</div>

<script>
function togglePassword() {
  const pwd = document.getElementById("password");
  const icon = document.getElementById("eyeIcon");

  if (pwd.type === "password") {
    pwd.type = "text";
    icon.classList.replace("bi-eye", "bi-eye-slash");
  } else {
    pwd.type = "password";
    icon.classList.replace("bi-eye-slash", "bi-eye");
  }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
