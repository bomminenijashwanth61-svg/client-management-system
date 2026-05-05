<?php
include 'config.php';

$result = $conn->query("SELECT * FROM clients");
?>
<h2>Clients</h2>

<input type="text" id="search" placeholder="Search clients..." style="padding:10px;width:250px;">

<br><br>

<?php while($row = $result->fetch_assoc()) { ?>

<div style="background:white;padding:15px;border-radius:10px;margin-bottom:10px;box-shadow:0 2px 5px rgba(0,0,0,0.1);">

    <strong><?php echo $row['name']; ?></strong><br>

    📧 <?php echo $row['email']; ?><br>
    📞 <?php echo $row['phone']; ?><br>

    <!-- STATUS -->
    <span style="padding:5px 10px;border-radius:8px;
        background:
        <?php echo $row['status']=='active' ? 'green' : ($row['status']=='inactive' ? 'gray' : 'orange'); ?>;
        color:white;">
        <?php echo $row['status']; ?>
    </span>

    <br><br>

    <a href="edit_client.php?id=<?php echo $row['client_id']; ?>">Edit</a> |
    <a href="delete_client.php?id=<?php echo $row['client_id']; ?>">Delete</a>

</div>

<?php } ?>