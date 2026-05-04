<?php
ob_start();
// includes/candidate_header.php
require_once 'auth_check.php';
require_once 'functions.php';

function is_active($page) {
    return (basename($_SERVER['PHP_SELF']) == $page) ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Candidate Dashboard - VoteChain</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #f5f3ff; /* Very light purple bg */
            color: #1e1b4b;
        }
        h1, h2, h3, h4, h5, h6 { font-family: 'Outfit', sans-serif; font-weight: 700; }
        
        /* Premium Candidate Sidebar */
        .sidebar { 
            min-height: 100vh; 
            background: #2e1065; /* Deep purple */
            color: #ddd6fe; 
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        .sidebar-brand {
            padding: 20px;
            font-size: 1.25rem;
            font-weight: 800;
            color: #fff;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            margin-bottom: 15px;
        }
        .sidebar a.nav-link { 
            color: #a78bfa; 
            text-decoration: none; 
            display: flex;
            align-items: center;
            padding: 12px 20px; 
            margin: 4px 15px;
            border-radius: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        .sidebar a.nav-link:hover { 
            background: rgba(255,255,255,0.1); 
            color: #fff; 
        }
        .sidebar a.nav-link.active { 
            background: linear-gradient(135deg, #7c3aed 0%, #4f46e5 100%); 
            color: white; 
            box-shadow: 0 4px 15px rgba(124,58,237,0.3);
        }
        .sidebar a.nav-link i:first-child {
            width: 24px;
            margin-right: 10px;
            font-size: 1.1rem;
            text-align: center;
        }
        
        /* Content Area */
        .content { min-height: 100vh; width: 100%; overflow-x: hidden; }
        
        .top-navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e5e7eb;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .pro-card {
            background: white;
            border-radius: 20px;
            border: 1px solid #ddd6fe;
            box-shadow: 0 4px 20px rgba(139, 92, 246, 0.05);
            transition: transform 0.3s;
        }
        .pro-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 30px rgba(139, 92, 246, 0.1);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <div class="sidebar d-flex flex-column flex-shrink-0" style="width: 260px;">
        <div class="sidebar-brand d-flex align-items-center">
            <div class="bg-primary rounded p-2 me-3 d-flex align-items-center justify-content-center" style="width: 35px; height: 35px; background: #7c3aed !important;">
                <i class="fas fa-user-tie m-0 text-white"></i>
            </div>
            <span>Candidate Hub</span>
        </div>
        
        <ul class="nav flex-column mb-auto mt-3">
            <li class="nav-item">
                <a href="index.php" class="nav-link <?php echo is_active('index.php'); ?>">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a href="apply.php" class="nav-link <?php echo is_active('apply.php'); ?>">
                    <i class="fas fa-file-signature"></i> My Nominations
                </a>
            </li>
            <li class="nav-item">
                <a href="profile.php" class="nav-link <?php echo is_active('profile.php'); ?>">
                    <i class="fas fa-id-card"></i> Candidate Profile
                </a>
            </li>
        </ul>

        <div class="mt-auto p-3 m-3" style="background: rgba(255,255,255,0.05); border-radius: 15px;">
            <div class="d-flex align-items-center mb-3">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center text-primary me-2" style="width: 40px; height: 40px;">
                    <i class="fas fa-user"></i>
                </div>
                <div>
                    <strong class="d-block text-white" style="line-height: 1.2;"><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                    <small style="color: #a78bfa;">Election Candidate</small>
                </div>
            </div>
            <a href="../actions/logout.php" class="btn btn-sm btn-outline-light w-100 rounded-pill">
                <i class="fas fa-power-off me-1"></i> Sign Out
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="content">
        <div class="top-navbar">
            <div>
                <h5 class="mb-0 fw-bold text-dark">Campaign Center</h5>
            </div>
            <div class="d-flex align-items-center">
                <a href="../profile.php" class="btn btn-light rounded-circle shadow-sm me-3" style="width: 40px; height: 40px;">
                    <i class="fas fa-user-cog text-secondary"></i>
                </a>
            </div>
        </div>
        <div class="container-fluid p-4">
