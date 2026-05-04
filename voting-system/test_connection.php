<?php
include_once 'config/database.php';

$database = new Database();
$db = $database->getConnection();

if($db) {
    echo "✅ Successfully Connected to Database!";
    
    // Check if users exist
    $query = "SELECT COUNT(*) as total FROM users";
    $stmt = $db->query($query);
    $row = $stmt->fetch();
    echo "<br>👥 Total Users Found: " . $row['total'];
} else {
    echo "❌ Connection Failed.";
}
?>