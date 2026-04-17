<?php
include("../config/db.php");
include("session.php");
include("../includes/header.php");

/* ================= ADD ROOM ================= */
if(isset($_POST['add_room'])) {

    $room_number = $_POST['room_number'];
    $room_type   = $_POST['room_type'];
    $description = $_POST['description'];
    $price       = $_POST['price'];

    $image_name = time() . "_" . $_FILES['image']['name'];
    $tmp_name   = $_FILES['image']['tmp_name'];
    $upload_dir = "../uploads/rooms/";

    if(!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    if(move_uploaded_file($tmp_name, $upload_dir.$image_name)) {

        $query = "INSERT INTO rooms (room_number, room_type, description, price, image)
                  VALUES ('$room_number','$room_type','$description','$price','$image_name')";

        if(mysqli_query($conn, $query)) {
            echo "<div class='alert alert-success'>Room Added Successfully!</div>";
        } else {
            echo "<div class='alert alert-danger'>Database Error!</div>";
        }
    }
}
?>

<style>
.page-header{
  background: linear-gradient(90deg,#1e3c72,#2a5298);
  color:#fff;
  padding:18px;
  border-radius:12px;
  margin-bottom:25px;
}
.form-card{
  border-radius:14px;
}
.table th, .table td{
  vertical-align:middle;
}
.table img{
  border-radius:8px;
}
</style>

<!-- ================= HEADER ================= -->
<div class="page-header text-center">
  <h3 class="mb-0">Add New Room</h3>
  <small>Hotel Room Management</small>
</div>

<!-- ================= ADD ROOM FORM ================= -->
<div class="card shadow form-card mb-5">
<div class="card-body">

<form method="POST" enctype="multipart/form-data">

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label fw-semibold">Room Number</label>
      <select name="room_number" id="room_number"
              class="form-select" required onchange="autoFill()">
        <option value="">Select Room</option>
        <?php for($i=1;$i<=50;$i++){ echo "<option value='R$i'>R$i</option>"; } ?>
      </select>
    </div>

    <div class="col-md-6 mb-3">
      <label class="form-label fw-semibold">Room Type</label>
      <input type="text" name="room_type" id="room_type"
             class="form-control" readonly required>
    </div>
  </div>

  <div class="mb-3">
    <label class="form-label fw-semibold">Description</label>
    <textarea name="description" id="description"
              class="form-control" rows="3" readonly required></textarea>
  </div>

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label fw-semibold">Price / Night (₹)</label>
      <input type="number" name="price" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
      <label class="form-label fw-semibold">Room Image</label>
      <input type="file" name="image" class="form-control" required>
    </div>
  </div>

  <div class="d-flex gap-2">
    <button type="submit" name="add_room" class="btn btn-primary px-4">
      Add Room
    </button>
    <a href="dashboard.php" class="btn btn-secondary px-4">
      Back
    </a>
  </div>

</form>
</div>
</div>

<script>
function autoFill() {
  let room = document.getElementById("room_number").value;
  let num = parseInt(room.replace("R",""));

  let type="", desc="";
  if(num<=15){ type="Single"; desc="Comfortable single room with basic amenities."; }
  else if(num<=30){ type="Double"; desc="Spacious double room ideal for couples."; }
  else if(num<=40){ type="Deluxe"; desc="Premium deluxe room with luxury features."; }
  else{ type="Suite"; desc="Luxury suite room with top-class comfort."; }

  document.getElementById("room_type").value = type;
  document.getElementById("description").value = desc;
}
</script>

<?php
/* ================= ROOM LIST ================= */
$roomListQuery = "
SELECT r.*,
(
  SELECT COUNT(*) FROM bookings b
  WHERE b.room_id = r.room_id
  AND b.status IN ('Pending','Approved','Paid')
  AND CURDATE() BETWEEN b.check_in AND b.check_out
) AS is_booked
FROM rooms r
ORDER BY r.room_id DESC
";
$roomListResult = mysqli_query($conn, $roomListQuery);
?>

<!-- ================= ROOM LIST ================= -->
<div class="page-header text-center mt-5">
  <h4 class="mb-0">All Rooms (Live Status)</h4>
</div>

<div class="card shadow mb-5">
<div class="card-body table-responsive">

<table class="table table-bordered table-striped align-middle text-center">
  <thead class="table-dark">
    <tr>
      <th>Image</th>
      <th>Room No</th>
      <th>Type</th>
      <th>Description</th>
      <th>Price</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>

<?php
if(mysqli_num_rows($roomListResult)>0){
  while($row=mysqli_fetch_assoc($roomListResult)){
?>
<tr>
  <td>
    <img src="../uploads/rooms/<?php echo $row['image']; ?>" width="90">
  </td>
  <td class="fw-semibold"><?php echo $row['room_number']; ?></td>
  <td><?php echo $row['room_type']; ?></td>
  <td class="text-muted"><?php echo $row['description']; ?></td>
  <td>₹<?php echo $row['price']; ?></td>
  <td>
    <?php if($row['is_booked']>0){ ?>
      <span class="badge bg-danger px-3 py-2">Booked</span>
    <?php } else { ?>
      <span class="badge bg-success px-3 py-2">Available</span>
    <?php } ?>
  </td>
</tr>
<?php } } else { ?>
<tr>
  <td colspan="6" class="text-center">No rooms found</td>
</tr>
<?php } ?>

  </tbody>
</table>

<a href="dashboard.php" class="btn btn-secondary mt-3">
  Back to Dashboard
</a>

</div>
</div>

<?php include("../includes/footer.php"); ?>
