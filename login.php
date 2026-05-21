<?php 
include 'db.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $db->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$_POST['email']]);
    $user = $stmt->fetch();

    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid email or password";
    }
}

$isLoggedIn = isset($_SESSION['user_id']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Smart Energy Tracker</title>
    <link rel="stylesheet" href="assets/style.css">
<<<<<<< HEAD
=======
    <script src="assets/script.js"></script>
>>>>>>> 1047300b1abf56a99a1388ea71862a63888205e9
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
                <a href="index.php">Home</a>
                <a href="login.php">Login</a>
                <a href="register.php" class="btn btn-primary">Register</a>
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
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>

    <!-- Login Form -->
    <div class="auth-container">
        <div class="auth-card">
            <h1 class="auth-title">Welcome Back</h1>
            <p class="auth-subtitle">Sign in to your account</p>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label class="form-label" for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; height: 40px;">Login</button>
            </form>

            <p class="auth-link">
                Don't have an account? <a href="register.php">Register</a>
            </p>
        </div>
    </div>

<<<<<<< HEAD
    <script>
        const navbarToggle = document.getElementById('navbarToggle');
        const mobileMenu = document.getElementById('mobileMenu');
        navbarToggle.addEventListener('click', function() {
            mobileMenu.classList.toggle('active');
        });
    </script>
=======
>>>>>>> 1047300b1abf56a99a1388ea71862a63888205e9
</body>
</html>
