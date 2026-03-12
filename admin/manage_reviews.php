<?php
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM reviews WHERE id='$id'");
    header("Location: manage_reviews.php");
}

$query = "SELECT reviews.*, users.name as user_name, listings.title as listing_title 
          FROM reviews 
          JOIN users ON reviews.user_id = users.id 
          JOIN listings ON reviews.listing_id = listings.id 
          ORDER BY reviews.id DESC";
$reviews = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Moderate Reviews</title>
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
            <h2>Moderate Customer Reviews</h2>
            <table style="width: 100%; margin-top: 15px; border-collapse: collapse;">
                <tr style="background-color: #f1f1f1;">
                    <th style="padding: 10px; border: 1px solid #ddd;">Date</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Customer</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Listing</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Rating</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Comment</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Action</th>
                </tr>
                <?php while ($row = $reviews->fetch_assoc()): ?>
                <tr>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['user_name']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['listing_title']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd; color: #f39c12; font-weight: bold;"><?php echo $row['rating']; ?> / 5</td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['comment']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;">
                        <a href="manage_reviews.php?delete=<?php echo $row['id']; ?>" class="btn" style="background-color: #dc3545; padding: 5px; font-size: 12px; text-decoration: none;" onclick="return confirm('Delete this review permanently?');">Remove</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>