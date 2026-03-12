<?php
session_start();
$host = "localhost";
$user = "root"; // Apna DB username likhein
$pass = "";     // Apna DB password likhein
$dbname = "tour_hotel_fyp";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>