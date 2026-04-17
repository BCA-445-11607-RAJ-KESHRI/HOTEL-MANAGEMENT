<?php
include("config/db.php");
include("config/user_session.php");

if(isset($_GET['id'])) {
    $booking_id = $_GET['id'];

    $query = "UPDATE bookings SET status='Cancelled' WHERE booking_id='$booking_id'";
    
    if(mysqli_query($conn, $query)) {
        header("Location: my_bookings.php");
        exit();
    }
}
?>
