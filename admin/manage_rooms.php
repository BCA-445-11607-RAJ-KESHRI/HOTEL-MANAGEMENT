<?php
include("../config/db.php");
include("session.php");
include("../includes/header.php");

$query = "SELECT 
            r.*, 
            b.check_in,
            b.check_out,
            IF(b.booking_id IS NULL, 'Available', 'Booked') AS live_status,
            DATEDIFF(b.check_out, b.check_in) AS total_days,
            (DATEDIFF(b.check_out, b.check_in) * r.price) AS total_price
          FROM rooms r
          LEFT JOIN bookings b 
            ON r.room_id = b.room_id 
            AND b.status IN ('Pending','Approved','Paid')
            AND CURDATE() < b.check_out
          GROUP BY r.room_id
          ORDER BY r.room_id DESC";

$result = mysqli_query($conn, $query);
?>

<style>
.page-header{
  background: linear-gradient(90deg,#141e30,#243b55);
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
.table img{
  border-radius:8px;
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
  <h3>Manage Rooms</h3>
  <a href="dashboard.php" class="btn btn-light btn-sm">
    ← Dashboard
  </a>
</div>

<!-- ================= TABLE ================= -->
<div class="card shadow table-card mb-5">
<div class="card-body table-responsive">

<table class="table table-bordered table-striped align-middle">
  <thead class="table-dark">
    <tr>
      <th>ID</th>
      <th>Image</th>
      <th>Room No</th>
      <th>Type</th>
      <th>Price / Night</th>
      <th>Check In</th>
      <th>Check Out</th>
      <th>Days</th>
      <th>Total</th>
      <th>Status</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>

<?php
if(mysqli_num_rows($result) > 0){
  while($row = mysqli_fetch_assoc($result)) {
?>
<tr>
  <td><?php echo $row['room_id']; ?></td>

  <td>
    <?php if(!empty($row['image'])) { ?>
      <img src="../uploads/rooms/<?php echo $row['image']; ?>" 
           width="75" height="55" style="object-fit:cover;">
    <?php } else { ?>
      -
    <?php } ?>
  </td>

  <td class="fw-semibold"><?php echo $row['room_number']; ?></td>
  <td><?php echo $row['room_type']; ?></td>
  <td>₹<?php echo $row['price']; ?></td>

  <td><?php echo $row['check_in'] ?: '-'; ?></td>
  <td><?php echo $row['check_out'] ?: '-'; ?></td>

  <td><?php echo ($row['total_days'] > 0) ? $row['total_days'] : '-'; ?></td>
  <td><?php echo ($row['total_price'] > 0) ? "₹".$row['total_price'] : '-'; ?></td>

  <td>
    <?php if($row['live_status'] == 'Available') { ?>
      <span class="badge bg-success">Available</span>
    <?php } else { ?>
      <span class="badge bg-danger">Booked</span>
    <?php } ?>
  </td>

  <td class="action-btns">
    <a href="edit_room.php?id=<?php echo $row['room_id']; ?>"
       class="btn btn-sm btn-primary">
       Edit
    </a>

    <a href="delete_room.php?id=<?php echo $row['room_id']; ?>"
       class="btn btn-sm btn-danger"
       onclick="return confirm('Delete this room?')">
       Delete
    </a>
  </td>
</tr>
<?php
  }
} else {
  echo "<tr><td colspan='11' class='text-center'>No rooms found</td></tr>";
}
?>

  </tbody>
</table>

</div>
</div>

<?php include("../includes/footer.php"); ?>
