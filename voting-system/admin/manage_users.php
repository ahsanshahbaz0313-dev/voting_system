<?php
// admin/manage_users.php
require_once '../includes/header.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!has_permission('manage_users.php')) {
    echo "<h1>Access Denied</h1>";
    require_once '../includes/footer.php';
    exit;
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

// Fetch Users with Roles
$query = "SELECT u.id, u.username, u.email, u.status, r.role_name 
          FROM users u 
          JOIN roles r ON u.role_id = r.id 
          ORDER BY u.id DESC";
$stmt = $db->query($query);
$users = $stmt->fetchAll();
?>

<h2>Manage Users</h2>
<a href="user_add.php" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Add New User</a>

<table class="table table-bordered table-striped bg-white">
    <thead>
        <tr>
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?php echo $user['id']; ?></td>
            <td><?php echo htmlspecialchars($user['username']); ?></td>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
            <td><?php echo $user['role_name']; ?></td>
            <td>
                <span class="badge bg-<?php echo $user['status'] == 'active' ? 'success' : 'danger'; ?>">
                    <?php echo $user['status']; ?>
                </span>
            </td>
            <td>
                <a href="user_edit.php?id=<?php echo $user['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                
                <?php if($user['id'] != $_SESSION['user_id']): ?>
                <form action="../actions/delete_user.php" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this user?');">
                    <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                    <button type="submit" name="delete_user" class="btn btn-sm btn-danger">Delete</button>
                </form>
                <?php else: ?>
                <button class="btn btn-sm btn-secondary" disabled>You</button>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<?php require_once '../includes/footer.php'; ?>