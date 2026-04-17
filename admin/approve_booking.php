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

// ✅ APPROVE BOOKING
mysqli_query($conn,
    "UPDATE bookings 
     SET status='Approved' 
     WHERE booking_id='$booking_id'"
);

// 🔔 INSERT NOTIFICATION FOR USER
mysqli_query($conn,
    "INSERT INTO notifications (user_id, title, message)
     VALUES (
       '$user_id',
       'Booking Approved 🎉',
       'Your room booking has been approved by admin. You can proceed with payment.'
     )"
);

// 🔁 redirect back
header("Location: manage_bookings.php");
exit();
