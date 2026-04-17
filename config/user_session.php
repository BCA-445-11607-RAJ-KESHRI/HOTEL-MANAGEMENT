<?php
session_start();

/* 🔐 USER AUTH CHECK */
if (!isset($_SESSION['user_id'])) {

    // current page save for redirect after login
    $currentPage = $_SERVER['REQUEST_URI'];

    header("Location: login.php?redirect=" . urlencode($currentPage));
    exit();
}
?>
