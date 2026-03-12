<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tour & Hotel Reservation</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
        <div class="logo">
            <h2>Tour & Hotel Reservation</h2>
        </div>
        <nav>
            <a href="index.php">Home</a>
            <a href="hotels.php">Hotels</a>
            <a href="tours.php">Tours</a>
            <a href="contact.php">Contact Us</a>
            <?php if(isset($_SESSION['user_id'])): ?>
                <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="admin/dashboard.php">Dashboard</a>
                <?php elseif($_SESSION['role'] == 'provider'): ?>
                    <a href="provider/dashboard.php">Dashboard</a>
                <?php else: ?>
                    <a href="user/dashboard.php">Dashboard</a>
                <?php endif; ?>
                <a href="logout.php">Logout</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php">Register</a>
            <?php endif; ?>
        </nav>
    </header>
    <div class="container">