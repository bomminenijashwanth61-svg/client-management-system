<?php
include 'config.php';

$name = $_POST['name'];
$email = $_POST['email'];
$password = $_POST['password'];

$sql = "INSERT INTO users (name, email, password)
        VALUES ('$name', '$email', '$password')";

if ($conn->query($sql)) {
    header("Location: login.php?success=1");
} else {
    echo "Error: " . $conn->error;
}
?>