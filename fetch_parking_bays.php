<?php
require 'config.php';

// Fetch all parking bays
$stmt = $pdo->query("SELECT * FROM parking_bays");
$parking_bays = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($parking_bays);
?>
