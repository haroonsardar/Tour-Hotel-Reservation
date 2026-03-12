<?php
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Update booking status
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $status = $_GET['action']; // 'confirmed' or 'cancelled'
    $conn->query("UPDATE bookings SET status='$status' WHERE id='$id'");
    header("Location: manage_bookings.php");
}

$query = "SELECT bookings.*, listings.title, users.name as customer_name FROM bookings JOIN listings ON bookings.listing_id = listings.id JOIN users ON bookings.user_id = users.id ORDER BY bookings.id DESC";
$bookings = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Bookings</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo"><h2>Admin Panel</h2></div>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="manage_users.php">Users</a>
            <a href="manage_listings.php">Listings</a>
            <a href="manage_bookings.php">Bookings</a>
            <a href="../logout.php">Logout</a>
        </nav>
    </header>
    
    <div class="container">
        <div class="card">
            <h2>All System Bookings</h2>
            <table style="width: 100%; margin-top: 15px; border-collapse: collapse;">
                <tr style="background-color: #f1f1f1;">
                    <th style="padding: 10px; border: 1px solid #ddd;">ID</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Customer</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Listing</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Date</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Status</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Action</th>
                </tr>
                <?php while ($row = $bookings->fetch_assoc()): ?>
                <tr>
                    <td style="padding: 10px; border: 1px solid #ddd;">#<?php echo $row['id']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['customer_name']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['title']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['booking_date']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-transform: capitalize;"><?php echo $row['status']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;">
                        <?php if ($row['status'] == 'pending'): ?>
                            <a href="manage_bookings.php?action=confirmed&id=<?php echo $row['id']; ?>" class="btn" style="background-color: #28a745; text-decoration: none; padding: 5px; font-size: 12px;">Confirm</a>
                            <a href="manage_bookings.php?action=cancelled&id=<?php echo $row['id']; ?>" class="btn" style="background-color: #dc3545; text-decoration: none; padding: 5px; font-size: 12px;">Cancel</a>
                        <?php else: ?>
                            <span style="color: #666; font-size: 12px;">Processed</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>