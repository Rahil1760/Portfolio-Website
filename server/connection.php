<?php
function connectDB() {
    $conn = new mysqli("localhost", "root", "", "kelly_adams");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}
?>

