<?php
include 'includes/db.php';
include 'includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$query = "SELECT listings.*, users.name as provider_name FROM listings JOIN users ON listings.provider_id = users.id WHERE listings.id='$id'";
$result = $conn->query($query);

if ($result->num_rows == 0) {
    echo "<div class='card'><p>Listing not found.</p></div>";
    include 'includes/footer.php';
    exit();
}
$listing = $result->fetch_assoc();

// Handle Favorite Addition
if (isset($_GET['add_fav']) && isset($_SESSION['user_id'])) {
    $user_id = $_SESSION['user_id'];
    $check_fav = $conn->query("SELECT * FROM favorites WHERE user_id='$user_id' AND listing_id='$id'");
    if ($check_fav->num_rows == 0) {
        $conn->query("INSERT INTO favorites (user_id, listing_id) VALUES ('$user_id', '$id')");
        $fav_msg = "<p style='color: green;'>Added to your favorites!</p>";
    } else {
        $fav_msg = "<p style='color: orange;'>Already in your favorites.</p>";
    }
}

// Handle Review Submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_review'])) {
    if (isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $rating = $_POST['rating'];
        $comment = mysqli_real_escape_string($conn, $_POST['comment']);
        $sql = "INSERT INTO reviews (user_id, listing_id, rating, comment) VALUES ('$user_id', '$id', '$rating', '$comment')";
        $conn->query($sql);
        header("Location: details.php?id=$id");
        exit();
    }
}

// Fetch Reviews
$reviews_query = "SELECT reviews.*, users.name FROM reviews JOIN users ON reviews.user_id = users.id WHERE reviews.listing_id='$id' ORDER BY reviews.id DESC";
$reviews_result = $conn->query($reviews_query);
?>

<div class="card" style="max-width: 800px; margin: 0 auto; margin-bottom: 20px;">
    <?php if(isset($fav_msg)) echo $fav_msg; ?>
    <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #eee; padding-bottom: 15px; margin-bottom: 15px;">
        <h2 style="color: #007BFF;"><?php echo $listing['title']; ?></h2>
        <span style="background-color: #333; color: #fff; padding: 5px 10px; border-radius: 4px; text-transform: capitalize;">
            <?php echo $listing['type']; ?>
        </span>
    </div>
    
    <p style="font-size: 18px; margin-bottom: 10px;"><strong>Location:</strong> <?php echo $listing['city']; ?></p>
    <p style="font-size: 18px; margin-bottom: 10px;"><strong>Provided By:</strong> <?php echo $listing['provider_name']; ?></p>
    <p style="font-size: 18px; margin-bottom: 10px;"><strong>Duration:</strong> <?php echo $listing['duration']; ?> Days</p>
    
    <p style="color: #28a745; font-size: 24px; font-weight: bold; margin-bottom: 20px;">
        Price: <?php echo $listing['price']; ?> PKR 
        <?php if($listing['discount'] > 0) echo "<span style='color:red; font-size:16px;'>(-".$listing['discount']."% OFF)</span>"; ?>
    </p>
    
    <h3 style="margin-bottom: 10px;">Description:</h3>
    <p style="color: #555; line-height: 1.6; margin-bottom: 30px; white-space: pre-wrap;"><?php echo $listing['description']; ?></p>
    
    <div style="display: flex; gap: 10px; justify-content: center;">
        <a href="book_now.php?id=<?php echo $listing['id']; ?>" class="btn" style="font-size: 18px; padding: 12px 30px;">Proceed to Book Now</a>
        <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'user'): ?>
            <a href="details.php?id=<?php echo $listing['id']; ?>&add_fav=true" class="btn" style="background-color: #ffc107; color: #333; font-size: 18px; padding: 12px 30px;">Add to Favorites</a>
        <?php endif; ?>
    </div>
</div>

<div class="card" style="max-width: 800px; margin: 0 auto;">
    <h3 style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 10px;">Customer Reviews</h3>
    
    <?php if ($reviews_result->num_rows > 0): ?>
        <?php while($review = $reviews_result->fetch_assoc()): ?>
            <div style="margin-bottom: 15px; padding: 10px; background-color: #f9f9f9; border-radius: 4px;">
                <p style="margin-bottom: 5px;"><strong><?php echo $review['name']; ?></strong> 
                    <span style="color: #f39c12;">(Rating: <?php echo $review['rating']; ?>/5)</span>
                </p>
                <p style="color: #555; font-size: 14px;"><?php echo $review['comment']; ?></p>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p style="color: #777;">No reviews yet. Be the first to review!</p>
    <?php endif; ?>

    <?php if (isset($_SESSION['user_id']) && $_SESSION['role'] == 'user'): ?>
        <form method="POST" action="" style="margin-top: 20px; border-top: 1px solid #eee; padding-top: 20px;">
            <h4>Leave a Review</h4>
            <div class="form-group" style="margin-top: 10px;">
                <label>Rating (1 to 5):</label>
                <select name="rating" required style="width: 100%; padding: 10px;">
                    <option value="5">5 - Excellent</option>
                    <option value="4">4 - Very Good</option>
                    <option value="3">3 - Average</option>
                    <option value="2">2 - Poor</option>
                    <option value="1">1 - Terrible</option>
                </select>
            </div>
            <div class="form-group">
                <label>Comment:</label>
                <textarea name="comment" rows="3" required style="width: 100%; padding: 10px; border: 1px solid #ccc;"></textarea>
            </div>
            <button type="submit" name="submit_review" class="btn">Submit Review</button>
        </form>
    <?php elseif(!isset($_SESSION['user_id'])): ?>
        <p style="margin-top: 20px; color: #007BFF;"><a href="login.php">Login</a> to leave a review.</p>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>