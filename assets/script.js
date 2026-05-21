<<<<<<< HEAD
// Navbar Toggle
=======
// ===== Mobile Menu Toggle (Navbar) =====
>>>>>>> 1047300b1abf56a99a1388ea71862a63888205e9
document.addEventListener('DOMContentLoaded', function() {
    const navbarToggle = document.getElementById('navbarToggle');
    const mobileMenu = document.getElementById('mobileMenu');

    if (navbarToggle && mobileMenu) {
        navbarToggle.addEventListener('click', function() {
            mobileMenu.classList.toggle('active');
        });
<<<<<<< HEAD

        // Close menu when a link is clicked
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', function() {
                mobileMenu.classList.remove('active');
            });
        });
    }

    // Close menu when clicking outside
    document.addEventListener('click', function(event) {
        if (mobileMenu && navbarToggle) {
            if (!mobileMenu.contains(event.target) && !navbarToggle.contains(event.target)) {
                mobileMenu.classList.remove('active');
            }
        }
    });
=======
    }

    // ===== Sidebar Toggle =====
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');

    if (sidebarToggle && sidebar && sidebarOverlay) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        });

        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });
    }

    // ===== Weekly Chart (Dashboard) =====
    const weeklyCtx = document.getElementById('weeklyChart');
    if (weeklyCtx && typeof Chart !== 'undefined') {
        new Chart(weeklyCtx, {
            type: 'line',
            data: {
                labels: window.chartData?.dates || [],
                datasets: [{
                    label: 'Energy Usage (kWh)',
                    data: window.chartData?.weeklyValues || [],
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
    }

    // ===== Appliance Chart (Dashboard) =====
    const applianceCtx = document.getElementById('applianceChart');
    if (applianceCtx && typeof Chart !== 'undefined' && window.chartData?.applianceValues) {
        new Chart(applianceCtx, {
            type: 'bar',
            data: {
                labels: window.chartData?.applianceLabels || [],
                datasets: [{
                    label: 'Energy Usage (kWh)',
                    data: window.chartData?.applianceValues || [],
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
    }

    // ===== Monthly Chart (Reports) =====
    const monthlyCtx = document.getElementById('monthlyChart');
    if (monthlyCtx && typeof Chart !== 'undefined') {
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: window.chartData?.months || [],
                datasets: [{
                    label: 'Energy Usage (kWh)',
                    data: window.chartData?.monthlyValues || [],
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
    }

    // ===== Appliance Doughnut Chart (Reports) =====
    const applianceDoughnutCtx = document.getElementById('applianceChart');
    if (applianceDoughnutCtx && typeof Chart !== 'undefined' && window.chartData?.applianceLabels && !window.chartData?.applianceValues) {
        const isMobile = window.innerWidth < 768;
        new Chart(applianceDoughnutCtx, {
            type: 'doughnut',
            data: {
                labels: window.chartData?.applianceLabels || [],
                datasets: [{
                    data: window.chartData?.applianceValues || [],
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
    }
>>>>>>> 1047300b1abf56a99a1388ea71862a63888205e9
});
