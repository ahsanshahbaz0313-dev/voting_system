<?php
// admin/user_edit.php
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
$user_id = $_GET['id'] ?? 0;
$message = "";
$message_type = "";

// Fetch User Data
$stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
$stmt->execute([':id' => $user_id]);
$user = $stmt->fetch();

if (!$user) {
    echo "<div class='alert alert-danger'>User not found.</div>";
    require_once '../includes/footer.php';
    exit;
}

// Handle Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_user'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $message = "Invalid security token.";
        $message_type = "danger";
    } else {
        $username = sanitize_input($_POST['username']);
        $email = sanitize_input($_POST['email']);
        $role_id = $_POST['role_id'];
        $status = $_POST['status'];
        $password = $_POST['password']; // Optional update

        // Check duplicate (excluding current user)
        $checkStmt = $db->prepare("SELECT id FROM users WHERE (username = :user OR email = :email) AND id != :id");
        $checkStmt->execute([':user' => $username, ':email' => $email, ':id' => $user_id]);
        
        if ($checkStmt->rowCount() > 0) {
            $message = "Username or Email already exists.";
            $message_type = "danger";
        } else {
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $query = "UPDATE users SET username=:user, email=:email, role_id=:role, status=:status, password=:pass WHERE id=:id";
                $params = [':user'=>$username, ':email'=>$email, ':role'=>$role_id, ':status'=>$status, ':pass'=>$hashed_password, ':id'=>$user_id];
            } else {
                $query = "UPDATE users SET username=:user, email=:email, role_id=:role, status=:status WHERE id=:id";
                $params = [':user'=>$username, ':email'=>$email, ':role'=>$role_id, ':status'=>$status, ':id'=>$user_id];
            }

            $stmt = $db->prepare($query);
            if ($stmt->execute($params)) {
                $message = "User updated successfully!";
                $message_type = "success";
                // Refresh user data
                $stmt = $db->prepare("SELECT * FROM users WHERE id = :id");
                $stmt->execute([':id' => $user_id]);
                $user = $stmt->fetch();
            } else {
                $message = "Failed to update user.";
                $message_type = "danger";
            }
        }
    }
}

// Fetch Roles
$rolesStmt = $db->query("SELECT * FROM roles");
$roles = $rolesStmt->fetchAll();
?>

<h2>Edit User</h2>
<a href="manage_users.php" class="btn btn-secondary mb-3">Back to Users</a>

<?php if($message): ?>
    <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">New Password (Leave empty to keep current)</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="******">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="role_id" class="form-label">Role</label>
                    <select class="form-select" id="role_id" name="role_id" required>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?php echo $role['id']; ?>" <?php echo ($role['id'] == $user['role_id']) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($role['role_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="active" <?php echo ($user['status'] == 'active') ? 'selected' : ''; ?>>Active</option>
                    <option value="blocked" <?php echo ($user['status'] == 'blocked') ? 'selected' : ''; ?>>Blocked</option>
                </select>
            </div>

            <button type="submit" name="update_user" class="btn btn-primary">Update User</button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>