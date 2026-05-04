<?php
// includes/functions.php

function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

function redirect($url) {
    header("Location: " . $url);
    exit;
}

function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf_token($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// New Function: Log Admin Actions
function log_action($db, $user_id, $action) {
    $ip = $_SERVER['REMOTE_ADDR'];
    $query = "INSERT INTO audit_logs (user_id, action, ip_address) VALUES (:uid, :action, :ip)";
    $stmt = $db->prepare($query);
    $stmt->execute([':uid' => $user_id, ':action' => $action, ':ip' => $ip]);
}
?>