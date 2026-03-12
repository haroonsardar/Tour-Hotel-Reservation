<?php
include 'includes/db.php';
include 'includes/header.php';

// Advanced Filter Logic
$search_query = "";
if (isset($_GET['city']) && !empty($_GET['city'])) {
    $city = mysqli_real_escape_string($conn, $_GET['city']);
    $search_query .= " AND city LIKE '%$city%'";
}
if (isset($_GET['min_price']) && !empty($_GET['min_price'])) {
    $min_price = $_GET['min_price'];
    $search_query .= " AND price >= '$min_price'";
}
if (isset($_GET['max_price']) && !empty($_GET['max_price'])) {
    $max_price = $_GET['max_price'];
    $search_query .= " AND price <= '$max_price'";
}
if (isset($_GET['duration']) && !empty($_GET['duration'])) {
    $duration = $_GET['duration'];
    $search_query .= " AND duration <= '$duration'"; // Find tours up to this duration
}

// Fetch filtered approved tours
$sql = "SELECT * FROM listings WHERE type='tour' AND status='approved'" . $search_query . " ORDER BY id DESC";
$tours = $conn->query($sql);
?>

<div class="card" style="margin-bottom: 20px;">
    <h2>Find Your Perfect Tour Package</h2>
    <form method="GET" action="tours.php" style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px; align-items: center;">
        
        <div style="flex: 2; position: relative;">
            <input type="text" name="city" id="citySearch" placeholder="Destination (e.g. Hunza, Skardu)" value="<?php echo isset($_GET['city']) ? $_GET['city'] : ''; ?>" autocomplete="off" onkeyup="fetchCities(this.value)">
            <div id="citySuggestions" style="position: absolute; top: 100%; left: 0; right: 0; background: #fff; z-index: 1000; box-shadow: 0 4px 8px rgba(0,0,0,0.1); border-radius: 4px; display: none;"></div>
        </div>
        
        <input type="number" name="min_price" placeholder="Min Price" value="<?php echo isset($_GET['min_price']) ? $_GET['min_price'] : ''; ?>" style="flex: 1;">
        <input type="number" name="max_price" placeholder="Max Price" value="<?php echo isset($_GET['max_price']) ? $_GET['max_price'] : ''; ?>" style="flex: 1;">
        <input type="number" name="duration" placeholder="Max Days" value="<?php echo isset($_GET['duration']) ? $_GET['duration'] : ''; ?>" style="flex: 1;" title="Maximum duration in days">
        
        <button type="submit" class="btn" style="flex: 1;">Apply Filters</button>
        <a href="tours.php" class="btn" style="background-color: #ccc; color: #333; text-decoration: none; text-align: center;">Clear</a>
    </form>
</div>

<div style="display: flex; flex-wrap: wrap; gap: 20px;">
    <?php if ($tours->num_rows > 0) { while ($row = $tours->fetch_assoc()): ?>
        <div class="card" style="flex: 1 1 calc(33% - 20px); min-width: 250px;">
            <h3 style="color: #007BFF;"><?php echo $row['title']; ?></h3>
            <p style="color: #666; margin: 5px 0;"><strong>Destination:</strong> <?php echo $row['city']; ?></p>
            <p style="color: #666; margin: 5px 0;"><strong>Duration:</strong> <?php echo $row['duration']; ?> Days</p>
            <p style="color: #28a745; font-size: 18px; font-weight: bold; margin-bottom: 10px;">
                <?php echo $row['price']; ?> PKR
                <?php if($row['discount'] > 0) echo "<span style='color:red; font-size:14px;'>(-".$row['discount']."% OFF)</span>"; ?>
            </p>
            <p style="margin-bottom: 15px; color: #555;"><?php echo substr($row['description'], 0, 100); ?>...</p>
            <div style="display: flex; gap: 10px;">
                <a href="details.php?id=<?php echo $row['id']; ?>" class="btn" style="flex: 1; text-align: center; text-decoration: none; background-color: #17a2b8;">View Details</a>
                <a href="book_now.php?id=<?php echo $row['id']; ?>" class="btn" style="flex: 1; text-align: center; text-decoration: none;">Book Now</a>
            </div>
        </div>
    <?php endwhile; } else { echo "<p style='width:100%; text-align:center;'>No tours found matching your filters.</p>"; } ?>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    function fetchCities(query) {
        if(query.length > 1) {
            $.ajax({
                url: "fetch_cities.php",
                method: "POST",
                data: {query: query},
                success: function(data) {
                    $('#citySuggestions').fadeIn();
                    $('#citySuggestions').html(data);
                }
            });
        } else {
            $('#citySuggestions').fadeOut();
        }
    }
    function selectCity(city) {
        $('#citySearch').val(city);
        $('#citySuggestions').fadeOut();
    }
    $(document).click(function() { $('#citySuggestions').fadeOut(); });
</script>

<?php include 'includes/footer.php'; ?>