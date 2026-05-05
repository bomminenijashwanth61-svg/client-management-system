<?php if(isset($_GET['success'])) { ?>
<div class="toast">✅ Client Added Successfully!</div>
<?php } ?>
<?php
session_start();

if (!isset($_SESSION['user'])) {
   header("Location: view_clients.php?success=1");
}

include 'config.php';

$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$company = $_POST['company'];

$sql = "INSERT INTO clients (name, phone, email, company)
        VALUES ('$name', '$phone', '$email', '$company')";

if ($conn->query($sql)) {
?>
<!DOCTYPE html>
<html>
<head>
    <title>Success</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: white;
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
        }

        .icon {
            font-size: 50px;
            color: green;
        }

        h2 {
            margin: 15px 0;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 8px;
        }

        a:hover {
            background: #5a67d8;
        }
    </style>
</head>

<body>

<div class="box">
    <div class="icon">✅</div>
    <h2>Client Added Successfully!</h2>

    <a href="view_clients.php">Go to Clients</a>
</div>

<script>
    setTimeout(() => {
        window.location.href = "view_clients.php";
    }, 2000);
</script>

</body>
</html>

<?php
} else {
    echo "Error: " . $conn->error;
}
?>