<?php
include("config/user_session.php");
include("config/db.php");

$user_id = $_SESSION['user_id'];

mysqli_query($conn,
  "UPDATE notifications SET is_read=1 WHERE user_id='$user_id'"
);

header("Location: notifications.php");
exit();
