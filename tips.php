<?php 
include 'db.php'; 
include 'auth.php'; 

// Get user name
$userStmt = $db->prepare("SELECT name FROM users WHERE id=?");
$userStmt->execute([$_SESSION['user_id']]);
$user = $userStmt->fetch();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tips - Smart Energy Tracker</title>
    <link rel="stylesheet" href="assets/style.css">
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
            <a href="tips.php" class="sidebar-link active">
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
            <h1 class="page-title">Energy Saving Tips</h1>
            <p class="page-subtitle">Simple ways to reduce your energy consumption</p>
        </div>

        <!-- Tips Categories -->
        <div class="tips-categories">
            <!-- Lighting -->
            <div class="card">
                <div class="tip-category-header">
                    <div class="tip-category-icon" style="background: var(--primary);">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 18h6M10 22h4M12 2a7 7 0 0 1 7 7c0 2.38-1.19 4.47-3 5.74V17a1 1 0 0 1-1 1H9a1 1 0 0 1-1-1v-2.26C6.19 13.47 5 11.38 5 9a7 7 0 0 1 7-7z"/>
                        </svg>
                    </div>
                    <h3 class="card-title">Lighting</h3>
                </div>
                <div class="tips-grid">
                    <div class="tip-card">
                        <strong>LED Bulbs:</strong> Replace incandescent bulbs with LEDs - they use 75% less energy and last 25 times longer.
                    </div>
                    <div class="tip-card">
                        <strong>Natural Light:</strong> Open curtains and blinds during the day to maximize natural lighting.
                    </div>
                    <div class="tip-card">
                        <strong>Motion Sensors:</strong> Install motion sensors in hallways and bathrooms to automatically turn off lights.
                    </div>
                    <div class="tip-card">
                        <strong>Dimmer Switches:</strong> Use dimmer switches to reduce light output and save energy when full brightness is not needed.
                    </div>
                </div>
            </div>

            <!-- Cooling & Heating -->
            <div class="card">
                <div class="tip-category-header">
                    <div class="tip-category-icon" style="background: var(--secondary);">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2v20M17 7l-5 5-5-5M7 17l5-5 5 5"/>
                        </svg>
                    </div>
                    <h3 class="card-title">Cooling and Heating</h3>
                </div>
                <div class="tips-grid">
                    <div class="tip-card">
                        <strong>Optimal Temperature:</strong> Set your AC to 24-26 degrees Celsius in summer and 18-20 degrees in winter.
                    </div>
                    <div class="tip-card">
                        <strong>Regular Maintenance:</strong> Clean or replace AC filters monthly to maintain efficiency.
                    </div>
                    <div class="tip-card">
                        <strong>Ceiling Fans:</strong> Use ceiling fans to circulate air and reduce AC usage by up to 40%.
                    </div>
                    <div class="tip-card">
                        <strong>Insulation:</strong> Proper insulation can reduce heating and cooling costs by up to 30%.
                    </div>
                </div>
            </div>

            <!-- Appliances -->
            <div class="card">
                <div class="tip-category-header">
                    <div class="tip-category-icon" style="background: var(--orange);">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="2" y="7" width="20" height="15" rx="2"/>
                            <path d="M16 7V5a4 4 0 0 0-8 0v2"/>
                        </svg>
                    </div>
                    <h3 class="card-title">Appliances</h3>
                </div>
                <div class="tips-grid">
                    <div class="tip-card">
                        <strong>Full Loads:</strong> Run dishwashers and washing machines only with full loads to maximize efficiency.
                    </div>
                    <div class="tip-card">
                        <strong>Energy Star:</strong> Choose Energy Star certified appliances - they use 10-50% less energy.
                    </div>
                    <div class="tip-card">
                        <strong>Unplug Devices:</strong> Unplug electronics when not in use - standby power accounts for 10% of energy bills.
                    </div>
                    <div class="tip-card">
                        <strong>Cold Water:</strong> Wash clothes in cold water to save up to 90% of washing machine energy.
                    </div>
                </div>
            </div>

            <!-- Kitchen -->
            <div class="card">
                <div class="tip-category-header">
                    <div class="tip-category-icon" style="background: #9C27B0;">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/>
                            <path d="M7 2v20"/>
                            <path d="M21 15V2v0a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3zm0 0v7"/>
                        </svg>
                    </div>
                    <h3 class="card-title">Kitchen</h3>
                </div>
                <div class="tips-grid">
                    <div class="tip-card">
                        <strong>Refrigerator:</strong> Keep your refrigerator at 3-4 degrees Celsius and freezer at -18 degrees.
                    </div>
                    <div class="tip-card">
                        <strong>Lid On:</strong> Use lids when cooking to reduce cooking time and energy by up to 30%.
                    </div>
                    <div class="tip-card">
                        <strong>Microwave:</strong> Use microwave for small meals - it uses up to 80% less energy than an oven.
                    </div>
                    <div class="tip-card">
                        <strong>Defrost Naturally:</strong> Defrost food in the refrigerator instead of using the microwave.
                    </div>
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
    </script>
</body>
</html>
