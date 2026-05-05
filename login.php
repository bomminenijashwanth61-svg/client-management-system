<?php
$error = "";
if(isset($_GET['error'])){
    $error = "Invalid Email or Password!";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            height: 100vh;
            background: linear-gradient(135deg, #667eea, #764ba2);
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-container {
            background: white;
            padding: 40px;
            border-radius: 15px;
            width: 350px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: none;
            background: #f1f1f1;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        button:hover {
            background: #5a67d8;
        }

        .error {
            background: #ff4d4d;
            color: white;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .footer {
            margin-top: 10px;
            font-size: 12px;
        }
   .main-header {
    position: absolute;
    top: 40px;
    width: 100%;
    text-align: center;
    font-size: 34px;
    font-weight: bold;
    background: linear-gradient(90deg, #ffffff, #e0e7ff);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    letter-spacing: 2px;
}

    </style>
</head>

<body>

<div class="main-header">🚀 Client Management System</div>

<div class="login-container">
    <h2>Login 🔐</h2>

    <!-- ERROR MESSAGE -->
    <?php if($error != "") { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>
        <?php if(isset($_GET['success'])) { ?>
    <div style="background:green;color:white;padding:10px;border-radius:8px;">
        Account Created Successfully!
    </div>
<?php } ?> 

    <form id="loginForm" action="check_login.php" method="POST">
        <input type="email" name="email" placeholder="Enter Email">
        <input type="password" name="password" placeholder="Enter Password">
        <button type="submit">Login</button>
        <p style="margin-top:10px;">
    Don't have an account? 
    <a href="register.php" style="color:#667eea; font-weight:bold;">
        Create Account
    </a>
</p>
    </form>

    <div class="footer">Client Management System</div>
</div>

<script>
$("#loginForm").submit(function(e){
    let email = $("input[name='email']").val();
    let password = $("input[name='password']").val();

    if(email == "" || password == ""){
        alert("Please fill all fields!");
        e.preventDefault();
    }
});
</script>

</body>
</html>