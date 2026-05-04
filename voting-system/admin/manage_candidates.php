<?php
// admin/manage_candidates.php
require_once '../includes/header.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!has_permission('manage_elections.php')) {
    echo "<h1>Access Denied</h1>"; require_once '../includes/footer.php'; exit;
}

$database = new Database();
$db = $database->getConnection();
$election_id = $_GET['election_id'] ?? 0;
$message = "";
$message_type = "";

// Fetch Election
$elecStmt = $db->prepare("SELECT * FROM elections WHERE id = :eid");
$elecStmt->execute([':eid' => $election_id]);
$election = $elecStmt->fetch();

if (!$election) {
    if ($election_id != 0) {
        echo "<div class='alert alert-danger'>Election not found. Please select from the list below.</div>";
    }
    
    $allElectionsStmt = $db->query("SELECT * FROM elections ORDER BY created_at DESC");
    $allElections = $allElectionsStmt->fetchAll();
    ?>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Select Election to Manage Candidates</h2>
        <a href="manage_elections.php" class="btn btn-secondary btn-sm">Manage Elections</a>
    </div>
    
    <?php if (count($allElections) > 0): ?>
        <div class="list-group mt-3 mb-4 shadow-sm">
            <?php foreach($allElections as $e): ?>
                <a href="manage_candidates.php?election_id=<?php echo $e['id']; ?>" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1"><?php echo htmlspecialchars($e['title']); ?></h5>
                        <small class="text-muted">
                            <i class="far fa-calendar-alt me-1"></i>
                            <?php echo date('M d, Y', strtotime($e['start_date'])); ?> - <?php echo date('M d, Y', strtotime($e['end_date'])); ?>
                        </small>
                    </div>
                    <span class="btn btn-sm btn-outline-primary">Manage <i class="fas fa-arrow-right ms-1"></i></span>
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
            $file_extension = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
            $new_filename = "candidate_" . time() . "." . $file_extension;
            $target_file = $target_dir . $new_filename;
            
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            if(in_array(strtolower($file_extension), $allowed)){
                if(move_uploaded_file($_FILES["photo"]["tmp_name"], $target_file)){
                    $photo_path = "uploads/candidates/" . $new_filename;
                }
            }
        }

        $query = "INSERT INTO candidates (election_id, name, position, party, symbol, photo_path, status) VALUES (:eid, :name, :pos, :party, :symbol, :photo, 'pending')";
        $stmt = $db->prepare($query);
        if ($stmt->execute([':eid'=>$election_id, ':name'=>$name, ':pos'=>$position, ':party'=>$party, ':symbol'=>$symbol, ':photo'=>$photo_path])) {
            log_action($db, $_SESSION['user_id'], "Added Candidate: $name for Election ID: $election_id");
            $message = "Candidate added! Awaiting approval.";
            $message_type = "success";
        } else {
            $message = "Failed to add candidate.";
            $message_type = "danger";
        }
    }
}

// Handle Approve/Reject
if (isset($_GET['action']) && isset($_GET['cid'])) {
    $cid = $_GET['cid'];
    $action = $_GET['action'];
    $status = ($action == 'approve') ? 'approved' : 'rejected';
    
    // 1. Update candidate status
    $stmt = $db->prepare("UPDATE candidates SET status = :status WHERE id = :cid");
    $stmt->execute([':status' => $status, ':cid' => $cid]);
    
    // 2. If approved, upgrade linked user's role to Candidate (3)
    if ($status == 'approved') {
        $userQuery = $db->prepare("SELECT user_id FROM candidates WHERE id = :cid");
        $userQuery->execute([':cid' => $cid]);
        $cand_user = $userQuery->fetch();
        
        if ($cand_user && $cand_user['user_id']) {
            $updUser = $db->prepare("UPDATE users SET role_id = 3 WHERE id = :uid");
            $updUser->execute([':uid' => $cand_user['user_id']]);
        }
    }
    
    log_action($db, $_SESSION['user_id'], "$action Candidate ID: $cid");
    header("Location: manage_candidates.php?election_id=$election_id");
    exit;
}

// Handle Delete
if (isset($_GET['delete'])) {
    $cid = $_GET['delete'];
    $stmt = $db->prepare("DELETE FROM candidates WHERE id = :cid");
    $stmt->execute([':cid' => $cid]);
    log_action($db, $_SESSION['user_id'], "Deleted Candidate ID: $cid");
    header("Location: manage_candidates.php?election_id=$election_id");
    exit;
}

// Fetch Candidates
$candQuery = $db->prepare("SELECT * FROM candidates WHERE election_id = :eid ORDER BY id DESC");
$candQuery->execute([':eid'=>$election_id]);
$candidates = $candQuery->fetchAll();
?>

<h2>Manage Candidates - <?php echo htmlspecialchars($election['title']); ?></h2>
<a href="manage_elections.php" class="btn btn-secondary mb-3">Back to Elections</a>

<?php if($message): ?>
    <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header">Add New Candidate</div>
    <div class="card-body">
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <input type="text" name="name" class="form-control" placeholder="Candidate Name" required>
                </div>
                <div class="col-md-3 mb-3">
                    <input type="text" name="position" class="form-control" placeholder="Position (e.g. President)" required>
                </div>
                <div class="col-md-2 mb-3">
                    <input type="text" name="party" class="form-control" placeholder="Party Name">
                </div>
                <div class="col-md-2 mb-3">
                    <input type="text" name="symbol" class="form-control" placeholder="Symbol (e.g. Rose)">
                </div>
                <div class="col-md-2 mb-3">
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>
            </div>
            <button type="submit" name="add_candidate" class="btn btn-primary">Add Candidate</button>
        </form>
    </div>
</div>

<table class="table table-bordered bg-white">
    <thead>
        <tr>
            <th>Photo</th>
            <th>Name</th>
            <th>Position</th>
            <th>Party</th>
            <th>Symbol</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($candidates as $c): ?>
        <tr>
            <td>
                <?php if($c['photo_path']): ?>
                    <img src="../<?php echo $c['photo_path']; ?>" width="50" height="50" style="object-fit:cover;">
                <?php else: ?>
                    <span class="text-muted">No Image</span>
                <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($c['name']); ?></td>
            <td><?php echo htmlspecialchars($c['position']); ?></td>
            <td><?php echo htmlspecialchars($c['party']); ?></td>
            <td><?php echo htmlspecialchars($c['symbol']); ?></td>
            <td>
                <span class="badge bg-<?php echo $c['status'] == 'approved' ? 'success' : ($c['status'] == 'rejected' ? 'danger' : 'warning'); ?>">
                    <?php echo ucfirst($c['status']); ?>
                </span>
            </td>
            <td>
                <?php if($c['status'] == 'pending'): ?>
                    <a href="?election_id=<?php echo $election_id; ?>&action=approve&cid=<?php echo $c['id']; ?>" class="btn btn-sm btn-success">Approve</a>
                    <a href="?election_id=<?php echo $election_id; ?>&action=reject&cid=<?php echo $c['id']; ?>" class="btn btn-sm btn-danger">Reject</a>
                <?php endif; ?>
                <a href="?election_id=<?php echo $election_id; ?>&delete=<?php echo $c['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>