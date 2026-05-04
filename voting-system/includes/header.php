<?php
ob_start();
// includes/header.php
require_once 'auth_check.php';
require_once 'functions.php';

// Helper to highlight active menu
function is_active($page) {
    return (basename($_SERVER['PHP_SELF']) == $page) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - VoteChain</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f8fafc;
            color: #334155;
        }
        h1, h2, h3, h4, h5, h6 { font-family: 'Outfit', sans-serif; font-weight: 700; }
        
        /* Premium Admin Sidebar */
        .sidebar { 
            min-height: 100vh; 
            background: #0f172a; 
            color: #cbd5e1; 
            box-shadow: 4px 0 20px rgba(0,0,0,0.05);
            transition: all 0.3s;
        }
        .sidebar-brand {
            padding: 20px;
            font-size: 1.25rem;
            font-weight: 800;
            color: #fff;
            border-bottom: 1px solid rgba(255,255,255,0.05);
            margin-bottom: 15px;
        }
        .sidebar a.nav-link { 
            color: #94a3b8; 
            text-decoration: none; 
            display: flex;
            align-items: center;
            padding: 12px 20px; 
            margin: 4px 15px;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .sidebar a.nav-link:hover, .sidebar a.nav-link[aria-expanded="true"] { 
            background: rgba(255,255,255,0.05); 
            color: #fff; 
        }
        .sidebar a.nav-link.active { 
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); 
            color: white; 
            box-shadow: 0 4px 15px rgba(37,99,235,0.3);
        }
        .sidebar a.nav-link i:first-child {
            width: 24px;
            margin-right: 10px;
            font-size: 1.1rem;
            text-align: center;
        }
        
        /* Submenu Styling */
        .sidebar .submenu { 
            padding-left: 20px; 
            background: transparent; 
            margin: 0 15px;
            border-left: 1px solid rgba(255,255,255,0.1);
        }
        .sidebar .submenu a {
            padding: 8px 15px;
            color: #64748b;
            text-decoration: none;
            display: block;
            border-radius: 6px;
            margin-bottom: 2px;
            transition: all 0.2s;
        }
        .sidebar .submenu a:hover { color: #fff; background: rgba(255,255,255,0.05); }
        .sidebar .submenu a.text-warning { color: #fbbf24 !important; }
        
        /* Content Area */
        .content { min-height: 100vh; width: 100%; overflow-x: hidden; }
        
        .top-navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        /* Pro Card Design */
        .pro-card {
            background: white;
            border-radius: 16px;
            border: 1px solid #f1f5f9;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .pro-card:hover {
            box-shadow: 0 10px 30px rgba(0,0,0,0.06);
            transform: translateY(-2px);
        }
        
        /* Dark Mode overrides */
        [data-theme="dark"] body { background-color: #0f172a; color: #f8fafc; }
        [data-theme="dark"] .top-navbar, [data-theme="dark"] .pro-card { background-color: #1e293b; border-color: #334155; }
        [data-theme="dark"] .pro-card h1, [data-theme="dark"] .pro-card h2, [data-theme="dark"] .pro-card h3, [data-theme="dark"] .pro-card h4, [data-theme="dark"] .pro-card h5 { color: #f8fafc !important; }
        [data-theme="dark"] .table { color: #f8fafc; }
        [data-theme="dark"] .bg-light { background-color: #1e293b !important; }
        [data-theme="dark"] .text-dark { color: #f8fafc !important; }
        [data-theme="dark"] .text-muted { color: #94a3b8 !important; }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column flex-shrink-0" style="width: 260px;">
        <div class="sidebar-brand d-flex align-items-center">
            <div class="bg-primary rounded p-2 me-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                <i class="fas fa-shield-alt m-0 text-white"></i>
            </div>
            <span>Admin Control</span>
        </div>
        
        <div class="px-3 mt-3 mb-2 text-uppercase" style="font-size: 0.7rem; font-weight: 700; color: #475569; letter-spacing: 1px;">Core</div>
        <ul class="nav flex-column mb-auto">
            <li class="nav-item">
                <a href="index.php" class="nav-link <?php echo is_active('index.php'); ?>">
                    <i class="fas fa-layer-group"></i> Overview
                </a>
            </li>
            
            <!-- User Management -->
            <li class="nav-item mt-2">
                <a href="#userSubmenu" class="nav-link" data-bs-toggle="collapse">
                    <i class="fas fa-users-cog"></i> Users <i class="fas fa-chevron-down ms-auto" style="font-size: 0.8rem; margin-top: 4px;"></i>
                </a>
                <ul class="collapse submenu list-unstyled" id="userSubmenu">
                    <?php if(has_permission('manage_users.php')): ?>
                    <li><a href="manage_users.php">All Users</a></li>
                    <li><a href="manage_voters.php">Manage Voters</a></li>
                    <li><a href="user_add.php">Add User</a></li>
                    <?php endif; ?>
                </ul>
            </li>

            <!-- Election Management -->
            <li class="nav-item mt-1">
                <a href="#electionSubmenu" class="nav-link" data-bs-toggle="collapse">
                    <i class="fas fa-poll-h"></i> Elections <i class="fas fa-chevron-down ms-auto" style="font-size: 0.8rem; margin-top: 4px;"></i>
                </a>
                <ul class="collapse submenu list-unstyled" id="electionSubmenu">
                    <?php if(has_permission('manage_elections.php')): ?>
                    <li><a href="manage_elections.php">All Elections</a></li>
                    <li><a href="approve_elections.php" class="text-warning"><i class="fas fa-clipboard-check me-1"></i> Moderation Queue</a></li>
                    <li><a href="manage_candidates.php">Manage Candidates</a></li>
                    <li><a href="results.php">View Results</a></li>
                    <?php endif; ?>
                </ul>
            </li>

            <div class="px-3 mt-4 mb-2 text-uppercase" style="font-size: 0.7rem; font-weight: 700; color: #475569; letter-spacing: 1px;">System</div>

            <?php if(has_permission('announcements.php')): ?>
            <li class="nav-item"><a href="announcements.php" class="nav-link <?php echo is_active('announcements.php'); ?>"><i class="fas fa-bullhorn"></i> Announcements</a></li>
            <?php endif; ?>

            <?php if(has_permission('manage_users.php')): ?>
            <li class="nav-item"><a href="complaints.php" class="nav-link <?php echo is_active('complaints.php'); ?>"><i class="fas fa-exclamation-circle"></i> Complaints</a></li>
            <?php endif; ?>

            <?php if(has_permission('audit_logs.php')): ?>
            <li class="nav-item"><a href="audit_logs.php" class="nav-link <?php echo is_active('audit_logs.php'); ?>"><i class="fas fa-history"></i> Audit Logs</a></li>
            <?php endif; ?>

            <?php if(has_permission('manage_roles.php')): ?>
            <li class="nav-item"><a href="manage_roles.php" class="nav-link <?php echo is_active('manage_roles.php'); ?>"><i class="fas fa-user-shield"></i> Permissions</a></li>
            <?php endif; ?>
        </ul>

        <div class="mt-auto p-3 m-3" style="background: rgba(255,255,255,0.03); border-radius: 12px; border: 1px solid rgba(255,255,255,0.05);">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-gradient bg-primary rounded-circle d-flex align-items-center justify-content-center text-white me-2 shadow-sm" style="width: 40px; height: 40px;">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div>
                    <strong class="d-block text-white" style="line-height: 1.2;"><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                    <small style="color: #64748b;">Administrator</small>
                </div>
            </div>
            <a href="../actions/logout.php" class="btn btn-sm btn-outline-danger w-100 rounded-pill">
                <i class="fas fa-power-off me-1"></i> Sign Out
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="content bg-light">
        <div class="top-navbar">
            <div>
                <h5 class="mb-0 fw-bold text-dark">Admin Control Center</h5>
            </div>
            <div class="d-flex align-items-center">
                <button id="theme-toggle" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 40px; height: 40px;">
                    <i class="fas fa-moon text-secondary"></i>
                </button>
                <a href="../profile.php" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 40px; height: 40px;">
                    <i class="fas fa-cog text-secondary"></i>
                </a>
                <a href="../index.php" class="btn btn-primary rounded-pill shadow-sm px-4" target="_blank">
                    <i class="fas fa-external-link-alt me-2"></i>Live Site
                </a>
            </div>
        </div>
        <div class="container-fluid p-4">