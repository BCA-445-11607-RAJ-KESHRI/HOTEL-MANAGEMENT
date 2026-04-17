<?php
include("../config/db.php");
include("session.php");
include("../includes/header.php");

// Date filter
$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';

$where = "WHERE payment_status='Paid'";

if(!empty($from) && !empty($to)) {
    $where .= " AND DATE(payment_date) BETWEEN '$from' AND '$to'";
}

/* TOTAL */
$totalQuery = "SELECT SUM(amount) as total_revenue, COUNT(*) as total_bookings FROM payments $where";
$totalRow = mysqli_fetch_assoc(mysqli_query($conn, $totalQuery));

$totalRevenue  = $totalRow['total_revenue'] ?? 0;
$totalBookings = $totalRow['total_bookings'] ?? 0;

/* TODAY */
$todayQuery = "SELECT SUM(amount) as today_revenue, COUNT(*) as today_bookings
               FROM payments WHERE payment_status='Paid' AND DATE(payment_date)=CURDATE()";
$todayRow = mysqli_fetch_assoc(mysqli_query($conn, $todayQuery));

$todayRevenue  = $todayRow['today_revenue'] ?? 0;
$todayBookings = $todayRow['today_bookings'] ?? 0;

/* THIS MONTH */
$monthQuery = "SELECT SUM(amount) as month_revenue, COUNT(*) as month_bookings
               FROM payments 
               WHERE payment_status='Paid'
               AND YEAR(payment_date)=YEAR(CURDATE())
               AND MONTH(payment_date)=MONTH(CURDATE())";
$monthRow = mysqli_fetch_assoc(mysqli_query($conn, $monthQuery));

$monthRevenue  = $monthRow['month_revenue'] ?? 0;
$monthBookings = $monthRow['month_bookings'] ?? 0;

/* METHOD WISE */
$methodResult = mysqli_query($conn,"SELECT payment_method, SUM(amount) as total FROM payments $where GROUP BY payment_method");

/* PAYMENT LIST */
$listResult = mysqli_query($conn,"SELECT * FROM payments $where ORDER BY payment_date DESC");
?>

<style>
.page-header{
  background: linear-gradient(90deg,#283048,#859398);
  color:#fff;
  padding:18px 24px;
  border-radius:14px;
  margin-bottom:25px;
}
.page-header h3{ margin:0; font-weight:600; }
.filter-card, .table-card{
  border-radius:14px;
}
.summary-card{
  border-radius:16px;
  text-align:center;
}
.summary-card h3{ font-weight:700; }
.table th, .table td{ vertical-align:middle; text-align:center; }
</style>

<!-- HEADER -->
<div class="page-header d-flex justify-content-between align-items-center">
  <h3>Revenue Report</h3>
  <a href="dashboard.php" class="btn btn-light btn-sm">← Dashboard</a>
</div>

<!-- FILTER -->
<div class="card shadow filter-card mb-4">
<div class="card-body">
<form method="GET" class="row g-3 align-items-end">
  <div class="col-md-3">
    <label>From</label>
    <input type="date" name="from" value="<?= $from ?>" class="form-control">
  </div>
  <div class="col-md-3">
    <label>To</label>
    <input type="date" name="to" value="<?= $to ?>" class="form-control">
  </div>
  <div class="col-md-4">
    <button class="btn btn-primary me-2">Filter</button>
    <a href="revenue_report.php" class="btn btn-secondary">Reset</a>
    <a href="export_revenue_excel.php?from=<?= $from ?>&to=<?= $to ?>" class="btn btn-success ms-2">
      Export Excel
    </a>
  </div>
</form>
</div>
</div>

<!-- SUMMARY -->
<div class="row g-4 mb-4">

  <div class="col-md-4">
    <div class="card shadow summary-card">
      <div class="card-body">
        <h5>Total Revenue</h5>
        <h3>₹<?= number_format($totalRevenue,2) ?></h3>
        <small>Total Bookings: <b><?= $totalBookings ?></b></small>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card shadow summary-card">
      <div class="card-body">
        <h5>Today</h5>
        <h3>₹<?= number_format($todayRevenue,2) ?></h3>
        <small>Bookings: <b><?= $todayBookings ?></b></small>
      </div>
    </div>
  </div>

  <div class="col-md-4">
    <div class="card shadow summary-card">
      <div class="card-body">
        <h5>This Month</h5>
        <h3>₹<?= number_format($monthRevenue,2) ?></h3>
        <small>Bookings: <b><?= $monthBookings ?></b></small>
      </div>
    </div>
  </div>

</div>

<!-- METHOD WISE -->
<div class="card shadow table-card mb-4">
<div class="card-body">
<h5 class="mb-3">Payment Method Wise</h5>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
  <th>Payment Method</th>
  <th>Total Amount</th>
</tr>
</thead>
<tbody>
<?php while($row=mysqli_fetch_assoc($methodResult)){ ?>
<tr>
  <td><?= $row['payment_method'] ?></td>
  <td>₹<?= number_format($row['total'],2) ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>

<!-- PAYMENTS LIST -->
<div class="card shadow table-card mb-4">
<div class="card-body">
<h5 class="mb-3">All Payments</h5>
<table class="table table-bordered table-striped">
<thead class="table-dark">
<tr>
  <th>ID</th>
  <th>Booking ID</th>
  <th>Amount</th>
  <th>Method</th>
  <th>Status</th>
  <th>Date & Time</th>
</tr>
</thead>
<tbody>
<?php while($row=mysqli_fetch_assoc($listResult)){ ?>
<tr>
  <td><?= $row['payment_id'] ?></td>
  <td><?= $row['booking_id'] ?></td>
  <td>₹<?= number_format($row['amount'],2) ?></td>
  <td><?= $row['payment_method'] ?></td>
  <td><?= $row['payment_status'] ?></td>
  <td><?= date("d-m-Y H:i:s",strtotime($row['payment_date'])) ?></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>
</div>

<div class="text-center mb-5">
  <a href="dashboard.php" class="btn btn-outline-secondary">← Back to Dashboard</a>
</div>

<?php include("../includes/footer.php"); ?>
