<?php
include("../config/db.php");
include("session.php");

if(!isset($_GET['id'])) {
    header("Location: manage_rooms.php");
    exit();
}

$room_id = $_GET['id'];

// Check if room is booked
$check = mysqli_query($conn, "SELECT * FROM bookings WHERE room_id='$room_id' AND status IN ('Pending','Approved','Paid')");

if(mysqli_num_rows($check) > 0) {
    echo "<script>
            alert('This room is currently booked. Cannot delete!');
            window.location.href='manage_rooms.php';
          </script>";
    exit();
}

// Get image name
$getImg = mysqli_query($conn, "SELECT image FROM rooms WHERE room_id='$room_id'");
$row = mysqli_fetch_assoc($getImg);
$image = $row['image'];

// Delete room
$delete = mysqli_query($conn, "DELETE FROM rooms WHERE room_id='$room_id'");

if($delete) {
    if(!empty($image) && file_exists("../uploads/rooms/".$image)) {
        unlink("../uploads/rooms/".$image);
    }

    echo "<script>
            alert('Room deleted successfully!');
            window.location.href='manage_rooms.php';
          </script>";
} else {
    echo "<script>
            alert('Error deleting room');
            window.location.href='manage_rooms.php';
          </script>";
}
