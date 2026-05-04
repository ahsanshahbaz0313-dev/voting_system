<?php
// admin/print_results.php
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();
$election_id = $_GET['election_id'] ?? 0;

// Fetch Election Details
$elecStmt = $db->prepare("SELECT * FROM elections WHERE id = :eid");
$elecStmt->execute([':eid' => $election_id]);
$election = $elecStmt->fetch();

if (!$election) {
    die("Election not found");
}

// Get Vote Counts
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Election Results - <?php echo htmlspecialchars($election['title']); ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .header { text-align: center; border-bottom: 2px solid #333; padding-bottom: 20px; margin-bottom: 20px; }
        .title { font-size: 24px; font-weight: bold; margin: 10px 0; }
        .info { margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f4f4f4; }
        .total { font-weight: bold; font-size: 18px; margin-top: 20px; }
        .footer { margin-top: 40px; text-align: center; font-size: 12px; color: #666; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer;">🖨️ Print Results</button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer;">Close</button>
    </div>

    <div class="header">
        <div class="title">Dynamic Role-Based Online Voting System</div>
        <div class="title">Official Election Results</div>
    </div>

    <div class="info">
        <strong>Election:</strong> <?php echo htmlspecialchars($election['title']); ?><br>
        <strong>Description:</strong> <?php echo htmlspecialchars($election['description']); ?><br>
        <strong>Start Date:</strong> <?php echo date('M d, Y h:i A', strtotime($election['start_date'])); ?><br>
        <strong>End Date:</strong> <?php echo date('M d, Y h:i A', strtotime($election['end_date'])); ?><br>
        <strong>Report Generated:</strong> <?php echo date('M d, Y h:i A'); ?>
    </div>

    <div class="total">Total Votes Cast: <?php echo $total_votes; ?></div>

    <table>
        <thead>
            <tr>
                <th>Rank</th>
                <th>Candidate Name</th>
                <th>Position</th>
                <th>Votes Received</th>
                <th>Percentage</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $rank = 1;
            foreach ($results as $r): 
                $percentage = ($total_votes > 0) ? round(($r['vote_count'] / $total_votes) * 100, 2) : 0;
            ?>
            <tr>
                <td><?php echo $rank++; ?></td>
                <td><?php echo htmlspecialchars($r['name']); ?></td>
                <td><?php echo htmlspecialchars($r['position']); ?></td>
                <td><?php echo $r['vote_count']; ?></td>
                <td><?php echo $percentage; ?>%</td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        <p>This is an officially generated report from the Dynamic Role-Based Online Voting System.</p>
        <p>For verification, contact the system administrator.</p>
    </div>
</body>
</html>