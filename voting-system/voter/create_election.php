<?php
// voter/create_election.php
require_once '../includes/voter_header.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];
$message = "";
$message_type = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_election'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $message = "Invalid security token.";
        $message_type = "danger";
    } else {
        $title = sanitize_input($_POST['title']);
        $description = sanitize_input($_POST['description']);
        $start_date = $_POST['start_date'];
        $end_date = $_POST['end_date'];

        if ($start_date >= $end_date) {
            $message = "End date must be after start date.";
            $message_type = "warning";
        } else {
            // Insert with status 'pending' and created_by = $user_id
            $query = "INSERT INTO elections (title, description, start_date, end_date, status, created_by) 
                      VALUES (:title, :desc, :start, :end, 'pending', :uid)";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute([':title'=>$title, ':desc'=>$description, ':start'=>$start_date, ':end'=>$end_date, ':uid'=>$user_id])) {
                $message = "Election requested successfully! Waiting for admin approval.";
                $message_type = "success";
            } else {
                $message = "Failed to request election.";
                $message_type = "danger";
            }
        }
    }
}
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold m-0 text-dark"><i class="fas fa-plus-circle text-primary me-2"></i>Create Election</h2>
    <a href="my_elections.php" class="btn btn-outline-secondary rounded-pill shadow-sm">
        <i class="fas fa-arrow-left me-2"></i>Back to My Elections
    </a>
</div>

<div class="row justify-content-center">
    <div class="col-md-8">
        <?php if($message): ?>
            <div class="alert alert-<?php echo $message_type; ?> shadow-sm rounded-3">
                <?php echo $message; ?>
            </div>
        <?php endif; ?>

        <div class="pro-card card border-0 p-4">
            <div class="alert alert-info bg-primary bg-opacity-10 border-0 text-primary rounded-3 mb-4">
                <i class="fas fa-info-circle me-2"></i> <strong>Note:</strong> All new elections must be reviewed and approved by an Administrator before voting can begin.
            </div>

            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                
                <div class="mb-4">
                    <label class="form-label fw-bold text-dark">Election Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" class="form-control form-control-lg bg-light border-0" placeholder="e.g. Annual Board Election 2024" required>
                </div>
                
                <div class="mb-4">
                    <label class="form-label fw-bold text-dark">Description <span class="text-danger">*</span></label>
                    <textarea name="description" class="form-control bg-light border-0" rows="4" placeholder="Briefly describe the purpose of this election..." required></textarea>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold text-dark">Start Date <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="start_date" class="form-control bg-light border-0" required>
                    </div>
                    <div class="col-md-6 mt-3 mt-md-0">
                        <label class="form-label fw-bold text-dark">End Date <span class="text-danger">*</span></label>
                        <input type="datetime-local" name="end_date" class="form-control bg-light border-0" required>
                    </div>
                </div>
                
                <div class="d-grid mt-5">
                    <button type="submit" name="create_election" class="btn btn-primary btn-lg rounded-pill shadow-sm btn-pro">
                        Submit Request for Approval <i class="fas fa-paper-plane ms-2"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

</div> <!-- Close container-fluid from header -->
</div> <!-- Close content from header -->
</div> <!-- Close d-flex from header -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
