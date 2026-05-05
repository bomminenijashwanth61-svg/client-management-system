<?php
include 'config.php';
$result = $conn->query("SELECT * FROM meetings ORDER BY meeting_date ASC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Meetings</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
            background: #f4f6f9;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            max-width: 900px;
            margin: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #667eea;
            color: white;
            padding: 12px;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        tr:hover {
            background: #f1f1f1;
        }

        /* Status Badge */
        .badge {
            padding: 5px 10px;
            border-radius: 8px;
            color: white;
            font-size: 12px;
        }

        .today {
            background: green;
        }

        .upcoming {
            background: orange;
        }

        .past {
            background: gray;
        }
    </style>
</head>

<body>

<h2>📅 Upcoming Meetings</h2>

<div class="table-container">

<table>
<tr>
    <th>Client</th>
    <th>Date</th>
    <th>Time</th>
    <th>Purpose</th>
    <th>Status</th>
</tr>

<?php 
while($row = $result->fetch_assoc()) {

    $today = date("Y-m-d");

    if($row['meeting_date'] == $today){
        $status = "<span class='badge today'>Today</span>";
    } elseif($row['meeting_date'] > $today){
        $status = "<span class='badge upcoming'>Upcoming</span>";
    } else {
        $status = "<span class='badge past'>Past</span>";
    }
?>

<tr>
    <td><?php echo $row['client_name']; ?></td>
    <td><?php echo $row['meeting_date']; ?></td>
    <td><?php echo $row['meeting_time']; ?></td>
    <td><?php echo $row['purpose']; ?></td>
    <td><?php echo $status; ?></td>
</tr>

<?php } ?>

</table>

</div>

</body>
</html>