<?php
require_once 'config/database.php';
$database = new Database();
$db = $database->getConnection();

$election_id = 8;
$stmt = $db->prepare("SELECT id, name, status FROM candidates WHERE election_id = :eid");
$stmt->execute([':eid' => $election_id]);
$candidates = $stmt->fetchAll();

echo "Candidates for Election 8:\n";
foreach ($candidates as $c) {
    echo "- ID: {$c['id']}, Name: {$c['name']}, Status: {$c['status']}\n";
}
?>
