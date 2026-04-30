<?php 
require_once 'config.php'; 
require_once 'includes/functions.php';

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - JGRP UCP</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <img src="assets/images/logo.png" alt="JGRP" class="sidebar-logo">
            <h3>JGRP UCP</h3>
        </div>
        <nav class="sidebar-nav">
            <a href="dashboard.php" class="nav-item active">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            <a href="profile.php" class="nav-item">
                <i class="fas fa-user"></i>
                <span>Profile</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-gamepad"></i>
                <span>Characters</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-ticket-alt"></i>
                <span>Tickets</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </a>
            <a href="logout.php" class="nav-item">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <header class="page-header">
            <h1>Dashboard</h1>
            <div class="user-info">
                <span>Selamat datang, <?php echo htmlspecialchars($user['username']); ?>!</span>
            </div>
        </header>

        <div class="dashboard-grid">
            <!-- Stats Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon online"></div>
                    <div class="stat-info">
                        <h3>15,247</h3>
                        <p>Players Online</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon hours"></div>
                    <div class="stat-info">
                        <h3>1,247</h3>
                        <p>Total Hours</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon level"></div>
                    <div class="stat-info">
                        <h3>Level 25</h3>
                        <p>Account Level</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon money"></div>
                    <div class="stat-info">
                        <h3>$2,847,000</h3>
                        <p>Total Money</p>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card">
                <h3>Quick Actions</h3>
                <div class="quick-actions">
                    <a href="#" class="action-btn">
                        <i class="fas fa-user-plus"></i>
                        <span>Create Character</span>
                    </a>
                    <a href="#" class="action-btn">
                        <i class="fas fa-coins"></i>
                        <span>Donate</span>
                    </a>
                    <a href="#" class="action-btn">
                        <i class="fas fa-headset"></i>
                        <span>New Ticket</span>
                    </a>
                    <a href="profile.php" class="action-btn">
                        <i class="fas fa-edit"></i>
                        <span>Edit Profile</span>
                    </a>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card">
                <h3>Recent Activity</h3>
                <div class="activity-list">
                    <div class="activity-item">
                        <div class="activity-icon login"></div>
                        <div class="activity-content">
                            <p>Login ke server Los Santos</p>
                            <span>2 minutes ago</span>
                        </div>
                    </div>
                    <div class="activity-item">
                        <div class="activity-icon levelup"></div>
                        <div class="activity-content">
                            <p>Level up! Sekarang Level 25</p>
                            <span>1 hour ago</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>