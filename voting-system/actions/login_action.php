<?php
// actions/login_action.php
session_start();
require_once '../config/database.php';
require_once '../includes/functions.php';

// Initialize login attempts in session
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = 0;
    $_SESSION['lockout_time'] = 0;
}

// Check if account is locked
if ($_SESSION['login_attempts'] >= 5 && time() < $_SESSION['lockout_time']) {
    $remaining = $_SESSION['lockout_time'] - time();
    $_SESSION['error'] = "Too many failed attempts. Try again in " . ceil($remaining/60) . " minutes.";
    header("Location: ../index.php");
    exit;
} elseif ($_SESSION['login_attempts'] >= 5 && time() >= $_SESSION['lockout_time']) {
    // Reset after lockout period
    $_SESSION['login_attempts'] = 0;
    $_SESSION['lockout_time'] = 0;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $_SESSION['error'] = "Please fill in all fields.";
        header("Location: ../index.php");
        exit;
    }

    $database = new Database();
    $db = $database->getConnection();

    $query = "SELECT id, username, password, role_id, status FROM users WHERE username = :username LIMIT 1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":username", $username);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $row = $stmt->fetch();

        if (password_verify($password, $row['password'])) {
            
            if ($row['status'] !== 'active') {
                $_SESSION['error'] = "Your account has been blocked.";
                header("Location: ../index.php");
                exit;
            }

            // Reset login attempts on successful login
            $_SESSION['login_attempts'] = 0;
            $_SESSION['lockout_time'] = 0;

            session_regenerate_id(true);

            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role_id'] = $row['role_id'];

            // Log Login
            log_action($db, $row['id'], "User Login - IP: " . $_SERVER['REMOTE_ADDR']);

            $permQuery = "SELECT page_url, can_view, can_edit FROM permissions WHERE role_id = :role_id";
            $permStmt = $db->prepare($permQuery);
            $permStmt->bindParam(":role_id", $row['role_id']);
            $permStmt->execute();
            $_SESSION['permissions'] = $permStmt->fetchAll();

            if ($row['role_id'] == 1) {
                header("Location: ../admin/index.php");
            } elseif ($row['role_id'] == 3) {
                header("Location: ../candidate/index.php");
            } else {
                header("Location: ../voter/index.php");
            }
            exit;

        } else {
            // Failed attempt
            $_SESSION['login_attempts']++;
            if ($_SESSION['login_attempts'] >= 5) {
                $_SESSION['lockout_time'] = time() + 300; // 5 minutes lockout
                $_SESSION['error'] = "Account locked for 5 minutes due to too many failed attempts.";
            } else {
                $_SESSION['error'] = "Invalid password. " . (5 - $_SESSION['login_attempts']) . " attempts remaining.";
            }
            header("Location: ../index.php");
            exit;
        }
    } else {
        $_SESSION['login_attempts']++;
        $_SESSION['error'] = "User not found.";
        header("Location: ../index.php");
        exit;
    }
} else {
    header("Location: ../index.php");
    exit;
}
?>