<?php
// admin/manage_voters.php
require_once '../includes/header.php';
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!has_permission('manage_users.php')) {
    echo "<h1>Access Denied</h1>"; require_once '../includes/footer.php'; exit;
}

$database = new Database();
$db = $database->getConnection();
$message = "";
$message_type = "";

// Handle Add Voter
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_voter'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $message = "Invalid security token.";
        $message_type = "danger";
    } else {
        $username = sanitize_input($_POST['username']);
        $email = sanitize_input($_POST['email']);
        $password = $_POST['password'];
        $cnic = sanitize_input($_POST['cnic'] ?? '');
        $student_id = sanitize_input($_POST['student_id'] ?? '');
        $department = sanitize_input($_POST['department'] ?? '');
        
        $checkStmt = $db->prepare("SELECT id FROM users WHERE username = :user OR email = :email OR cnic = :cnic");
        $checkStmt->execute([':user' => $username, ':email' => $email, ':cnic' => $cnic]);
        
        if ($checkStmt->rowCount() > 0) {
            $message = "User already exists.";
            $message_type = "danger";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $role_id = 2; // Voter Role
            
            $query = "INSERT INTO users (username, email, password, role_id, cnic, student_id, department, status) 
                      VALUES (:user, :email, :pass, :role, :cnic, :sid, :dept, 'active')";
            $stmt = $db->prepare($query);
            
            if ($stmt->execute([':user'=>$username, ':email'=>$email, ':pass'=>$hashed_password, ':role'=>$role_id, ':cnic'=>$cnic, ':sid'=>$student_id, ':dept'=>$department])) {
                log_action($db, $_SESSION['user_id'], "Added Voter: $username");
                $message = "Voter added successfully!";
                $message_type = "success";
            } else {
                $message = "Failed to add voter.";
                $message_type = "danger";
            }
        }
    }
}

// Handle Status Toggle
if (isset($_GET['toggle']) && isset($_GET['vid'])) {
    $vid = $_GET['vid'];
    $stmt = $db->prepare("SELECT status FROM users WHERE id = :id");
    $stmt->execute([':id' => $vid]);
    $user = $stmt->fetch();
    
    $new_status = ($user['status'] == 'active') ? 'suspended' : 'active';
    $update = $db->prepare("UPDATE users SET status = :status WHERE id = :id");
    $update->execute([':status' => $new_status, ':id' => $vid]);
    log_action($db, $_SESSION['user_id'], "Changed voter $vid status to $new_status");
    header("Location: manage_voters.php");
    exit;
}

// Fetch Voters
$voterQuery = "SELECT u.*, r.role_name FROM users u 
               JOIN roles r ON u.role_id = r.id 
               WHERE u.role_id = 2 
               ORDER BY u.id DESC";
$voters = $db->query($voterQuery)->fetchAll();

// Fetch Departments for Dropdown
$deptQuery = "SELECT DISTINCT department FROM users WHERE department IS NOT NULL";
$departments = $db->query($deptQuery)->fetchAll();
?>

<h2>Manage Voters</h2>
<a href="user_add.php" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Add New Voter</a>

<?php if($message): ?>
    <div class="alert alert-<?php echo $message_type; ?>"><?php echo $message; ?></div>
<?php endif; ?>

<!-- Add Voter Form -->
<div class="card mb-4">
    <div class="card-header">Quick Add Voter</div>
    <div class="card-body">
        <form method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo generate_csrf_token(); ?>">
            <div class="row">
                <div class="col-md-2 mb-3">
                    <input type="text" name="username" class="form-control" placeholder="Username" required>
                </div>
                <div class="col-md-3 mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                </div>
                <div class="col-md-2 mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                </div>
                <div class="col-md-2 mb-3">
                    <input type="text" name="cnic" class="form-control" placeholder="CNIC Number">
                </div>
                <div class="col-md-2 mb-3">
                    <input type="text" name="student_id" class="form-control" placeholder="Student ID">
                </div>
                <div class="col-md-1 mb-3">
                    <select name="department" class="form-select">
                        <option value="">Dept</option>
                        <option value="CS">Computer Science</option>
                        <option value="SE">Software Engineering</option>
                        <option value="IT">Information Technology</option>
                        <option value="EE">Electrical Engineering</option>
                    </select>
                </div>
                <div class="col-md-1 mb-3">
                    <button type="submit" name="add_voter" class="btn btn-success">Add</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Voters Table -->
<div class="card">
    <div class="card-body p-0">
        <table class="table table-striped mb-0">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Student ID/CNIC</th>
                    <th>Department</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($voters as $v): ?>
                <tr>
                    <td><?php echo $v['id']; ?></td>
                    <td><?php echo htmlspecialchars($v['username']); ?></td>
                    <td><?php echo htmlspecialchars($v['email']); ?></td>
                    <td><?php echo htmlspecialchars($v['student_id'] ?? $v['cnic'] ?? 'N/A'); ?></td>
                    <td><?php echo htmlspecialchars($v['department'] ?? 'N/A'); ?></td>
                    <td>
                        <span class="badge bg-<?php echo $v['status'] == 'active' ? 'success' : 'danger'; ?>">
                            <?php echo ucfirst($v['status']); ?>
                        </span>
                    </td>
                    <td>
                        <a href="?toggle=<?php echo $v['id']; ?>&vid=<?php echo $v['id']; ?>" class="btn btn-sm btn-warning">
                            <?php echo $v['status'] == 'active' ? 'Suspend' : 'Activate'; ?>
                        </a>
                        <a href="user_edit.php?id=<?php echo $v['id']; ?>" class="btn btn-sm btn-info">Edit</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>