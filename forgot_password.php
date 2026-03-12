<?php
include 'includes/db.php';
include 'includes/header.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

$step = 1; // 1: Ask Email, 2: Reset Password

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['check_email'])) {
        $email = mysqli_real_escape_string($conn, $_POST['email']);
        $result = $conn->query("SELECT id FROM users WHERE email='$email'");
        
        if ($result->num_rows > 0) {
            $step = 2; // Email found, show reset form
            $_SESSION['reset_email'] = $email;
        } else {
            $error = "No account found with this email address.";
        }
    } 
    elseif (isset($_POST['reset_password'])) {
        $email = $_SESSION['reset_email'];
        $new_password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
        
        $conn->query("UPDATE users SET password='$new_password' WHERE email='$email'");
        unset($_SESSION['reset_email']); // Clear session
        
        $success = "Password reset successfully! You can now <a href='login.php'>Login</a>.";
        $step = 3; // Success state
    }
}
?>

<div class="card" style="max-width: 400px; margin: 0 auto;">
    <h2 style="text-align: center; margin-bottom: 20px;">Password Recovery</h2>
    
    <?php if(isset($error)) echo "<p style='color: red; text-align: center; margin-bottom: 10px;'>$error</p>"; ?>
    <?php if(isset($success)) echo "<p style='color: green; text-align: center; margin-bottom: 10px;'>$success</p>"; ?>

    <?php if($step == 1): ?>
        <form method="POST" action="">
            <div class="form-group">
                <label>Enter your registered Email:</label>
                <input type="email" name="email" required>
            </div>
            <button type="submit" name="check_email" class="btn" style="width: 100%;">Verify Email</button>
        </form>
    <?php elseif($step == 2): ?>
        <form method="POST" action="">
            <div class="form-group">
                <label>Enter New Password:</label>
                <input type="password" name="new_password" required>
            </div>
            <button type="submit" name="reset_password" class="btn" style="width: 100%; background-color: #28a745;">Update Password</button>
        </form>
    <?php endif; ?>
    
    <p style="text-align: center; margin-top: 15px;">
        Remembered your password? <a href="login.php">Login here</a>
    </p>
</div>

<?php include 'includes/footer.php'; ?>