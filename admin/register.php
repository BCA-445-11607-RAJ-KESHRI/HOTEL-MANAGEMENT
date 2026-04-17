<?php
session_start();
include("../config/db.php");

$message = "";

if (isset($_POST['register'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    if ($username == "" || $password == "") {
        $message = "All fields are required";
    } else {

        $check = mysqli_query(
            $conn,
            "SELECT admin_id FROM admin WHERE username='$username'"
        );

        if (mysqli_num_rows($check) > 0) {
            $message = "Admin already exists";
        } else {

            // 🔐 HASH PASSWORD
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $insert = mysqli_query(
                $conn,
                "INSERT INTO admin (username, password)
                 VALUES ('$username', '$hashed_password')"
            );

            if ($insert) {
                $message = "Admin registered successfully";
            } else {
                $message = "Registration failed";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Register | MyHotel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            min-height: 100vh;
        }

        .register-card {
            border-radius: 16px;
            overflow: hidden;
        }

        .register-header {
            background: #0d6efd;
            color: #fff;
            padding: 18px;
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

        <div class="card shadow-lg register-card">

            <!-- HEADER -->
            <div class="register-header">
                <h4 class="mb-0">
                    <i class="bi bi-shield-lock"></i> Admin Registration
                </h4>
                <small>Create a new admin account</small>
            </div>

            <!-- BODY -->
            <div class="card-body p-4">

                <?php if ($message != "") { ?>
                    <div class="alert alert-info text-center">
                        <?php echo $message; ?>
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
                                   placeholder="Create strong password"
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
                            name="register"
                            class="btn btn-primary w-100 py-2">
                        <i class="bi bi-person-plus"></i> Register Admin
                    </button>

                </form>

                <div class="text-center mt-3">
                    <a href="login.php" class="btn btn-outline-success w-100">
                        <i class="bi bi-box-arrow-in-right"></i> Go to Admin Login
                    </a>
                </div>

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
