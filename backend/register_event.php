<?php
include 'db_connect.php';

$student_id = $_POST['student_id'];
$event_id = $_POST['event_id'];

$sql = "INSERT INTO registrations (student_id, event_id) VALUES ('$student_id','$event_id')";

if ($conn->query($sql) === TRUE) {
    echo "Student registered successfully";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>