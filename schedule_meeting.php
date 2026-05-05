<?php
include 'config.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Schedule Meeting</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #667eea, #764ba2);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 350px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: none;
            background: #f1f1f1;
            outline: none;
        }

        input:focus, textarea:focus {
            background: #e0e0e0;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 8px;
            background: #667eea;
            color: white;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #5a67d8;
        }

        .icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

    </style>
</head>

<body>

<div class="container">

    <div class="icon">📅</div>

    <h2>Schedule Meeting</h2>

    <form action="save_meeting.php" method="POST">
        
        <input type="text" name="client_name" placeholder="Client Name" required>

        <input type="date" name="meeting_date" required>

        <input type="time" name="meeting_time" required>

        <textarea name="purpose" placeholder="Meeting Purpose"></textarea>

        <button type="submit">Schedule</button>
    </form>

</div>

</body>
</html>