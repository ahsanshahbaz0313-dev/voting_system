<?php
// voter/my_elections.php
require_once '../includes/voter_header.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];

// Fetch User's Created Elections
$query = "SELECT * FROM elections WHERE created_by = :uid ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute([':uid' => $user_id]);
$elections = $stmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0 text-dark"><i class="fas fa-tasks text-primary me-2"></i>My Elections</h2>
    <a href="create_election.php" class="btn btn-primary btn-pro rounded-pill shadow-sm">
        <i class="fas fa-plus me-2"></i>Create New Election
    </a>
</div>

<div class="row">
    <?php if (count($elections) > 0): ?>
        <?php foreach ($elections as $elec): 
            // Determine status badge
            if ($elec['status'] == 'pending') {
                $badge_class = 'bg-warning text-dark';
                $icon = 'fa-clock';
                $status_text = 'Awaiting Approval';
            } elseif ($elec['status'] == 'active') {
                $badge_class = 'bg-success';
                $icon = 'fa-check-circle';
                $status_text = 'Approved & Active';
            } elseif ($elec['status'] == 'rejected') {
                $badge_class = 'bg-danger';
                $icon = 'fa-times-circle';
                $status_text = 'Rejected';
            } else {
                $badge_class = 'bg-secondary';
                $icon = 'fa-lock';
                $status_text = ucfirst($elec['status']);
            }
        ?>
        <div class="col-md-6 mb-4">
            <div class="pro-card card h-100 border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h4 class="fw-bold text-dark mb-0"><?php echo htmlspecialchars($elec['title']); ?></h4>
                        <span class="badge <?php echo $badge_class; ?> px-3 py-2 rounded-pill shadow-sm">
                            <i class="fas <?php echo $icon; ?> me-1"></i> <?php echo $status_text; ?>
                        </span>
                    </div>
                    
                    <p class="text-muted mb-4" style="min-height: 48px;">
                        <?php echo htmlspecialchars($elec['description']); ?>
                    </p>
                    
                    <div class="d-flex bg-light rounded-3 p-3 mb-4">
                        <div class="me-4">
                            <small class="d-block text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">Start Date</small>
                            <span class="fw-medium text-dark"><i class="far fa-calendar-check text-success me-1"></i> <?php echo date('M d, Y', strtotime($elec['start_date'])); ?></span>
                        </div>
                        <div>
                            <small class="d-block text-muted text-uppercase fw-bold" style="font-size: 0.7rem;">End Date</small>
                            <span class="fw-medium text-dark"><i class="far fa-calendar-times text-danger me-1"></i> <?php echo date('M d, Y', strtotime($elec['end_date'])); ?></span>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <?php if ($elec['status'] == 'active' || $elec['status'] == 'pending'): ?>
                            <a href="manage_my_candidates.php?election_id=<?php echo $elec['id']; ?>" class="btn btn-outline-primary btn-pro rounded-pill px-4">
                                <i class="fas fa-users me-1"></i> Manage Candidates
                            </a>
                        <?php endif; ?>
                        <?php if ($elec['status'] == 'active'): ?>
                            <a href="view_result.php?election_id=<?php echo $elec['id']; ?>" class="btn btn-success btn-pro rounded-pill px-4">
                                <i class="fas fa-chart-bar me-1"></i> Results
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12 text-center py-5">
            <div class="mb-4">
                <i class="fas fa-box-open fa-4x text-muted opacity-50"></i>
            </div>
            <h4 class="text-dark fw-bold">You haven't hosted any elections yet.</h4>
            <p class="text-muted">Create your first election and invite others to vote!</p>
            <a href="create_election.php" class="btn btn-primary btn-lg rounded-pill shadow mt-2 px-5">Get Started</a>
        </div>
    <?php endif; ?>
</div>

</div> <!-- Close container-fluid from header -->
</div> <!-- Close content from header -->
</div> <!-- Close d-flex from header -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
