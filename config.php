<?php
$conn = new mysqli("localhost", "root", "", "ragam_muhibbah");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>