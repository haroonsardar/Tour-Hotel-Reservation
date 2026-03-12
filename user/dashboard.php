<?php
include '../includes/db.php';

// Check role authorization
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$bookings_count = $conn->query("SELECT COUNT(*) as count FROM bookings WHERE user_id='$user_id'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo">
            <h2>User Panel</h2>
        </div>
        <nav>
            <a href="../index.php">Home</a>
            <a href="dashboard.php">Dashboard</a>
            <a href="my_bookings.php">My Bookings</a>
            <a href="../logout.php">Logout</a>
        </nav>
    </header>
    <div class="container">
        <div class="card">
            <h2>Welcome User, <?php echo $_SESSION['name']; ?>.</h2>
            <p>You can track and submit your reservations.</p>
        </div>
        
        <div class="card" style="margin-top: 20px;">
            <h3>Your Activity</h3>
            <p style="margin: 10px 0;">Total Bookings Made: <strong><?php echo $bookings_count; ?></strong></p>
            <a href="my_bookings.php" class="btn" style="text-decoration: none;">View My Bookings</a>
        </div>
    </div>
</body>
</html>