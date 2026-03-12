<?php
include 'includes/db.php';
include 'includes/header.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role']; 

    // Check existing email
    $check_email = $conn->query("SELECT id FROM users WHERE email='$email'");
    
    if ($check_email->num_rows > 0) {
        $error = "Yeh email pehle se registered hai!";
    } else {
        // Providers require admin approval, users are approved automatically
        $status = ($role == 'provider') ? 'pending' : 'approved';
        
        $sql = "INSERT INTO users (name, email, password, role, status) VALUES ('$name', '$email', '$password', '$role', '$status')";
        
        if ($conn->query($sql) === TRUE) {
            $success = "Registration successful! Ab aap login kar sakte hain.";
        } else {
            $error = "System Error: " . $conn->error;
        }
    }
}
?>

<div class="card" style="max-width: 500px; margin: 0 auto;">
    <h2 style="text-align: center; margin-bottom: 20px;">Register Account</h2>
    
    <?php if(isset($error)) echo "<p style='color: red; text-align: center;'>$error</p>"; ?>
    <?php if(isset($success)) echo "<p style='color: green; text-align: center;'>$success</p>"; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label>Full Name:</label>
            <input type="text" name="name" required>
        </div>
        <div class="form-group">
            <label>Email Address:</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Register As:</label>
            <select name="role" required>
                <option value="user">Tourist / Customer</option>
                <option value="provider">Hotel / Tour Manager</option>
            </select>
        </div>
        <button type="submit" class="btn" style="width: 100%;">Register</button>
    </form>
    <p style="text-align: center; margin-top: 15px;">
        Already have an account? <a href="login.php">Login here</a>
    </p>
</div>

<?php include 'includes/footer.php'; ?>