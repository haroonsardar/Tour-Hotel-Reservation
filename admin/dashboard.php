<?php
include '../includes/db.php';

// Check role authorization
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Fetch stats for dashboard
$users_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='user'")->fetch_assoc()['count'];
$providers_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='provider'")->fetch_assoc()['count'];
$listings_count = $conn->query("SELECT COUNT(*) as count FROM listings")->fetch_assoc()['count'];
$bookings_count = $conn->query("SELECT COUNT(*) as count FROM bookings")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo">
            <h2>Admin Panel</h2>
        </div>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="manage_users.php">Manage Users</a>
            <a href="manage_listings.php">Manage Listings</a>
            <a href="manage_bookings.php">Manage Bookings</a>
            <a href="../logout.php">Logout</a>
        </nav>
    </header>
    <div class="container">
        <div class="card">
            <h2>Welcome Admin, <?php echo $_SESSION['name']; ?>.</h2>
            <p>You can manage all system activities.</p>
        </div>
        
        <div style="display: flex; gap: 20px; margin-top: 20px;">
            <div class="card" style="flex: 1; text-align: center;">
                <h3>Total Users</h3>
                <p style="font-size: 24px; font-weight: bold; color: #007BFF;"><?php echo $users_count; ?></p>
            </div>
            <div class="card" style="flex: 1; text-align: center;">
                <h3>Total Providers</h3>
                <p style="font-size: 24px; font-weight: bold; color: #007BFF;"><?php echo $providers_count; ?></p>
            </div>
            <div class="card" style="flex: 1; text-align: center;">
                <h3>Total Listings</h3>
                <p style="font-size: 24px; font-weight: bold; color: #007BFF;"><?php echo $listings_count; ?></p>
            </div>
            <div class="card" style="flex: 1; text-align: center;">
                <h3>Total Bookings</h3>
                <p style="font-size: 24px; font-weight: bold; color: #28a745;"><?php echo $bookings_count; ?></p>
            </div>
        </div>
    </div>
</body>
</html>