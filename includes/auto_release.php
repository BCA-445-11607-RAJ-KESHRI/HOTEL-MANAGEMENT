<?php
include("db.php");

$today = date("Y-m-d");

$update = "
UPDATE bookings 
SET status = 'Completed'
WHERE status IN ('Pending','Approved','Paid')
AND check_out <= '$today'
";

mysqli_query($conn, $update);
?>
<?php include("includes/header.php"); ?>