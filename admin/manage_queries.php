<?php
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['resolve'])) {
    $id = $_GET['resolve'];
    $conn->query("UPDATE contact_queries SET status='resolved' WHERE id='$id'");
    header("Location: manage_queries.php");
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM contact_queries WHERE id='$id'");
    header("Location: manage_queries.php");
}

$queries = $conn->query("SELECT * FROM contact_queries ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Queries</title>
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
            <a href="manage_queries.php">Queries</a>
            <a href="manage_reviews.php">Reviews</a>
            <a href="../logout.php">Logout</a>
        </nav>
    </header>
    
    <div class="container">
        <div class="card">
            <h2>Customer Queries & Contact Messages</h2>
            <table style="width: 100%; margin-top: 15px; border-collapse: collapse;">
                <tr style="background-color: #f1f1f1;">
                    <th style="padding: 10px; border: 1px solid #ddd;">Date</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Name</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Email</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Message</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Status</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Actions</th>
                </tr>
                <?php while ($row = $queries->fetch_assoc()): ?>
                <tr>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['name']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['email']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['message']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd; font-weight: bold; color: <?php echo ($row['status']=='resolved') ? 'green' : 'orange'; ?>;">
                        <?php echo ucfirst($row['status']); ?>
                    </td>
                    <td style="padding: 10px; border: 1px solid #ddd;">
                        <?php if($row['status'] == 'pending'): ?>
                            <a href="manage_queries.php?resolve=<?php echo $row['id']; ?>" class="btn" style="background-color: #28a745; padding: 5px; font-size: 12px; text-decoration: none;">Mark Resolved</a>
                        <?php endif; ?>
                        <a href="manage_queries.php?delete=<?php echo $row['id']; ?>" class="btn" style="background-color: #dc3545; padding: 5px; font-size: 12px; text-decoration: none;" onclick="return confirm('Delete this query?');">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>