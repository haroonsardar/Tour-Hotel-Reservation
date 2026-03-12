<?php
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'provider') {
    header("Location: ../login.php");
    exit();
}

$provider_id = $_SESSION['user_id'];

// Add new listing
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_listing'])) {
    $type = $_POST['type'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $price = $_POST['price'];
    
    $sql = "INSERT INTO listings (provider_id, type, title, description, city, price, status) VALUES ('$provider_id', '$type', '$title', '$description', '$city', '$price', 'pending')";
    
    if ($conn->query($sql) === TRUE) {
        $msg = "<p style='color: green;'>Listing added successfully. Waiting for Admin approval.</p>";
    } else {
        $msg = "<p style='color: red;'>Error: " . $conn->error . "</p>";
    }
}

$listings = $conn->query("SELECT * FROM listings WHERE provider_id='$provider_id' ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Listings</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo"><h2>Provider Panel</h2></div>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="my_listings.php">My Listings</a>
            <a href="../logout.php">Logout</a>
        </nav>
    </header>
    
    <div class="container">
        <div class="card">
            <h2>Add New Hotel / Tour</h2>
            <?php if(isset($msg)) echo $msg; ?>
            <form method="POST" action="" style="margin-top: 15px;">
                <div class="form-group">
                    <label>Type:</label>
                    <select name="type" required>
                        <option value="hotel">Hotel</option>
                        <option value="tour">Tour Package</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Title:</label>
                    <input type="text" name="title" required>
                </div>
                <div class="form-group">
                    <label>City:</label>
                    <input type="text" name="city" required>
                </div>
                <div class="form-group">
                    <label>Price (PKR):</label>
                    <input type="number" name="price" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;" required>
                </div>
                <div class="form-group">
                    <label>Description:</label>
                    <textarea name="description" rows="4" style="width:100%; padding:10px; border:1px solid #ccc; border-radius:4px;" required></textarea>
                </div>
                <button type="submit" name="add_listing" class="btn">Add Listing</button>
            </form>
        </div>

        <div class="card">
            <h2>My Active & Pending Listings</h2>
            <table style="width: 100%; margin-top: 15px; border-collapse: collapse;">
                <tr style="background-color: #f1f1f1;">
                    <th style="padding: 10px; border: 1px solid #ddd;">Title</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Type</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">City</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Price</th>
                    <th style="padding: 10px; border: 1px solid #ddd;">Status</th>
                </tr>
                <?php while ($row = $listings->fetch_assoc()): ?>
                <tr>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['title']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-transform: capitalize;"><?php echo $row['type']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['city']; ?></td>
                    <td style="padding: 10px; border: 1px solid #ddd;"><?php echo $row['price']; ?> PKR</td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-transform: capitalize;"><?php echo $row['status']; ?></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>