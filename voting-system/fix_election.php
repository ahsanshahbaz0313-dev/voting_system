<?php
require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

// Activate election ID 8 and ensure dates are valid
$stmt = $db->prepare("UPDATE elections SET status = 'active', end_date = DATE_ADD(NOW(), INTERVAL 24 HOUR) WHERE id = 8");
if ($stmt->execute()) {
    echo "Election ID 8 activated and extended for 24 hours.\n";
} else {
    echo "Failed to update election.\n";
}
?>
