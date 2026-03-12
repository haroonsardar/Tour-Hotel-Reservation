<?php
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit();
}

// Approve Listing
if (isset($_GET['approve'])) {
    $id = $_GET['approve'];
    $conn->query("UPDATE listings SET status='approved' WHERE id='$id'");
    header("Location: manage_listings.php");
}

// Delete Listing
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM listings WHERE id='$id'");
    header("Location: manage_listings.php");
}

// Fetch all listings with provider details
$query = "SELECT listings.*, users.name as provider_name FROM listings JOIN users ON listings.provider_id = users.id ORDER BY listings.id DESC";
$listings = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Listings</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo"><h2>Admin Panel</h2></div>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="manage_users.php">Manage Users</a>
            <a href="manage_listings.php">Manage Listings</a>
            <a href="../logout.php">Logout</a>
        </nav>
    </header>
    
    <div class="container">
        <div class="card">
            <h2>Manage Hotels & Tours</h2>
            <table style="width: 100%; margin-top: 15px; border-collapse: collapse;">
                <tr style="background-color: #f1f1f1;">
                    <th style="padding: 10px; border: 1px solid #ddd;">Title</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Type</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">City</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Provider</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Status</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Action</th>
                </tr>
                <?php while ($row = $listings->fetch_assoc()): ?>
                <tr>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['title']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-transform: capitalize;"><?php echo $row['type']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['city']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['provider_name']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-transform: capitalize;"><?php echo $row['status']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;">
                        <?php if ($row['status'] == 'pending'): ?>
                            <a href="manage_listings.php?approve=<?php echo $row['id']; ?>" class="btn" style="background-color: #28a745; text-decoration: none; padding: 5px 10px;">Approve</a>
                        <?php endif; ?>
                        <a href="manage_listings.php?delete=<?php echo $row['id']; ?>" class="btn" style="background-color: #dc3545; text-decoration: none; padding: 5px 10px;" onclick="return confirm('Are you sure?');">Delete</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>