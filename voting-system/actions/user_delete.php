<?php
// actions/user_delete.php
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
        $stmt = $db->prepare("DELETE FROM users WHERE id = :id");
        $stmt->execute([':id' => $user_id]);
        
        // Log Action
        log_action($db, $_SESSION['user_id'], 'delete_user', "Deleted user ID: $user_id");

        $_SESSION['success'] = "User deleted successfully.";
    } catch (PDOException $e) {
        $_SESSION['error'] = "Failed to delete user. They may have cast votes.";
    }
}

header("Location: ../admin/manage_users.php");
exit;
?>