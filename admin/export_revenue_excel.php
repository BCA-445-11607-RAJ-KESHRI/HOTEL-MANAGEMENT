<?php
include("../config/db.php");
include("session.php");

$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';

$where = "WHERE payment_status='Paid'";

if(!empty($from) && !empty($to)) {
    $where .= " AND DATE(payment_date) BETWEEN '$from' AND '$to'";
}

$query = "SELECT * FROM payments $where ORDER BY payment_date DESC";
$result = mysqli_query($conn, $query);

// Excel headers
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=revenue_report.xls");
header("Pragma: no-cache");
header("Expires: 0");

echo "Payment ID\tBooking ID\tAmount\tMethod\tStatus\tDate\n";

while($row = mysqli_fetch_assoc($result)) {
    echo $row['payment_id'] . "\t";
    echo $row['booking_id'] . "\t";
    echo $row['amount'] . "\t";
    echo $row['payment_method'] . "\t";
    echo $row['payment_status'] . "\t";
    echo $row['payment_date'] . "\n";
}
exit();
?>
