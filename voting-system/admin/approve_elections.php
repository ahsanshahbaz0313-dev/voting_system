<?php
// admin/approve_elections.php
require_once '../includes/header.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!has_permission('manage_elections.php')) {
    echo "<h1>Access Denied</h1>"; require_once '../includes/footer.php'; exit;
}

$database = new Database();
$db = $database->getConnection();
$message = "";
$message_type = "";
$active_tab = $_GET['tab'] ?? 'elections';

// Handle Election Action (Approve/Reject)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = $_GET['id'];
    $action = $_GET['action'];
    $status = ($action == 'approve') ? 'active' : 'rejected';
    
    $stmt = $db->prepare("UPDATE elections SET status = :status WHERE id = :id AND status = 'pending'");
    if ($stmt->execute([':status' => $status, ':id' => $id])) {
        log_action($db, $_SESSION['user_id'], ucfirst($action) . "d Election ID: $id");
        $message = "Election successfully " . $status . "!";
        $message_type = "success";
    } else {
        $message = "Action failed.";
        $message_type = "danger";
    }
}

// Handle Candidate Action (Approve/Reject)
if (isset($_GET['action']) && isset($_GET['cid'])) {
    $cid = $_GET['cid'];
    $action = $_GET['action'];
    $status = ($action == 'approve') ? 'approved' : 'rejected';
    
    $stmt = $db->prepare("UPDATE candidates SET status = :status WHERE id = :cid AND status = 'pending'");
    if ($stmt->execute([':status' => $status, ':cid' => $cid])) {
        if ($status == 'approved') {
            // Upgrade role to Candidate
            $userQuery = $db->prepare("SELECT user_id FROM candidates WHERE id = :cid");
            $userQuery->execute([':cid' => $cid]);
            $cand_user = $userQuery->fetch();
            if ($cand_user && $cand_user['user_id']) {
                $updUser = $db->prepare("UPDATE users SET role_id = 3 WHERE id = :uid");
                $updUser->execute([':uid' => $cand_user['user_id']]);
            }
        }
        log_action($db, $_SESSION['user_id'], ucfirst($action) . "d Candidate Nomination ID: $cid");
        $message = "Candidate nomination " . $status . "!";
        $message_type = "success";
        $active_tab = 'candidates';
    } else {
        $message = "Action failed.";
        $message_type = "danger";
    }
}

// Fetch Pending Elections
$query = "SELECT e.*, u.username, u.email 
          FROM elections e 
          JOIN users u ON e.created_by = u.id 
          WHERE e.status = 'pending' 
          ORDER BY e.created_at ASC";
$stmt = $db->query($query);
$pending_elections = $stmt->fetchAll();

// Fetch Pending Candidates
$candQuery = "SELECT c.*, e.title as election_title, u.username as voter_username, u.email as voter_email 
              FROM candidates c 
              JOIN elections e ON c.election_id = e.id 
              LEFT JOIN users u ON c.user_id = u.id 
              WHERE c.status = 'pending' 
              ORDER BY c.id ASC";
$candStmt = $db->query($candQuery);
$pending_candidates = $candStmt->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0 text-dark"><i class="fas fa-clipboard-check text-primary me-2"></i>Moderation Queue</h2>
    <div>
        <a href="manage_candidates.php" class="btn btn-outline-primary shadow-sm me-2">
            <i class="fas fa-user-tie me-2"></i>All Candidates
        </a>
        <a href="manage_elections.php" class="btn btn-secondary shadow-sm">
            <i class="fas fa-list me-2"></i>All Elections
        </a>
    </div>
</div>

<?php if($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> shadow-sm rounded-3">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<!-- Tabs -->
<ul class="nav nav-pills mb-4 bg-white p-2 rounded-3 shadow-sm d-inline-flex" id="moderationTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link <?php echo $active_tab == 'elections' ? 'active' : ''; ?> rounded-pill px-4" id="elections-tab" data-bs-toggle="pill" data-bs-target="#elections" type="button" role="tab">
            <i class="fas fa-poll-h me-2"></i>Election Requests
            <span class="badge bg-light text-primary ms-2"><?php echo count($pending_elections); ?></span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link <?php echo $active_tab == 'candidates' ? 'active' : ''; ?> rounded-pill px-4" id="candidates-tab" data-bs-toggle="pill" data-bs-target="#candidates" type="button" role="tab">
            <i class="fas fa-user-edit me-2"></i>Candidate Nominations
            <span class="badge bg-light text-primary ms-2"><?php echo count($pending_candidates); ?></span>
        </button>
    </li>
</ul>

<div class="tab-content" id="moderationTabsContent">
    <!-- Elections Tab -->
    <div class="tab-pane fade <?php echo $active_tab == 'elections' ? 'show active' : ''; ?>" id="elections" role="tabpanel">
        <div class="card shadow-sm border-0 mb-4 rounded-3 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th class="ps-4">Election Details</th>
                            <th>Requested By</th>
                            <th>Schedule</th>
                            <th class="text-center pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($pending_elections) > 0): ?>
                            <?php foreach ($pending_elections as $elec): ?>
                            <tr>
                                <td class="ps-4" style="max-width: 300px;">
                                    <strong class="d-block text-dark mb-1"><?php echo htmlspecialchars($elec['title']); ?></strong>
                                    <small class="text-muted d-block text-truncate"><?php echo htmlspecialchars($elec['description']); ?></small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-2 text-primary">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div>
                                            <strong class="d-block text-dark"><?php echo htmlspecialchars($elec['username']); ?></strong>
                                            <small class="text-muted"><?php echo htmlspecialchars($elec['email']); ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <small class="d-block"><i class="far fa-calendar text-success me-1"></i> <?php echo date('M d, Y H:i', strtotime($elec['start_date'])); ?></small>
                                    <small class="d-block mt-1"><i class="far fa-calendar-times text-danger me-1"></i> <?php echo date('M d, Y H:i', strtotime($elec['end_date'])); ?></small>
                                </td>
                                <td class="text-center pe-4">
                                    <a href="?tab=elections&action=approve&id=<?php echo $elec['id']; ?>" class="btn btn-sm btn-success rounded-pill px-3 me-1 shadow-sm" onclick="return confirm('Approve this election?')">
                                        <i class="fas fa-check me-1"></i> Approve
                                    </a>
                                    <a href="?tab=elections&action=reject&id=<?php echo $elec['id']; ?>" class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm" onclick="return confirm('Reject this election request?')">
                                        <i class="fas fa-times me-1"></i> Reject
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted border-0">
                                    <i class="fas fa-clipboard-list fa-3x mb-3 opacity-25"></i><br>
                                    No pending election requests.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Candidates Tab -->
    <div class="tab-pane fade <?php echo $active_tab == 'candidates' ? 'show active' : ''; ?>" id="candidates" role="tabpanel">
        <div class="card shadow-sm border-0 mb-4 rounded-3 overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="bg-light text-muted">
                        <tr>
                            <th class="ps-4">Candidate Details</th>
                            <th>Election</th>
                            <th>Requested By</th>
                            <th class="text-center pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($pending_candidates) > 0): ?>
                            <?php foreach ($pending_candidates as $cand): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="me-3">
                                            <?php if($cand['photo_path']): ?>
                                                <img src="../<?php echo $cand['photo_path']; ?>" class="rounded-circle shadow-sm" width="45" height="45" style="object-fit:cover;">
                                            <?php else: ?>
                                                <div class="bg-secondary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center text-muted" style="width: 45px; height: 45px;">
                                                    <i class="fas fa-user-tie"></i>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div>
                                            <strong class="d-block text-dark mb-0"><?php echo htmlspecialchars($cand['name']); ?></strong>
                                            <small class="text-primary fw-bold"><?php echo htmlspecialchars($cand['position']); ?></small>
                                            <?php if($cand['party']): ?>
                                                <span class="text-muted small">| <?php echo htmlspecialchars($cand['party']); ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-dark fw-medium small"><?php echo htmlspecialchars($cand['election_title']); ?></span>
                                </td>
                                <td>
                                    <div class="small">
                                        <strong class="d-block"><?php echo htmlspecialchars($cand['voter_username'] ?? 'Manual Entry'); ?></strong>
                                        <span class="text-muted"><?php echo htmlspecialchars($cand['voter_email'] ?? '-'); ?></span>
                                    </div>
                                </td>
                                <td class="text-center pe-4">
                                    <a href="?tab=candidates&action=approve&cid=<?php echo $cand['id']; ?>" class="btn btn-sm btn-success rounded-pill px-3 me-1 shadow-sm" onclick="return confirm('Approve this nomination?')">
                                        <i class="fas fa-check me-1"></i> Approve
                                    </a>
                                    <a href="?tab=candidates&action=reject&cid=<?php echo $cand['id']; ?>" class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm" onclick="return confirm('Reject this nomination?')">
                                        <i class="fas fa-times me-1"></i> Reject
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted border-0">
                                    <i class="fas fa-user-check fa-3x mb-3 opacity-25"></i><br>
                                    No pending candidate nominations.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>

