<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sleepy Panda</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #1e1e3f 0%, #2d2d5f 100%);
            color: #ffffff;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            left: -280px;
            top: 0;
            width: 280px;
            height: 100vh;
            background: linear-gradient(180deg, #2d2d5f 0%, #1e1e3f 100%);
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.5);
            transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar.active {
            left: 0;
        }

        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-title {
            font-size: 24px;
            font-weight: 600;
            color: #ffffff;
            margin: 0;
        }

        .sidebar-menu {
            padding: 20px 0;
        }

        .sidebar-menu-item {
            margin: 10px 20px;
        }

        .sidebar-menu-link {
            display: block;
            padding: 15px 20px;
            color: rgba(255, 255, 255, 0.7);
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.3s ease;
            font-size: 16px;
            font-weight: 500;
            border: 2px solid transparent;
        }

        .sidebar-menu-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.2);
        }

        .sidebar-menu-link.active {
            background: rgba(255, 255, 255, 0.15);
            color: #ffffff;
            border-color: rgba(255, 255, 255, 0.3);
        }

        /* Menu dengan submenu */
        .has-submenu > .sidebar-menu-link {
            position: relative;
        }

        .has-submenu > .sidebar-menu-link::after {
            content: '\f078';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 20px;
            transition: transform 0.3s ease;
        }

        .has-submenu.open > .sidebar-menu-link::after {
            transform: rotate(180deg);
        }

        .sidebar-submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
            background: rgba(0, 0, 0, 0.2);
            border-radius: 10px;
            margin-top: 5px;
        }

        .has-submenu.open .sidebar-submenu {
            max-height: 200px;
        }

        .sidebar-submenu-item {
            padding: 0;
        }

        .sidebar-submenu-link {
            display: block;
            padding: 12px 20px 12px 40px;
            color: rgba(255, 255, 255, 0.6);
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 15px;
        }

        .sidebar-submenu-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            padding-left: 45px;
        }

        .sidebar-submenu-link.active {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.1);
        }

        /* Overlay */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
            z-index: 999;
        }

        .sidebar-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* Header Styles */
        .header {
            background: transparent;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .menu-icon {
            font-size: 24px;
            cursor: pointer;
            color: #ffffff;
            transition: transform 0.3s ease;
            padding: 5px;
        }

        .menu-icon:hover {
            transform: scale(1.1);
        }

        .menu-icon:active {
            transform: scale(0.95);
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
        }

        .logo-text {
            font-size: 24px;
            font-weight: 600;
            color: #ffffff;
        }

        .search-bar {
            position: relative;
        }

        .search-bar input {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            padding: 10px 20px 10px 40px;
            width: 200px;
            color: #ffffff;
            font-size: 14px;
            outline: none;
        }

        .search-bar input::placeholder {
            color: rgba(255, 255, 255, 0.5);
        }

        .search-bar i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.5);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #1e1e3f;
            cursor: pointer;
        }

        .user-name {
            font-size: 16px;
            font-weight: 500;
        }

        /* Main Content */
        .container {
            padding: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Charts Grid */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-card {
            background: rgba(30, 30, 63, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .chart-title {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: #ffffff;
        }

        .chart-legend {
            display: flex;
            gap: 15px;
            margin-bottom: 10px;
            font-size: 12px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .legend-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .legend-dot.female {
            background: #e74c8c;
        }

        .legend-dot.male {
            background: #4c6ef5;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: rgba(30, 30, 63, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 25px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
        }

        .stat-content h3 {
            font-size: 14px;
            font-weight: 400;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 5px;
        }

        .stat-content p {
            font-size: 32px;
            font-weight: 700;
            color: #ffffff;
        }

        /* Bottom Chart */
        .bottom-chart {
            background: rgba(30, 30, 63, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        }

        /* Responsive Design */
        @media (max-width: 480px) {
            .header {
                padding: 12px 15px;
            }
            
            .logo-text {
                font-size: 18px;
            }
            
            .logo-icon {
                width: 32px;
                height: 32px;
            }
            
            .search-bar {
                display: none;
            }
            
            .user-avatar {
                width: 35px;
                height: 35px;
            }
            
            .user-name {
                display: none;
            }
            
            .main-content {
                padding: 15px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
            
            .stat-card {
                padding: 15px;
            }
            
            .stat-value {
                font-size: 22px;
            }
            
            .charts-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .chart-card {
                padding: 15px;
            }
            
            .chart-title {
                font-size: 16px;
            }
            
            .sidebar {
                width: 260px;
            }
        }

        @media (min-width: 481px) and (max-width: 768px) {
            .header {
                padding: 15px 20px;
            }
            
            .search-bar input {
                width: 150px;
                font-size: 13px;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 15px;
            }
            
            .charts-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .main-content {
                padding: 20px;
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .charts-grid {
                grid-template-columns: 1fr;
            }
            
            .search-bar input {
                width: 180px;
            }
        }

        @media (min-width: 1025px) and (max-width: 1200px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1201px) {
            .stats-grid {
                grid-template-columns: repeat(4, 1fr);
            }
            
            .charts-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Sidebar Footer for Logout */
        .sidebar-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Logout Button */
        .logout-btn {
            background: transparent;
            border: 2px solid #e74c8c;
            color: #e74c8c;
            padding: 12px 20px;
            border-radius: 10px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: all 0.3s;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .logout-btn:hover {
            background: #e74c8c;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <h2 class="sidebar-title">Admin Site</h2>
        </div>
        <nav class="sidebar-menu">
            <div class="sidebar-menu-item">
                <a href="{{ route('dashboard') }}" class="sidebar-menu-link active">Dashboard</a>
            </div>
            <div class="sidebar-menu-item">
                <a href="{{ route('jurnal') }}" class="sidebar-menu-link">Jurnal</a>
            </div>
            <div class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">Report</a>
            </div>
            <div class="sidebar-menu-item has-submenu">
                <a href="#" class="sidebar-menu-link" onclick="toggleSubmenu(event)">Database User</a>
                <div class="sidebar-submenu">
                    <div class="sidebar-submenu-item">
                        <a href="{{ route('database.user.update') }}" class="sidebar-submenu-link">Update Data</a>
                    </div>
                    <div class="sidebar-submenu-item">
                        <a href="#" class="sidebar-submenu-link">Reset Password</a>
                    </div>
                </div>
            </div>
        </nav>
        <div class="sidebar-footer">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </form>
        </div>
    </div>

    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Header -->
    <div class="header">
        <div class="header-left">
            <div class="menu-icon" id="menuToggle">
                <i class="fas fa-bars"></i>
            </div>
            <div class="logo">
                <img src="{{ asset('images/panda-icon.png') }}" alt="Sleepy Panda" class="logo-icon">
                <span class="logo-text">Sleepy Panda</span>
            </div>
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search">
            </div>
        </div>
        <div class="user-profile">
            <span class="user-name">Halo, {{ ucfirst(preg_replace('/[0-9]+/', '', explode('@', $user->email)[0])) }}</span>
            <div class="user-avatar">
                {{ strtoupper(substr($user->email, 0, 1)) }}
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <!-- Top Charts -->
        <div class="charts-grid">
            <!-- Daily Report -->
            <div class="chart-card">
                <h3 class="chart-title">Daily Report</h3>
                <div class="chart-legend">
                    <div class="legend-item">
                        <span class="legend-dot female"></span>
                        <span>Female</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot male"></span>
                        <span>Male</span>
                    </div>
                </div>
                <canvas id="dailyChart" height="200"></canvas>
            </div>

            <!-- Weekly Report -->
            <div class="chart-card">
                <h3 class="chart-title">Weekly Report</h3>
                <div class="chart-legend">
                    <div class="legend-item">
                        <span class="legend-dot female"></span>
                        <span>Female</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot male"></span>
                        <span>Male</span>
                    </div>
                </div>
                <canvas id="weeklyChart" height="200"></canvas>
            </div>

            <!-- Monthly Report -->
            <div class="chart-card">
                <h3 class="chart-title">Monthly Report</h3>
                <div class="chart-legend">
                    <div class="legend-item">
                        <span class="legend-dot female"></span>
                        <span>Female</span>
                    </div>
                    <div class="legend-item">
                        <span class="legend-dot male"></span>
                        <span>Male</span>
                    </div>
                </div>
                <canvas id="monthlyChart" height="200"></canvas>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-content">
                    <h3>Total Users</h3>
                    <p>{{ number_format($dashboardData['totalUsers']) }}</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div class="stat-content">
                    <h3>Female Users</h3>
                    <p>{{ number_format($dashboardData['femaleUsers']) }}</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-user"></i>
                </div>
                <div class="stat-content">
                    <h3>Male Users</h3>
                    <p>{{ number_format($dashboardData['maleUsers']) }}</p>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-content">
                    <h3>Average Time</h3>
                    <p>{{ $dashboardData['averageTime'] }}</p>
                </div>
            </div>
        </div>

        <!-- Bottom Chart -->
        <div class="bottom-chart">
            <h3 class="chart-title">Average Users Sleep Time</h3>
            <div class="chart-legend">
                <div class="legend-item">
                    <span class="legend-dot female"></span>
                    <span>Female</span>
                </div>
                <div class="legend-item">
                    <span class="legend-dot male"></span>
                    <span>Male</span>
                </div>
            </div>
            <canvas id="sleepTimeChart" height="80"></canvas>
        </div>
    </div>

    <script>
        // Chart.js Configuration
        const chartConfig = {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(255, 255, 255, 0.1)'
                    },
                    ticks: {
                        color: 'rgba(255, 255, 255, 0.7)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: 'rgba(255, 255, 255, 0.7)'
                    }
                }
            }
        };

        // Daily Chart
        new Chart(document.getElementById('dailyChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($dashboardData['dailyReport']['labels']) !!},
                datasets: [
                    {
                        label: 'Female',
                        data: {!! json_encode($dashboardData['dailyReport']['female']) !!},
                        backgroundColor: '#e74c8c',
                        borderRadius: 5
                    },
                    {
                        label: 'Male',
                        data: {!! json_encode($dashboardData['dailyReport']['male']) !!},
                        backgroundColor: '#4c6ef5',
                        borderRadius: 5
                    }
                ]
            },
            options: chartConfig
        });

        // Weekly Chart
        new Chart(document.getElementById('weeklyChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($dashboardData['weeklyReport']['labels']) !!},
                datasets: [
                    {
                        label: 'Female',
                        data: {!! json_encode($dashboardData['weeklyReport']['female']) !!},
                        backgroundColor: '#e74c8c',
                        borderRadius: 5
                    },
                    {
                        label: 'Male',
                        data: {!! json_encode($dashboardData['weeklyReport']['male']) !!},
                        backgroundColor: '#4c6ef5',
                        borderRadius: 5
                    }
                ]
            },
            options: chartConfig
        });

        // Monthly Chart
        new Chart(document.getElementById('monthlyChart'), {
            type: 'bar',
            data: {
                labels: {!! json_encode($dashboardData['monthlyReport']['labels']) !!},
                datasets: [
                    {
                        label: 'Female',
                        data: {!! json_encode($dashboardData['monthlyReport']['female']) !!},
                        backgroundColor: '#e74c8c',
                        borderRadius: 5
                    },
                    {
                        label: 'Male',
                        data: {!! json_encode($dashboardData['monthlyReport']['male']) !!},
                        backgroundColor: '#4c6ef5',
                        borderRadius: 5
                    }
                ]
            },
            options: chartConfig
        });

        // Sleep Time Line Chart
        new Chart(document.getElementById('sleepTimeChart'), {
            type: 'line',
            data: {
                labels: {!! json_encode($dashboardData['avgSleepTime']['labels']) !!},
                datasets: [
                    {
                        label: 'Female',
                        data: {!! json_encode($dashboardData['avgSleepTime']['female']) !!},
                        borderColor: '#e74c8c',
                        backgroundColor: 'transparent',
                        tension: 0,
                        borderWidth: 2
                    },
                    {
                        label: 'Male',
                        data: {!! json_encode($dashboardData['avgSleepTime']['male']) !!},
                        borderColor: '#4c6ef5',
                        backgroundColor: 'transparent',
                        tension: 0,
                        borderWidth: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)'
                        },
                        ticks: {
                            color: 'rgba(255, 255, 255, 0.7)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        },
                        ticks: {
                            color: 'rgba(255, 255, 255, 0.7)'
                        }
                    }
                }
            }
        });
    </script>

    <script>
        // Sidebar Toggle
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        // Toggle sidebar
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        });

        // Close sidebar when clicking overlay
        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });

        // Close sidebar when pressing Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
            }
        });

        // Toggle Submenu
        function toggleSubmenu(event) {
            event.preventDefault();
            const menuItem = event.target.closest('.has-submenu');
            menuItem.classList.toggle('open');
        }
    </script>
</body>
</html>
