<?php
// voter/complaints.php
require_once '../includes/voter_header.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

$database = new Database();
$db = $database->getConnection();
$voter_id = $_SESSION['user_id'];
$message = "";
$message_type = "";

// Submit Complaint
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['submit_complaint'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $message = "Invalid security token.";
        $message_type = "danger";
    } else {
        $subject = sanitize_input($_POST['subject']);
        $complaint = sanitize_input($_POST['complaint']);
        
        $query = "INSERT INTO complaints (voter_id, subject, message, status) VALUES (:vid, :sub, :msg, 'pending')";
        $stmt = $db->prepare($query);
        if ($stmt->execute([':vid'=>$voter_id, ':sub'=>$subject, ':msg'=>$complaint])) {
            $message = "Complaint submitted successfully!";
            $message_type = "success";
        } else {
            $message = "Failed to submit complaint.";
            $message_type = "danger";
        }
    }
}

// Fetch User Complaints
$compQuery = $db->prepare("SELECT * FROM complaints WHERE voter_id = :vid ORDER BY created_at DESC");
$compQuery->execute([':vid'=>$voter_id]);
$complaints = $compQuery->fetchAll();
?>

<h2>Submit Complaint / Feedback</h2>

<?php if($message): ?>
    <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header">New Complaint</div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <div class="mb-3">
                <label>Subject</label>
                <input type="text" name="subject" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Complaint Details</label>
                <textarea name="complaint" class="form-control" rows="4" required></textarea>
            </div>
            <button type="submit" name="submit_complaint" class="btn btn-primary">Submit Complaint</button>
        </form>
    </div>
</div>

<h4>My Complaints</h4>
<table class="table table-bordered bg-white">
    <thead><tr><th>Subject</th><th>Message</th><th>Status</th><th>Admin Response</th><th>Date</th></tr></thead>
    <tbody>
        <?php foreach ($complaints as $c): ?>
        <tr>
            <td><?php echo htmlspecialchars($c['subject']); ?></td>
            <td><?php echo htmlspecialchars($c['message']); ?></td>
            <td>
                <span class="badge bg-<?php echo $c['status'] == 'resolved' ? 'success' : 'warning'; ?>">
                    <?php echo ucfirst($c['status']); ?>
                </span>
            </td>
            <td><?php echo htmlspecialchars($c['admin_response'] ?? 'Pending'); ?></td>
            <td><?php echo $c['created_at']; ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>