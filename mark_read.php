<?php
include("config/user_session.php");
include("config/db.php");

$id = $_GET['id'];

mysqli_query($conn,
  "UPDATE notifications SET is_read=1 WHERE notification_id='$id'"
);

header("Location: notifications.php");
exit();
