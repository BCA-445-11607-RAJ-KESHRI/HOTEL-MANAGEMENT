<?php
// ❗ NO HTML, NO HEADER INCLUDE

include("session.php");        // admin login check
include("../config/db.php");   // database

if (!isset($_GET['id'])) {
    header("Location: manage_bookings.php");
    exit();
}

$booking_id = $_GET['id'];

// 🔎 booking exists + user_id fetch
$result = mysqli_query($conn,
    "SELECT user_id FROM bookings WHERE booking_id='$booking_id'"
);

if (mysqli_num_rows($result) == 0) {
    header("Location: manage_bookings.php");
    exit();
}

$row = mysqli_fetch_assoc($result);
$user_id = $row['user_id'];

// ❌ CANCEL BOOKING
mysqli_query($conn,
    "UPDATE bookings 
     SET status='Cancelled' 
     WHERE booking_id='$booking_id'"
);

// 🔔 INSERT NOTIFICATION FOR USER
mysqli_query($conn,
    "INSERT INTO notifications (user_id, title, message)
     VALUES (
       '$user_id',
       'Booking Cancelled ❌',
       'Unfortunately, your room booking has been cancelled by admin. Please contact support if needed.'
     )"
);

// 🔁 redirect back
header("Location: manage_bookings.php");
exit();
