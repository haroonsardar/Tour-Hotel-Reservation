<?php
include 'includes/db.php';
include 'includes/header.php';

// Require login to book
if (!isset($_SESSION['user_id'])) {
    echo "<div class='card' style='text-align:center;'><h2>Please <a href='login.php'>Login</a> or <a href='register.php'>Register</a> to make a booking.</h2></div>";
    include 'includes/footer.php';
    exit();
}

$listing_id = $_GET['id'];
$user_id = $_SESSION['user_id'];
$user_email = $conn->query("SELECT email FROM users WHERE id='$user_id'")->fetch_assoc()['email'];

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_booking'])) {
    $booking_date = $_POST['booking_date'];
    
    $sql = "INSERT INTO bookings (user_id, listing_id, booking_date, status) VALUES ('$user_id', '$listing_id', '$booking_date', 'pending')";
    
    if ($conn->query($sql) === TRUE) {
        $msg = "<p style='color: green; text-align: center; font-size: 18px;'>Booking request submitted successfully! Admin will review it.</p>";
        
        // Dummy Email Notification Code (FYP Requirement)
        $subject = "Booking Confirmation - Smart Travel Assistant";
        $message = "Dear User,\n\nYour booking request for the date $booking_date has been received and is currently Pending Admin Approval.\n\nThank you for choosing us.";
        $headers = "From: no-reply@travelassistant.com";
        @mail($user_email, $subject, $message, $headers); // @ hides error on localhost if mail server is not configured

    } else {
        $msg = "<p style='color: red; text-align: center;'>Error: " . $conn->error . "</p>";
    }
}

// Fetch listing details for summary
$listing = $conn->query("SELECT title, price, type, discount FROM listings WHERE id='$listing_id'")->fetch_assoc();
$final_price = $listing['price'] - ($listing['price'] * ($listing['discount'] / 100));
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h2 style="text-align: center; margin-bottom: 20px;">Complete Your Booking</h2>
    
    <?php if(isset($msg)): echo $msg; else: ?>
    
    <div style="background-color: #f9f9f9; padding: 15px; border: 1px solid #ddd; margin-bottom: 20px; border-radius: 5px;">
        <h3>Order Summary</h3>
        <p><strong>Item:</strong> <?php echo $listing['title']; ?> (<?php echo ucfirst($listing['type']); ?>)</p>
        <p><strong>Total Amount:</strong> <?php echo number_format($final_price, 2); ?> PKR</p>
    </div>

    <form method="POST" action="">
        <div class="form-group">
            <label>Select Date:</label>
            <input type="date" name="booking_date" required style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;">
        </div>
        
        <div class="form-group" style="background-color: #e9ecef; padding: 15px; border-radius: 4px;">
            <label>Payment Method (Bank Transfer):</label>
            <p style="font-size: 14px; color: #555; margin-top: 5px;">Please transfer the amount to <strong>HBL A/C: 1234567890</strong> and enter the Transaction ID below.</p>
            <input type="text" name="transaction_id" placeholder="e.g. TID987654321" required style="margin-top: 10px;">
        </div>

        <button type="submit" name="submit_booking" class="btn" style="width: 100%; font-size: 16px;">Confirm Booking</button>
    </form>
    
    <?php endif; ?>
    <div style="text-align: center; margin-top: 15px;">
        <a href="user/my_bookings.php" style="color: #007BFF; text-decoration: none;">View My Bookings</a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>