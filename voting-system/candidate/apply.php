<?php
// candidate/apply.php
require_once '../includes/candidate_header.php';
require_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];
$message = "";
$message_type = "";

// Fetch Active Elections for dropdown
$elecQuery = $db->query("SELECT id, title FROM elections WHERE status = 'active' AND NOW() < end_date");
$elections = $elecQuery->fetchAll();

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['apply_candidate'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $message = "Invalid security token.";
        $message_type = "danger";
    } else {
        $election_id = $_POST['election_id'];
        $position = sanitize_input($_POST['position']);
        $party = sanitize_input($_POST['party'] ?? '');
        $symbol = sanitize_input($_POST['symbol'] ?? '');
        $education = sanitize_input($_POST['education'] ?? '');
        $video_url = sanitize_input($_POST['video_url'] ?? '');
        $bio = sanitize_input($_POST['bio'] ?? '');
        $name = $_SESSION['username'];
        $real_name = sanitize_input($_POST['real_name']);
        
        if (!empty($real_name)) { $name = $real_name; }

        // Check if already applied to this election
        $checkStmt = $db->prepare("SELECT id FROM candidates WHERE user_id = :uid AND election_id = :eid");
        $checkStmt->execute([':uid' => $user_id, ':eid' => $election_id]);
        
        if ($checkStmt->rowCount() > 0) {
            $message = "You have already applied for this election.";
            $message_type = "warning";
        } else {
            // File Uploads
            $photo_path = "";
            $document_path = "";
            
            if(isset($_FILES['photo']) && $_FILES['photo']['error'] == 0){
                $target_dir = "../uploads/candidates/";
                if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
                $ext = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
                $new_name = "photo_" . time() . "_" . mt_rand(100,999) . "." . $ext;
                if(in_array(strtolower($ext), ['jpg', 'jpeg', 'png'])) {
                    if(move_uploaded_file($_FILES["photo"]["tmp_name"], $target_dir . $new_name)) {
                        $photo_path = "uploads/candidates/" . $new_name;
                    }
                }
            }
            
            if(isset($_FILES['document']) && $_FILES['document']['error'] == 0){
                $target_dir = "../uploads/documents/";
                if (!file_exists($target_dir)) { mkdir($target_dir, 0777, true); }
                $ext = pathinfo($_FILES["document"]["name"], PATHINFO_EXTENSION);
                $new_name = "doc_" . time() . "_" . mt_rand(100,999) . "." . $ext;
                if(in_array(strtolower($ext), ['pdf', 'jpg', 'jpeg', 'png'])) {
                    if(move_uploaded_file($_FILES["document"]["tmp_name"], $target_dir . $new_name)) {
                        $document_path = "uploads/documents/" . $new_name;
                    }
                }
            }

            $query = "INSERT INTO candidates (election_id, user_id, name, position, party, symbol, photo_path, document_path, education, video_url, bio, status) 
                      VALUES (:eid, :uid, :name, :pos, :party, :sym, :photo, :doc, :edu, :vid, :bio, 'pending')";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute([
                ':eid' => $election_id, ':uid' => $user_id, ':name' => $name, 
                ':pos' => $position, ':party' => $party, ':sym' => $symbol, 
                ':photo' => $photo_path, ':doc' => $document_path, 
                ':edu' => $education, ':vid' => $video_url, ':bio' => $bio
            ])) {
                $message = "Application submitted successfully! It is now pending review.";
                $message_type = "success";
            } else {
                $message = "Failed to submit application.";
                $message_type = "danger";
            }
        }
    }
}

// Check User's Current Applications
$appQuery = $db->prepare("SELECT c.*, e.title as election_title FROM candidates c JOIN elections e ON c.election_id = e.id WHERE c.user_id = :uid ORDER BY c.id DESC");
$appQuery->execute([':uid' => $user_id]);
$applications = $appQuery->fetchAll();
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Election Nominations</h2>
        <p class="text-muted">Apply for new elections or track your existing applications.</p>
    </div>
</div>

<?php if($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> shadow-sm rounded-3">
        <?php echo $message; ?>
    </div>
<?php endif; ?>

<div class="row">
    <!-- Application Form -->
    <div class="col-lg-8 mb-4">
        <div class="pro-card card border-0 p-4">
            <h5 class="fw-bold mb-4 border-bottom pb-3">Submit Self-Nomination</h5>
            
            <?php if (count($elections) > 0): ?>
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    
                    <div class="mb-4">
                        <label class="form-label fw-bold">Select Election <span class="text-danger">*</span></label>
                        <select name="election_id" class="form-select bg-light border-0 p-3" style="border-radius: 12px;" required>
                            <option value="">-- Choose an Active Election --</option>
                            <?php foreach($elections as $e): ?>
                                <option value="<?php echo $e['id']; ?>"><?php echo htmlspecialchars($e['title']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Full Legal Name <span class="text-danger">*</span></label>
                            <input type="text" name="real_name" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" value="<?php echo htmlspecialchars($_SESSION['username']); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Target Position <span class="text-danger">*</span></label>
                            <input type="text" name="position" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" placeholder="e.g. President" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Political Party</label>
                            <input type="text" name="party" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" placeholder="Independent">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Election Symbol</label>
                            <input type="text" name="symbol" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" placeholder="e.g. Lion, Rose">
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-muted small">Manifesto / Biography <span class="text-danger">*</span></label>
                        <textarea name="bio" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" rows="4" required></textarea>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Educational Qualification</label>
                            <input type="text" name="education" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" placeholder="e.g. Masters in Law">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Campaign Video URL</label>
                            <input type="url" name="video_url" class="form-control bg-light border-0 p-3" style="border-radius: 12px;" placeholder="https://youtube.com/...">
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">Profile Photo <span class="text-danger">*</span></label>
                            <input type="file" name="photo" class="form-control bg-light border-0 p-2" style="border-radius: 12px;" accept="image/*" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold text-muted small">ID Proof (PDF/Image)</label>
                            <input type="file" name="document" class="form-control bg-light border-0 p-2" style="border-radius: 12px;" accept=".pdf,image/*">
                        </div>
                    </div>

                    <button type="submit" name="apply_candidate" class="btn btn-primary w-100 rounded-pill py-3 fw-bold" style="background: #7c3aed; border-color: #7c3aed;">
                        Submit Nomination Application <i class="fas fa-paper-plane ms-2"></i>
                    </button>
                </form>
            <?php else: ?>
                <div class="alert alert-info border-0 bg-primary bg-opacity-10 text-primary">
                    <i class="fas fa-info-circle me-2"></i> No active elections are currently accepting nominations.
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Application History -->
    <div class="col-lg-4">
        <div class="pro-card card border-0 p-4">
            <h5 class="fw-bold mb-4">My Application Status</h5>
            
            <?php if (count($applications) > 0): ?>
                <div class="list-group list-group-flush">
                    <?php foreach ($applications as $app): 
                        $badgeClass = 'bg-secondary';
                        if ($app['status'] == 'pending') $badgeClass = 'bg-warning text-dark';
                        if ($app['status'] == 'approved') $badgeClass = 'bg-success';
                        if ($app['status'] == 'rejected') $badgeClass = 'bg-danger';
                    ?>
                    <div class="list-group-item px-0 py-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="fw-bold mb-0"><?php echo htmlspecialchars($app['election_title']); ?></h6>
                            <span class="badge <?php echo $badgeClass; ?> rounded-pill"><?php echo ucfirst($app['status']); ?></span>
                        </div>
                        <p class="text-muted small mb-0">Applying as: <?php echo htmlspecialchars($app['position']); ?></p>
                        <small class="text-muted">ID: #<?php echo $app['id']; ?></small>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-5 text-muted opacity-50">
                    <i class="fas fa-history fa-3x mb-3"></i>
                    <p>No applications yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
