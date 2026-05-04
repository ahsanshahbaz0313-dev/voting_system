<?php
// profile.php
require_once 'includes/header.php';
require_once 'config/database.php';
require_once 'includes/functions.php';

$database = new Database();
$db = $database->getConnection();
$user_id = $_SESSION['user_id'];
$message = "";
$message_type = "";

// Fetch User Data
$stmt = $db->prepare("SELECT u.*, r.role_name FROM users u 
                      JOIN roles r ON u.role_id = r.id 
                      WHERE u.id = :id");
$stmt->execute([':id' => $user_id]);
$user = $stmt->fetch();

// Handle Profile Update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_profile'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $message = "Invalid security token.";
        $message_type = "danger";
    } else {
        $email = sanitize_input($_POST['email']);
        $current_password = $_POST['current_password'];
        $new_password = $_POST['new_password'];
        $confirm_password = $_POST['confirm_password'];

        // Verify current password
        if (!password_verify($current_password, $user['password'])) {
            $message = "Current password is incorrect.";
            $message_type = "danger";
        } elseif (!empty($new_password)) {
            if ($new_password !== $confirm_password) {
                $message = "New passwords do not match.";
                $message_type = "danger";
            } elseif (strlen($new_password) < 6) {
                $message = "Password must be at least 6 characters.";
                $message_type = "danger";
            } else {
                // Update with new password
                $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
                $query = "UPDATE users SET email=:email, password=:pass WHERE id=:id";
                $params = [':email' => $email, ':pass' => $hashed_password, ':id' => $user_id];
            }
        } else {
            // Update without password change
            $query = "UPDATE users SET email=:email WHERE id=:id";
            $params = [':email' => $email, ':id' => $user_id];
        }

        if (empty($message)) {
            $stmt = $db->prepare($query);
            if ($stmt->execute($params)) {
                $message = "Profile updated successfully!";
                $message_type = "success";
                // Refresh user data
                $stmt = $db->prepare("SELECT u.*, r.role_name FROM users u 
                                      JOIN roles r ON u.role_id = r.id 
                                      WHERE u.id = :id");
                $stmt->execute([':id' => $user_id]);
                $user = $stmt->fetch();
            } else {
                $message = "Failed to update profile.";
                $message_type = "danger";
            }
        }
    }
}
?>

<div class="container mt-4">
    <h2>My Profile</h2>
    
    <?php if($message): ?>
        <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card text-center">
                <div class="card-body">
                    <i class="fas fa-user-circle fa-5x text-secondary mb-3"></i>
                    <h4><?php echo htmlspecialchars($user['username']); ?></h4>
                    <span class="badge bg-primary"><?php echo htmlspecialchars($user['role_name']); ?></span>
                    <p class="mt-3 text-muted">Member since <?php echo date('M Y', strtotime($user['created_at'])); ?></p>
                    <span class="badge bg-<?php echo $user['status'] == 'active' ? 'success' : 'danger'; ?>">
                        <?php echo ucfirst($user['status']); ?>
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-8 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Update Profile</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
                        
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" value="<?php echo htmlspecialchars($user['username']); ?>" disabled>
                            <small class="text-muted">Username cannot be changed</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" name="email" 
                                   value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>

                        <hr>
                        <h6>Change Password (Optional)</h6>

                        <div class="mb-3">
                            <label class="form-label">Current Password</label>
                            <input type="password" class="form-control" name="current_password" required>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">New Password</label>
                                <input type="password" class="form-control" name="new_password" placeholder="Leave empty to keep current">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" name="confirm_password" placeholder="Leave empty to keep current">
                            </div>
                        </div>

                        <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
                        <a href="index.php" class="btn btn-secondary">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>