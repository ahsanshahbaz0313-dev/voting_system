<?php
// voter/view_result.php
require_once '../includes/voter_header.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();
$election_id = $_GET['election_id'] ?? 0;

// Fetch Election Details
$elecStmt = $db->prepare("SELECT * FROM elections WHERE id = :eid");
$elecStmt->execute([':eid' => $election_id]);
$election = $elecStmt->fetch();

if (!$election) {
    if ($election_id != 0) {
        echo "<div class='alert alert-danger shadow-sm rounded-3 mb-4'><i class='fas fa-exclamation-circle me-2'></i> Election not found. Please select from the list below.</div>";
    }
    
    // Fetch all elections (active, closed, etc.) for the selection list
    $allElectionsStmt = $db->query("SELECT * FROM elections WHERE status IN ('active', 'closed') ORDER BY end_date DESC");
    $allElections = $allElectionsStmt->fetchAll();
    ?>
    <div class="row mb-4">
        <div class="col-md-12">
            <h2 class="fw-bold m-0 text-dark">Election Results Centre</h2>
            <p class="text-muted">Select an election to view detailed results and statistics.</p>
        </div>
    </div>
    
    <div class="row">
        <?php if (count($allElections) > 0): ?>
            <?php foreach($allElections as $e): 
                $is_ended = (date('Y-m-d H:i:s') > $e['end_date']);
                $status_color = $is_ended ? 'success' : 'warning';
                $status_text = $is_ended ? 'Completed' : 'Live Now';
            ?>
            <div class="col-md-6 mb-4">
                <div class="pro-card card border-0 p-4 shadow-sm h-100">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge bg-<?php echo $status_color; ?> bg-opacity-10 text-<?php echo $status_color; ?> rounded-pill px-3"><?php echo $status_text; ?></span>
                        <small class="text-muted"><i class="far fa-calendar-alt me-1"></i> Ended: <?php echo date('M d, Y', strtotime($e['end_date'])); ?></small>
                    </div>
                    <h5 class="fw-bold text-dark mb-2"><?php echo htmlspecialchars($e['title']); ?></h5>
                    <p class="text-muted small mb-4 text-truncate-2"><?php echo htmlspecialchars($e['description']); ?></p>
                    <a href="view_result.php?election_id=<?php echo $e['id']; ?>" class="btn btn-primary w-100 rounded-pill py-2 fw-bold">
                        View Results <i class="fas fa-arrow-right ms-2"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5">
                <div class="text-muted opacity-25 mb-3">
                    <i class="fas fa-chart-bar fa-4x"></i>
                </div>
                <h5 class="text-muted">No election results available yet.</h5>
            </div>
        <?php endif; ?>
    </div>
    <?php
    require_once '../includes/footer.php';
    exit;
}

// Check if election is closed
$now = date('Y-m-d H:i:s');
$is_closed = ($now > $election['end_date']);

// Get Vote Counts
$resultQuery = "SELECT c.id, c.name, c.position, c.photo_path, COUNT(v.id) as vote_count 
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

// Find Winner
$winner = !empty($results) ? $results[0] : null;
?>

<h2>Election Results</h2>
<a href="index.php" class="btn btn-secondary mb-3">Back to Dashboard</a>

<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h4><?php echo htmlspecialchars($election['title']); ?></h4>
        <small><?php echo htmlspecialchars($election['description']); ?></small>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <p><strong>Start Date:</strong> <?php echo date('M d, Y h:i A', strtotime($election['start_date'])); ?></p>
            </div>
            <div class="col-md-6">
                <p><strong>End Date:</strong> <?php echo date('M d, Y h:i A', strtotime($election['end_date'])); ?></p>
            </div>
        </div>
        
        <div class="alert alert-info">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Total Votes Cast:</strong> <?php echo $total_votes; ?>
            <?php if($is_closed): ?>
                <span class="badge bg-success ms-2">Election Closed</span>
            <?php else: ?>
                <span class="badge bg-warning ms-2">Election Ongoing</span>
            <?php endif; ?>
        </div>

        <?php if($winner && $is_closed): ?>
        <div class="alert alert-success text-center">
            <h4>🏆 Winner: <?php echo htmlspecialchars($winner['name']); ?></h4>
            <p>Position: <?php echo htmlspecialchars($winner['position']); ?></p>
        </div>
        <?php endif; ?>

        <h5 class="mt-4">Candidate Results:</h5>
        <div class="row">
            <?php foreach ($results as $r): 
                $percentage = ($total_votes > 0) ? round(($r['vote_count'] / $total_votes) * 100, 2) : 0;
                $is_winner = ($r['id'] == $winner['id']) && $is_closed;
            ?>
            <div class="col-md-4 mb-3">
                <div class="card h-100 <?php echo $is_winner ? 'border-success border-2' : ''; ?>">
                    <div class="card-body text-center">
                        <?php if($r['photo_path']): ?>
                            <img src="../<?php echo $r['photo_path']; ?>" class="rounded-circle mb-3" 
                                 style="width: 100px; height: 100px; object-fit: cover;">
                        <?php else: ?>
                            <div class="bg-secondary rounded-circle mb-3 d-inline-flex" 
                                 style="width: 100px; height: 100px; align-items: center; justify-content: center; color: white;">
                                <i class="fas fa-user fa-3x"></i>
                            </div>
                        <?php endif; ?>
                        
                        <?php if($is_winner): ?>
                            <span class="badge bg-success mb-2">🏆 Winner</span>
                        <?php endif; ?>
                        
                        <h5><?php echo htmlspecialchars($r['name']); ?></h5>
                        <p class="text-muted"><?php echo htmlspecialchars($r['position']); ?></p>
                        <h3 class="text-primary"><?php echo $r['vote_count']; ?> Votes</h3>
                        
                        <div class="progress mt-2" style="height: 25px;">
                            <div class="progress-bar <?php echo $is_winner ? 'bg-success' : 'bg-primary'; ?>" 
                                 role="progressbar" style="width: <?php echo $percentage; ?>%">
                                <?php echo $percentage; ?>%
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if(!$is_closed): ?>
        <div class="alert alert-warning mt-3">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Results are preliminary. Final results will be announced after the election closes.
        </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>