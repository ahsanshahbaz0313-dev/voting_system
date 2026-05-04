<?php
// actions/export_results.php
session_start();
require_once '../config/database.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    die("Unauthorized");
}

$election_id = $_GET['election_id'] ?? 0;
$database = new Database();
$db = $database->getConnection();

// Fetch Election Title
$elecStmt = $db->prepare("SELECT title FROM elections WHERE id = :eid");
$elecStmt->execute([':eid' => $election_id]);
$election = $elecStmt->fetch();
$filename = "Results_" . preg_replace('/[^A-Za-z0-9]/', '_', $election['title']) . ".csv";

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');
fputcsv($output, ['Rank', 'Candidate Name', 'Position', 'Votes', 'Percentage']);

// Get Results
$resultQuery = "SELECT c.name, c.position, COUNT(v.id) as vote_count 
                FROM candidates c 
                LEFT JOIN votes v ON c.id = v.candidate_id 
                WHERE c.election_id = :eid 
                GROUP BY c.id 
                ORDER BY vote_count DESC";
$stmt = $db->prepare($resultQuery);
$stmt->execute([':eid' => $election_id]);
$results = $stmt->fetchAll();

// Total Votes
$totalVotesStmt = $db->prepare("SELECT COUNT(*) as total FROM votes WHERE election_id = :eid");
$totalVotesStmt->execute([':eid' => $election_id]);
$total_votes = $totalVotesStmt->fetch()['total'];

$rank = 1;
foreach ($results as $r) {
    $percentage = ($total_votes > 0) ? round(($r['vote_count'] / $total_votes) * 100, 2) : 0;
    fputcsv($output, [$rank++, $r['name'], $r['position'], $r['vote_count'], $percentage . '%']);
}

fclose($output);
exit;
?>