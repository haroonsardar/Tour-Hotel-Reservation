<?php
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Remove from favorites
if (isset($_GET['remove'])) {
    $fav_id = $_GET['remove'];
    $conn->query("DELETE FROM favorites WHERE id='$fav_id' AND user_id='$user_id'");
    header("Location: favorites.php");
}

$query = "SELECT favorites.id as fav_id, listings.* FROM favorites JOIN listings ON favorites.listing_id = listings.id WHERE favorites.user_id = '$user_id' ORDER BY favorites.id DESC";
$favorites = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Favorites</title>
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
            <h2>My Saved Favorites</h2>
            <table style="width: 100%; margin-top: 15px; border-collapse: collapse;">
                <tr style="background-color: #f1f1f1;">
                    <th style="padding: 10px; border: 1px solid #ddd;">Title</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Type</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">City</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Price</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Action</th>
                </tr>
                <?php while ($row = $favorites->fetch_assoc()): ?>
                <tr>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['title']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-transform: capitalize;"><?php echo $row['type']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['city']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['price']; ?> PKR</td>
                    <td style="padding: 10px; border: 1px solid #ddd;">
                        <a href="../details.php?id=<?php echo $row['id']; ?>" class="btn" style="background-color: #17a2b8; text-decoration: none; padding: 5px; font-size: 12px;">View</a>
                        <a href="favorites.php?remove=<?php echo $row['fav_id']; ?>" class="btn" style="background-color: #dc3545; text-decoration: none; padding: 5px; font-size: 12px;" onclick="return confirm('Remove from favorites?');">Remove</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </table>
            <?php if ($favorites->num_rows == 0) echo "<p style='margin-top: 15px;'>You haven't saved any favorites yet.</p>"; ?>
        </div>
    </div>
</body>
</html>