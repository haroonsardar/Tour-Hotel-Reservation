<?php
include 'includes/db.php';

if (isset($_POST['query'])) {
    $search = mysqli_real_escape_string($conn, $_POST['query']);
    $query = "SELECT DISTINCT city FROM listings WHERE city LIKE '%$search%' AND status='approved' LIMIT 5";
    $result = $conn->query($query);
    
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<div class='suggestion-item' style='padding: 10px; border-bottom: 1px solid #eee; cursor: pointer;' onclick='selectCity(\"".$row['city']."\")'>" . $row['city'] . "</div>";
        }
    } else {
        echo "<div style='padding: 10px; color: #777;'>No matching city found</div>";
    }
}
?>