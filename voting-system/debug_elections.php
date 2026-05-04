<?php
require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

$res = $db->query("SELECT NOW() as mysql_now")->fetch();
echo "MySQL NOW(): " . $res['mysql_now'] . "\n";
echo "PHP date(): " . date('Y-m-d H:i:s') . "\n";

$voter_id = 1; // Assuming admin is 1 or something
$query = "SELECT id, title, status, start_date, end_date FROM elections WHERE status = 'active' AND NOW() BETWEEN start_date AND end_date";
$stmt = $db->query($query);
$elections = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "\nVisible Elections for Voter:\n";
if (empty($elections)) {
    echo "None.\n";
} else {
    foreach ($elections as $e) {
        echo "- ID: {$e['id']}, Title: {$e['title']}\n";
    }
}
?>
