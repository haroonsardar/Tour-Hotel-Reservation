<?php
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    die("Unauthorized access.");
}

if (!isset($_GET['id'])) {
    die("Invoice ID missing.");
}

$booking_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch detailed booking data
$query = "SELECT bookings.*, listings.title, listings.type, listings.city, listings.price, listings.discount, users.name as customer_name, users.email 
          FROM bookings 
          JOIN listings ON bookings.listing_id = listings.id 
          JOIN users ON bookings.user_id = users.id 
          WHERE bookings.id = '$booking_id' AND bookings.user_id = '$user_id' AND bookings.status = 'confirmed'";

$result = $conn->query($query);

if ($result->num_rows == 0) {
    die("Invoice not found or booking not confirmed.");
}

$data = $result->fetch_assoc();
$final_price = $data['price'] - ($data['price'] * ($data['discount'] / 100));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice #<?php echo $data['id']; ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 40px; background-color: #f5f5f5; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); background-color: #fff; }
        h1 { color: #333; text-align: center; }
        .header, .footer { text-align: center; color: #777; margin-bottom: 20px; }
        .details-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .details-table th, .details-table td { padding: 10px; border: 1px solid #ddd; text-align: left; }
        .details-table th { background-color: #f9f9f9; }
        .total { text-align: right; font-size: 20px; font-weight: bold; margin-top: 20px; color: #28a745; }
        @media print { body { background-color: #fff; padding: 0; } .print-btn { display: none; } }
    </style>
</head>
<body>
    <div class="invoice-box">
        <h1>Travel Assistant</h1>
        <div class="header">
            <p>Official Booking Invoice</p>
            <p>Date Generated: <?php echo date('Y-m-d H:i:s'); ?></p>
        </div>
        
        <table class="details-table">
            <tr>
                <th>Invoice Number</th>
                <td>INV-<?php echo 1000 + $data['id']; ?></td>
            </tr>
            <tr>
                <th>Customer Name</th>
                <td><?php echo $data['customer_name']; ?></td>
            </tr>
            <tr>
                <th>Email Address</th>
                <td><?php echo $data['email']; ?></td>
            </tr>
            <tr>
                <th>Booking For</th>
                <td><?php echo $data['title']; ?> (<?php echo ucfirst($data['type']); ?>)</td>
            </tr>
            <tr>
                <th>Destination/City</th>
                <td><?php echo $data['city']; ?></td>
            </tr>
            <tr>
                <th>Reservation Date</th>
                <td><?php echo $data['booking_date']; ?></td>
            </tr>
            <tr>
                <th>Status</th>
                <td style="color: green; font-weight: bold;">PAID & CONFIRMED</td>
            </tr>
        </table>
        
        <div class="total">
            Total Amount Paid: <?php echo number_format($final_price, 2); ?> PKR
        </div>
        
        <div class="footer" style="margin-top: 40px;">
            <p>Thank you for booking with Online Tour & Hotel Reservation System!</p>
            <button class="print-btn" onclick="window.print()" style="padding: 10px 20px; background: #007BFF; color: #fff; border: none; cursor: pointer; border-radius: 4px;">Print Invoice</button>
        </div>
    </div>
</body>
</html>