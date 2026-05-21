<?php 
include 'db.php'; 
include 'auth.php'; 

// Get overall stats
$statsStmt = $db->prepare("SELECT 
    COALESCE(SUM(energy), 0) as total,
    COALESCE(AVG(energy), 0) as avg,
    COALESCE(MAX(energy), 0) as max,
    COALESCE(MIN(energy), 0) as min,
    COUNT(*) as entries
    FROM energy_usage WHERE user_id=?");
$statsStmt->execute([$_SESSION['user_id']]);
$stats = $statsStmt->fetch();

// Get usage by appliance
$applianceStmt = $db->prepare("SELECT appliance, SUM(energy) as total, COUNT(*) as count 
    FROM energy_usage WHERE user_id=? AND appliance IS NOT NULL AND appliance != '' 
    GROUP BY appliance ORDER BY total DESC");
$applianceStmt->execute([$_SESSION['user_id']]);
$applianceData = $applianceStmt->fetchAll(PDO::FETCH_ASSOC);

// Get monthly data for bar chart
$monthlyStmt = $db->prepare("SELECT strftime('%Y-%m', date) as month, SUM(energy) as total 
    FROM energy_usage WHERE user_id=? 
    GROUP BY strftime('%Y-%m', date) 
    ORDER BY month DESC LIMIT 6");
$monthlyStmt->execute([$_SESSION['user_id']]);
$monthlyData = $monthlyStmt->fetchAll(PDO::FETCH_ASSOC);

$months = [];
$monthlyValues = [];
foreach (array_reverse($monthlyData) as $row) {
    $months[] = date('M Y', strtotime($row['month'] . '-01'));
    $monthlyValues[] = round($row['total'], 2);
}

// Appliance chart data
$applianceLabels = [];
$applianceValues = [];
foreach ($applianceData as $row) {
    $applianceLabels[] = $row['appliance'];
    $applianceValues[] = round($row['total'], 2);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Smart Energy Tracker</title>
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
            <h1 class="dashboard-title">Energy Reports</h1>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <p class="stat-label">Total Usage</p>
                <p class="stat-value"><?php echo number_format($stats['total'], 2); ?> <span style="font-size: 14px; color: var(--text-light);">kWh</span></p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Average per Entry</p>
                <p class="stat-value"><?php echo number_format($stats['avg'], 2); ?> <span style="font-size: 14px; color: var(--text-light);">kWh</span></p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Highest Usage</p>
                <p class="stat-value"><?php echo number_format($stats['max'], 2); ?> <span style="font-size: 14px; color: var(--text-light);">kWh</span></p>
            </div>
            <div class="stat-card">
                <p class="stat-label">Lowest Usage</p>
                <p class="stat-value"><?php echo number_format($stats['min'], 2); ?> <span style="font-size: 14px; color: var(--text-light);">kWh</span></p>
            </div>
        </div>

        <!-- Charts Row -->
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 24px;">
            <!-- Monthly Bar Chart -->
            <div class="card">
                <h3 style="margin-bottom: 16px; font-size: 18px;">Monthly Usage</h3>
                <div style="position: relative; height: 300px;">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>

            <!-- Appliance Doughnut Chart -->
            <div class="card">
                <h3 style="margin-bottom: 16px; font-size: 18px;">Usage by Appliance</h3>
                <div style="position: relative; height: 300px;">
                    <canvas id="applianceChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Appliance Breakdown Table -->
        <div class="card" style="margin-top: 24px;">
            <h3 style="margin-bottom: 16px; font-size: 18px;">Appliance Breakdown</h3>
            <?php if (count($applianceData) > 0): ?>
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>Appliance</th>
                                <th>Total Usage (kWh)</th>
                                <th>Entries</th>
                                <th>% of Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applianceData as $row): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['appliance']); ?></td>
                                    <td><?php echo number_format($row['total'], 2); ?></td>
                                    <td><?php echo $row['count']; ?></td>
                                    <td><?php echo $stats['total'] > 0 ? number_format(($row['total'] / $stats['total']) * 100, 1) : 0; ?>%</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p style="color: var(--text-light); text-align: center; padding: 24px;">No data yet. <a href="add_data.php" style="color: var(--primary);">Add your first entry</a></p>
            <?php endif; ?>
        </div>

        <!-- Energy Saving Tips -->
        <div class="card" style="margin-top: 24px;">
            <h3 style="margin-bottom: 16px; font-size: 18px;">Energy Saving Tips</h3>
            <div style="display: grid; gap: 12px;">
                <div style="padding: 16px; background: var(--background); border-radius: 8px;">
                    <strong style="color: var(--primary);">Tip 1:</strong> Use LED bulbs - they use 75% less energy than incandescent bulbs.
                </div>
                <div style="padding: 16px; background: var(--background); border-radius: 8px;">
                    <strong style="color: var(--primary);">Tip 2:</strong> Unplug devices when not in use - standby power can account for 10% of energy use.
                </div>
                <div style="padding: 16px; background: var(--background); border-radius: 8px;">
                    <strong style="color: var(--primary);">Tip 3:</strong> Set your AC to 24-26°C for optimal energy efficiency.
                </div>
                <div style="padding: 16px; background: var(--background); border-radius: 8px;">
                    <strong style="color: var(--primary);">Tip 4:</strong> Run washing machines with full loads to maximize efficiency.
                </div>
            </div>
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

        // Monthly Bar Chart
        const monthlyCtx = document.getElementById('monthlyChart');
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($months); ?>,
                datasets: [{
                    label: 'Energy Usage (kWh)',
                    data: <?php echo json_encode($monthlyValues); ?>,
                    backgroundColor: '#4CAF50',
                    borderRadius: 4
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

        // Appliance Doughnut Chart
        const applianceCtx = document.getElementById('applianceChart');
        new Chart(applianceCtx, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($applianceLabels); ?>,
                datasets: [{
                    data: <?php echo json_encode($applianceValues); ?>,
                    backgroundColor: [
                        '#4CAF50',
                        '#2196F3',
                        '#FF9800',
                        '#9C27B0',
                        '#F44336',
                        '#00BCD4',
                        '#FFEB3B',
                        '#795548',
                        '#607D8B',
                        '#E91E63'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'right'
                    }
                }
            }
        });
    </script>
</body>
</html>
