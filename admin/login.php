<?php
session_start();
include("../config/db.php");

$error = "";

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $res = mysqli_query($conn,
        "SELECT * FROM admin WHERE username='$username' LIMIT 1"
    );

    if (mysqli_num_rows($res) == 1) {

        $row = mysqli_fetch_assoc($res);

        // 🔐 CASE 1: HASHED PASSWORD
        if (password_verify($password, $row['password'])) {

            $_SESSION['admin_id'] = $row['admin_id'];
            $_SESSION['admin_username'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        }

        // 🔓 CASE 2: OLD PLAIN PASSWORD → AUTO UPGRADE
        if ($password === $row['password']) {

            $newHash = password_hash($password, PASSWORD_DEFAULT);
            mysqli_query($conn,
                "UPDATE admin SET password='$newHash'
                 WHERE admin_id=".$row['admin_id']
            );

            $_SESSION['admin_id'] = $row['admin_id'];
            $_SESSION['admin_username'] = $row['username'];
            header("Location: dashboard.php");
            exit();
        }

        $error = "Invalid Password";

    } else {
        $error = "Admin not found";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login | MyHotel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #141e30, #243b55);
            min-height: 100vh;
        }

        .login-card {
            border-radius: 18px;
            overflow: hidden;
        }

        .login-header {
            background: #111;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #0d6efd;
        }
    </style>
</head>

<body>

<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh;">
    <div class="col-md-5 col-lg-4">

        <div class="card shadow-lg login-card bg-white">

            <!-- HEADER -->
            <div class="login-header">
                <h4 class="mb-1">
                    <i class="bi bi-shield-lock"></i> Admin Login
                </h4>
                <small>Secure access to admin panel</small>
            </div>

            <!-- BODY -->
            <div class="card-body p-4">

                <?php if ($error != "") { ?>
                    <div class="alert alert-danger text-center">
                        <?php echo $error; ?>
                    </div>
                <?php } ?>

                <form method="POST">

                    <!-- USERNAME -->
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>
                            <input type="text"
                                   name="username"
                                   class="form-control"
                                   placeholder="Enter admin username"
                                   required>
                        </div>
                    </div>

                    <!-- PASSWORD -->
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>
                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control"
                                   placeholder="Enter password"
                                   required>
                            <span class="input-group-text"
                                  style="cursor:pointer"
                                  onclick="togglePassword()">
                                <i class="bi bi-eye" id="eyeIcon"></i>
                            </span>
                        </div>
                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                            name="login"
                            class="btn btn-dark w-100 py-2">
                        <i class="bi bi-box-arrow-in-right"></i> Login
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>

<script>
function togglePassword() {
    let pass = document.getElementById("password");
    let icon = document.getElementById("eyeIcon");

    if (pass.type === "password") {
        pass.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        pass.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
