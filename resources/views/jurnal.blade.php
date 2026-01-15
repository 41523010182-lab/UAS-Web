<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jurnal Tidur Report - Sleepy Panda</title>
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
            color: #ffffff;
        }

        /* Main Content */
        .container {
            padding: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Page Title */
        .page-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 26px;
            font-weight: 600;
            color: #ffffff;
        }

        .filter-dropdown {
            position: relative;
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .filter-select {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 10px 40px 10px 15px;
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            appearance: none;
            min-width: 120px;
        }

        .filter-select:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.3);
            background: transparent;
        }
        
        .filter-select option {
            background: rgba(30, 30, 63, 0.95);
            color: rgba(255, 255, 255, 0.9);
            padding: 10px;
        }
        
        .filter-select option:hover,
        .filter-select option:checked,
        .filter-select option:focus {
            background: rgba(45, 45, 95, 0.95);
            color: #ffffff;
        }

        .filter-dropdown i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            font-size: 12px;
            pointer-events: none;
        }

        /* Content Grid */
        .content-wrapper {
            background: rgba(30, 30, 63, 0.5);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            position: relative;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 400px 1fr;
            gap: 40px;
            align-items: stretch;
        }

        /* Left Side - Cards */
        .cards-container {
            display: flex;
            flex-direction: column;
            gap: 12px;
            justify-content: space-between;
            height: 100%;
        }

        .journal-card {
            background: rgba(30, 30, 63, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 16px 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .card-date {
            text-align: center;
            font-size: 11px;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 16px;
            font-weight: 400;
        }

        .card-content {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 12px;
            align-items: center;
        }

        .card-info {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 8px;
        }

        .info-icon {
            font-size: 20px;
            line-height: 1;
            flex-shrink: 0;
        }

        .info-content {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .info-label {
            font-size: 9px;
            color: rgba(255, 255, 255, 0.6);
            font-weight: 400;
            line-height: 1.3;
        }

        .info-value {
            font-size: 11px;
            color: #ffffff;
            font-weight: 600;
            line-height: 1.2;
        }

        /* Weekly View */
        .weekly-summary {
            background: rgba(30, 30, 63, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            height: auto;
            display: flex;
            flex-direction: column;
        }

        .weekly-date {
            text-align: center;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 20px;
            font-weight: 400;
        }

        .weekly-content {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 20px;
            align-items: start;
        }

        .weekly-user-section {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .weekly-user {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .weekly-user-icon {
            font-size: 28px;
        }

        .weekly-user-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .weekly-user-label {
            font-size: 10px;
            color: rgba(255, 255, 255, 0.6);
        }

        .weekly-user-value {
            font-size: 18px;
            color: #ffffff;
            font-weight: 600;
        }

        .weekly-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .weekly-stat {
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        .weekly-stat-icon {
            font-size: 20px;
            flex-shrink: 0;
        }

        .weekly-stat-content {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .weekly-stat-label {
            font-size: 9px;
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.3;
            font-weight: 400;
        }

        .weekly-stat-value {
            font-size: 11px;
            color: #ffffff;
            font-weight: 600;
            line-height: 1.2;
        }

        /* Monthly View */
        .monthly-cards-container {
            display: flex;
            flex-direction: column;
            gap: 15px;
            height: auto;
        }

        .monthly-card {
            background: rgba(30, 30, 63, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            display: flex;
            flex-direction: column;
        }

        .monthly-date {
            text-align: center;
            font-size: 12px;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 15px;
            font-weight: 400;
        }

        .monthly-content {
            display: grid;
            grid-template-columns: auto 1fr;
            gap: 20px;
            align-items: start;
        }

        .monthly-user-section {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
        }

        .monthly-user {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .monthly-user-icon {
            font-size: 28px;
        }

        .monthly-user-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .monthly-user-label {
            font-size: 10px;
            color: rgba(255, 255, 255, 0.6);
        }

        .monthly-user-value {
            font-size: 18px;
            color: #ffffff;
            font-weight: 600;
        }

        .monthly-stats {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .monthly-stat {
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }

        .monthly-stat-icon {
            font-size: 20px;
            flex-shrink: 0;
        }

        .monthly-stat-content {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .monthly-stat-label {
            font-size: 9px;
            color: rgba(255, 255, 255, 0.6);
            line-height: 1.3;
            font-weight: 400;
        }

        .monthly-stat-value {
            font-size: 11px;
            color: #ffffff;
            font-weight: 600;
            line-height: 1.2;
        }

        /* Right Side - Chart */
        .chart-container {
            background: rgba(30, 30, 63, 0.8);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-title {
            font-size: 18px;
            font-weight: 600;
            color: #ffffff;
        }

        .chart-date-wrapper {
            position: relative;
        }

        .chart-date-select {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            padding: 8px 35px 8px 12px;
            color: rgba(255, 255, 255, 0.9);
            font-size: 12px;
            cursor: pointer;
            appearance: none;
        }

        .chart-date-icon {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.7);
            font-size: 12px;
            pointer-events: none;
        }

        .chart-content {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            flex: 1;
        }

        .chart-y-label {
            writing-mode: vertical-rl;
            text-orientation: mixed;
            transform: rotate(180deg);
            font-size: 16px;
            font-weight: 500;
            color: #ffffff;
            padding-top: 30px;
        }

        .chart-wrapper {
            position: relative;
            height: 400px;
            flex: 1;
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
                font-size: 14px;
            }
            
            .user-name {
                display: none;
            }
            
            .container {
                padding: 15px;
            }
            
            .content-wrapper {
                padding: 15px;
            }
            
            .content-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
            
            .sidebar {
                width: 260px;
            }

            .page-title {
                font-size: 20px;
                margin-bottom: 15px;
            }

            .filter-dropdown {
                margin-bottom: 15px;
            }

            .filter-select {
                font-size: 13px;
                padding: 8px 35px 8px 12px;
                min-width: 100px;
            }

            /* Daily view cards */
            .cards-container {
                gap: 10px;
            }

            .journal-card {
                padding: 12px 15px;
            }

            .card-date {
                font-size: 10px;
                margin-bottom: 12px;
            }

            .card-content {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .card-info {
                gap: 6px;
            }

            .info-icon {
                font-size: 18px;
            }

            .info-label {
                font-size: 8px;
            }

            .info-value {
                font-size: 10px;
            }

            /* Weekly view */
            .weekly-summary {
                padding: 15px;
            }

            .weekly-date {
                font-size: 11px;
                margin-bottom: 15px;
            }

            .weekly-content {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .weekly-user-icon {
                font-size: 24px;
            }

            .weekly-user-label {
                font-size: 9px;
            }

            .weekly-user-value {
                font-size: 16px;
            }

            .weekly-stats {
                grid-template-columns: 1fr;
                gap: 12px;
            }

            .weekly-stat {
                gap: 6px;
            }

            .weekly-stat-icon {
                font-size: 18px;
            }

            .weekly-stat-label {
                font-size: 8px;
            }

            .weekly-stat-value {
                font-size: 10px;
            }

            /* Monthly view */
            .monthly-cards-container {
                gap: 12px;
            }

            .monthly-card {
                padding: 15px;
            }

            .monthly-date {
                font-size: 11px;
                margin-bottom: 12px;
            }

            .monthly-content {
                grid-template-columns: 1fr;
                gap: 15px;
            }

            .monthly-user-icon {
                font-size: 24px;
            }

            .monthly-user-label {
                font-size: 9px;
            }

            .monthly-user-value {
                font-size: 16px;
            }

            .monthly-stats {
                grid-template-columns: 1fr;
                gap: 10px;
            }

            .monthly-stat {
                gap: 6px;
            }

            .monthly-stat-icon {
                font-size: 18px;
            }

            .monthly-stat-label {
                font-size: 8px;
            }

            .monthly-stat-value {
                font-size: 10px;
            }

            /* Chart */
            .chart-container {
                padding: 15px;
                height: auto;
            }

            .chart-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
                margin-bottom: 15px;
            }

            .chart-title {
                font-size: 16px;
            }

            .chart-date-select {
                font-size: 11px;
                padding: 6px 30px 6px 10px;
            }

            .chart-wrapper {
                height: 250px;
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
            
            .content-wrapper {
                padding: 20px;
            }
            
            .content-grid {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .container {
                padding: 20px;
            }

            .page-title {
                font-size: 22px;
            }

            /* Daily cards tablet */
            .journal-card {
                padding: 14px 18px;
            }

            .card-content {
                grid-template-columns: repeat(3, 1fr);
                gap: 10px;
            }

            .info-icon {
                font-size: 19px;
            }

            /* Weekly view tablet */
            .weekly-summary {
                padding: 18px;
            }

            .weekly-content {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .weekly-stats {
                grid-template-columns: 1fr 1fr;
                gap: 15px;
            }

            /* Monthly view tablet */
            .monthly-card {
                padding: 18px;
            }

            .monthly-content {
                grid-template-columns: 1fr;
                gap: 18px;
            }

            .monthly-stats {
                grid-template-columns: 1fr 1fr;
                gap: 12px;
            }

            /* Chart tablet */
            .chart-container {
                height: auto;
                padding: 18px;
            }

            .chart-wrapper {
                height: 300px;
            }

            .chart-title {
                font-size: 17px;
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
                gap: 25px;
            }
            
            .search-bar input {
                width: 180px;
            }
            
            .container {
                padding: 25px;
            }

            .page-title {
                font-size: 24px;
            }

            /* Daily cards medium */
            .card-content {
                grid-template-columns: repeat(3, 1fr);
            }

            /* Weekly view for medium screens */
            .weekly-content {
                grid-template-columns: auto 1fr;
                gap: 20px;
            }

            .weekly-stats {
                grid-template-columns: 1fr 1fr;
            }

            /* Monthly view for medium screens */
            .monthly-content {
                grid-template-columns: auto 1fr;
                gap: 20px;
            }

            .monthly-stats {
                grid-template-columns: 1fr 1fr;
            }

            /* Chart medium */
            .chart-wrapper {
                height: 350px;
            }
        }

        @media (min-width: 1025px) {
            .content-grid {
                grid-template-columns: 400px 1fr;
            }
            
            .search-bar input {
                width: 250px;
            }

            .chart-wrapper {
                height: 400px;
            }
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
                <a href="{{ route('dashboard') }}" class="sidebar-menu-link">Dashboard</a>
            </div>
            <div class="sidebar-menu-item">
                <a href="{{ route('jurnal') }}" class="sidebar-menu-link active">Jurnal</a>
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
        <!-- Page Header -->
        <div class="page-header">
            <h1 class="page-title">Jurnal Tidur Report</h1>
        </div>

        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Filter Dropdown Inside Wrapper -->
            <div class="filter-dropdown">
                <select class="filter-select" id="viewFilter" onchange="changeView()">
                    <option value="daily">Daily</option>
                    <option value="weekly">Weekly</option>
                    <option value="monthly">Monthly</option>
                </select>
                <i class="fas fa-chevron-down"></i>
            </div>

            <!-- Content Grid -->
            <div class="content-grid" id="contentGrid">
                <!-- Daily View: Left Side - Journal Cards -->
                <div class="cards-container" id="dailyCards">
                @foreach($jurnalData['records'] as $record)
                <div class="journal-card">
                    <div class="card-date">{{ $record['date'] }}</div>
                    
                    <div class="card-content">
                        <div class="card-info">
                            <div class="info-icon">😃</div>
                            <div class="info-content">
                                <div class="info-label">User</div>
                                <div class="info-value">{{ $record['user_count'] }}</div>
                            </div>
                        </div>

                        <div class="card-info">
                            <div class="info-icon">🌸</div>
                            <div class="info-content">
                                <div class="info-label">Average Durasi<br>Tidur</div>
                                <div class="info-value">{{ $record['avg_duration'] }}</div>
                            </div>
                        </div>

                        <div class="card-info">
                            <div class="info-icon">⭐</div>
                            <div class="info-content">
                                <div class="info-label">Average Waktu<br>Tidur</div>
                                <div class="info-value">{{ $record['avg_waktu'] }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Weekly View: Summary Card -->
            <div class="weekly-summary" id="weeklySummary" style="display: none;">
                <div class="weekly-date">1 Juni - 7 Juni 2023</div>
                
                <div class="weekly-content">
                    <div class="weekly-user-section">
                        <div class="weekly-user">
                            <div class="weekly-user-icon">😃</div>
                            <div class="weekly-user-info">
                                <div class="weekly-user-label">User</div>
                                <div class="weekly-user-value">4000</div>
                            </div>
                        </div>
                    </div>

                    <div class="weekly-stats">
                        <div class="weekly-stat">
                            <div class="weekly-stat-icon">🌸</div>
                            <div class="weekly-stat-content">
                                <div class="weekly-stat-label">Average<br>Durasi Tidur</div>
                                <div class="weekly-stat-value">8 jam 2 menit</div>
                            </div>
                        </div>

                        <div class="weekly-stat">
                            <div class="weekly-stat-icon">⭐</div>
                            <div class="weekly-stat-content">
                                <div class="weekly-stat-label">Total<br>Durasi Tidur</div>
                                <div class="weekly-stat-value">60 jam 51 menit</div>
                            </div>
                        </div>

                        <div class="weekly-stat">
                            <div class="weekly-stat-icon">🌙</div>
                            <div class="weekly-stat-content">
                                <div class="weekly-stat-label">Average<br>Mulai Tidur</div>
                                <div class="weekly-stat-value">21:08</div>
                            </div>
                        </div>

                        <div class="weekly-stat">
                            <div class="weekly-stat-icon">😴</div>
                            <div class="weekly-stat-content">
                                <div class="weekly-stat-label">Average<br>Bangun Tidur</div>
                                <div class="weekly-stat-value">06:30</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Monthly View: Monthly Cards -->
            <div class="monthly-cards-container" id="monthlyCards" style="display: none;">
                <div class="monthly-card">
                    <div class="monthly-date">Juni 2023</div>
                    
                    <div class="monthly-content">
                        <div class="monthly-user-section">
                            <div class="monthly-user">
                                <div class="monthly-user-icon">😃</div>
                                <div class="monthly-user-info">
                                    <div class="monthly-user-label">User</div>
                                    <div class="monthly-user-value">5000</div>
                                </div>
                            </div>
                        </div>

                        <div class="monthly-stats">
                            <div class="monthly-stat">
                                <div class="monthly-stat-icon">🌸</div>
                                <div class="monthly-stat-content">
                                    <div class="monthly-stat-label">Average<br>Durasi Tidur</div>
                                    <div class="monthly-stat-value">8 jam 2 menit</div>
                                </div>
                            </div>

                            <div class="monthly-stat">
                                <div class="monthly-stat-icon">⭐</div>
                                <div class="monthly-stat-content">
                                    <div class="monthly-stat-label">Total<br>Durasi Tidur</div>
                                    <div class="monthly-stat-value">60 jam 51 menit</div>
                                </div>
                            </div>

                            <div class="monthly-stat">
                                <div class="monthly-stat-icon">🌙</div>
                                <div class="monthly-stat-content">
                                    <div class="monthly-stat-label">Average<br>Mulai Tidur</div>
                                    <div class="monthly-stat-value">21:58</div>
                                </div>
                            </div>

                            <div class="monthly-stat">
                                <div class="monthly-stat-icon">😴</div>
                                <div class="monthly-stat-content">
                                    <div class="monthly-stat-label">Average<br>Bangun Tidur</div>
                                    <div class="monthly-stat-value">07:10</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="monthly-card">
                    <div class="monthly-date">Mei 2023</div>
                    
                    <div class="monthly-content">
                        <div class="monthly-user-section">
                            <div class="monthly-user">
                                <div class="monthly-user-icon">😃</div>
                                <div class="monthly-user-info">
                                    <div class="monthly-user-label">User</div>
                                    <div class="monthly-user-value">8000</div>
                                </div>
                            </div>
                        </div>

                        <div class="monthly-stats">
                            <div class="monthly-stat">
                                <div class="monthly-stat-icon">🌸</div>
                                <div class="monthly-stat-content">
                                    <div class="monthly-stat-label">Average<br>Durasi Tidur</div>
                                    <div class="monthly-stat-value">7 jam 35 menit</div>
                                </div>
                            </div>

                            <div class="monthly-stat">
                                <div class="monthly-stat-icon">⭐</div>
                                <div class="monthly-stat-content">
                                    <div class="monthly-stat-label">Total<br>Durasi Tidur</div>
                                    <div class="monthly-stat-value">63 jam 18 menit</div>
                                </div>
                            </div>

                            <div class="monthly-stat">
                                <div class="monthly-stat-icon">🌙</div>
                                <div class="monthly-stat-content">
                                    <div class="monthly-stat-label">Average<br>Mulai Tidur</div>
                                    <div class="monthly-stat-value">22:48</div>
                                </div>
                            </div>

                            <div class="monthly-stat">
                                <div class="monthly-stat-icon">😴</div>
                                <div class="monthly-stat-content">
                                    <div class="monthly-stat-label">Average<br>Bangun Tidur</div>
                                    <div class="monthly-stat-value">06:40</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Chart -->
            <div class="chart-container">
                <div class="chart-header">
                    <h3 class="chart-title">Users</h3>
                    <div class="chart-date-wrapper">
                        <select class="chart-date-select" id="chartDateSelect">
                            <option>12 Agustus 2023</option>
                            <option>13 Agustus 2023</option>
                            <option>14 Agustus 2023</option>
                        </select>
                        <i class="fas fa-chevron-down chart-date-icon"></i>
                    </div>
                </div>
                <div class="chart-content">
                    <div class="chart-wrapper">
                        <canvas id="usersChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Content Wrapper -->
    </div>

    <script>
        // View Toggle Function
        let currentChart;
        
        function changeView() {
            const view = document.getElementById('viewFilter').value;
            const dailyCards = document.getElementById('dailyCards');
            const weeklySummary = document.getElementById('weeklySummary');
            const monthlyCards = document.getElementById('monthlyCards');
            const chartDateSelect = document.getElementById('chartDateSelect');
            
            // Hide all views
            dailyCards.style.display = 'none';
            weeklySummary.style.display = 'none';
            monthlyCards.style.display = 'none';
            
            // Show selected view and update chart date dropdown
            if (view === 'weekly') {
                weeklySummary.style.display = 'block';
                updateChart('weekly');
                // Update chart date dropdown for weekly view
                chartDateSelect.innerHTML = '<option>1 Juni - 7 Juni 2023</option>';
            } else if (view === 'monthly') {
                monthlyCards.style.display = 'grid';
                updateChart('monthly');
                // Update chart date dropdown for monthly view
                chartDateSelect.innerHTML = `
                    <option>Juni 2023</option>
                    <option>Mei 2023</option>
                `;
            } else {
                dailyCards.style.display = 'grid';
                updateChart('daily');
                // Update chart date dropdown for daily view
                chartDateSelect.innerHTML = `
                    <option>12 Agustus 2023</option>
                    <option>13 Agustus 2023</option>
                    <option>14 Agustus 2023</option>
                `;
            }
        }

        function updateChart(view) {
            if (currentChart) {
                currentChart.destroy();
            }

            const ctx = document.getElementById('usersChart').getContext('2d');
            
            if (view === 'monthly') {
                currentChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                        datasets: [{
                            label: 'Hours',
                            data: [5.5, 4, 7.5, 7],
                            backgroundColor: '#E57373',
                            borderRadius: 0,
                            barThickness: 50,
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
                                max: 10,
                                ticks: {
                                    stepSize: 2,
                                    color: 'rgba(255, 255, 255, 0.6)',
                                    font: {
                                        size: 11
                                    },
                                    callback: function(value) {
                                        return value + 'j';
                                    }
                                },
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.05)',
                                    drawBorder: false
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: 'rgba(255, 255, 255, 0.6)',
                                    font: {
                                        size: 11
                                    }
                                }
                            }
                        }
                    }
                });
            } else if (view === 'weekly') {
                currentChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'],
                        datasets: [{
                            label: 'Hours',
                            data: [5, 7, 4.5, 8.5, 7, 7.5, 4],
                            backgroundColor: '#E57373',
                            borderRadius: 0,
                            barThickness: 50,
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
                                max: 10,
                                ticks: {
                                    color: 'rgba(255, 255, 255, 0.6)',
                                    font: {
                                        size: 11
                                    },
                                    stepSize: 2,
                                    callback: function(value) {
                                        return value + 'j';
                                    }
                                },
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.05)',
                                    drawBorder: false
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: 'rgba(255, 255, 255, 0.6)',
                                    font: {
                                        size: 11
                                    }
                                }
                            }
                        }
                    }
                });
            } else {
                currentChart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: ['0j', '2j', '4j', '6j', '8j'],
                        datasets: [{
                            label: 'Users',
                            data: [0, 600, 100, 50, 800, 2500],
                            borderColor: '#FFA500',
                            backgroundColor: 'transparent',
                            tension: 0,
                            borderWidth: 3,
                            pointBackgroundColor: '#FFA500',
                            pointBorderColor: '#FFA500',
                            pointBorderWidth: 0,
                            pointRadius: 6,
                            pointHoverRadius: 8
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
                                max: 2500,
                                ticks: {
                                    color: 'rgba(255, 255, 255, 0.6)',
                                    font: {
                                        size: 11
                                    },
                                    stepSize: 500,
                                    callback: function(value) {
                                        if (value === 0) return '0';
                                        if (value === 10) return '10';
                                        if (value === 100) return '100';
                                        if (value === 1000) return '1000';
                                        if (value === 2000) return '2000';
                                        if (value === 2500) return '2500';
                                        return '';
                                    }
                                },
                                grid: {
                                    color: 'rgba(255, 255, 255, 0.05)',
                                    drawBorder: false
                                }
                            },
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    color: 'rgba(255, 255, 255, 0.6)',
                                    font: {
                                        size: 11
                                    }
                                }
                            }
                        }
                    }
                });
            }
        }

        // Sidebar Toggle
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            sidebarOverlay.classList.toggle('active');
        });

        sidebarOverlay.addEventListener('click', function() {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });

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

        // Initialize chart with daily view
        updateChart('daily');
    </script>
</body>
</html>
