<?php
include("../config/db.php");
include("session.php");
include("../includes/header.php");

if(!isset($_GET['id'])) {
    header("Location: manage_rooms.php");
    exit();
}

$room_id = $_GET['id'];

// Fetch room data
$query = "SELECT * FROM rooms WHERE room_id='$room_id'";
$result = mysqli_query($conn, $query);
$room = mysqli_fetch_assoc($result);

// Update room
if(isset($_POST['update_room'])) {
    $room_number = $_POST['room_number'];
    $room_type = $_POST['room_type'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    $updateQuery = "UPDATE rooms 
                    SET room_number='$room_number', 
                        room_type='$room_type', 
                        price='$price', 
                        status='$status' 
                    WHERE room_id='$room_id'";

    if(mysqli_query($conn, $updateQuery)) {
        echo "<div class='alert alert-success'>Room updated successfully!</div>";
    } else {
        echo "<div class='alert alert-danger'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<div class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow">
      <div class="card-header bg-warning text-dark text-center">
        <h4>Edit Room</h4>
      </div>
      <div class="card-body">

        <form method="POST">
          <div class="mb-3">
            <label>Room Number</label>
            <input type="text" name="room_number" class="form-control" value="<?php echo $room['room_number']; ?>" required>
          </div>

          <div class="mb-3">
            <label>Room Type</label>
            <select name="room_type" class="form-control" required>
              <option value="Single" <?php if($room['room_type']=='Single') echo 'selected'; ?>>Single</option>
              <option value="Double" <?php if($room['room_type']=='Double') echo 'selected'; ?>>Double</option>
              <option value="Deluxe" <?php if($room['room_type']=='Deluxe') echo 'selected'; ?>>Deluxe</option>
              <option value="Suite" <?php if($room['room_type']=='Suite') echo 'selected'; ?>>Suite</option>
            </select>
          </div>

          <div class="mb-3">
            <label>Price</label>
            <input type="number" name="price" class="form-control" value="<?php echo $room['price']; ?>" required>
          </div>

          <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
              <option value="Available" <?php if($room['status']=='Available') echo 'selected'; ?>>Available</option>
              <option value="Booked" <?php if($room['status']=='Booked') echo 'selected'; ?>>Booked</option>
            </select>
          </div>

          <button type="submit" name="update_room" class="btn btn-warning w-100">Update Room</button>
        </form>

      </div>
    </div>
  </div>
</div>

<a href="manage_rooms.php" class="btn btn-secondary mt-3">Back</a>

<?php include("../includes/footer.php"); ?>
