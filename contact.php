<?php
include 'includes/db.php';
include 'includes/header.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_contact'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $message = mysqli_real_escape_string($conn, $_POST['message']);
    
    $sql = "INSERT INTO contact_queries (name, email, message) VALUES ('$name', '$email', '$message')";
    
    if ($conn->query($sql) === TRUE) {
        $msg = "<p style='color: green; text-align: center;'>Thank you! Your message has been sent successfully. Admin will contact you soon.</p>";
    } else {
        $msg = "<p style='color: red; text-align: center;'>Error: " . $conn->error . "</p>";
    }
}
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h2 style="text-align: center; margin-bottom: 20px;">Contact Us</h2>
    <p style="text-align: center; color: #666; margin-bottom: 20px;">Have any questions or need help? Send us a message.</p>
    
    <?php if(isset($msg)) echo $msg; ?>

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
            <label>Your Message:</label>
            <textarea name="message" rows="5" required style="width: 100%; padding: 10px; border: 1px solid #ccc; border-radius: 4px;"></textarea>
        </div>
        <button type="submit" name="submit_contact" class="btn" style="width: 100%;">Send Message</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>