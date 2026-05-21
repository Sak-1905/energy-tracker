<?php 
include 'db.php'; 
include 'auth.php'; 

$success = '';
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $date = $_POST['date'];
    $appliance = trim($_POST['appliance']);
    $energy = floatval($_POST['energy']);
    $duration = trim($_POST['duration']);
    $notes = trim($_POST['notes']);

    if ($energy <= 0) {
        $error = "Energy usage must be greater than 0";
    } else {
        $stmt = $db->prepare("INSERT INTO energy_usage (user_id, date, appliance, energy, duration, notes) VALUES (?, ?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$_SESSION['user_id'], $date, $appliance, $energy, $duration, $notes])) {
            $success = "Energy usage recorded successfully!";
        } else {
            $error = "Failed to save data. Please try again.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Data - Smart Energy Tracker</title>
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
                <a href="dashboard.php">Dashboard</a>
                <a href="add_data.php">Add Data</a>
                <a href="reports.php">Reports</a>
                <a href="logout.php" class="btn btn-outline">Logout</a>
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
        <a href="dashboard.php">Dashboard</a>
        <a href="add_data.php">Add Data</a>
        <a href="reports.php">Reports</a>
        <a href="logout.php">Logout</a>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="dashboard-header">
            <h1 class="dashboard-title">Add Energy Usage</h1>
        </div>

        <div class="card" style="max-width: 600px;">
            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>
            
            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label class="form-label" for="date">Date</label>
                    <input type="date" id="date" name="date" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="appliance">Appliance</label>
                    <select id="appliance" name="appliance" required>
                        <option value="">Select an appliance</option>
                        <option value="Air Conditioner">Air Conditioner</option>
                        <option value="Refrigerator">Refrigerator</option>
                        <option value="Washing Machine">Washing Machine</option>
                        <option value="Dryer">Dryer</option>
                        <option value="Dishwasher">Dishwasher</option>
                        <option value="Television">Television</option>
                        <option value="Computer">Computer</option>
                        <option value="Heater">Heater</option>
                        <option value="Lights">Lights</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="energy">Energy Usage (kWh)</label>
                    <input type="number" id="energy" name="energy" placeholder="e.g., 2.5" step="0.01" min="0.01" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="duration">Duration (hours)</label>
                    <input type="text" id="duration" name="duration" placeholder="e.g., 2 hours">
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="notes">Notes (optional)</label>
                    <textarea id="notes" name="notes" rows="3" placeholder="Any additional notes..."></textarea>
                </div>
                
                <div style="display: flex; gap: 16px;">
                    <button type="submit" class="btn btn-primary" style="flex: 1; height: 40px;">Save Entry</button>
                    <a href="dashboard.php" class="btn btn-outline" style="flex: 1; height: 40px;">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <p>&copy; <?php echo date('Y'); ?> Smart Energy Tracker. All rights reserved.</p>
    </footer>

    <script>
        const navbarToggle = document.getElementById('navbarToggle');
        const mobileMenu = document.getElementById('mobileMenu');
        navbarToggle.addEventListener('click', function() {
            mobileMenu.classList.toggle('active');
        });
    </script>
</body>
</html>
