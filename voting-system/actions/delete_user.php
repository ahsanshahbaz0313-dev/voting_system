<?php
// actions/delete_user.php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role_id'] != 1) {
    header("Location: ../index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_user'])) {
    if (!verify_csrf_token($_POST['csrf_token'])) {
        $_SESSION['error'] = "Invalid security token.";
        header("Location: ../admin/manage_users.php");
        exit;
    }

    $user_id = $_POST['user_id'];

    // Prevent deleting yourself
    if ($user_id == $_SESSION['user_id']) {
        $_SESSION['error'] = "You cannot delete your own account.";
        header("Location: ../admin/manage_users.php");
        exit;
    }

    $database = new Database();
    $db = $database->getConnection();

    try {
        $db->beginTransaction();

        // 1. Delete Audit Logs (Confirmed column: user_id)
        $stmt = $db->prepare("DELETE FROM audit_logs WHERE user_id = :id");
        $stmt->execute([':id' => $user_id]);

        // 2. Delete Votes (Actual column: voter_id)
        $stmt = $db->prepare("DELETE FROM votes WHERE voter_id = :id");
        $stmt->execute([':id' => $user_id]);

        // 3. Delete Complaints (Actual column: voter_id)
        $stmt = $db->prepare("DELETE FROM complaints WHERE voter_id = :id");
        $stmt->execute([':id' => $user_id]);

        // 4. Handle Candidate profile (Actual column: user_id)
        $stmt = $db->prepare("DELETE FROM candidates WHERE user_id = :id");
        $stmt->execute([':id' => $user_id]);

        // 5. Handle Elections created by this user (Actual column: created_by)
        $stmt = $db->prepare("UPDATE elections SET created_by = NULL WHERE created_by = :id");
        $stmt->execute([':id' => $user_id]);

        // 6. Finally, delete the User
        $stmt = $db->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute([':id' => $user_id]);

        $db->commit();
        $_SESSION['success'] = "User and all related records deleted successfully.";
    } catch (Exception $e) {
        if ($db->inTransaction()) {
            $db->rollBack();
        }
        $_SESSION['error'] = "Failed to delete user: " . $e->getMessage();
    }
}

header("Location: ../admin/manage_users.php");
exit;
?>