<?php
// admin/manage_elections.php
require_once '../includes/header.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!has_permission('manage_elections.php')) {
    echo "<h1>Access Denied</h1>"; require_once '../includes/footer.php'; exit;
}

$database = new Database();
$db = $database->getConnection();

// Display Messages
if (isset($_SESSION['success'])) {
    echo "<div class='alert alert-success'>" . $_SESSION['success'] . "</div>";
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    echo "<div class='alert alert-danger'>" . $_SESSION['error'] . "</div>";
    unset($_SESSION['error']);
}

// Handle Create Election
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_election'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $_SESSION['error'] = "Invalid security token.";
        header("Location: manage_elections.php");
        exit;
    }

    $title = sanitize_input($_POST['title']);
    $desc = sanitize_input($_POST['description']);
    $start = $_POST['start_date'];
    $end = $_POST['end_date'];
    
    $query = "INSERT INTO elections (title, description, start_date, end_date, status, created_by) VALUES (:title, :desc, :start, :end, 'active', :uid)";
    $stmt = $db->prepare($query);
    $stmt->execute([':title'=>$title, ':desc'=>$desc, ':start'=>$start, ':end'=>$end, ':uid'=>$_SESSION['user_id']]);
    $_SESSION['success'] = "Election Created Successfully!";
    header("Location: manage_elections.php");
    exit;
}

// Fetch Elections
$elecQuery = "SELECT e.*, u.username as creator_name FROM elections e LEFT JOIN users u ON e.created_by = u.id ORDER BY e.id DESC";
$elections = $db->query($elecQuery)->fetchAll();
?>

<h2>Manage Elections</h2>

<!-- Create Election Form -->
<div class="card mb-4">
    <div class="card-header">Create New Election</div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Election Title</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Description</label>
                    <input type="text" name="description" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>Start Date</label>
                    <input type="datetime-local" name="start_date" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label>End Date</label>
                    <input type="datetime-local" name="end_date" class="form-control" required>
                </div>
            </div>
            <button type="submit" name="create_election" class="btn btn-primary">Create Election</button>
        </form>
    </div>
</div>

<!-- Elections List -->
<table class="table table-bordered bg-white">
    <thead><tr><th>ID</th><th>Title</th><th>Created By</th><th>Start</th><th>End</th><th>Status</th><th>Actions</th></tr></thead>
    <tbody>
        <?php foreach ($elections as $e): 
            $now = date('Y-m-d H:i:s');
            $status_class = 'secondary';
            if ($e['status'] == 'active' && $now >= $e['start_date'] && $now <= $e['end_date']) {
                $status_class = 'success';
            } elseif ($now > $e['end_date']) {
                $status_class = 'danger';
            }
        ?>
        <tr>
            <td><?php echo $e['id']; ?></td>
            <td><?php echo htmlspecialchars($e['title']); ?></td>
            <td><?php echo htmlspecialchars($e['creator_name'] ?? 'System/Unknown'); ?></td>
            <td><?php echo $e['start_date']; ?></td>
            <td><?php echo $e['end_date']; ?></td>
            <td><span class="badge bg-<?php echo $status_class; ?>"><?php echo $e['status']; ?></span></td>
            <td>
                <a href="manage_candidates.php?election_id=<?php echo $e['id']; ?>" class="btn btn-sm btn-warning">Candidates</a>
                <a href="results.php?election_id=<?php echo $e['id']; ?>" class="btn btn-sm btn-success">Results</a>
                
                <!-- Delete Button -->
                <form action="../actions/delete_election.php" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this election?');">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <input type="hidden" name="election_id" value="<?php echo $e['id']; ?>">
                    <button type="submit" name="delete_election" class="btn btn-sm btn-danger">Delete</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>