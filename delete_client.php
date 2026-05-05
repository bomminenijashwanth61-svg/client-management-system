<?php
include 'config.php';

$id = $_GET['id'];

$sql = "DELETE FROM clients WHERE client_id = $id";

if ($conn->query($sql)) {
    header("Location: view_clients.php");
} else {
    echo "Error deleting record: " . $conn->error;
}
?>