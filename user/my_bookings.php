<?php
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// User Cancellation Logic
if (isset($_GET['cancel_id'])) {
    $cancel_id = $_GET['cancel_id'];
    $conn->query("UPDATE bookings SET status='cancelled' WHERE id='$cancel_id' AND user_id='$user_id' AND status='pending'");
    header("Location: my_bookings.php");
}

$query = "SELECT bookings.*, listings.title, listings.price, listings.discount FROM bookings JOIN listings ON bookings.listing_id = listings.id WHERE bookings.user_id = '$user_id' ORDER BY bookings.id DESC";
$bookings = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Bookings</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo"><h2>User Panel</h2></div>
        <nav>
            <a href="../index.php">Home</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="my_bookings.php">My Bookings</a>
            <a href="favorites.php">Favorites</a>
            <a href="../logout.php">Logout</a>
        </nav>
    </header>
    
    <div class="container">
        <div class="card">
            <h2>My Booking History</h2>
            <table style="width: 100%; margin-top: 15px; border-collapse: collapse;">
                <tr style="background-color: #f1f1f1;">
                    <th style="padding: 10px; border: 1px solid #ddd;">Booking ID</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Listing Title</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Date</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Amount Paid</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Status</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Actions</th>
                </tr>
                <?php while ($row = $bookings->fetch_assoc()): 
                    $final_price = $row['price'] - ($row['price'] * ($row['discount'] / 100));
                ?>
                <tr>
                    <td style="padding: 10px; border: 1px solid #ddd;">#<?php echo $row['id']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['title']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['booking_date']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo number_format($final_price, 2); ?> PKR</td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-transform: capitalize; font-weight:bold;
                        color: <?php echo ($row['status'] == 'confirmed') ? 'green' : (($row['status'] == 'cancelled') ? 'red' : 'orange'); ?>;">
                        <?php echo $row['status']; ?>
                    </td>
                    <td style="padding: 10px; border: 1px solid #ddd;">
                        <?php if($row['status'] == 'confirmed'): ?>
                            <a href="invoice.php?id=<?php echo $row['id']; ?>" target="_blank" class="btn" style="background-color: #007BFF; padding: 5px; font-size: 12px; text-decoration: none;">Print Invoice</a>
                        <?php elseif($row['status'] == 'pending'): ?>
                            <a href="my_bookings.php?cancel_id=<?php echo $row['id']; ?>" class="btn" style="background-color: #dc3545; padding: 5px; font-size: 12px; text-decoration: none;" onclick="return confirm('Cancel this booking?');">Cancel</a>
                        <?php else: ?>
                            N/A
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>