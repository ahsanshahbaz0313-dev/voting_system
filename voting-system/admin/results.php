<?php
// admin/results.php
require_once '../includes/header.php';
require_once '../config/database.php';

if (!has_permission('manage_elections.php')) {
    echo "<h1>Access Denied</h1>"; require_once '../includes/footer.php'; exit;
}

$database = new Database();
$db = $database->getConnection();
$election_id = $_GET['election_id'] ?? 0;

$elecStmt = $db->prepare("SELECT * FROM elections WHERE id = :eid");
$elecStmt->execute([':eid'=>$election_id]);
$election = $elecStmt->fetch();

if (!$election) {
    if ($election_id != 0) {
        echo "<div class='alert alert-danger'>Election not found. Please select from the list below.</div>";
    }
    
    $allElectionsStmt = $db->query("SELECT * FROM elections ORDER BY created_at DESC");
    $allElections = $allElectionsStmt->fetchAll();
    ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Select Election to View Results</h2>
        <a href="manage_elections.php" class="btn btn-secondary btn-sm">Manage Elections</a>
    </div>
    
    <?php if (count($allElections) > 0): ?>
        <div class="list-group mt-3 mb-4 shadow-sm">
            <?php foreach($allElections as $e): ?>
                <a href="results.php?election_id=<?php echo $e['id']; ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1"><?php echo htmlspecialchars($e['title']); ?></h5>
                        <small class="text-muted">
                            <i class="far fa-calendar-alt me-1"></i>
                            <?php echo date('M d, Y', strtotime($e['start_date'])); ?> - <?php echo date('M d, Y', strtotime($e['end_date'])); ?>
                        </small>
                    </div>
                    <span class="btn btn-sm btn-outline-success">View Results <i class="fas fa-chart-bar ms-1"></i></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class='alert alert-info'><i class="fas fa-info-circle me-2"></i>No elections available. Please create an election first.</div>
    <?php endif; ?>
    <?php
    require_once '../includes/footer.php';
    exit;
}

$resultQuery = "SELECT c.name, c.position, c.party, COUNT(v.id) as vote_count 
                FROM candidates c 
                LEFT JOIN votes v ON c.id = v.candidate_id 
                WHERE c.election_id = :eid 
                GROUP BY c.id 
                ORDER BY vote_count DESC";
$stmt = $db->prepare($resultQuery);
$stmt->execute([':eid'=>$election_id]);
$results = $stmt->fetchAll();

$totalVotesStmt = $db->prepare("SELECT COUNT(*) as total FROM votes WHERE election_id = :eid");
$totalVotesStmt->execute([':eid'=>$election_id]);
$total_votes = $totalVotesStmt->fetch()['total'];

// Prepare Chart Data
$labels = [];
$data = [];
$colors = ['#007bff', '#28a745', '#dc3545', '#ffc107', '#17a2b8', '#6610f2'];
foreach ($results as $r) {
    $labels[] = $r['name'];
    $data[] = $r['vote_count'];
}
?>

<h2>Election Results: <?php echo htmlspecialchars($election['title']); ?></h2>
<div class="mb-3">
    <a href="manage_elections.php" class="btn btn-secondary">Back</a>
    <a href="print_results.php?election_id=<?php echo $election_id; ?>" class="btn btn-dark" target="_blank">
        <i class="fas fa-print me-2"></i>Print
    </a>
    <a href="../actions/export_results.php?election_id=<?php echo $election_id; ?>" class="btn btn-success">
        <i class="fas fa-file-csv me-2"></i>Export CSV
    </a>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Vote Distribution Chart</div>
            <div class="card-body">
                <canvas id="voteChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Statistics</div>
            <div class="card-body">
                <h4>Total Votes Cast: <?php echo $total_votes; ?></h4>
                <hr>
                <table class="table">
                    <thead><tr><th>Candidate</th><th>Party</th><th>Votes</th><th>%</th></tr></thead>
                    <tbody>
                        <?php foreach ($results as $r): 
                            $percentage = ($total_votes > 0) ? round(($r['vote_count'] / $total_votes) * 100, 2) : 0;
                        ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r['name']); ?></td>
                            <td><?php echo htmlspecialchars($r['party']); ?></td>
                            <td><?php echo $r['vote_count']; ?></td>
                            <td><?php echo $percentage; ?>%</td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('voteChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'Votes',
            data: <?php echo json_encode($data); ?>,
            backgroundColor: <?php echo json_encode($colors); ?>,
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>