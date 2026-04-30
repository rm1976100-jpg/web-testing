<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JGRP UCP - User Control Panel</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <header class="header">
            <div class="logo">
                <img src="assets/images/logo.png" alt="JGRP" class="logo-img">
                <h1>JGRP UCP</h1>
            </div>
            <nav class="nav">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <a href="dashboard.php" class="btn btn-primary">Dashboard</a>
                    <a href="logout.php" class="btn btn-outline">Logout</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary">Login</a>
                    <a href="register.php" class="btn btn-secondary">Register</a>
                <?php endif; ?>
            </nav>
        </header>

        <!-- Hero Section -->
        <section class="hero">
            <div class="hero-content">
                <h2>Welcome to <span class="gradient-text">JGRP</span></h2>
                <p>Kelola akun SA-MP kamu dengan mudah dan aman</p>
                <div class="hero-buttons">
                    <a href="login.php" class="btn btn-large btn-primary">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="register.php" class="btn btn-large btn-secondary">
                        <i class="fas fa-user-plus"></i> Daftar
                    </a>
                </div>
            </div>
            <div class="hero-stats">
                <div class="stat-card">
                    <h3>15,247</h3>
                    <p>Players Online</p>
                </div>
                <div class="stat-card">
                    <h3>2,847</h3>
                    <p>Total Players</p>
                </div>
                <div class="stat-card">
                    <h3>124</h3>
                    <p>Servers Active</p>
                </div>
            </div>
        </section>

        <!-- Features -->
        <section class="features">
            <h2>Fitur Unggulan</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <i class="fas fa-gamepad"></i>
                    <h3>Account Management</h3>
                    <p>Kelola semua akun SA-MP kamu dalam satu tempat</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Security</h3>
                    <p>Proteksi akun dengan 2FA dan enkripsi tingkat tinggi</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-tachometer-alt"></i>
                    <h3>Statistics</h3>
                    <p>Lihat statistik lengkap permainan kamu</p>
                </div>
                <div class="feature-card">
                    <i class="fas fa-ticket-alt"></i>
                    <h3>Support Tickets</h3>
                    <p>Dapatkan bantuan 24/7 dari tim support</p>
                </div>
            </div>
        </section>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>