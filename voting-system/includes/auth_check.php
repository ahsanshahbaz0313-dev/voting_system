<?php
// includes/auth_check.php

session_start();

// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

// 2. Helper Function to Check Permissions
function has_permission($page_name) {
    // Super Admin (Role ID 1) usually has all access, but let's check DB strictly
    if (!isset($_SESSION['permissions'])) {
        return false;
    }

    foreach ($_SESSION['permissions'] as $perm) {
        // Check if the page URL contains the page name
        if (strpos($perm['page_url'], $page_name) !== false && $perm['can_view'] == 1) {
            return true;
        }
    }
    return false;
}

// 3. Optional: Strict Page Protection (Uncomment to enforce strictly)
/*
$current_page = basename($_SERVER['PHP_SELF']);
if (!has_permission($current_page) && $_SESSION['role_id'] != 1) {
    die("<h1>Access Denied</h1><p>You do not have permission to view this page.</p><a href='index.php'>Go Back</a>");
}
*/
?>