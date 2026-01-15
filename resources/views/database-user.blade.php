<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database User - Sleepy Panda</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #2B2F5C;
            color: #ffffff;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 280px;
            height: 100vh;
            background: #2B2F5C;
            box-shadow: 2px 0 20px rgba(0, 0, 0, 0.5);
            transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1000;
            overflow-y: auto;
        }

        @media (max-width: 768px) {
            .sidebar {
                left: -280px;
            }
            .sidebar.active {
                left: 0;
            }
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

        .sidebar-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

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
            display: none;
        }

        @media (max-width: 768px) {
            .sidebar-overlay {
                display: block;
            }
            .sidebar-overlay.active {
                opacity: 1;
                visibility: visible;
            }
        }

        /* Header */
        .header {
            background: transparent;
            padding: 15px 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            margin-left: 280px;
        }

        @media (max-width: 768px) {
            .header {
                margin-left: 0;
            }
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
            display: none;
        }

        .menu-icon:hover {
            transform: scale(1.1);
        }

        @media (max-width: 768px) {
            .menu-icon {
                display: block;
            }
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
            background: #3d4565;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #ffffff;
            cursor: pointer;
        }

        .user-name {
            font-size: 16px;
            font-weight: 500;
            color: #ffffff;
        }

        /* Main Content */
        .container {
            padding: 20px 30px;
            max-width: 1400px;
            margin: 0 auto;
            margin-left: 280px;
        }

        @media (max-width: 768px) {
            .container {
                margin-left: 0;
            }
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #3f4662;
            border: 1px solid rgba(80, 90, 120, 0.3);
            border-radius: 12px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-icon {
            font-size: 32px;
        }

        .stat-content {
            flex: 1;
        }

        .stat-label {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.6);
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 600;
            color: #ffffff;
        }

        /* Search and Actions */
        .actions-bar {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .search-input {
            flex: 1;
            max-width: 400px;
            position: relative;
        }

        .search-input input {
            width: 100%;
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 12px 15px 12px 45px;
            color: #ffffff;
            font-size: 14px;
            outline: none;
        }

        .search-input input::placeholder {
            color: rgba(255, 255, 255, 0.4);
        }

        .search-input i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: rgba(255, 255, 255, 0.4);
        }

        .action-btn {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 12px 20px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .action-btn:hover {
            background: rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.2);
        }

        /* Table */
        .table-container {
            background: transparent;
            border-radius: 12px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: rgba(255, 255, 255, 0.05);
        }

        th {
            padding: 15px;
            text-align: left;
            font-size: 13px;
            font-weight: 500;
            color: rgba(255, 255, 255, 0.8);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        tbody tr {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            transition: background 0.3s;
        }

        tbody tr:hover {
            background: rgba(255, 255, 255, 0.03);
        }

        td {
            padding: 18px 15px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.9);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-icon {
            width: 36px;
            height: 36px;
            background: #3d4565;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .user-details {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .user-name-text {
            font-weight: 500;
            color: #ffffff;
        }

        .user-id {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.5);
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .contact-email {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
        }

        .contact-phone {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.7);
        }

        .sleep-info {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .sleep-avg {
            font-size: 12px;
        }

        .sleep-quality {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.6);
        }

        .status-badge {
            display: inline-block;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-active {
            background: rgba(59, 130, 246, 0.2);
            color: #60a5fa;
        }

        .status-inactive {
            background: rgba(239, 68, 68, 0.2);
            color: #f87171;
        }

        .history-btn {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.6);
            cursor: pointer;
            padding: 8px;
            font-size: 18px;
            transition: color 0.3s;
        }

        .history-btn:hover {
            color: #ffffff;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.3s ease;
        }

        .modal.active {
            display: flex;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideUp {
            from { 
                opacity: 0;
                transform: translateY(30px);
            }
            to { 
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-content {
            background: #2B2F5C;
            border-radius: 16px;
            padding: 0;
            max-width: 700px;
            width: 90%;
            max-height: 80vh;
            overflow: hidden;
            animation: slideUp 0.3s ease;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.5);
        }

        .modal-header {
            padding: 25px 30px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 255, 255, 0.03);
        }

        .modal-title {
            font-size: 20px;
            font-weight: 600;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .modal-close {
            background: transparent;
            border: none;
            color: rgba(255, 255, 255, 0.6);
            font-size: 24px;
            cursor: pointer;
            padding: 5px 10px;
            transition: color 0.3s;
        }

        .modal-close:hover {
            color: #ffffff;
        }

        .modal-body {
            padding: 20px 30px;
            max-height: calc(80vh - 140px);
            overflow-y: auto;
        }

        .user-detail-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .user-detail-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }

        .user-detail-avatar {
            width: 50px;
            height: 50px;
            background: #3d4565;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .user-detail-info {
            flex: 1;
        }

        .user-detail-name {
            font-size: 18px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 3px;
        }

        .user-detail-id {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.5);
        }

        .history-timeline {
            position: relative;
            padding-left: 30px;
        }

        .history-item {
            position: relative;
            padding-bottom: 20px;
            margin-bottom: 20px;
            border-left: 2px solid rgba(255, 255, 255, 0.1);
        }

        .history-item:last-child {
            border-left: none;
            margin-bottom: 0;
        }

        .history-dot {
            position: absolute;
            left: -6px;
            top: 5px;
            width: 10px;
            height: 10px;
            background: #60a5fa;
            border-radius: 50%;
            border: 2px solid #2B2F5C;
        }

        .history-content {
            background: rgba(255, 255, 255, 0.03);
            border-radius: 8px;
            padding: 15px;
            margin-left: 15px;
        }

        .history-date {
            font-size: 11px;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 8px;
        }

        .history-text {
            font-size: 13px;
            color: rgba(255, 255, 255, 0.9);
            margin-bottom: 8px;
        }

        .history-stats {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }

        .history-stat {
            font-size: 12px;
            color: rgba(255, 255, 255, 0.7);
        }

        .history-stat strong {
            color: #ffffff;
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
            
            .users-table-wrapper {
                overflow-x: auto;
            }
            
            .users-table {
                font-size: 12px;
            }
            
            .users-table th,
            .users-table td {
                padding: 8px;
            }
            
            .sidebar {
                width: 260px;
            }
            
            .modal-content {
                width: 95%;
                max-height: 90vh;
                padding: 20px;
            }
            
            .page-title {
                font-size: 20px;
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
            
            .main-content {
                padding: 20px;
            }
            
            .modal-content {
                width: 90%;
                padding: 25px;
            }
        }

        @media (min-width: 769px) and (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .search-bar input {
                width: 180px;
            }
            
            .modal-content {
                width: 85%;
                max-width: 700px;
            }
        }

        @media (min-width: 1025px) {
            .stats-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            
            .search-bar input {
                width: 250px;
            }
            
            .modal-content {
                width: 80%;
                max-width: 800px;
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
                <a href="{{ route('jurnal') }}" class="sidebar-menu-link">Jurnal</a>
            </div>
            <div class="sidebar-menu-item">
                <a href="#" class="sidebar-menu-link">Report</a>
            </div>
            <div class="sidebar-menu-item has-submenu open">
                <a href="#" class="sidebar-menu-link active" onclick="toggleSubmenu(event)">Database User</a>
                <div class="sidebar-submenu">
                    <div class="sidebar-submenu-item">
                        <a href="{{ route('database.user.update') }}" class="sidebar-submenu-link active">Update Data</a>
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
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon">👤</div>
                <div class="stat-content">
                    <div class="stat-label">Total Users</div>
                    <div class="stat-value">{{ $stats['total_users'] ?? 4500 }}</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👤</div>
                <div class="stat-content">
                    <div class="stat-label">Active Users</div>
                    <div class="stat-value">{{ $stats['active_users'] ?? 3500 }}</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">👤<span style="font-size: 16px; vertical-align: super;">+</span></div>
                <div class="stat-content">
                    <div class="stat-label">New Users</div>
                    <div class="stat-value">{{ $stats['new_users'] ?? 500 }}</div>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-icon">🚫</div>
                <div class="stat-content">
                    <div class="stat-label">Inactive Users</div>
                    <div class="stat-value">{{ $stats['inactive_users'] ?? 500 }}</div>
                </div>
            </div>
        </div>

        <!-- Actions Bar -->
        <div class="actions-bar">
            <div class="search-input">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Search by name, email, or ID" id="searchInput">
            </div>
            <button class="action-btn">
                <i class="fas fa-filter"></i>
                Sort by
            </button>
            <button class="action-btn">
                <i class="fas fa-sync-alt"></i>
                Refresh
            </button>
        </div>

        <!-- Users Table -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Contact</th>
                        <th>Sleep Status</th>
                        <th>Status</th>
                        <th>Last Active</th>
                        <th>History</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users->take(10) as $userData)
                    <tr>
                        <td>
                            <div class="user-info">
                                <div class="user-icon">👤</div>
                                <div class="user-details">
                                    <span class="user-name-text">{{ $userData->name }}</span>
                                    <span class="user-id">ID #{{ str_pad($userData->id, 6, '0', STR_PAD_LEFT) }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="contact-info">
                                <div class="contact-email">
                                    <i class="fas fa-envelope" style="font-size: 10px;"></i>
                                    {{ $userData->email }}
                                </div>
                                <div class="contact-phone">+62123456789</div>
                            </div>
                        </td>
                        <td>
                            <div class="sleep-info">
                                <div class="sleep-avg">Avg. Sleep: 7.2h</div>
                                <div class="sleep-quality">Quality: 85%</div>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge status-active">Active</span>
                        </td>
                        <td>
                            <div>2024-02-01</div>
                            <div style="font-size: 11px; color: rgba(255, 255, 255, 0.5);">14:30</div>
                        </td>
                        <td>
                            <button class="history-btn" onclick="showHistory('{{ $userData->name }}', '{{ str_pad($userData->id, 6, '0', STR_PAD_LEFT) }}', '{{ $userData->email }}')">
                                <i class="fas fa-list"></i>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align: center; padding: 40px;">
                            Tidak ada data user
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- History Modal -->
    <div class="modal" id="historyModal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">
                    <i class="fas fa-history"></i>
                    User History
                </div>
                <button class="modal-close" onclick="closeHistory()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <div class="user-detail-card">
                    <div class="user-detail-header">
                        <div class="user-detail-avatar">👤</div>
                        <div class="user-detail-info">
                            <div class="user-detail-name" id="modalUserName">Alfonso de</div>
                            <div class="user-detail-id" id="modalUserId">ID #418230</div>
                            <div class="user-detail-id" id="modalUserEmail">Alfonso.de@gmail.com</div>
                        </div>
                    </div>
                </div>

                <div class="history-timeline">
                    <div class="history-item">
                        <div class="history-dot"></div>
                        <div class="history-content">
                            <div class="history-date">2024-02-01 14:30</div>

        // Show History Modal
        function showHistory(userName, userId, userEmail) {
            const modal = document.getElementById('historyModal');
            document.getElementById('modalUserName').textContent = userName;
            document.getElementById('modalUserId').textContent = 'ID #' + userId;
            document.getElementById('modalUserEmail').textContent = userEmail;
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        // Close History Modal
        function closeHistory() {
            const modal = document.getElementById('historyModal');
            modal.classList.remove('active');
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        document.getElementById('historyModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeHistory();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeHistory();
            }
        });
                            <div class="history-text">Logged in to system</div>
                            <div class="history-stats">
                                <div class="history-stat">Device: <strong>Mobile</strong></div>
                                <div class="history-stat">IP: <strong>192.168.1.1</strong></div>
                            </div>
                        </div>
                    </div>

                    <div class="history-item">
                        <div class="history-dot"></div>
                        <div class="history-content">
                            <div class="history-date">2024-01-31 22:45</div>
                            <div class="history-text">Sleep session recorded</div>
                            <div class="history-stats">
                                <div class="history-stat">Duration: <strong>7.2h</strong></div>
                                <div class="history-stat">Quality: <strong>85%</strong></div>
                            </div>
                        </div>
                    </div>

                    <div class="history-item">
                        <div class="history-dot"></div>
                        <div class="history-content">
                            <div class="history-date">2024-01-30 23:15</div>
                            <div class="history-text">Sleep session recorded</div>
                            <div class="history-stats">
                                <div class="history-stat">Duration: <strong>6.8h</strong></div>
                                <div class="history-stat">Quality: <strong>78%</strong></div>
                            </div>
                        </div>
                    </div>

                    <div class="history-item">
                        <div class="history-dot"></div>
                        <div class="history-content">
                            <div class="history-date">2024-01-29 21:30</div>
                            <div class="history-text">Profile updated</div>
                            <div class="history-stats">
                                <div class="history-stat">Changes: <strong>Email, Phone</strong></div>
                            </div>
                        </div>
                    </div>

                    <div class="history-item">
                        <div class="history-dot"></div>
                        <div class="history-content">
                            <div class="history-date">2024-01-28 22:00</div>
                            <div class="history-text">Sleep session recorded</div>
                            <div class="history-stats">
                                <div class="history-stat">Duration: <strong>8.1h</strong></div>
                                <div class="history-stat">Quality: <strong>92%</strong></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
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
    </script>
</body>
</html>
