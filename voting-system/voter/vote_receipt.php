<?php
// voter/vote_receipt.php
require_once '../includes/voter_header.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();
$voter_id = $_SESSION['user_id'];

// Check for recent vote success
$recent_receipt = null;
if (isset($_SESSION['vote_receipt'])) {
    $recent_receipt = $_SESSION['vote_receipt'];
    unset($_SESSION['vote_receipt']);
}

// Fetch all votes for this voter
$query = "SELECT v.*, e.title as election_title, c.name as candidate_name, c.position 
          FROM votes v 
          JOIN elections e ON v.election_id = e.id 
          JOIN candidates c ON v.candidate_id = c.id 
          WHERE v.voter_id = :vid 
          ORDER BY v.id DESC";
$stmt = $db->prepare($query);
$stmt->execute([':vid' => $voter_id]);
$all_receipts = $stmt->fetchAll();
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold m-0 text-dark">My Vote Receipts</h2>
        <p class="text-muted">A history of all votes you have cast in various elections.</p>
    </div>
</div>

<?php if ($recent_receipt): ?>
<div class="row justify-content-center mb-5">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm overflow-hidden" style="border-radius: 15px;">
            <div class="card-header bg-success text-white py-3 text-center">
                <h4 class="mb-0"><i class="fas fa-check-circle me-2"></i>Vote Submitted Successfully!</h4>
            </div>
            <div class="card-body p-4 text-center">
                <div class="bg-light rounded-4 p-4 mb-4 border border-dashed border-primary">
                    <h6 class="text-uppercase text-muted fw-bold mb-2" style="letter-spacing: 1px;">Official Reference ID</h6>
                    <h2 class="text-primary fw-bold mb-0"><?php echo htmlspecialchars($recent_receipt); ?></h2>
                </div>
                <p class="lead mb-4 text-dark">Thank you for participating! Your vote has been securely recorded and encrypted on our servers.</p>
                <div class="d-flex justify-content-center gap-2">
                    <button onclick="window.print()" class="btn btn-primary btn-pro px-4">
                        <i class="fas fa-print me-2"></i> Print This Receipt
                    </button>
                    <a href="index.php" class="btn btn-outline-secondary btn-pro px-4">
                        Back to Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<div class="pro-card card">
    <div class="pro-card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-history me-2 text-primary"></i> Receipt History</span>
        <span class="badge bg-primary rounded-pill"><?php echo count($all_receipts); ?> Total Votes</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light">
                    <tr>
                        <th class="ps-4">Election</th>
                        <th>Candidate</th>
                        <th>Position</th>
                        <th>Reference ID</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($all_receipts) > 0): ?>
                        <?php foreach ($all_receipts as $r): ?>
                        <tr>
                            <td class="ps-4">
                                <div class="fw-bold text-dark"><?php echo htmlspecialchars($r['election_title']); ?></div>
                                <small class="text-muted">ID: #<?php echo $r['election_id']; ?></small>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                        <i class="fas fa-user-check small"></i>
                                    </div>
                                    <span><?php echo htmlspecialchars($r['candidate_name']); ?></span>
                                </div>
                            </td>
                            <td><span class="badge bg-secondary bg-opacity-10 text-secondary"><?php echo htmlspecialchars($r['position']); ?></span></td>
                            <td><code><?php echo htmlspecialchars($r['vote_ref']); ?></code></td>
                            <td class="text-end pe-4">
                                <button class="btn btn-sm btn-outline-primary rounded-pill px-3" onclick="alert('Reference: <?php echo $r['vote_ref']; ?>\nElection: <?php echo addslashes($r['election_title']); ?>\nCandidate: <?php echo addslashes($r['candidate_name']); ?>')">
                                    <i class="fas fa-eye"></i> Details
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted opacity-25 mb-3">
                                    <i class="fas fa-receipt fa-4x"></i>
                                </div>
                                <h5 class="text-muted">No vote receipts found.</h5>
                                <p class="small text-muted">Once you cast a vote, your receipts will appear here.</p>
                                <a href="index.php" class="btn btn-primary btn-sm mt-2">Go to Voting Arena</a>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>