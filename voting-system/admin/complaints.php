<?php
// admin/complaints.php
require_once '../includes/header.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check Permission (matching the header check)
if (!has_permission('manage_users.php')) {
    echo "<h1>Access Denied</h1>"; require_once '../includes/footer.php'; exit;
}

$database = new Database();
$db = $database->getConnection();
$message = "";
$message_type = "";

// 1. Handle Add Complaint
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_complaint'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $message = "Invalid security token.";
        $message_type = "danger";
    } else {
        $selected_voter_id = sanitize_input($_POST['voter_id']);
        $subject = sanitize_input($_POST['subject']);
        $complaint_msg = sanitize_input($_POST['complaint']);
        
        $query = "INSERT INTO complaints (voter_id, subject, message, status) VALUES (:vid, :sub, :msg, 'pending')";
        $stmt = $db->prepare($query);
        if ($stmt->execute([':vid' => $selected_voter_id, ':sub' => $subject, ':msg' => $complaint_msg])) {
            log_action($db, $_SESSION['user_id'], "Added new complaint on behalf of Voter ID: $selected_voter_id");
            $message = "Complaint added successfully!";
            $message_type = "success";
        } else {
            $message = "Failed to add complaint.";
            $message_type = "danger";
        }
    }
}

// 2. Handle Admin Response
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['respond_complaint'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $message = "Invalid security token.";
        $message_type = "danger";
    } else {
        $complaint_id = $_POST['complaint_id'];
        $admin_response = sanitize_input($_POST['admin_response']);
        $status = sanitize_input($_POST['status']);
        
        $query = "UPDATE complaints SET admin_response = :resp, status = :stat WHERE id = :cid";
        $stmt = $db->prepare($query);
        if ($stmt->execute([':resp' => $admin_response, ':stat' => $status, ':cid' => $complaint_id])) {
            log_action($db, $_SESSION['user_id'], "Responded to Complaint ID: $complaint_id");
            $message = "Response submitted successfully.";
            $message_type = "success";
        } else {
            $message = "Failed to submit response.";
            $message_type = "danger";
        }
    }
}

// 3. Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $db->prepare("DELETE FROM complaints WHERE id = :id");
    $stmt->execute([':id' => $id]);
    log_action($db, $_SESSION['user_id'], "Deleted Complaint ID: $id");
    header("Location: complaints.php");
    exit;
}

// Fetch All Complaints
$compQuery = $db->query("
    SELECT c.*, u.username, u.email 
    FROM complaints c 
    JOIN users u ON c.voter_id = u.id 
    ORDER BY c.created_at DESC
");
$complaints = $compQuery->fetchAll();

// Fetch Users for Dropdown
$usersQuery = $db->query("SELECT id, username, email FROM users ORDER BY username ASC");
$all_users = $usersQuery->fetchAll();

// Calculate Stats
$total_complaints = count($complaints);
$pending = 0;
$resolved = 0;
foreach($complaints as $c) {
    if($c['status'] == 'resolved') $resolved++;
    else $pending++;
}
?>

<!-- Premium Design CSS -->
<style>
    .pro-card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        background: #ffffff;
    }
    .pro-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    }
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .bg-soft-primary { background: rgba(13, 110, 253, 0.1); color: #0d6efd; }
    .bg-soft-warning { background: rgba(255, 193, 7, 0.1); color: #ffc107; }
    .bg-soft-success { background: rgba(25, 135, 84, 0.1); color: #198754; }
    
    .table-custom {
        border-collapse: separate;
        border-spacing: 0 15px;
        background-color: transparent;
    }
    .table-custom thead th {
        border: none;
        color: #6c757d;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }
    .table-custom tbody tr {
        background-color: #fff;
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        border-radius: 10px;
        transition: all 0.2s;
    }
    .table-custom tbody tr:hover {
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        transform: scale(1.005);
    }
    .table-custom tbody td {
        border: none;
        vertical-align: middle;
        padding: 15px 20px;
    }
    .table-custom tbody td:first-child { border-top-left-radius: 10px; border-bottom-left-radius: 10px; }
    .table-custom tbody td:last-child { border-top-right-radius: 10px; border-bottom-right-radius: 10px; }
    
    .badge-soft {
        padding: 6px 12px;
        border-radius: 30px;
        font-weight: 500;
        letter-spacing: 0.3px;
    }
    .filter-btn.active {
        background-color: #0d6efd;
        color: white;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark m-0"><i class="fas fa-headset me-2 text-primary"></i>Complaint Center</h2>
    <button class="btn btn-primary btn-lg rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#addComplaintModal">
        <i class="fas fa-plus me-2"></i>Add Complaint
    </button>
</div>

<?php if($message): ?>
    <div class="alert alert-<?php echo $message_type; ?> alert-dismissible fade show shadow-sm" style="border-radius: 10px;">
        <?php echo $message; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<!-- Stat Cards -->
<div class="row mb-5">
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="pro-card card h-100 p-3">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-soft-primary me-3">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Total Complaints</h6>
                    <h3 class="fw-bold mb-0"><?php echo $total_complaints; ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-3 mb-md-0">
        <div class="pro-card card h-100 p-3">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-soft-warning me-3">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Pending</h6>
                    <h3 class="fw-bold mb-0 text-warning"><?php echo $pending; ?></h3>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="pro-card card h-100 p-3">
            <div class="d-flex align-items-center">
                <div class="stat-icon bg-soft-success me-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <h6 class="text-muted mb-1">Resolved</h6>
                    <h3 class="fw-bold mb-0 text-success"><?php echo $resolved; ?></h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="d-flex justify-content-between align-items-center mb-2">
    <h5 class="fw-bold text-secondary">All Tickets</h5>
    <div class="btn-group shadow-sm rounded-pill" role="group">
        <button type="button" class="btn btn-light filter-btn active" onclick="filterComplaints('all', this)">All</button>
        <button type="button" class="btn btn-light filter-btn" onclick="filterComplaints('pending', this)">Pending</button>
        <button type="button" class="btn btn-light filter-btn" onclick="filterComplaints('resolved', this)">Resolved</button>
    </div>
</div>

<!-- Complaints Table -->
<div class="table-responsive">
    <table class="table table-custom">
        <thead>
            <tr>
                <th>Ticket ID</th>
                <th>Voter Details</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Date</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($complaints) > 0): ?>
                <?php foreach ($complaints as $c): ?>
                <tr class="complaint-row" data-status="<?php echo $c['status']; ?>">
                    <td><span class="text-muted fw-bold">#<?php echo str_pad($c['id'], 4, '0', STR_PAD_LEFT); ?></span></td>
                    <td>
                        <div class="d-flex align-items-center">
                            <div class="bg-light rounded-circle p-2 me-2 text-primary">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <strong class="d-block text-dark"><?php echo htmlspecialchars($c['username']); ?></strong>
                                <small class="text-muted"><?php echo htmlspecialchars($c['email']); ?></small>
                            </div>
                        </div>
                    </td>
                    <td>
                        <strong class="d-block text-dark"><?php echo htmlspecialchars($c['subject']); ?></strong>
                        <small class="text-muted text-truncate d-inline-block" style="max-width: 200px;">
                            <?php echo htmlspecialchars($c['message']); ?>
                        </small>
                    </td>
                    <td>
                        <?php if($c['status'] == 'resolved'): ?>
                            <span class="badge bg-soft-success badge-soft"><i class="fas fa-check me-1"></i>Resolved</span>
                        <?php else: ?>
                            <span class="badge bg-soft-warning badge-soft"><i class="fas fa-clock me-1"></i>Pending</span>
                        <?php endif; ?>
                    </td>
                    <td><span class="text-muted"><i class="far fa-calendar-alt me-1"></i><?php echo date('M d, Y', strtotime($c['created_at'])); ?></span></td>
                    <td class="text-end">
                        <button type="button" class="btn btn-sm btn-light text-primary rounded-circle p-2 shadow-sm me-1" data-bs-toggle="modal" data-bs-target="#respondModal<?php echo $c['id']; ?>" title="Respond">
                            <i class="fas fa-reply"></i>
                        </button>
                        <a href="?delete=<?php echo $c['id']; ?>" class="btn btn-sm btn-light text-danger rounded-circle p-2 shadow-sm" onclick="return confirm('Delete this complaint forever?')" title="Delete">
                            <i class="fas fa-trash"></i>
                        </a>
                    </td>
                </tr>

                <!-- Respond Modal for this Complaint -->
                <div class="modal fade" id="respondModal<?php echo $c['id']; ?>" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
                            <form method="POST">
                                <div class="modal-header border-0 pb-0">
                                    <h5 class="modal-title fw-bold">Ticket #<?php echo str_pad($c['id'], 4, '0', STR_PAD_LEFT); ?></h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                                    <input type="hidden" name="complaint_id" value="<?php echo $c['id']; ?>">
                                    
                                    <div class="bg-light p-3 rounded-3 mb-4">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span class="fw-bold text-primary"><?php echo htmlspecialchars($c['username']); ?></span>
                                            <small class="text-muted"><?php echo date('M d, h:i A', strtotime($c['created_at'])); ?></small>
                                        </div>
                                        <h6 class="fw-bold text-dark"><?php echo htmlspecialchars($c['subject']); ?></h6>
                                        <p class="text-muted mb-0" style="white-space: pre-wrap;"><?php echo htmlspecialchars($c['message']); ?></p>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark">Admin Response <span class="text-danger">*</span></label>
                                        <textarea name="admin_response" class="form-control bg-light border-0" rows="4" placeholder="Type your official response here..." required><?php echo htmlspecialchars($c['admin_response'] ?? ''); ?></textarea>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label class="form-label fw-bold text-dark">Ticket Status</label>
                                        <select name="status" class="form-select bg-light border-0">
                                            <option value="pending" <?php echo $c['status'] == 'pending' ? 'selected' : ''; ?>>🕒 Pending</option>
                                            <option value="resolved" <?php echo $c['status'] == 'resolved' ? 'selected' : ''; ?>>✅ Resolved</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer border-0 pt-0">
                                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" name="respond_complaint" class="btn btn-primary rounded-pill px-4 shadow-sm">Save & Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <tr><td colspan="6" class="text-center py-5 text-muted border-0">
                    <i class="fas fa-box-open fa-3x mb-3 opacity-50"></i><br>
                    No complaints found. Your inbox is empty!
                </td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<!-- Add Complaint Modal -->
<div class="modal fade" id="addComplaintModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 15px;">
            <form method="POST">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold"><i class="fas fa-plus-circle text-primary me-2"></i>Create New Ticket</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    
                    <div class="alert alert-info bg-soft-primary border-0 text-primary p-3" style="border-radius: 10px;">
                        <i class="fas fa-info-circle me-2"></i>You are logging a complaint on behalf of a user.
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Select Voter <span class="text-danger">*</span></label>
                        <select name="voter_id" class="form-select bg-light border-0" required>
                            <option value="">-- Choose User --</option>
                            <?php foreach($all_users as $u): ?>
                                <option value="<?php echo $u['id']; ?>"><?php echo htmlspecialchars($u['username']); ?> (<?php echo htmlspecialchars($u['email']); ?>)</option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Subject <span class="text-danger">*</span></label>
                        <input type="text" name="subject" class="form-control bg-light border-0" placeholder="E.g. System Error" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-bold text-dark">Complaint Details <span class="text-danger">*</span></label>
                        <textarea name="complaint" class="form-control bg-light border-0" rows="4" placeholder="Describe the issue in detail..." required></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" name="add_complaint" class="btn btn-primary rounded-pill px-4 shadow-sm">Submit Ticket</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function filterComplaints(status, btnElement) {
    // Update active button state
    document.querySelectorAll('.filter-btn').forEach(btn => btn.classList.remove('active'));
    btnElement.classList.add('active');

    // Filter rows
    const rows = document.querySelectorAll('.complaint-row');
    rows.forEach(row => {
        if (status === 'all') {
            row.style.display = '';
        } else {
            if (row.getAttribute('data-status') === status) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        }
    });
}
</script>

<?php require_once '../includes/footer.php'; ?>
