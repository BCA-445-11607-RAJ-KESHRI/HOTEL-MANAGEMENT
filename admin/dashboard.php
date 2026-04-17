<?php
include("session.php");   // 🔥 admin session check
include("../includes/header.php");
?>

<style>
  .dashboard-title {
    background: linear-gradient(90deg, #1e3c72, #2a5298);
    color: #fff;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 25px;
  }

  .admin-card {
    border: none;
    border-radius: 15px;
    transition: all 0.3s ease;
  }

  .admin-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
  }

  .icon-box {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 15px;
    font-size: 26px;
    color: #fff;
  }

  .bg-blue { background: #0d6efd; }
  .bg-green { background: #198754; }
  .bg-orange { background: #fd7e14; }
  .bg-cyan { background: #0dcaf0; }
  .bg-purple { background: #6f42c1; }
  .bg-red { background: #dc3545; }
</style>

<!-- 🔷 HEADER -->
<div class="dashboard-title text-center">
  <h3 class="mb-1">Welcome Admin 👋</h3>
  <p class="mb-0">Hotel Management Control Panel</p>
</div>

<!-- 🔷 DASHBOARD CARDS -->
<div class="row g-4">

  <!-- ADD ROOM -->
  <div class="col-md-4 col-lg-3">
    <div class="card admin-card text-center shadow">
      <div class="card-body">
        <div class="icon-box bg-blue">
          <i class="bi bi-plus-circle"></i>
        </div>
        <h5>Add Room</h5>
        <p class="text-muted">Add new hotel rooms</p>
        <a href="add_room.php" class="btn btn-primary btn-sm w-100">Add</a>
      </div>
    </div>
  </div>

  <!-- MANAGE ROOMS -->
  <div class="col-md-4 col-lg-3">
    <div class="card admin-card text-center shadow">
      <div class="card-body">
        <div class="icon-box bg-green">
          <i class="bi bi-door-open"></i>
        </div>
        <h5>Manage Rooms</h5>
        <p class="text-muted">Edit / Lock / Delete</p>
        <a href="manage_rooms.php" class="btn btn-success btn-sm w-100">Manage</a>
      </div>
    </div>
  </div>

  <!-- BOOKINGS -->
  <div class="col-md-4 col-lg-3">
    <div class="card admin-card text-center shadow">
      <div class="card-body">
        <div class="icon-box bg-orange">
          <i class="bi bi-calendar-check"></i>
        </div>
        <h5>Manage Bookings</h5>
        <p class="text-muted">Approve / Cancel</p>
        <a href="manage_bookings.php" class="btn btn-warning btn-sm w-100">View</a>
      </div>
    </div>
  </div>

  <!-- REVENUE -->
  <div class="col-md-4 col-lg-3">
    <div class="card admin-card text-center shadow">
      <div class="card-body">
        <div class="icon-box bg-cyan">
          <i class="bi bi-currency-rupee"></i>
        </div>
        <h5>Revenue Report</h5>
        <p class="text-muted">Income summary</p>
        <a href="revenue_report.php" class="btn btn-info btn-sm w-100">Open</a>
      </div>
    </div>
  </div>

  <!-- CONTACT MESSAGES -->
  <div class="col-md-4 col-lg-3">
    <div class="card admin-card text-center shadow">
      <div class="card-body">
        <div class="icon-box bg-purple">
          <i class="bi bi-envelope"></i>
        </div>
        <h5>Contact Messages</h5>
        <p class="text-muted">User queries</p>
        <a href="contact_messages.php" class="btn btn-primary btn-sm w-100">View</a>
      </div>
    </div>
  </div>

  <!-- LOGOUT -->
  <div class="col-md-4 col-lg-3">
    <div class="card admin-card text-center shadow">
      <div class="card-body">
        <div class="icon-box bg-red">
          <i class="bi bi-box-arrow-right"></i>
        </div>
        <h5>Logout</h5>
        <p class="text-muted">Sign out securely</p>
        <a href="logout.php" class="btn btn-danger btn-sm w-100">Logout</a>
      </div>
    </div>
  </div>

</div>

<?php include("../includes/footer.php"); ?>
