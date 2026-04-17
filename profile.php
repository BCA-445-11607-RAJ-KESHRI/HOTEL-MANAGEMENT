<?php
include("config/user_session.php");
include("config/db.php");

$user_id = $_SESSION['user_id'];
$success = "";
$error   = "";

/* FETCH USER */
$res = mysqli_query($conn,"SELECT * FROM users WHERE user_id='$user_id'");
$user = mysqli_fetch_assoc($res);

/* UPDATE PROFILE */
if(isset($_POST['update_profile'])){
  $name  = trim($_POST['name']);
  $phone = trim($_POST['phone']);

  if($name=="" || $phone==""){
    $error = "All fields are required";
  }else{
    mysqli_query($conn,
      "UPDATE users SET name='$name', phone='$phone' WHERE user_id='$user_id'"
    );
    $_SESSION['name'] = $name;
    $success = "Profile updated successfully";
  }
}

/* CHANGE PASSWORD + AUTO LOGOUT */
if(isset($_POST['change_password'])){
  $new = $_POST['new_password'];
  $confirm = $_POST['confirm_password'];

  if($new=="" || $confirm==""){
    $error = "Password fields cannot be empty";
  }elseif($new !== $confirm){
    $error = "Passwords do not match";
  }else{
    $hash = md5($new);
    mysqli_query($conn,
      "UPDATE users SET password='$hash' WHERE user_id='$user_id'"
    );

    // 🔥 FORCE LOGOUT AFTER PASSWORD CHANGE
    session_destroy();

    header("Location: login.php?msg=password_changed");
    exit();
  }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>My Profile | MyHotel</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<style>
body{
  background:linear-gradient(135deg,#eef2f7,#f8f9fa);
}
.profile-wrapper{
  max-width:680px;
  margin:auto;
}
.profile-card{
  border-radius:22px;
  overflow:hidden;
  backdrop-filter: blur(14px);
  box-shadow:0 25px 60px rgba(0,0,0,.15);
}
.profile-header{
  background:linear-gradient(135deg,#0d6efd,#5a9bff);
  color:#fff;
  padding:35px;
  text-align:center;
}
.avatar{
  width:90px;
  height:90px;
  border-radius:50%;
  background:#ffc107;
  color:#000;
  font-size:40px;
  font-weight:700;
  display:flex;
  align-items:center;
  justify-content:center;
  margin:0 auto 15px;
}
.form-control{
  border-radius:14px;
  padding:12px 14px;
}
.input-group-text{
  border-radius:14px 0 0 14px;
}
.btn{
  border-radius:30px;
  font-weight:600;
}
.section-title{
  font-weight:700;
  letter-spacing:.5px;
}
</style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="dashboard.php">MyHotel</a>
    <div>
      <a href="dashboard.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
      <a href="logout.php" class="btn btn-warning btn-sm">Logout</a>
    </div>
  </div>
</nav>

<div class="profile-wrapper my-5">
  <div class="card profile-card">

    <div class="profile-header">
      <div class="avatar">
        <?php echo strtoupper(substr($user['name'],0,1)); ?>
      </div>
      <h4 class="mb-1"><?php echo $user['name']; ?></h4>
      <p class="mb-0 opacity-75"><?php echo $user['email']; ?></p>
    </div>

    <div class="card-body p-4">

      <?php if($success!=""){ ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
      <?php } ?>

      <?php if($error!=""){ ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
      <?php } ?>

      <h5 class="section-title mb-3">
        <i class="bi bi-person-lines-fill me-2"></i> Personal Information
      </h5>

      <form method="POST">
        <div class="mb-3 input-group">
          <span class="input-group-text"><i class="bi bi-person"></i></span>
          <input type="text" name="name" class="form-control"
                 value="<?php echo $user['name']; ?>">
        </div>

        <div class="mb-3 input-group">
          <span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" class="form-control"
                 value="<?php echo $user['email']; ?>" readonly>
        </div>

        <div class="mb-4 input-group">
          <span class="input-group-text"><i class="bi bi-telephone"></i></span>
          <input type="text" name="phone" class="form-control"
                 value="<?php echo $user['phone']; ?>">
        </div>

        <button name="update_profile" class="btn btn-success w-100">
          Update Profile
        </button>
      </form>

      <hr class="my-4">

      <h5 class="section-title mb-3">
        <i class="bi bi-shield-lock-fill me-2"></i> Security
      </h5>

      <form method="POST">
        <input type="password" name="new_password"
               class="form-control mb-3" placeholder="New Password">
        <input type="password" name="confirm_password"
               class="form-control mb-4" placeholder="Confirm Password">

        <button name="change_password" class="btn btn-danger w-100">
          Change Password
        </button>
      </form>

    </div>
  </div>
</div>

</body>
</html>
