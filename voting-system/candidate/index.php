<?php
// candidate/index.php
require_once '../includes/candidate_header.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];

// Fetch Candidate's Approved Elections & Vote Counts
$query = "SELECT c.*, e.title as election_title, e.status as election_status, e.end_date,
          (SELECT COUNT(*) FROM votes v WHERE v.candidate_id = c.id) as vote_count,
          (SELECT COUNT(*) FROM votes v2 WHERE v2.election_id = e.id) as total_election_votes
          FROM candidates c 
          JOIN elections e ON c.election_id = e.id 
          WHERE c.user_id = :uid AND c.status = 'approved'";
$stmt = $db->prepare($query);
$stmt->execute([':uid' => $user_id]);
$my_elections = $stmt->fetchAll();

// Fetch Pending Applications
$pendingQuery = $db->prepare("SELECT COUNT(*) FROM candidates WHERE user_id = :uid AND status = 'pending'");
$pendingQuery->execute([':uid' => $user_id]);
$pending_count = $pendingQuery->fetchColumn();

// Fetch Candidate Profile Preview
$profileQuery = $db->prepare("SELECT * FROM candidates WHERE user_id = :uid ORDER BY id DESC LIMIT 1");
$profileQuery->execute([':uid' => $user_id]);
$profile = $profileQuery->fetch();
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Candidate Hub</h2>
        <p class="text-muted">Manage your campaign, track votes, and monitor your election status.</p>
    </div>
</div>

<div class="row">
    <!-- Main Content -->
    <div class="col-lg-8">
        <!-- Stats Row -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="pro-card card p-4 border-0 shadow-sm">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary mb-3">
                        <i class="fas fa-vote-yea"></i>
                    </div>
                    <h6 class="text-muted fw-bold small text-uppercase mb-1">Active Runs</h6>
                    <h2 class="fw-bold mb-0"><?php echo count($my_elections); ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="pro-card card p-4 border-0 shadow-sm">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning mb-3">
                        <i class="fas fa-hourglass-half"></i>
                    </div>
                    <h6 class="text-muted fw-bold small text-uppercase mb-1">Pending</h6>
                    <h2 class="fw-bold mb-0"><?php echo $pending_count; ?></h2>
                </div>
            </div>
            <div class="col-md-4">
                <div class="pro-card card p-4 border-0 shadow-sm">
                    <div class="stat-icon bg-success bg-opacity-10 text-success mb-3">
                        <i class="fas fa-users"></i>
                    </div>
                    <h6 class="text-muted fw-bold small text-uppercase mb-1">Total Votes</h6>
                    <h2 class="fw-bold mb-0">
                        <?php 
                        $total_votes = 0;
                        foreach($my_elections as $me) { $total_votes += $me['vote_count']; }
                        echo $total_votes;
                        ?>
                    </h2>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mb-4 d-flex align-items-center">
            <i class="fas fa-chart-line text-primary me-2"></i> Live Performance
        </h5>

        <?php if (count($my_elections) > 0): ?>
            <div class="row g-4">
                <?php foreach ($my_elections as $me): 
                    $percentage = ($me['total_election_votes'] > 0) ? round(($me['vote_count'] / $me['total_election_votes']) * 100, 1) : 0;
                ?>
                <div class="col-md-12">
                    <div class="pro-card card border-0 shadow-sm overflow-hidden">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <div>
                                    <h5 class="fw-bold mb-1"><?php echo htmlspecialchars($me['election_title']); ?></h5>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3">Running for <?php echo htmlspecialchars($me['position']); ?></span>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 mb-1"><?php echo ucfirst($me['election_status']); ?></span>
                                    <div class="small text-muted">Ends: <?php echo date('M d, Y', strtotime($me['end_date'])); ?></div>
                                </div>
                            </div>
                            
                            <div class="row align-items-center mt-4">
                                <div class="col-md-8">
                                    <div class="progress" style="height: 12px; border-radius: 6px;">
                                        <div class="progress-bar bg-primary bg-gradient" role="progressbar" style="width: <?php echo $percentage; ?>%"></div>
                                    </div>
                                    <div class="d-flex justify-content-between mt-2">
                                        <small class="text-muted">Campaign Progress</small>
                                        <small class="fw-bold text-primary"><?php echo $percentage; ?>% of total votes</small>
                                    </div>
                                </div>
                                <div class="col-md-4 text-center">
                                    <h2 class="fw-bold mb-0"><?php echo $me['vote_count']; ?></h2>
                                    <small class="text-muted text-uppercase fw-bold small">Current Votes</small>
                                </div>
                            </div>
                            
                            <hr class="my-4 opacity-50">
                            
                            <div class="d-flex justify-content-between">
                                <a href="profile.php" class="btn btn-sm btn-outline-primary rounded-pill px-4">Edit Manifesto</a>
                                <a href="../voter/view_result.php?election_id=<?php echo $me['election_id']; ?>" class="btn btn-sm btn-primary rounded-pill px-4 shadow-sm" style="background: #7c3aed; border: none;">View Detailed Stats</a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="pro-card card p-5 text-center border-0 shadow-sm">
                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 100px; height: 100px;">
                    <i class="fas fa-poll fa-3x text-muted opacity-50"></i>
                </div>
                <h4 class="fw-bold">No Active Campaigns</h4>
                <p class="text-muted mx-auto mb-4" style="max-width: 400px;">You are not currently an approved candidate in any live elections. Apply now to start your campaign.</p>
                <a href="apply.php" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm" style="background: #7c3aed; border: none;">Explore Active Elections</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Sidebar Info -->
    <div class="col-lg-4">
        <!-- Profile Preview -->
        <div class="pro-card card border-0 shadow-sm mb-4 overflow-hidden">
            <div class="card-header bg-primary py-4 text-center border-0" style="background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%) !important;">
                <div class="position-relative d-inline-block">
                    <img src="../<?php echo $profile['photo_path'] ?: 'assets/img/default-user.png'; ?>" class="rounded-circle border border-4 border-white shadow-sm" style="width: 100px; height: 100px; object-fit: cover;">
                </div>
                <h5 class="text-white fw-bold mt-3 mb-0"><?php echo htmlspecialchars($_SESSION['username']); ?></h5>
                <small class="text-white-50">Verified Candidate</small>
            </div>
            <div class="card-body p-4">
                <h6 class="fw-bold small text-uppercase text-muted mb-3">Quick Profile View</h6>
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Party</small>
                    <div class="fw-bold"><?php echo htmlspecialchars($profile['party'] ?: 'Independent'); ?></div>
                </div>
                <div class="mb-3">
                    <small class="text-muted d-block mb-1">Position</small>
                    <div class="fw-bold"><?php echo htmlspecialchars($profile['position'] ?: 'Not Assigned'); ?></div>
                </div>
                <div class="mb-0">
                    <small class="text-muted d-block mb-1">Bio / Manifesto</small>
                    <p class="small text-dark mb-0 text-truncate-3"><?php echo htmlspecialchars($profile['bio'] ?: 'No manifesto added yet.'); ?></p>
                </div>
                <hr class="my-4">
                <a href="profile.php" class="btn btn-outline-primary w-100 rounded-pill">Update Profile</a>
            </div>
        </div>

        <!-- Quick Tips -->
        <div class="pro-card card border-0 shadow-sm p-4 bg-light">
            <h6 class="fw-bold d-flex align-items-center mb-3">
                <i class="fas fa-lightbulb text-warning me-2"></i> Campaign Tips
            </h6>
            <ul class="list-unstyled small text-muted mb-0">
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Keep your manifesto concise and impactful.</li>
                <li class="mb-2"><i class="fas fa-check text-success me-2"></i> Use a professional photo to build trust.</li>
                <li class="mb-0"><i class="fas fa-check text-success me-2"></i> Check live results frequently to monitor progress.</li>
            </ul>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

