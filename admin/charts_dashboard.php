<?php
include("../config/db.php");
include("session.php");
include("../includes/header.php");

/* =========================
   DAILY REVENUE (Last 7 days)
   ========================= */
$dailyLabels = [];
$dailyValues = [];

$dailyQuery = "SELECT DATE(payment_date) as day, SUM(amount) as total
               FROM payments
               WHERE payment_status='Paid'
               GROUP BY DATE(payment_date)
               ORDER BY DATE(payment_date) DESC
               LIMIT 7";
$dailyResult = mysqli_query($conn, $dailyQuery);

while($row = mysqli_fetch_assoc($dailyResult)){
  $dailyLabels[] = date("d-m", strtotime($row['day']));
  $dailyValues[] = $row['total'];
}

$dailyLabels = array_reverse($dailyLabels);
$dailyValues = array_reverse($dailyValues);

/* =========================
   MONTHLY REVENUE (This Year)
   ========================= */
$monthLabels = [];
$monthValues = [];

$monthQuery = "SELECT MONTH(payment_date) as m, SUM(amount) as total
               FROM payments
               WHERE payment_status='Paid' AND YEAR(payment_date)=YEAR(CURDATE())
               GROUP BY MONTH(payment_date)";
$monthResult = mysqli_query($conn, $monthQuery);

while($row = mysqli_fetch_assoc($monthResult)){
  $monthLabels[] = date("M", mktime(0,0,0,$row['m'],1));
  $monthValues[] = $row['total'];
}

/* =========================
   PAYMENT METHOD PIE
   ========================= */
$methodLabels = [];
$methodValues = [];

$methodQuery = "SELECT payment_method, SUM(amount) as total
                FROM payments
                WHERE payment_status='Paid'
                GROUP BY payment_method";
$methodResult = mysqli_query($conn, $methodQuery);

while($row = mysqli_fetch_assoc($methodResult)){
  $methodLabels[] = $row['payment_method'];
  $methodValues[] = $row['total'];
}

/* =========================
   BOOKINGS PER DAY (Last 7 days)
   ========================= */
$bookLabels = [];
$bookValues = [];

$bookQuery = "SELECT DATE(created_at) as day, COUNT(*) as total
              FROM bookings
              GROUP BY DATE(created_at)
              ORDER BY DATE(created_at) DESC
              LIMIT 7";
$bookResult = mysqli_query($conn, $bookQuery);

while($row = mysqli_fetch_assoc($bookResult)){
  $bookLabels[] = date("d-m", strtotime($row['day']));
  $bookValues[] = $row['total'];
}

$bookLabels = array_reverse($bookLabels);
$bookValues = array_reverse($bookValues);

/* =========================
   ROOM TYPE DISTRIBUTION
   ========================= */
$typeLabels = [];
$typeValues = [];

$typeQuery = "SELECT r.room_type, COUNT(*) as total
              FROM bookings b
              JOIN rooms r ON b.room_id = r.room_id
              GROUP BY r.room_type";
$typeResult = mysqli_query($conn, $typeQuery);

while($row = mysqli_fetch_assoc($typeResult)){
  $typeLabels[] = $row['room_type'];
  $typeValues[] = $row['total'];
}
?>

<h3 class="mb-4">Analytics Dashboard</h3>

<div class="row g-4">

  <div class="col-md-6">
    <div class="card shadow p-3">
      <h5>Daily Revenue</h5>
      <canvas id="dailyRevenue"></canvas>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card shadow p-3">
      <h5>Monthly Revenue</h5>
      <canvas id="monthlyRevenue"></canvas>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card shadow p-3">
      <h5>Payment Method</h5>
      <canvas id="paymentPie"></canvas>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card shadow p-3">
      <h5>Bookings (Last 7 days)</h5>
      <canvas id="bookingsChart"></canvas>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card shadow p-3">
      <h5>Room Type Distribution</h5>
      <canvas id="roomTypeChart"></canvas>
    </div>
  </div>

</div>

<script>
const dailyLabels = <?php echo json_encode($dailyLabels); ?>;
const dailyValues = <?php echo json_encode($dailyValues); ?>;

const monthLabels = <?php echo json_encode($monthLabels); ?>;
const monthValues = <?php echo json_encode($monthValues); ?>;

const methodLabels = <?php echo json_encode($methodLabels); ?>;
const methodValues = <?php echo json_encode($methodValues); ?>;

const bookLabels = <?php echo json_encode($bookLabels); ?>;
const bookValues = <?php echo json_encode($bookValues); ?>;

const typeLabels = <?php echo json_encode($typeLabels); ?>;
const typeValues = <?php echo json_encode($typeValues); ?>;

/* Daily Revenue */
new Chart(document.getElementById('dailyRevenue'), {
  type: 'bar',
  data: {
    labels: dailyLabels,
    datasets: [{
      label: 'Revenue',
      data: dailyValues,
      backgroundColor: '#0d6efd'
    }]
  }
});

/* Monthly Revenue */
new Chart(document.getElementById('monthlyRevenue'), {
  type: 'line',
  data: {
    labels: monthLabels,
    datasets: [{
      label: 'Revenue',
      data: monthValues,
      borderColor: '#198754',
      fill: false
    }]
  }
});

/* Payment Pie */
new Chart(document.getElementById('paymentPie'), {
  type: 'pie',
  data: {
    labels: methodLabels,
    datasets: [{
      data: methodValues,
      backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545']
    }]
  }
});

/* Bookings */
new Chart(document.getElementById('bookingsChart'), {
  type: 'bar',
  data: {
    labels: bookLabels,
    datasets: [{
      label: 'Bookings',
      data: bookValues,
      backgroundColor: '#6f42c1'
    }]
  }
});

/* Room Type */
new Chart(document.getElementById('roomTypeChart'), {
  type: 'doughnut',
  data: {
    labels: typeLabels,
    datasets: [{
      data: typeValues,
      backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545','#6f42c1']
    }]
  }
});
</script>

<a href="dashboard.php" class="btn btn-secondary mt-4">Back to Dashboard</a>

<?php include("../includes/footer.php"); ?>
