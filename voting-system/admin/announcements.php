<?php
// admin/announcements.php
require_once '../includes/header.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!has_permission('announcements.php')) {
    echo "<h1>Access Denied</h1>"; require_once '../includes/footer.php'; exit;
}

$database = new Database();
$db = $database->getConnection();
$message = "";
$message_type = "";

// Handle Add Announcement
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_announcement'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $message = "Invalid security token.";
        $message_type = "danger";
    } else {
        $title = sanitize_input($_POST['title']);
        $msg = sanitize_input($_POST['message']);
        $user_id = $_SESSION['user_id'];

        $query = "INSERT INTO announcements (title, message, created_by) VALUES (:title, :msg, :uid)";
        $stmt = $db->prepare($query);
        if ($stmt->execute([':title' => $title, ':msg' => $msg, ':uid' => $user_id])) {
            log_action($db, $user_id, "Created Announcement: $title");
            $message = "Announcement posted successfully!";
            $message_type = "success";
        } else {
            $message = "Failed to post announcement.";
            $message_type = "danger";
        }
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $db->prepare("DELETE FROM announcements WHERE id = :id");
    $stmt->execute([':id' => $id]);
    log_action($db, $_SESSION['user_id'], "Deleted Announcement ID: $id");
    header("Location: announcements.php");
    exit;
}

// Fetch Announcements
$annStmt = $db->query("SELECT a.*, u.username FROM announcements a JOIN users u ON a.created_by = u.id ORDER BY a.created_at DESC");
$announcements = $annStmt->fetchAll();
?>

<h2>Announcements</h2>
<?php if($message): ?>
    <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card mb-4">
    <div class="card-header">Post New Announcement</div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <div class="mb-3">
                <label>Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Message</label>
                <textarea name="message" class="form-control" rows="3" required></textarea>
            </div>
            <button type="submit" name="add_announcement" class="btn btn-primary">Post Announcement</button>
        </form>
    </div>
</div>

<h4>Recent Announcements</h4>
<table class="table table-bordered bg-white">
    <thead><tr><th>Title</th><th>Message</th><th>Posted By</th><th>Date</th><th>Action</th></tr></thead>
    <tbody>
        <?php foreach ($announcements as $a): ?>
        <tr>
            <td><?php echo htmlspecialchars($a['title']); ?></td>
            <td><?php echo htmlspecialchars($a['message']); ?></td>
            <td><?php echo htmlspecialchars($a['username']); ?></td>
            <td><?php echo $a['created_at']; ?></td>
            <td>
                <a href="?delete=<?php echo $a['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this announcement?')">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>