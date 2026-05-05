<div style="background:#007bff; padding:15px; color:white;">
    <h3>Client Management System</h3>
    <a href="view_clients.php" style="color:white;">View Clients</a> |
    <a href="logout.php" style="color:white;">Logout</a>
</div>
<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Client Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Add Client</h2>

<form action="add_client.php" method="POST">
    <input type="text" name="name" placeholder="Name"><br><br>
    <input type="text" name="phone" placeholder="Phone"><br><br>
    <input type="email" name="email" placeholder="Email"><br><br>
    <input type="text" name="company" placeholder="Company"><br><br>

    <button type="submit">Add Client</button>
   <a href="logout.php">Logout</a>
   <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</form>
<br><a href="view_clients.php">View Clients</a>
<script>
$(document).ready(function(){

    $("form").submit(function(e){

        let name = $("input[name='name']").val();
        let phone = $("input[name='phone']").val();
        let email = $("input[name='email']").val();

        if(name == "" || phone == "" || email == ""){
            alert("All fields are required!");
            e.preventDefault();
        }

        if(phone.length != 10){
            alert("Phone must be 10 digits!");
            e.preventDefault();
        }

    });

});
</script>
</body>
</html>