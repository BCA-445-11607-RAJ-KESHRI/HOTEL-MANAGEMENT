<?php
include("config/db.php");
include("includes/header.php");

$message = "";

if(isset($_POST['register'])) {

    $name     = mysqli_real_escape_string($conn, $_POST['name']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']); // existing system
    $phone    = mysqli_real_escape_string($conn, $_POST['phone']);

    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0) {
        $message = "<div class='alert alert-danger text-center'>Email already registered!</div>";
    } else {
        $query = "INSERT INTO users (name, email, password, phone)
                  VALUES ('$name', '$email', '$password', '$phone')";

        if(mysqli_query($conn, $query)) {
            $message = "<div class='alert alert-success text-center'>
                          Registration successful! <a href='login.php'>Login Now</a>
                        </div>";
        } else {
            $message = "<div class='alert alert-danger text-center'>Something went wrong!</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>User Registration</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      min-height: 100vh;
      background: linear-gradient(
          rgba(0,0,0,0.6),
          rgba(0,0,0,0.6)
        ),
        url("assets/image/hotel1.jpg") center/cover no-repeat;
    }
    .register-card {
      backdrop-filter: blur(8px);
      background: rgba(255,255,255,0.95);
    }
  </style>
</head>

<body>

<div class="container d-flex justify-content-center align-items-center" style="min-height:80vh;">
  <div class="col-md-5">

    <div class="card register-card shadow-lg border-0 rounded-4">
      <div class="card-header bg-primary text-white text-center rounded-top-4">
        <h4 class="mb-0">Create Account</h4>
        <small>Join MyHotel Today</small>
      </div>

      <div class="card-body p-4">

        <?php echo $message; ?>

        <form method="POST">

          <div class="mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter full name" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="Enter email" required>
          </div>

          <!-- PASSWORD WITH EYE -->
          <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
              <input type="password" name="password" id="password" class="form-control" placeholder="Create password" required>
              <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">
                <i class="bi bi-eye" id="eyeIcon"></i>
              </button>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label">Phone Number</label>
            <input type="text" name="phone" class="form-control" placeholder="Enter phone number" required>
          </div>

          <button type="submit" name="register" class="btn btn-primary w-100 py-2">
            Register
          </button>

        </form>

        <p class="mt-4 text-center mb-0">
          Already have an account?
          <a href="login.php" class="fw-semibold">Login</a>
        </p>

      </div>
    </div>

  </div>
</div>

<script>
function togglePassword() {
  let pwd = document.getElementById("password");
  let icon = document.getElementById("eyeIcon");

  if (pwd.type === "password") {
    pwd.type = "text";
    icon.classList.replace("bi-eye", "bi-eye-slash");
  } else {
    pwd.type = "password";
    icon.classList.replace("bi-eye-slash", "bi-eye");
  }
}
</script>

</body>
</html>
