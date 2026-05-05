<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
}

// Total Clients
$res = $conn->query("SELECT COUNT(*) as total FROM clients");
$totalClients = $res->fetch_assoc()['total'];

// Recent Clients
$recent = $conn->query("SELECT * FROM clients ORDER BY client_id DESC LIMIT 5");
?>
<?php
include 'config.php';

$today = date("Y-m-d");
$res = $conn->query("SELECT * FROM meetings WHERE meeting_date='$today'");
?>
<?php if($res->num_rows > 0) { ?>
<div class="alert-box">
    🔔 You have <?php echo $res->num_rows; ?> meeting(s) today!
</div>
<?php } ?>

<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    display: flex;
    background: #f4f6f9;
}

/* Sidebar */
.sidebar {
    width: 230px;
    height: 100vh;
    background: linear-gradient(135deg, #667eea, #764ba2);
    color: white;
    padding: 20px;
}

.sidebar h2 {
    text-align: center;
}

.sidebar a {
    display: block;
    color: white;
    text-decoration: none;
    padding: 10px;
    margin: 10px 0;
    border-radius: 8px;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.2);
}

/* Main */
.main {
    flex: 1;
    padding: 20px;
}

/* Header */
.header {
    background: white;
    padding: 15px;
    border-radius: 10px;
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
}

/* Cards */
.cards {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}

.card {
    flex: 1;
    background: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 5px 10px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

/* Table */
table {
    width: 100%;
    background: white;
    border-collapse: collapse;
    border-radius: 10px;
    overflow: hidden;
}

th, td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

th {
    background: #667eea;
    color: white;
}

/* Search */
.search-box {
    margin-bottom: 15px;
}

.search-box input {
    padding: 10px;
    width: 250px;
    border-radius: 8px;
    border: 1px solid #ccc;
}
</style>
</head>

<body>

<!-- Sidebar -->
<div class="sidebar">
    <h2>🚀 CMS</h2>
    <a href="dashboard.php">Dashboard</a>
    <a href="index.php">Add Client</a>
    <a href="view_clients.php">View Clients</a>
    <a href="schedule_meeting.php">Schedule Meeting</a>
<a href="view_meetings.php">Meetings</a>
    <a href="export.php">Export CSV</a>
    <a href="logout.php">Logout</a>
</div>

<!-- Main -->
<div class="main">

    <!-- Header -->
    <div class="header">
        <h2>Welcome, <?php echo $_SESSION['user']; ?> 👋</h2>
        <span>📅 <?php echo date("d M Y"); ?></span>
    </div>

    <!-- Cards -->
    <div class="cards">
        <div class="card">
            <h3>Total Clients</h3>
            <h1><?php echo $totalClients; ?></h1>
        </div>

        <div class="card">
            <h3>System Status</h3>
            <h1 style="color:green;">Active</h1>
        </div>

        <div class="card">
            <h3>Logged User</h3>
            <h1><?php echo $_SESSION['user']; ?></h1>
        </div>
    </div>

    <!-- Search -->
    <div class="search-box">
        <input type="text" id="search" placeholder="Search client...">
    </div>

    <!-- Recent Clients -->
    <h3>Recent Clients</h3>

    <table id="clientTable">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Email</th>
        </tr>

        <?php while($row = $recent->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['client_id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['phone']; ?></td>
            <td><?php echo $row['email']; ?></td>
        </tr>
        <?php } ?>
    </table>

</div>

<!-- jQuery Search -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$("#search").on("keyup", function() {
    var value = $(this).val().toLowerCase();
    $("#clientTable tr").filter(function() {
        $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1)
    });
});
</script>
<script>
    var totalClients = <?php echo $totalClients; ?>;
</script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="dashboard.js"></script>
</body>
</html>