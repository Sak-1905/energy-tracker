<?php
include 'db.php';

$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Energy Tracker</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand">
                <svg class="navbar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
                </svg>
                <span>Smart Energy Tracker</span>
            </a>
            <div class="navbar-links">
                <?php if ($isLoggedIn): ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="reports.php">Reports</a>
                    <a href="logout.php" class="btn btn-outline">Logout</a>
                <?php else: ?>
                    <a href="dashboard.php">Dashboard</a>
                    <a href="reports.php">Energy Tips</a>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </div>
            <button class="navbar-toggle" id="navbarToggle">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <?php if ($isLoggedIn): ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="reports.php">Reports</a>
            <a href="logout.php">Logout</a>
        <?php else: ?>
            <a href="dashboard.php">Dashboard</a>
            <a href="reports.php">Energy Tips</a>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1 class="hero-title">Track Your Energy Usage Smartly</h1>
            <p class="hero-subtitle">Monitor, analyze, and optimize your energy consumption with our smart tracking platform</p>
            <a href="<?php echo $isLoggedIn ? 'dashboard.php' : 'register.php'; ?>" class="btn btn-primary btn-lg">Get Started</a>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="features-container">
            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
                    </svg>
                </div>
                <h3 class="feature-title">Track Usage</h3>
                <p class="feature-description">Monitor your energy consumption in real-time and identify patterns.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 20V10M12 20V4M6 20v-6"/>
                    </svg>
                </div>
                <h3 class="feature-title">Visualize Data</h3>
                <p class="feature-description">See your energy usage through interactive charts and graphs.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/>
                    </svg>
                </div>
                <h3 class="feature-title">Save Energy</h3>
                <p class="feature-description">Get personalized tips to reduce your energy consumption.</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> Smart Energy Tracker. All rights reserved.</p>
    </footer>

    <script>
        // Mobile menu toggle
        const navbarToggle = document.getElementById('navbarToggle');
        const mobileMenu = document.getElementById('mobileMenu');

        navbarToggle.addEventListener('click', function() {
            mobileMenu.classList.toggle('active');
        });
    </script>
</body>
</html>
