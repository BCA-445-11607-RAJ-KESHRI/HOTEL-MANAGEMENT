<?php
include("../config/db.php");
include("session.php");
include("../includes/header.php");

if(!isset($_GET['id'])) {
    header("Location: manage_bookings.php");
    exit();
}

$booking_id = $_GET['id'];

$query = "SELECT p.*, u.name, u.email, r.room_number, r.room_type
          FROM payments p
          JOIN bookings b ON p.booking_id = b.booking_id
          JOIN users u ON b.user_id = u.user_id
          JOIN rooms r ON b.room_id = r.room_id
          WHERE p.booking_id = '$booking_id'";

$result = mysqli_query($conn, $query);
$data = mysqli_fetch_assoc($result);
?>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow">
      <div class="card-header bg-primary text-white text-center">
        <h4>Payment Details</h4>
      </div>
      <div class="card-body">

        <p><strong>User:</strong> <?php echo $data['name']; ?></p>
        <p><strong>Email:</strong> <?php echo $data['email']; ?></p>
        <p><strong>Room:</strong> <?php echo $data['room_number']; ?> (<?php echo $data['room_type']; ?>)</p>
        <p><strong>Amount:</strong> ₹<?php echo $data['amount']; ?></p>
        <p><strong>Payment Mode:</strong> <?php echo $data['payment_method']; ?></p>
        <p><strong>Status:</strong> <?php echo $data['payment_status']; ?></p>

        <?php if($data['payment_method'] != 'Cash') { ?>
          <p><strong>Transaction ID:</strong> <?php echo $data['transaction_id']; ?></p>
        <?php } else { ?>
          <p><strong>Note:</strong> <?php echo $data['notes']; ?></p>
          <span class="badge bg-warning">Collect Cash at Hotel</span>
        <?php } ?>

        <a href="manage_bookings.php" class="btn btn-secondary mt-3">Back</a>

      </div>
    </div>
  </div>
</div>

<?php include("../includes/footer.php"); ?>
