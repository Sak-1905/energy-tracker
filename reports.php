<?php 
include 'db.php'; 
include 'auth.php'; 

// Get user name
$userStmt = $db->prepare("SELECT name FROM users WHERE id=?");
$userStmt->execute([$_SESSION['user_id']]);
$user = $userStmt->fetch();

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
<body class="has-sidebar">
    <!-- Mobile Header -->
    <header class="mobile-header">
        <button class="sidebar-toggle" id="sidebarToggle">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>
        <span class="mobile-title">Smart Energy Tracker</span>
    </header>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <a href="index.php" class="sidebar-logo-link">
                <svg class="sidebar-logo" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
                </svg>
                <span class="sidebar-brand">Energy Tracker</span>
            </a>
        </div>
        <nav class="sidebar-nav">
            <a href="index.php" class="sidebar-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>
                    <polyline points="9,22 9,12 15,12 15,22"/>
                </svg>
                Home
            </a>
            <a href="dashboard.php" class="sidebar-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="7" height="7" rx="1"/>
                    <rect x="14" y="3" width="7" height="7" rx="1"/>
                    <rect x="3" y="14" width="7" height="7" rx="1"/>
                    <rect x="14" y="14" width="7" height="7" rx="1"/>
                </svg>
                Dashboard
            </a>
            <a href="add_data.php" class="sidebar-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14"/>
                </svg>
                Add Data
            </a>
            <a href="reports.php" class="sidebar-link active">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <polyline points="14,2 14,8 20,8"/>
                    <line x1="16" y1="13" x2="8" y2="13"/>
                    <line x1="16" y1="17" x2="8" y2="17"/>
                    <line x1="10" y1="9" x2="8" y2="9"/>
                </svg>
                Reports
            </a>
            <a href="tips.php" class="sidebar-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 18h6M10 22h4M12 2a7 7 0 0 1 7 7c0 2.38-1.19 4.47-3 5.74V17a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1v-2.26C6.19 13.47 5 11.38 5 9a7 7 0 0 1 7-7z"/>
                </svg>
                Tips
            </a>
        </nav>
        <div class="sidebar-footer">
            <div class="sidebar-user">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                <span class="sidebar-username"><?php echo htmlspecialchars($user['name']); ?></span>
            </div>
            <a href="logout.php" class="sidebar-link logout-link">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <polyline points="16,17 21,12 16,7"/>
                    <line x1="21" y1="12" x2="9" y2="12"/>
                </svg>
                Logout
            </a>
        </div>
    </aside>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Main Content -->
    <main class="main-content">
        <div class="page-header">
            <h1 class="page-title">Energy Reports</h1>
            <p class="page-subtitle">Analyze your energy consumption patterns</p>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-info">
                    <p class="stat-label">Total Usage</p>
                    <p class="stat-value text-primary"><?php echo number_format($stats['total'], 0); ?> kWh</p>
                </div>
                <div class="stat-indicator green"></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <p class="stat-label">Average per Entry</p>
                    <p class="stat-value text-secondary"><?php echo number_format($stats['avg'], 2); ?> kWh</p>
                </div>
                <div class="stat-indicator blue"></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <p class="stat-label">Highest Usage</p>
                    <p class="stat-value text-orange"><?php echo number_format($stats['max'], 2); ?> kWh</p>
                </div>
                <div class="stat-indicator orange"></div>
            </div>
        </div>

        <!-- Charts Grid -->
        <div class="dashboard-charts">
            <!-- Monthly Bar Chart -->
            <div class="card">
                <h3 class="card-title">Monthly Usage</h3>
                <div class="chart-container">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>

            <!-- Appliance Doughnut Chart -->
            <div class="card">
                <h3 class="card-title">Usage by Appliance</h3>
                <div class="chart-container">
                    <canvas id="applianceChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Appliance Breakdown Table -->
        <div class="card">
            <h3 class="card-title">Appliance Breakdown</h3>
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
                <div class="empty-state">
                    <p>No data yet. <a href="add_data.php">Add your first entry</a></p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Energy Saving Tips -->
        <div class="card">
            <h3 class="card-title">Energy Saving Tips</h3>
            <div class="tips-grid">
                <div class="tip-card">
                    <strong>Tip 1:</strong> Use LED bulbs - they use 75% less energy than incandescent bulbs.
                </div>
                <div class="tip-card">
                    <strong>Tip 2:</strong> Unplug devices when not in use - standby power can account for 10% of energy use.
                </div>
                <div class="tip-card">
                    <strong>Tip 3:</strong> Set your AC to 24-26 degrees Celsius for optimal energy efficiency.
                </div>
                <div class="tip-card">
                    <strong>Tip 4:</strong> Run washing machines with full loads to maximize efficiency.
                </div>
            </div>
        </div>
    </main>

    <script>
        // Sidebar toggle
        const sidebarToggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        });

        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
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
                            color: 'rgba(0, 0, 0, 0.05)'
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
        const isMobile = window.innerWidth < 768;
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
                        position: isMobile ? 'bottom' : 'right',
                        labels: {
                            boxWidth: 12,
                            padding: 12,
                            font: {
                                size: 12
                            }
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>
