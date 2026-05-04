<?php
// admin/manage_roles.php
require_once '../includes/header.php';
require_once '../config/database.php';

if (!has_permission('manage_roles.php')) {
    echo "<h1>Access Denied</h1>";
    require_once '../includes/footer.php';
    exit;
}

$database = new Database();
$db = $database->getConnection();

// Handle Form Submission (Update Permissions)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_permissions'])) {
    $role_id = $_POST['role_id'];
    $pages = $_POST['pages'] ?? []; // Array of page URLs

    // 1. Delete existing permissions for this role
    $delStmt = $db->prepare("DELETE FROM permissions WHERE role_id = :role_id");
    $delStmt->execute([':role_id' => $role_id]);

    // 2. Insert new permissions
    if (!empty($pages)) {
        $insStmt = $db->prepare("INSERT INTO permissions (role_id, page_url, can_view, can_edit) VALUES (:role_id, :page_url, 1, 1)");
        foreach ($pages as $page) {
            $insStmt->execute([':role_id' => $role_id, ':page_url' => $page]);
        }
    }
    $success_msg = "Permissions updated successfully!";
}

// Fetch All Roles
$rolesStmt = $db->query("SELECT * FROM roles");
$roles = $rolesStmt->fetchAll();

// Define Available System Pages (This should ideally be dynamic too, but hardcoded list for setup)
$system_pages = [
    'admin/index.php',
    'admin/manage_users.php',
    'admin/manage_elections.php',
    'admin/announcement.php',
    'admin/audit_logs.php',
    'admin/manage_roles.php',
    'voter/index.php',
    'voter/cast_vote.php'
];
?>

<h2>Manage Roles & Permissions</h2>
<?php if(isset($success_msg)): ?>
    <div class="alert alert-success"><?php echo $success_msg; ?></div>
<?php endif; ?>

<div class="row">
    <?php foreach ($roles as $role): ?>
    <div class="col-md-6 mb-4">
        <div class="card">
            <div class="card-header bg-dark text-white">
                Role: <?php echo htmlspecialchars($role['role_name']); ?>
            </div>
            <div class="card-body">
                <form method="POST">
                    <input type="hidden" name="role_id" value="<?php echo $role['id']; ?>">
                    <h6>Access Permissions:</h6>
                    <?php foreach ($system_pages as $page): ?>
                        <?php
                        // Check if this role already has this permission
                        $checkStmt = $db->prepare("SELECT id FROM permissions WHERE role_id = :rid AND page_url = :purl");
                        $checkStmt->execute([':rid' => $role['id'], ':purl' => $page]);
                        $has_access = $checkStmt->rowCount() > 0;
                        ?>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" 
                                   name="pages[]" value="<?php echo $page; ?>" 
                                   id="p_<?php echo $role['id'] ?>_<?php echo md5($page); ?>"
                                   <?php echo $has_access ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="p_<?php echo $role['id'] ?>_<?php echo md5($page); ?>">
                                <?php echo $page; ?>
                            </label>
                        </div>
                    <?php endforeach; ?>
                    <button type="submit" name="update_permissions" class="btn btn-primary mt-3">Save Permissions</button>
                </form>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once '../includes/footer.php'; ?>