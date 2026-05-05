<?php 
include 'db.php'; 
include 'auth.php'; 

// Get user name
$userStmt = $db->prepare("SELECT name FROM users WHERE id=?");
$userStmt->execute([$_SESSION['user_id']]);
$user = $userStmt->fetch();

// Get energy data for chart (last 7 days)
$stmt = $db->prepare("SELECT date, SUM(energy) as total FROM energy_usage WHERE user_id=? GROUP BY date ORDER BY date DESC LIMIT 7");
$stmt->execute([$_SESSION['user_id']]);
$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

$dates = [];
$values = [];
$dayNames = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];

foreach (array_reverse($data) as $row) {
    $dayIndex = date('w', strtotime($row['date']));
    $dates[] = $dayNames[$dayIndex];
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

// Get weekly usage (last 7 days)
$weeklyStmt = $db->prepare("SELECT COALESCE(SUM(energy), 0) as weekly FROM energy_usage WHERE user_id=? AND date >= date('now', '-7 days')");
$weeklyStmt->execute([$_SESSION['user_id']]);
$weeklyStats = $weeklyStmt->fetch();

// Get monthly usage (last 30 days)
$monthlyStmt = $db->prepare("SELECT COALESCE(SUM(energy), 0) as monthly FROM energy_usage WHERE user_id=? AND date >= date('now', '-30 days')");
$monthlyStmt->execute([$_SESSION['user_id']]);
$monthlyStats = $monthlyStmt->fetch();

// Get usage by appliance for bar chart
$applianceStmt = $db->prepare("SELECT appliance, SUM(energy) as total FROM energy_usage WHERE user_id=? GROUP BY appliance ORDER BY total DESC LIMIT 6");
$applianceStmt->execute([$_SESSION['user_id']]);
$applianceData = $applianceStmt->fetchAll(PDO::FETCH_ASSOC);

$applianceLabels = [];
$applianceValues = [];
foreach ($applianceData as $row) {
    $applianceLabels[] = $row['appliance'];
    $applianceValues[] = round($row['total'], 2);
}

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
            <a href="dashboard.php" class="sidebar-link active">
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
            <a href="reports.php" class="sidebar-link">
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
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Monitor your energy consumption</p>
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
                    <p class="stat-label">Weekly Usage</p>
                    <p class="stat-value text-secondary"><?php echo number_format($weeklyStats['weekly'], 0); ?> kWh</p>
                </div>
                <div class="stat-indicator blue"></div>
            </div>
            <div class="stat-card">
                <div class="stat-info">
                    <p class="stat-label">Monthly Usage</p>
                    <p class="stat-value text-orange"><?php echo number_format($monthlyStats['monthly'], 0); ?> kWh</p>
                </div>
                <div class="stat-indicator orange"></div>
            </div>
        </div>

        <!-- Charts -->
        <div class="dashboard-charts">
            <!-- Weekly Energy Usage Chart -->
            <div class="card">
                <h3 class="card-title">Weekly Energy Usage</h3>
                <div class="chart-container">
                    <canvas id="weeklyChart"></canvas>
                </div>
            </div>

            <!-- Usage by Appliance Chart -->
            <div class="card">
                <h3 class="card-title">Usage by Appliance</h3>
                <div class="chart-container">
                    <canvas id="applianceChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Recent Entries -->
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Recent Entries</h3>
                <a href="add_data.php" class="btn btn-primary btn-sm">+ Add Entry</a>
            </div>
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
                <div class="empty-state">
                    <p>No entries yet. <a href="add_data.php">Add your first entry</a></p>
                </div>
            <?php endif; ?>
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

        // Weekly Chart
        const weeklyCtx = document.getElementById('weeklyChart');
        new Chart(weeklyCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($dates); ?>,
                datasets: [{
                    label: 'Energy Usage (kWh)',
                    data: <?php echo json_encode($values); ?>,
                    borderColor: '#4CAF50',
                    backgroundColor: 'rgba(76, 175, 80, 0.1)',
                    fill: true,
                    tension: 0.4,
                    borderWidth: 2,
                    pointBackgroundColor: '#4CAF50',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointRadius: 5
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

        // Appliance Chart
        const applianceCtx = document.getElementById('applianceChart');
        new Chart(applianceCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($applianceLabels); ?>,
                datasets: [{
                    label: 'Energy Usage (kWh)',
                    data: <?php echo json_encode($applianceValues); ?>,
                    backgroundColor: '#2196F3',
                    borderRadius: 4,
                    barThickness: 40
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
    </script>
</body>
</html>
