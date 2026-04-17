<?php
include("config/db.php");
include("config/user_session.php");

if(!isset($_GET['booking_id']) || empty($_GET['booking_id'])) {
    die("<h3 style='color:red;text-align:center;'>Invalid invoice request</h3>");
}

$booking_id = $_GET['booking_id'];

$query = "SELECT b.*, u.name, u.email, r.room_number, r.room_type, r.price
          FROM bookings b
          JOIN users u ON b.user_id = u.user_id
          JOIN rooms r ON b.room_id = r.room_id
          WHERE b.booking_id='$booking_id'";

$result = mysqli_query($conn, $query);

if(mysqli_num_rows($result) == 0) {
    die("<h3 style='color:red;text-align:center;'>No invoice data found</h3>");
}

$data = mysqli_fetch_assoc($result);

$checkin  = strtotime($data['check_in']);
$checkout = strtotime($data['check_out']);
$nights   = ($checkout - $checkin) / (60 * 60 * 24);
$total    = $nights * $data['price'];
?>
<!DOCTYPE html>
<html>
<head>
  <title>Invoice</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body { background:#f4f4f4; }
    .invoice-box {
      max-width: 800px;
      margin: auto;
      padding: 25px;
      background: #fff;
      border: 1px solid #ddd;
    }
    @media print {
      .no-print { display: none; }
    }
  </style>
</head>
<body>

<div class="container mt-4">
  <div class="invoice-box shadow">

    <div class="d-flex justify-content-between align-items-center mb-3">
      <h3>MyHotel - Booking Invoice</h3>
      <button onclick="window.print()" class="btn btn-primary no-print">Print Invoice</button>
    </div>

    <hr>

    <table class="table table-borderless">
      <tr>
        <td><strong>Invoice ID:</strong> INV-<?php echo $data['booking_id']; ?></td>
        <td class="text-end"><strong>Date:</strong> <?php echo date("d-m-Y H:i:s"); ?></td>
      </tr>
    </table>

    <h5>Customer Details</h5>
    <table class="table table-bordered">
      <tr>
        <th>Name</th>
        <td><?php echo $data['name']; ?></td>
      </tr>
      <tr>
        <th>Email</th>
        <td><?php echo $data['email']; ?></td>
      </tr>
    </table>

    <h5>Booking Details</h5>
    <table class="table table-bordered">
      <tr>
        <th>Room No</th>
        <td><?php echo $data['room_number']; ?></td>
      </tr>
      <tr>
        <th>Room Type</th>
        <td><?php echo $data['room_type']; ?></td>
      </tr>
      <tr>
        <th>Check In</th>
        <td><?php echo $data['check_in']; ?></td>
      </tr>
      <tr>
        <th>Check Out</th>
        <td><?php echo $data['check_out']; ?></td>
      </tr>
      <tr>
        <th>Total Nights</th>
        <td><?php echo $nights; ?></td>
      </tr>
    </table>

    <h5>Payment Summary</h5>
    <table class="table table-bordered">
      <tr>
        <th>Description</th>
        <th class="text-end">Amount</th>
      </tr>
      <tr>
        <td>₹<?php echo $data['price']; ?> × <?php echo $nights; ?> nights</td>
        <td class="text-end">₹<?php echo $total; ?></td>
      </tr>
      <tr class="table-secondary">
        <th>Total</th>
        <th class="text-end">₹<?php echo $total; ?></th>
      </tr>
    </table>

    <p class="text-center mt-4"><strong>Thank you for choosing MyHotel! 🙏</strong></p>

  </div>
</div>

<script>
window.onload = function() {
  window.print();
}
</script>

</body>
</html>
<?php include("includes/footer.php"); ?>
<a href="my_bookings.php" class="btn btn-secondary mt-3">Back to My Bookings</a>