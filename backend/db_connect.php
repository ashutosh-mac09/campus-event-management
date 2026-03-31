<?php
$conn = new mysqli("localhost", "root", "Ojul09396", "campus_event_management");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>