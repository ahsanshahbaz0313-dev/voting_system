<?php
// admin/audit_logs.php
require_once '../includes/header.php';
require_once '../config/database.php';

if (!has_permission('audit_logs.php')) {
    echo "<h1>Access Denied</h1>"; require_once '../includes/footer.php'; exit;
}

$database = new Database();
$db = $database->getConnection();

// Fetch Logs
$logStmt = $db->query("SELECT l.*, u.username FROM audit_logs l LEFT JOIN users u ON l.user_id = u.id ORDER BY l.created_at DESC LIMIT 100");
$logs = $logStmt->fetchAll();
?>

<h2>Audit Logs</h2>
<div class="alert alert-info">Showing last 100 system activities.</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Action</th>
                    <th>IP Address</th>
                    <th>Time</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                <tr>
                    <td><?php echo $log['id']; ?></td>
                    <td><?php echo $log['username'] ? htmlspecialchars($log['username']) : 'System'; ?></td>
                    <td><?php echo htmlspecialchars($log['action']); ?></td>
                    <td><code><?php echo $log['ip_address']; ?></code></td>
                    <td><?php echo $log['created_at']; ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>