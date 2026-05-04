<?php
// actions/register_action.php
session_start();
require_once '../config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($username) || empty($email) || empty($password)) {
        $_SESSION['error'] = "Please fill in all required fields.";
        header("Location: ../index.php");
        exit;
    }

    if ($password !== $confirm_password) {
        $_SESSION['error'] = "Passwords do not match.";
        header("Location: ../index.php");
        exit;
    }

    $database = new Database();
    $db = $database->getConnection();

    // Check if username or email already exists
    $checkQuery = "SELECT id FROM users WHERE username = :uname OR email = :email";
    $checkStmt = $db->prepare($checkQuery);
    $checkStmt->execute([':uname' => $username, ':email' => $email]);
    
    if ($checkStmt->rowCount() > 0) {
        $_SESSION['error'] = "Username or Email already exists. Please try another or log in.";
        header("Location: ../index.php");
        exit;
    }

    // Insert new user
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Default role_id = 2 (Voter)
    $insertQuery = "INSERT INTO users (username, email, password, role_id, status) VALUES (:uname, :email, :pass, 2, 'active')";
    $stmt = $db->prepare($insertQuery);
    
    if ($stmt->execute([':uname' => $username, ':email' => $email, ':pass' => $hashed_password])) {
        $_SESSION['success'] = "Registration successful! You can now log in.";
        header("Location: ../index.php");
    } else {
        $_SESSION['error'] = "Something went wrong during registration.";
        header("Location: ../index.php");
    }
    exit;
} else {
    header("Location: ../index.php");
    exit;
}
?>
