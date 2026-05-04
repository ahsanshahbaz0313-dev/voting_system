<?php
// voter/manage_my_candidates.php
require_once '../includes/voter_header.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];
$election_id = $_GET['election_id'] ?? 0;
$message = "";
$message_type = "";

// Fetch Election and VERIFY OWNERSHIP
$elecStmt = $db->prepare("SELECT * FROM elections WHERE id = :eid AND created_by = :uid");
$elecStmt->execute([':eid' => $election_id, ':uid' => $user_id]);
$election = $elecStmt->fetch();

if (!$election) {
    if ($election_id != 0) {
        echo "<div class='alert alert-danger mx-3 mt-3'>Election not found or you do not have permission to manage it.</div>";
    }
    // List user's elections to choose from
    $allElectionsStmt = $db->prepare("SELECT * FROM elections WHERE created_by = :uid ORDER BY created_at DESC");
    $allElectionsStmt->execute([':uid' => $user_id]);
    $allElections = $allElectionsStmt->fetchAll();
    ?>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold m-0 text-dark">Select Election to Manage Candidates</h2>
    </div>
    
    <?php if (count($allElections) > 0): ?>
        <div class="list-group shadow-sm border-0 rounded-3">
            <?php foreach($allElections as $e): ?>
                <a href="manage_my_candidates.php?election_id=<?php echo $e['id']; ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center p-3">
                    <div>
                        <h5 class="mb-1 text-dark fw-bold"><?php echo htmlspecialchars($e['title']); ?></h5>
                        <small class="text-muted">Status: <span class="badge bg-secondary"><?php echo ucfirst($e['status']); ?></span></small>
                    </div>
                    <span class="btn btn-outline-primary btn-sm rounded-pill">Manage <i class="fas fa-arrow-right ms-1"></i></span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="alert alert-info border-0 bg-primary bg-opacity-10 text-primary">You haven't created any elections yet.</div>
    <?php endif; ?>
    <?php
    echo "</div></div></div></body></html>";
    exit;
}

// Handle Add Candidate
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_candidate'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $message = "Invalid security token.";
        $message_type = "danger";
    } else {
        $name = sanitize_input($_POST['name']);
        $position = sanitize_input($_POST['position']);
        $party = sanitize_input($_POST['party']);
        $symbol = sanitize_input($_POST['symbol']);
        
        $photo_path = "";
        if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){
            $target_dir = "../uploads/candidates/";
            // Ensure dir exists
            if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
            $file_extension = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
            $new_filename = "candidate_" . time() . "_" . mt_rand(100,999) . "." . $file_extension;
            $target_file = $target_dir . $new_filename;
            
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            if(in_array(strtolower($file_extension), $allowed)){
                if(move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)){
                    $photo_path = "uploads/candidates/" . $new_filename;
                }
            }
        }

        $query = "INSERT INTO candidates (election_id, name, position, party, symbol, photo_path, status) VALUES (:eid, :name, :pos, :party, :symbol, :photo, 'approved')";
        $stmt = $db->prepare($query);
        if ($stmt->execute([':eid'=>$election_id, ':name'=>$name, ':pos'=>$position, ':party'=>$party, ':symbol'=>$symbol, ':photo'=>$photo_path])) {
            $message = "Candidate added successfully!";
            $message_type = "success";
        } else {
            $message = "Failed to add candidate.";
            $message_type = "danger";
        }
    }
}

// Handle Delete Candidate
if (isset($_GET['delete'])) {
    $cid = $_GET['delete'];
    // Verify candidate belongs to this user's election
    $checkStmt = $db->prepare("SELECT id FROM candidates WHERE id = :cid AND election_id = :eid");
    $checkStmt->execute([':cid' => $cid, ':eid' => $election_id]);
    if ($checkStmt->rowCount() > 0) {
        $stmt = $db->prepare("DELETE FROM candidates WHERE id = :cid");
        $stmt->execute([':cid' => $cid]);
        header("Location: manage_my_candidates.php?election_id=$election_id");
        exit;
    }
}

// Handle Approve/Reject Application
if (isset($_GET['action']) && isset($_GET['cid'])) {
    $cid = $_GET['cid'];
    $action = $_GET['action'];
    
    // Verify candidate belongs to this user's election
    $checkStmt = $db->prepare("SELECT id FROM candidates WHERE id = :cid AND election_id = :eid");
    $checkStmt->execute([':cid' => $cid, ':eid' => $election_id]);
    if ($checkStmt->rowCount() > 0) {
        if ($action == 'approve') {
            $stmt = $db->prepare("UPDATE candidates SET status = 'approved' WHERE id = :cid");
            $stmt->execute([':cid' => $cid]);
            $message = "Candidate application approved!";
            $message_type = "success";
        } elseif ($action == 'reject') {
            $stmt = $db->prepare("UPDATE candidates SET status = 'rejected' WHERE id = :cid");
            $stmt->execute([':cid' => $cid]);
            $message = "Candidate application rejected.";
            $message_type = "warning";
        }
    }
}

// Fetch Approved Candidates
$candQuery = $db->prepare("SELECT * FROM candidates WHERE election_id = :eid AND status = 'approved' ORDER BY id DESC");
$candQuery->execute([':eid'=>$election_id]);
$candidates = $candQuery->fetchAll();

// Fetch Pending Applications
$pendQuery = $db->prepare("SELECT * FROM candidates WHERE election_id = :eid AND status = 'pending' ORDER BY id ASC");
$pendQuery->execute([':eid'=>$election_id]);
$pending_candidates = $pendQuery->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold m-0 text-dark"><i class="fas fa-users text-primary me-2"></i>Candidates</h2>
        <p class="text-muted mb-0">For: <?php echo htmlspecialchars($election['title']); ?></p>
    </div>
    <a href="my_elections.php" class="btn btn-outline-secondary rounded-pill shadow-sm">
        <i class="fas fa-arrow-left me-2"></i>Back
    </a>
</div>

<?php if($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> shadow-sm rounded-3">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<!-- Add Candidate Card -->
<div class="pro-card card mb-5 p-4 border-0">
    <h5 class="fw-bold text-dark border-bottom pb-3 mb-4">Add New Candidate</h5>
    <form method="POST" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-bold text-muted small">Candidate Name</label>
                <input type="text" name="name" class="form-control bg-light border-0" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold text-muted small">Position (e.g. President)</label>
                <input type="text" name="position" class="form-control bg-light border-0" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold text-muted small">Party Name</label>
                <input type="text" name="party" class="form-control bg-light border-0">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold text-muted small">Symbol</label>
                <input type="text" name="symbol" class="form-control bg-light border-0">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold text-muted small">Photo</label>
                <input type="file" name="photo" class="form-control bg-light border-0 p-1" accept="image/*">
            </div>
        </div>
        <div class="mt-4 text-end">
            <button type="submit" name="add_candidate" class="btn btn-primary btn-pro rounded-pill shadow-sm px-4">
                <i class="fas fa-plus me-2"></i> Add Candidate
            </button>
        </div>
    </form>
</div>

<!-- Pending Applications -->
<?php if(count($pending_candidates) > 0): ?>
<h5 class="fw-bold text-dark mb-3"><i class="fas fa-bell text-warning me-2"></i>Pending Applications</h5>
<div class="pro-card card border-0 p-0 overflow-hidden mb-5">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="bg-warning bg-opacity-10 text-dark">
                <tr>
                    <th class="ps-4">Candidate Profile</th>
                    <th>Target Position</th>
                    <th>Documents/Links</th>
                    <th class="text-end pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pending_candidates as $p): ?>
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center">
                            <?php if($p['photo_path']): ?>
                                <img src="../<?php echo $p['photo_path']; ?>" class="rounded-circle shadow-sm me-3" width="45" height="45" style="object-fit:cover;">
                            <?php else: ?>
                                <div class="bg-secondary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center text-secondary me-3" style="width: 45px; height: 45px;">
                                    <i class="fas fa-user"></i>
                                </div>
                            <?php endif; ?>
                            <div>
                                <strong class="d-block text-dark"><?php echo htmlspecialchars($p['name']); ?></strong>
                                <small class="text-muted d-block text-truncate" style="max-width: 200px;"><?php echo htmlspecialchars($p['bio']); ?></small>
                            </div>
                        </div>
                    </td>
                    <td><span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill"><?php echo htmlspecialchars($p['position']); ?></span></td>
                    <td>
                        <?php if($p['document_path']): ?>
                            <a href="../<?php echo $p['document_path']; ?>" target="_blank" class="btn btn-sm btn-light text-primary rounded-pill me-1" title="View Document"><i class="fas fa-file-pdf"></i></a>
                        <?php endif; ?>
                        <?php if($p['video_url']): ?>
                            <a href="<?php echo htmlspecialchars($p['video_url']); ?>" target="_blank" class="btn btn-sm btn-light text-danger rounded-pill" title="Watch Video"><i class="fab fa-youtube"></i></a>
                        <?php endif; ?>
                    </td>
                    <td class="text-end pe-4">
                        <a href="?election_id=<?php echo $election_id; ?>&action=approve&cid=<?php echo $p['id']; ?>" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm me-1"><i class="fas fa-check me-1"></i>Approve</a>
                        <a href="?election_id=<?php echo $election_id; ?>&action=reject&cid=<?php echo $p['id']; ?>" class="btn btn-sm btn-danger rounded-pill px-3 shadow-sm" onclick="return confirm('Reject this application?')"><i class="fas fa-times me-1"></i>Reject</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<!-- Candidate List -->
<h5 class="fw-bold text-dark mb-3">Approved Candidates</h5>
<div class="pro-card card border-0 p-0 overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="bg-light text-muted">
                <tr>
                    <th class="ps-4">Photo</th>
                    <th>Name</th>
                    <th>Position</th>
                    <th>Party</th>
                    <th>Symbol</th>
                    <th class="text-end pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($candidates) > 0): ?>
                    <?php foreach ($candidates as $c): ?>
                    <tr>
                        <td class="ps-4">
                            <?php if($c['photo_path']): ?>
                                <img src="../<?php echo $c['photo_path']; ?>" class="rounded-circle shadow-sm" width="45" height="45" style="object-fit:cover; border: 2px solid #fff;">
                            <?php else: ?>
                                <div class="bg-secondary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center text-secondary" style="width: 45px; height: 45px;">
                                    <i class="fas fa-user"></i>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td><strong class="text-dark"><?php echo htmlspecialchars($c['name']); ?></strong></td>
                        <td class="text-muted"><?php echo htmlspecialchars($c['position']); ?></td>
                        <td><span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3"><?php echo htmlspecialchars($c['party'] ?: 'Independent'); ?></span></td>
                        <td class="text-muted"><?php echo htmlspecialchars($c['symbol'] ?: '-'); ?></td>
                        <td class="text-end pe-4">
                            <a href="?election_id=<?php echo $election_id; ?>&delete=<?php echo $c['id']; ?>" class="btn btn-sm btn-outline-danger rounded-pill" onclick="return confirm('Remove this candidate?')">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr><td colspan="6" class="text-center py-5 text-muted">No candidates added yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

</div> <!-- Close container-fluid from header -->
</div> <!-- Close content from header -->
</div> <!-- Close d-flex from header -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
