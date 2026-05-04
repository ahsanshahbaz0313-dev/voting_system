<?php
// index.php - Landing Page & Authentication
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    if ($_SESSION['role_id'] == 1) {
        header("Location: admin/index.php");
    } elseif ($_SESSION['role_id'] == 3) {
        header("Location: candidate/index.php");
    } else {
        header("Location: voter/index.php");
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Voting System</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;700;800&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #334155;
            overflow-x: hidden;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
        }
        
        /* Navbar */
        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            color: #2563eb !important;
            letter-spacing: -0.5px;
        }
        
        /* Hero Section */
        .hero {
            padding: 100px 0 80px 0;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            position: relative;
            overflow: hidden;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: -100px;
            right: -100px;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: rgba(59, 130, 246, 0.1);
            z-index: 0;
        }
        .hero-content {
            position: relative;
            z-index: 1;
        }
        .hero h1 {
            font-size: 4rem;
            font-weight: 800;
            color: #0f172a;
            line-height: 1.1;
            margin-bottom: 20px;
        }
        .hero p {
            font-size: 1.25rem;
            color: #475569;
            margin-bottom: 40px;
        }
        
        /* Auth Cards (Glassmorphism) */
        .auth-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.08);
            padding: 40px;
            position: relative;
            z-index: 1;
        }
        
        /* Form Styling */
        .form-control {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 15px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
        }
        .input-group-text {
            background-color: transparent;
            border: 1px solid #e2e8f0;
            border-right: none;
            color: #94a3b8;
            border-top-left-radius: 10px;
            border-bottom-left-radius: 10px;
        }
        .form-control.with-icon {
            border-left: none;
        }
        
        /* Buttons */
        .btn-primary {
            background-color: #2563eb;
            border-color: #2563eb;
            border-radius: 10px;
            font-weight: 600;
            padding: 12px 20px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #1d4ed8;
            border-color: #1d4ed8;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
        }
        .btn-outline-primary {
            border-radius: 10px;
            font-weight: 600;
            padding: 12px 20px;
        }
        
        /* Toggle Forms */
        .form-toggle-link {
            color: #2563eb;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
        }
        .form-toggle-link:hover {
            text-decoration: underline;
        }
        
        #registerForm {
            display: none;
        }

        /* Features Section */
        .feature-box {
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
            text-align: center;
            height: 100%;
            transition: transform 0.3s;
        }
        .feature-box:hover {
            transform: translateY(-10px);
        }
        .feature-icon {
            width: 70px;
            height: 70px;
            background: #eff6ff;
            color: #2563eb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin: 0 auto 20px;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <i class="fas fa-vote-yea text-primary me-2"></i> VoteChain
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-2">
                        <a class="nav-link fw-bold text-primary" href="voter/index.php"><i class="fas fa-person-booth me-1"></i> Voter Area</a>
                    </li>
                    <li class="nav-item me-2">
                        <a class="nav-link fw-bold" href="candidate/index.php" style="color: #7c3aed;"><i class="fas fa-user-tie me-1"></i> Candidate Area</a>
                    </li>
                    <li class="nav-item me-3">
                        <a class="nav-link fw-bold text-muted small" href="admin/index.php"><i class="fas fa-user-shield me-1"></i> Admin</a>
                    </li>
                    <li class="nav-item">
                        <button class="btn btn-primary rounded-pill px-4 shadow-sm" onclick="toggleForms('login')">Sign In</button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                
                <!-- Left Text -->
                <div class="col-lg-6 hero-content mb-5 mb-lg-0 pe-lg-5">
                    <h1>The Future of<br><span class="text-primary">Digital Voting</span></h1>
                    <p>A secure, decentralized platform where you can not only cast your vote, but also host your own elections with complete transparency.</p>
                    
                    <div class="d-flex align-items-center mt-4">
                        <div class="d-flex me-4">
                            <div class="bg-white rounded-circle shadow-sm" style="width: 40px; height: 40px; border: 2px solid #fff; z-index: 3;">
                                <img src="https://ui-avatars.com/api/?name=Admin&background=random" class="w-100 rounded-circle">
                            </div>
                            <div class="bg-white rounded-circle shadow-sm" style="width: 40px; height: 40px; border: 2px solid #fff; margin-left: -15px; z-index: 2;">
                                <img src="https://ui-avatars.com/api/?name=User&background=random" class="w-100 rounded-circle">
                            </div>
                            <div class="bg-primary rounded-circle shadow-sm d-flex align-items-center justify-content-center text-white" style="width: 40px; height: 40px; border: 2px solid #fff; margin-left: -15px; z-index: 1; font-size: 12px; font-weight: bold;">
                                +1k
                            </div>
                        </div>
                        <span class="text-muted fw-medium">Join 1,000+ organizations already voting securely.</span>
                    </div>
                </div>

                <!-- Right Form Area -->
                <div class="col-lg-5 offset-lg-1">
                    
                    <?php if(isset($_SESSION['error'])): ?>
                        <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i> <?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(isset($_SESSION['success'])): ?>
                        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                            <i class="fas fa-check-circle me-2"></i> <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Login Form -->
                    <div class="auth-card" id="loginFormContainer">
                        <h3 class="fw-bold mb-1">Welcome Back</h3>
                        <p class="text-muted mb-4">Sign in to cast your vote or manage your elections.</p>
                        
                        <form action="actions/login_action.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-dark">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control with-icon" name="username" placeholder="Enter your username" required autofocus>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold small text-dark">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control with-icon" name="password" placeholder="••••••••" required>
                                </div>
                            </div>
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-lg">Sign In to Dashboard</button>
                            </div>
                            <p class="text-center text-muted mt-3 mb-0">
                                Don't have an account? <span class="form-toggle-link" onclick="toggleForms('register')">Create one now</span>
                            </p>
                        </form>
                    </div>

                    <!-- Registration Form -->
                    <div class="auth-card" id="registerFormContainer" style="display: none;">
                        <h3 class="fw-bold mb-1">Create an Account</h3>
                        <p class="text-muted mb-4">Join today and start hosting your own elections.</p>
                        
                        <form action="actions/register_action.php" method="POST">
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-dark">Username</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-user"></i></span>
                                    <input type="text" class="form-control with-icon" name="username" placeholder="Choose a username" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-dark">Email Address</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control with-icon" name="email" placeholder="name@example.com" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-bold small text-dark">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control with-icon" name="password" placeholder="Create a strong password" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label fw-bold small text-dark">Confirm Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control with-icon" name="confirm_password" placeholder="Repeat your password" required>
                                </div>
                            </div>
                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-lg">Create Account</button>
                            </div>
                            <p class="text-center text-muted mt-3 mb-0">
                                Already have an account? <span class="form-toggle-link" onclick="toggleForms('login')">Sign in here</span>
                            </p>
                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>
    
    <!-- Portal Access Section -->
    <section class="py-5" style="background: #fff; border-bottom: 1px solid #f1f5f9;">
        <div class="container">
            <div class="row g-4 justify-content-center text-center">
                <div class="col-md-5">
                    <div class="p-5 border rounded-4 shadow-sm h-100 bg-white hover-shadow-lg transition-all" style="cursor: pointer;" onclick="location.href='voter/index.php'">
                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px;">
                            <i class="fas fa-person-booth fa-3x"></i>
                        </div>
                        <h4 class="fw-bold">Voter Portal</h4>
                        <p class="text-muted">Enter here to cast your vote, view live election results, and manage your voting receipts.</p>
                        <button class="btn btn-primary rounded-pill px-5 fw-bold mt-2">Enter Voter Area</button>
                    </div>
                </div>
                <div class="col-md-5">
                    <div class="p-5 border rounded-4 shadow-sm h-100 bg-white hover-shadow-lg transition-all" style="cursor: pointer;" onclick="location.href='candidate/index.php'">
                        <div class="bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto mb-4" style="width: 80px; height: 80px; color: #7c3aed; background: rgba(124, 58, 237, 0.1);">
                            <i class="fas fa-user-tie fa-3x"></i>
                        </div>
                        <h4 class="fw-bold">Candidate Hub</h4>
                        <p class="text-muted">Enter here to manage your campaign profile, submit nominations, and track your live vote counts.</p>
                        <button class="btn btn-outline-primary rounded-pill px-5 fw-bold mt-2" style="color: #7c3aed; border-color: #7c3aed;">Enter Candidate Area</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-5 bg-white">
        <div class="container py-4">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Why Choose VoteChain?</h2>
                <p class="text-muted">A fully decentralized voting management system built for trust.</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                        <h5 class="fw-bold">Secure Voting</h5>
                        <p class="text-muted">Once a vote is cast, it is securely locked. We guarantee 100% data integrity and transparency.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon"><i class="fas fa-users-cog"></i></div>
                        <h5 class="fw-bold">Host Your Own</h5>
                        <p class="text-muted">Don't just vote. Create your own elections, manage your candidates, and host secure ballots.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-box">
                        <div class="feature-icon"><i class="fas fa-chart-pie"></i></div>
                        <h5 class="fw-bold">Live Analytics</h5>
                        <p class="text-muted">Watch the results unfold with live-updating charts and export your final tallies instantly.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-white py-4 border-top">
        <div class="container text-center">
            <p class="text-muted mb-0">&copy; <?php echo date('Y'); ?> VoteChain System. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleForms(target) {
            const loginForm = document.getElementById('loginFormContainer');
            const registerForm = document.getElementById('registerFormContainer');
            
            if (target === 'register') {
                loginForm.style.display = 'none';
                registerForm.style.display = 'block';
                // Add a small fade-in animation
                registerForm.style.opacity = '0';
                setTimeout(() => { registerForm.style.transition = 'opacity 0.3s'; registerForm.style.opacity = '1'; }, 10);
            } else {
                registerForm.style.display = 'none';
                loginForm.style.display = 'block';
                loginForm.style.opacity = '0';
                setTimeout(() => { loginForm.style.transition = 'opacity 0.3s'; loginForm.style.opacity = '1'; }, 10);
            }
        }
    </script>
</body>
</html>