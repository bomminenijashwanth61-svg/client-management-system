<?php
session_start();
include 'config.php';

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM users WHERE email='$email' AND password='$password'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $_SESSION['user'] = $email;
    header("Location: dashboard.php");
} else {
    header("Location: login.php?error=1");
}
?>
<?php
include 'config.php';
$res = $conn->query("SELECT COUNT(*) as total FROM clients");
$row = $res->fetch_assoc();
echo $row['total'];
?>