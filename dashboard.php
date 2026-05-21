<?php 
include 'db.php'; 
include 'auth.php'; 

// Get user name
$userStmt = $db->prepare("SELECT name FROM users WHERE id=?");
$userStmt->execute([$_SESSION['user_id']]);
$user = $userStmt->fetch();

// Get energy data for chart
$stmt = $db->prepare("SELECT date, SUM(energy) as total FROM energy_usage WHERE user_id=? GROUP BY date ORDER BY date DESC LIMIT 7");
$stmt->execute([$_SESSION['user_id']]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$dates = [];
$values = [];

foreach (array_reverse($data) as $row) {
    $dates[] = date('M d', strtotime($row['date']));
    $values[] = round($row['total'], 2);
}

// Get stats
$statsStmt = $db->prepare("SELECT 
    COALESCE(SUM(energy), 0) as total,
    COALESCE(AVG(energy), 0) as avg,
    COUNT(*) as entries
    FROM energy_usage WHERE user_id=?");
$statsStmt->execute([$_SESSION['user_id']]);
$stats = $statsStmt->fetch();

// Get recent entries
$recentStmt = $db->prepare("SELECT * FROM energy_usage WHERE user_id=? ORDER BY date DESC, id DESC LIMIT 5");
$recentStmt->execute([$_SESSION['user_id']]);
$recentEntries = $recentStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Smart Energy Tracker</title>
    <link rel="stylesheet" href="assets/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            <h1 class="dashboard-title">Welcome, <?php echo htmlspecialchars($user['name'] ?? 'User'); ?></h1>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <p class="stat-label">Total Usage</p>
                <p class="stat-value"><?php echo number_format($stats['total'], 2); ?> <span style="font-size: 14px; color: var(--text-light);">kWh</span></p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Average Usage</p>
                <p class="stat-value"><?php echo number_format($stats['avg'], 2); ?> <span style="font-size: 14px; color: var(--text-light);">kWh</span></p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Total Entries</p>
                <p class="stat-value"><?php echo $stats['entries']; ?></p>
            </div>
            <div class="stat-card">
                <a href="add_data.php" class="btn btn-primary" style="width: 100%; height: 40px;">
                    + Add New Entry
                </a>
            </div>
        </div>

        <!-- Chart -->
        <div class="card">
            <h3 style="margin-bottom: 16px; font-size: 18px;">Energy Usage (Last 7 Days)</h3>
            <div style="position: relative; height: 300px;">
                <canvas id="chart"></canvas>
            </div>
        </div>

        <!-- Recent Entries -->
        <div class="card" style="margin-top: 24px;">
            <h3 style="margin-bottom: 16px; font-size: 18px;">Recent Entries</h3>
            <?php if (count($recentEntries) > 0): ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Appliance</th>
                                <th>Energy (kWh)</th>
                                <th>Duration</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentEntries as $entry): ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($entry['date'])); ?></td>
                                    <td><?php echo htmlspecialchars($entry['appliance'] ?? '-'); ?></td>
                                    <td><?php echo number_format($entry['energy'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($entry['duration'] ?? '-'); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="color: var(--text-light); text-align: center; padding: 24px;">No entries yet. <a href="add_data.php" style="color: var(--primary);">Add your first entry</a></p>
            <?php endif; ?>
        </div>
    </div>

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

        // Chart
        const ctx = document.getElementById('chart');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($dates); ?>,
                datasets: [{
                    label: 'Energy Usage (kWh)',
                    data: <?php echo json_encode($values); ?>,
                    borderColor: '#4CAF50',
                    backgroundColor: 'rgba(76, 175, 80, 0.1)',
                    fill: true,
                    tension: 0.3,
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: '#E0E0E0'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
