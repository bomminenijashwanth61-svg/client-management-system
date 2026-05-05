<?php
include 'config.php';

$client = $_POST['client_name'];
$date = $_POST['meeting_date'];
$time = $_POST['meeting_time'];
$purpose = $_POST['purpose'];

$sql = "INSERT INTO meetings (client_name, meeting_date, meeting_time, purpose)
        VALUES ('$client', '$date', '$time', '$purpose')";

if ($conn->query($sql)) {
    header("Location: view_meetings.php");
} else {
    echo "Error: " . $conn->error;
}
?>