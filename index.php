<?php
include 'includes/db.php';
include 'includes/header.php';

// Fetch Top Picks (Latest Approved)
$top_picks = $conn->query("SELECT * FROM listings WHERE status='approved' ORDER BY id DESC LIMIT 3");

// Fetch Most Booked (Count from bookings table)
$most_booked_query = "SELECT listings.*, COUNT(bookings.listing_id) as total_bookings 
                      FROM listings 
                      LEFT JOIN bookings ON listings.id = bookings.listing_id 
                      WHERE listings.status='approved' 
                      GROUP BY listings.id 
                      ORDER BY total_bookings DESC LIMIT 3";
$most_booked = $conn->query($most_booked_query);
?>

<div class="card" style="text-align: center; padding: 40px 20px; background-color: #fff; margin-bottom: 30px;">
    <h1 style="color: #333; margin-bottom: 15px;">Explore Pakistan with Smart Travel Assistant</h1>
    <p style="color: #666; margin-bottom: 25px; font-size: 18px;">Find the best deals on Hotels and Tour Packages all over the country.</p>
    
    <div style="display: flex; justify-content: center; gap: 15px;">
        <a href="hotels.php" class="btn" style="font-size: 16px; padding: 12px 25px;">Search Hotels</a>
        <a href="tours.php" class="btn" style="font-size: 16px; padding: 12px 25px; background-color: #007BFF;">Search Tours</a>
    </div>
</div>

<h2 style="margin-bottom: 20px; color: #333;">Top Picks</h2>
<div style="display: flex; flex-wrap: wrap; gap: 20px; margin-bottom: 40px;">
    <?php if ($top_picks->num_rows > 0) { while ($row = $top_picks->fetch_assoc()): ?>
        <div class="card" style="flex: 1 1 calc(33% - 20px); min-width: 250px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <h3 style="color: #007BFF; font-size: 18px;"><?php echo $row['title']; ?></h3>
                <span style="background-color: #eee; padding: 3px 8px; border-radius: 4px; font-size: 12px; text-transform: capitalize;"><?php echo $row['type']; ?></span>
            </div>
            <p style="color: #666; margin: 5px 0;"><strong>City:</strong> <?php echo $row['city']; ?></p>
            <p style="color: #28a745; font-size: 18px; font-weight: bold; margin-bottom: 10px;">
                <?php echo $row['price']; ?> PKR 
                <?php if($row['discount'] > 0) echo "<span style='color:red; font-size:14px;'>(-".$row['discount']."% OFF)</span>"; ?>
            </p>
            <p style="margin-bottom: 15px; color: #555; font-size: 14px;"><?php echo substr($row['description'], 0, 80); ?>...</p>
            <a href="details.php?id=<?php echo $row['id']; ?>" class="btn" style="display: block; text-align: center; text-decoration: none; background-color: #17a2b8;">View Details</a>
        </div>
    <?php endwhile; } else { echo "<p>No top picks available right now.</p>"; } ?>
</div>

<h2 style="margin-bottom: 20px; color: #333;">Most Booked</h2>
<div style="display: flex; flex-wrap: wrap; gap: 20px;">
    <?php if ($most_booked->num_rows > 0) { while ($row = $most_booked->fetch_assoc()): ?>
        <div class="card" style="flex: 1 1 calc(33% - 20px); min-width: 250px;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                <h3 style="color: #007BFF; font-size: 18px;"><?php echo $row['title']; ?></h3>
                <span style="background-color: #eee; padding: 3px 8px; border-radius: 4px; font-size: 12px; text-transform: capitalize;"><?php echo $row['type']; ?></span>
            </div>
            <p style="color: #666; margin: 5px 0;"><strong>City:</strong> <?php echo $row['city']; ?></p>
            <p style="color: #28a745; font-size: 18px; font-weight: bold; margin-bottom: 10px;">
                <?php echo $row['price']; ?> PKR
            </p>
            <p style="margin-bottom: 15px; color: #555; font-size: 14px;"><?php echo substr($row['description'], 0, 80); ?>...</p>
            <a href="details.php?id=<?php echo $row['id']; ?>" class="btn" style="display: block; text-align: center; text-decoration: none; background-color: #17a2b8;">View Details</a>
        </div>
    <?php endwhile; } else { echo "<p>No bookings data available right now.</p>"; } ?>
</div>

<?php include 'includes/footer.php'; ?>