<?php
include("../config/db.php");
include("session.php");
include("../includes/header.php");

$query = "SELECT b.*, u.name, u.email, r.room_number, r.room_type,
                 p.payment_method, p.payment_status
          FROM bookings b
          JOIN users u ON b.user_id = u.user_id
          JOIN rooms r ON b.room_id = r.room_id
          LEFT JOIN payments p ON b.booking_id = p.booking_id
          ORDER BY b.booking_id DESC";

$result = mysqli_query($conn, $query);
?>

<style>
.page-header{
  background: linear-gradient(90deg,#1d4350,#a43931);
  color:#fff;
  padding:18px 22px;
  border-radius:12px;
  margin-bottom:25px;
}
.page-header h3{
  margin:0;
  font-weight:600;
}
.table-card{
  border-radius:14px;
}
.table th, .table td{
  vertical-align:middle;
  text-align:center;
}
.badge{
  padding:7px 12px;
  font-size:0.85rem;
}
.action-btns a{
  margin:2px;
}
</style>

<!-- ================= HEADER ================= -->
<div class="page-header d-flex justify-content-between align-items-center">
  <h3>Manage Bookings</h3>
  <a href="dashboard.php" class="btn btn-light btn-sm">
    ← Dashboard
  </a>
</div>

<!-- ================= TABLE ================= -->
<div class="card shadow table-card mb-4">
<div class="card-body table-responsive">

<table class="table table-bordered table-striped align-middle">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>User</th>
      <th>Email</th>
      <th>Room</th>
      <th>Type</th>
      <th>Check In</th>
      <th>Check Out</th>
      <th>Total Amount</th>
      <th>Status</th>
      <th>Payment Mode</th>
      <th>Payment</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>

<?php
if(mysqli_num_rows($result) > 0){
  while($row = mysqli_fetch_assoc($result)) {
?>
<tr>
  <td><?php echo $row['booking_id']; ?></td>
  <td class="fw-semibold"><?php echo $row['name']; ?></td>
  <td><?php echo $row['email']; ?></td>
  <td><?php echo $row['room_number']; ?></td>
  <td><?php echo $row['room_type']; ?></td>
  <td><?php echo $row['check_in']; ?></td>
  <td><?php echo $row['check_out']; ?></td>
  <td>₹<?php echo $row['total_amount']; ?></td>

  <td>
    <?php
      if($row['status'] == 'Pending')
        echo "<span class='badge bg-warning text-dark'>Pending</span>";
      elseif($row['status'] == 'Approved')
        echo "<span class='badge bg-info'>Approved</span>";
      elseif($row['status'] == 'Paid')
        echo "<span class='badge bg-success'>Paid</span>";
      elseif($row['status'] == 'Cancelled')
        echo "<span class='badge bg-danger'>Cancelled</span>";
    ?>
  </td>

  <td><?php echo $row['payment_method'] ?? '-'; ?></td>
  <td><?php echo $row['payment_status'] ?? '-'; ?></td>

  <td class="action-btns">
    <?php if($row['status'] == 'Pending') { ?>

      <a href="approve_booking.php?id=<?php echo $row['booking_id']; ?>"
         class="btn btn-sm btn-success"
         onclick="return confirm('Approve this booking?');">
         Approve
      </a>

      <a href="cancel_booking.php?id=<?php echo $row['booking_id']; ?>"
         class="btn btn-sm btn-danger"
         onclick="return confirm('Cancel this booking?');">
         Cancel
      </a>

    <?php } elseif($row['status'] == 'Paid') { ?>

      <a href="payment_details.php?id=<?php echo $row['booking_id']; ?>"
         class="btn btn-sm btn-primary">
         View Payment
      </a>

    <?php } else { ?>
      -
    <?php } ?>
  </td>
</tr>
<?php
  }
} else {
  echo "<tr><td colspan='12' class='text-center'>No bookings found</td></tr>";
}
?>

  </tbody>
</table>

</div>
</div>

<!-- ================= FOOTER BUTTON ================= -->
<div class="text-center mb-5">
  <a href="dashboard.php" class="btn btn-outline-secondary">
    ← Back to Dashboard
  </a>
</div>

<?php include("../includes/footer.php"); ?>
