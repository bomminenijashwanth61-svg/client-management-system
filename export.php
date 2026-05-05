<?php
include 'config.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment;filename=clients.csv');

$output = fopen("php://output", "w");

// Column headers
fputcsv($output, ['ID', 'Name', 'Phone', 'Email', 'Company']);

$result = $conn->query("SELECT * FROM clients");

while($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}

fclose($output);
?>