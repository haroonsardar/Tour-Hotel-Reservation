<?php
include 'includes/db.php';
include 'includes/header.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email='$email'");
    
    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        
        if (password_verify($password, $user['password'])) {
            if ($user['status'] == 'pending') {
                $error = "Aap ka account abhi Admin ki taraf se approve nahi hua.";
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['name'] = $user['name'];

                // Role-based redirection
                if ($user['role'] == 'admin') {
                    header("Location: admin/dashboard.php");
                } elseif ($user['role'] == 'provider') {
                    header("Location: provider/dashboard.php");
                } else {
                    header("Location: user/dashboard.php");
                }
                exit();
            }
        } else {
            $error = "Galat password!";
        }
    } else {
        $error = "Is email se koi account nahi mila.";
    }
}
?>

<div class="card" style="max-width: 400px; margin: 0 auto;">
    <h2 style="text-align: center; margin-bottom: 20px;">Login</h2>
    
    <?php if(isset($error)) echo "<p style='color: red; text-align: center;'>$error</p>"; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Email Address:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn" style="width: 100%;">Login</button>
    </form>
    
    <p style="text-align: center; margin-top: 15px;">
        Don't have an account? <a href="register.php">Register here</a>
    </p>
</div>

<?php include 'includes/footer.php'; ?>