<?php
// admin/user_add.php
require_once '../includes/header.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

// Check Permission
if (!has_permission('manage_users.php')) {
    echo "<h1>Access Denied</h1>";
    require_once '../includes/footer.php';
    exit;
}

$database = new Database();
$db = $database->getConnection();
$message = "";
$message_type = "";

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_user'])) {
    
    // Verify CSRF Token
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $message = "Invalid security token.";
        $message_type = "danger";
    } else {
        $username = sanitize_input($_POST['username']);
        $email = sanitize_input($_POST['email']);
        $password = $_POST['password'];
        $role_id = $_POST['role_id'];
        $status = $_POST['status'];

        // Validation
        if (empty($username) || empty($email) || empty($password)) {
            $message = "All fields are required.";
            $message_type = "warning";
        } else {
            // Check if username or email already exists
            $checkStmt = $db->prepare("SELECT id FROM users WHERE username = :user OR email = :email");
            $checkStmt->execute([':user' => $username, ':email' => $email]);
            
            if ($checkStmt->rowCount() > 0) {
                $message = "Username or Email already exists.";
                $message_type = "danger";
            } else {
                // Hash Password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert User
                $query = "INSERT INTO users (username, email, password, role_id, status) VALUES (:user, :email, :pass, :role, :status)";
                $stmt = $db->prepare($query);
                
                if ($stmt->execute([':user' => $username, ':email' => $email, ':pass' => $hashed_password, ':role' => $role_id, ':status' => $status])) {
                    $message = "User added successfully!";
                    $message_type = "success";
                    // Clear form data could be done via JS, but here we just show success
                } else {
                    $message = "Failed to add user.";
                    $message_type = "danger";
                }
            }
        }
    }
}

// Fetch Roles for Dropdown
$rolesStmt = $db->query("SELECT * FROM roles");
$roles = $rolesStmt->fetchAll();
?>

<h2>Add New User</h2>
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
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required minlength="6">
                    <small class="text-muted">Minimum 6 characters</small>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="role_id" class="form-label">Role</label>
                    <select class="form-select" id="role_id" name="role_id" required>
                        <option value="" selected disabled>Select Role</option>
                        <?php foreach ($roles as $role): ?>
                            <option value="<?php echo $role['id']; ?>"><?php echo htmlspecialchars($role['role_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="active" selected>Active</option>
                    <option value="blocked">Blocked</option>
                </select>
            </div>

            <button type="submit" name="add_user" class="btn btn-primary">Create User</button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>