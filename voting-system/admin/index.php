<?php
// admin/index.php
require_once '../includes/header.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

// Get Metrics
$userCount = $db->query("SELECT count(*) FROM users")->fetchColumn();
$electionCount = $db->query("SELECT count(*) FROM elections")->fetchColumn();
$voteCount = $db->query("SELECT count(*) FROM votes")->fetchColumn();
$pendingComplaints = $db->query("SELECT count(*) FROM complaints WHERE status='pending'")->fetchColumn();
$pendingElections = $db->query("SELECT count(*) FROM elections WHERE status='pending'")->fetchColumn();
$pendingCandidates = $db->query("SELECT count(*) FROM candidates WHERE status='pending'")->fetchColumn();

// Recent Activity Log
$recentActivity = $db->query("SELECT a.*, u.username FROM audit_logs a LEFT JOIN users u ON a.user_id = u.id ORDER BY a.created_at DESC LIMIT 5")->fetchAll();

// Active Elections
$activeElections = $db->query("SELECT * FROM elections WHERE status='active' AND NOW() BETWEEN start_date AND end_date LIMIT 4")->fetchAll();
?>

<!-- Custom Premium Dashboard Styling -->
<style>
    .stat-card {
        border-radius: 20px;
        border: none;
        padding: 25px;
        color: white;
        position: relative;
        overflow: hidden;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    .stat-card::after {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 100%;
        background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
    }
    .stat-card .icon-bg {
        position: absolute;
        bottom: -15px;
        right: -15px;
        font-size: 100px;
        opacity: 0.2;
        transform: rotate(-15deg);
        z-index: 0;
    }
    .stat-card > div { position: relative; z-index: 1; }
    
    .bg-gradient-primary { background: linear-gradient(135deg, #4f46e5 0%, #3b82f6 100%); }
    .bg-gradient-success { background: linear-gradient(135deg, #10b981 0%, #34d399 100%); }
    .bg-gradient-warning { background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%); }
    .bg-gradient-danger { background: linear-gradient(135deg, #ef4444 0%, #f87171 100%); }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0 text-dark">Dashboard Overview</h2>
    <span class="text-muted"><i class="far fa-clock me-1"></i> <?php echo date('l, F j, Y'); ?></span>
</div>

<!-- Alert for Pending Tasks -->
<?php if($pendingElections > 0 || $pendingComplaints > 0 || $pendingCandidates > 0): ?>
<div class="alert alert-warning border-0 bg-warning bg-opacity-10 text-dark shadow-sm rounded-3 mb-4 d-flex align-items-center">
    <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
        <i class="fas fa-bell"></i>
    </div>
    <div>
        <strong>Action Required:</strong> You have 
        <?php if($pendingElections > 0) echo "<a href='approve_elections.php?tab=elections' class='text-dark fw-bold text-decoration-underline'>$pendingElections pending election requests</a>" . ($pendingCandidates > 0 || $pendingComplaints > 0 ? ", " : "."); ?>
        <?php if($pendingCandidates > 0) echo "<a href='approve_elections.php?tab=candidates' class='text-dark fw-bold text-decoration-underline'>$pendingCandidates pending candidate nominations</a>" . ($pendingComplaints > 0 ? ", " : "."); ?>
        <?php if($pendingComplaints > 0) echo "and <a href='complaints.php' class='text-dark fw-bold text-decoration-underline'>$pendingComplaints pending complaints</a>."; ?>
    </div>
</div>
<?php endif; ?>

<!-- Stat Cards -->
<div class="row g-4 mb-5">
    <div class="col-xl-3 col-md-6">
        <div class="stat-card bg-gradient-primary shadow-sm">
            <i class="fas fa-users icon-bg"></i>
            <div>
                <h6 class="text-white-50 text-uppercase fw-bold mb-1">Total Users</h6>
                <h2 class="fw-bold mb-0"><?php echo number_format($userCount); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card bg-gradient-success shadow-sm">
            <i class="fas fa-vote-yea icon-bg"></i>
            <div>
                <h6 class="text-white-50 text-uppercase fw-bold mb-1">Total Votes Cast</h6>
                <h2 class="fw-bold mb-0"><?php echo number_format($voteCount); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card bg-gradient-warning shadow-sm">
            <i class="fas fa-poll-h icon-bg"></i>
            <div>
                <h6 class="text-white-50 text-uppercase fw-bold mb-1">Total Elections</h6>
                <h2 class="fw-bold mb-0"><?php echo number_format($electionCount); ?></h2>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="stat-card bg-gradient-danger shadow-sm">
            <i class="fas fa-exclamation-circle icon-bg"></i>
            <div>
                <h6 class="text-white-50 text-uppercase fw-bold mb-1">Pending Support</h6>
                <h2 class="fw-bold mb-0"><?php echo number_format($pendingComplaints); ?></h2>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Active Elections -->
    <div class="col-lg-8">
        <div class="pro-card p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="fw-bold m-0 text-dark">Currently Active Elections</h5>
                <a href="manage_elections.php" class="btn btn-sm btn-light rounded-pill px-3 shadow-sm text-primary fw-bold">View All</a>
            </div>
            
            <?php if (count($activeElections) > 0): ?>
                <div class="row g-3">
                    <?php foreach($activeElections as $e): ?>
                    <div class="col-md-6">
                        <div class="border rounded-3 p-3 bg-light h-100 position-relative overflow-hidden">
                            <div class="position-absolute top-0 start-0 w-100 bg-success" style="height: 4px;"></div>
                            <h6 class="fw-bold text-dark mt-2 mb-1 text-truncate"><?php echo htmlspecialchars($e['title']); ?></h6>
                            <p class="text-muted small mb-3 text-truncate"><?php echo htmlspecialchars($e['description']); ?></p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3">Live Now</span>
                                <a href="results.php?election_id=<?php echo $e['id']; ?>" class="text-primary text-decoration-none small fw-bold">Live Results <i class="fas fa-arrow-right ms-1"></i></a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-box-open fa-3x mb-3 opacity-25"></i>
                    <p>No elections are currently active.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="col-lg-4">
        <div class="pro-card p-4 h-100">
            <h5 class="fw-bold mb-4 text-dark">Recent Activity Log</h5>
            
            <?php if(count($recentActivity) > 0): ?>
                <div class="position-relative">
                    <!-- Vertical Timeline Line -->
                    <div class="position-absolute bg-light w-1 h-100" style="left: 14px; width: 2px;"></div>
                    
                    <?php foreach($recentActivity as $log): 
                        // Determine color based on action keywords
                        $color = 'primary';
                        $icon = 'fa-info';
                        $action = strtolower($log['action']);
                        if (strpos($action, 'delete') !== false || strpos($action, 'reject') !== false) { $color = 'danger'; $icon = 'fa-times'; }
                        elseif (strpos($action, 'add') !== false || strpos($action, 'create') !== false) { $color = 'success'; $icon = 'fa-plus'; }
                        elseif (strpos($action, 'login') !== false) { $color = 'info'; $icon = 'fa-sign-in-alt'; }
                        elseif (strpos($action, 'approve') !== false) { $color = 'success'; $icon = 'fa-check'; }
                    ?>
                    <div class="d-flex mb-4 position-relative z-1">
                        <div class="bg-<?php echo $color; ?> bg-opacity-10 text-<?php echo $color; ?> rounded-circle d-flex align-items-center justify-content-center flex-shrink-0" style="width: 30px; height: 30px; border: 2px solid #fff;">
                            <i class="fas <?php echo $icon; ?> small"></i>
                        </div>
                        <div class="ms-3 pb-1 border-bottom w-100">
                            <p class="mb-1 text-dark fw-medium small" style="line-height: 1.3;">
                                <strong class="text-primary"><?php echo htmlspecialchars($log['username'] ?? 'System'); ?></strong> 
                                <?php echo htmlspecialchars($log['action']); ?>
                            </p>
                            <small class="text-muted"><i class="far fa-clock me-1"></i> <?php echo date('M d, H:i A', strtotime($log['created_at'])); ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <div class="text-center mt-3">
                    <a href="audit_logs.php" class="text-muted small fw-bold text-decoration-none">View All Logs</a>
                </div>
            <?php else: ?>
                <div class="text-center py-4 text-muted">No recent activity.</div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>