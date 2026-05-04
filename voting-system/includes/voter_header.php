<?php
ob_start();
// includes/voter_header.php
require_once 'functions.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

// Function to check active link
function is_active($page) {
    return (basename($_SERVER['PHP_SELF']) == $page) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Portal - Voting System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f4f7f6;
            color: #333;
        }
        
        /* Pro Sidebar Design */
        .sidebar { 
            min-height: 100vh; 
            background: linear-gradient(180deg, #1e3c72 0%, #2a5298 100%); 
            color: white; 
            box-shadow: 4px 0 15px rgba(0,0,0,0.05);
            z-index: 1000;
        }
        .sidebar-brand {
            padding: 20px;
            font-size: 1.25rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 15px;
        }
        .sidebar a { 
            color: rgba(255,255,255,0.8); 
            text-decoration: none; 
            display: flex;
            align-items: center;
            padding: 12px 20px; 
            margin: 4px 15px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .sidebar a:hover { 
            background: rgba(255,255,255,0.1); 
            color: white; 
            transform: translateX(5px);
        }
        .sidebar a.active { 
            background: rgba(255,255,255,0.2); 
            color: white; 
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .sidebar a i {
            width: 24px;
            margin-right: 10px;
            font-size: 1.1rem;
            text-align: center;
        }
        
        /* Content Area */
        .content { 
            padding: 30px; 
            min-height: 100vh;
            width: 100%;
        }
        .top-navbar {
            background: white;
            border-radius: 12px;
            padding: 15px 25px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        /* Pro Card Design */
        .pro-card {
            background: white;
            border-radius: 15px;
            border: none;
            box-shadow: 0 8px 30px rgba(0,0,0,0.04);
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .pro-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(0,0,0,0.08);
        }
        .pro-card-header {
            background: transparent;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 20px 25px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        /* Buttons */
        .btn-pro {
            border-radius: 8px;
            padding: 10px 20px;
            font-weight: 500;
            letter-spacing: 0.3px;
            transition: all 0.3s;
        }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column flex-shrink-0" style="width: 260px;">
        <div class="sidebar-brand d-flex align-items-center">
            <div class="bg-white text-primary rounded p-2 me-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px;">
                <i class="fas fa-vote-yea m-0"></i>
            </div>
            <span>User Portal</span>
        </div>
        
        <div class="px-3 mb-2 text-uppercase text-white-50" style="font-size: 0.75rem; font-weight: 600; letter-spacing: 1px;">Voting</div>
        <ul class="nav flex-column mb-4">
            <li class="nav-item">
                <a href="index.php" class="nav-link <?php echo is_active('index.php'); ?>">
                    <i class="fas fa-person-booth"></i> Voting Arena
                </a>
            </li>
            <li class="nav-item">
                <a href="view_result.php" class="nav-link <?php echo is_active('view_result.php'); ?>">
                    <i class="fas fa-chart-bar"></i> View Results
                </a>
            </li>
            <li class="nav-item">
                <a href="vote_receipt.php" class="nav-link <?php echo is_active('vote_receipt.php'); ?>">
                    <i class="fas fa-receipt"></i> My Receipts
                </a>
            </li>
        </ul>

        <div class="px-3 mb-2 text-uppercase text-white-50" style="font-size: 0.75rem; font-weight: 600; letter-spacing: 1px;">Host Elections</div>
        <ul class="nav flex-column mb-auto">
            <li class="nav-item">
                <a href="my_elections.php" class="nav-link <?php echo is_active('my_elections.php'); ?> <?php echo is_active('manage_my_candidates.php'); ?>">
                    <i class="fas fa-tasks"></i> My Elections
                </a>
            </li>
            <li class="nav-item">
                <a href="create_election.php" class="nav-link <?php echo is_active('create_election.php'); ?>">
                    <i class="fas fa-plus-circle"></i> Create Election
                </a>
            </li>
        </ul>
        
        
        <hr class="mx-3 border-white-50 mt-4">
        <ul class="nav flex-column mb-3">
            <li class="nav-item">
                <a href="complaints.php" class="nav-link <?php echo is_active('complaints.php'); ?>">
                    <i class="fas fa-headset"></i> Support / Help
                </a>
            </li>
        </ul>

        <div class="mt-auto p-3 m-3 bg-white bg-opacity-10 rounded-3">
            <div class="d-flex align-items-center mb-2">
                <div class="bg-primary bg-gradient rounded-circle d-flex align-items-center justify-content-center text-white me-2" style="width: 40px; height: 40px;">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <strong class="d-block text-white" style="line-height: 1.2;"><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                    <small class="text-white-50">Voter Account</small>
                </div>
            </div>
            <a href="../actions/logout.php" class="btn btn-sm btn-outline-light w-100 mt-2 rounded-pill">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="content">
        <!-- Top Navbar -->
        <div class="top-navbar">
            <div>
                <h4 class="mb-0 fw-bold text-dark">Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h4>
                <p class="text-muted mb-0 small">Manage your votes and host your own elections.</p>
            </div>
            <div>
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill me-2">
                    <i class="far fa-calendar-alt me-1"></i> <?php echo date('F d, Y'); ?>
                </span>
                <a href="../profile.php" class="btn btn-light rounded-circle shadow-sm p-2" style="width: 40px; height: 40px;">
                    <i class="fas fa-cog text-secondary"></i>
                </a>
            </div>
        </div>
        
        <div class="container-fluid p-0">
