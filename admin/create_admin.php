<?php
include("../config/db.php");

$username = "admin";
$password = "admin123";

$hash = password_hash($password, PASSWORD_DEFAULT);

mysqli_query(
    $conn,
    "INSERT INTO admin (username, password) VALUES ('$username', '$hash')"
);

echo "ADMIN CREATED SUCCESSFULLY<br>";
echo "Username: admin<br>";
echo "Password: admin123";
?>