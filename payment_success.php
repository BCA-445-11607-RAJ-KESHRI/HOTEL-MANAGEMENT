<?php
include("config/db.php");
include("config/user_session.php");
include("config/auto_release.php"); // ✅ ADD THIS
include("includes/header.php");

// ✅ GET + POST dono handle
if(isset($_POST['pay']) || isset($_GET['booking_id'])) {

    $booking_id = $_POST['booking_id'] ?? $_GET['booking_id'];
    $amount = $_POST['amount'] ?? $_GET['amount'];
    $payment_method = $_POST['payment_method'] ?? $_GET['method'];

    // ✅ Booking status check (IMPORTANT 🔥)
    $check = $conn->prepare("
        SELECT status, approved_at 
        FROM bookings 
        WHERE booking_id=?
    ");
    $check->bind_param("i", $booking_id);
    $check->execute();
    $result = $check->get_result();
    $booking = $result->fetch_assoc();

    // ❌ अगर booking cancel ho chuki hai (1 hr expire)
    if(!$booking || $booking['status'] == 'Cancelled'){
        echo "<div class='container mt-5'>
                <div class='alert alert-danger text-center'>
                    ❌ Booking expired! Please book again.
                </div>
              </div>";
        include("includes/footer.php");
        exit;
    }

    // ❌ अगर 1 hour cross ho gaya manually check (extra safety)
    if($booking['approved_at']){
        $approved_time = strtotime($booking['approved_at']);
        $current_time = time();

        if(($current_time - $approved_time) > 3600){
            // cancel booking
            $conn->query("
                UPDATE bookings 
                SET status='Cancelled' 
                WHERE booking_id='$booking_id'
            ");

            echo "<div class='container mt-5'>
                    <div class='alert alert-danger text-center'>
                        ⏳ Payment time expired! Booking cancelled.
                    </div>
                  </div>";
            include("includes/footer.php");
            exit;
        }
    }

    // ✅ Online payment ke liye transaction id
    $transaction_id = NULL;
    if($payment_method == "online"){
        $transaction_id = $_POST['transaction_id'] ?? NULL;
    }

    // ✅ Status logic
    if($payment_method == "cash"){
        $payment_status = "Booked";
    } else {
        $payment_status = "Paid";
    }

    $notes = $_POST['notes'] ?? NULL;

    // ✅ Insert payment
    $stmt = $conn->prepare("
        INSERT INTO payments 
        (booking_id, amount, payment_method, payment_status, transaction_id, notes)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "idssss",
        $booking_id,
        $amount,
        $payment_method,
        $payment_status,
        $transaction_id,
        $notes
    );

    if($stmt->execute()) {

        // ✅ UPDATE booking status + payment_status
        $update = $conn->prepare("
            UPDATE bookings 
            SET status=?, payment_status='Paid'
            WHERE booking_id=?
        ");

        $update->bind_param("si", $payment_status, $booking_id);
        $update->execute();

        // ✅ SUCCESS MESSAGE
        if($payment_method == "cash") {
            echo "<div class='container mt-5'>
                    <div class='alert alert-success text-center p-4'>
                        <h3>🎉 Booking Successful!</h3>
                        <p>Your room has been booked successfully.</p>
                        <p><b>Payment Mode:</b> Pay at Hotel</p>
                        <p class='text-warning'>⏳ Please check-in on time.</p>
                        <a href='my_bookings.php' class='btn btn-primary mt-2'>Go to My Bookings</a>
                    </div>
                  </div>";
        } else {
            echo "<div class='container mt-5'>
                    <div class='alert alert-success text-center p-4'>
                        <h3>🎉 Payment Successful!</h3>
                        <p>Your payment has been received.</p>
                        <p><b>Transaction ID:</b> ".$transaction_id."</p>
                        <a href='my_bookings.php' class='btn btn-primary mt-2'>Go to My Bookings</a>
                    </div>
                  </div>";
        }

    } else {
        echo "<div class='container mt-5'>
                <div class='alert alert-danger text-center'>
                    ❌ Payment Failed. Please try again.
                </div>
              </div>";
    }

} else {
    echo "<div class='container mt-5'>
            <div class='alert alert-warning text-center'>
                ⚠️ Invalid Access
            </div>
          </div>";
}

include("includes/footer.php");
?>