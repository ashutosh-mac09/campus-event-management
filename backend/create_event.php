<?php
include 'db_connect.php';

$event_name = $_POST['event_name'];
$event_description = $_POST['event_description'];
$event_category = $_POST['event_category'];
$event_date = $_POST['event_date'];
$start_time = $_POST['start_time'];
$end_time = $_POST['end_time'];
$venue_id = $_POST['venue_id'];
$organizer_name = $_POST['organizer_name'];
$max_capacity = $_POST['max_capacity'];

$sql = "INSERT INTO events (event_name, event_description, event_category, event_date, start_time, end_time, venue_id, organizer_name, max_capacity)
VALUES ('$event_name','$event_description','$event_category','$event_date','$start_time','$end_time','$venue_id','$organizer_name','$max_capacity')";

if ($conn->query($sql) === TRUE) {
    echo "Event created successfully<br><br>";
    echo "<a href='../frontend/register_event.html'>Go to Register Event</a><br>";
    echo "<a href='../frontend/index.html'>Go to Home</a>";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>