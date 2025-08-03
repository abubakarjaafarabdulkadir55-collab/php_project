<?php
$conn = new mysqli("localhost", "root", "", "allajibaba_db"); // change db name if needed
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
