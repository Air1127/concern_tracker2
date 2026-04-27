<?php
require_once 'auth_guard.php';

// Ensure user is a student
checkRole('student');

$current_user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - ConcernTrack</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="dashboard-page">
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>ConcernTrack</h2>
                <p class="user-role">Student Portal</p>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li class="active">
                        <a href="student_dashboard.php">
                            <span class="nav-icon">🏠</span>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="submit_concern.php">
                            <span class="nav-icon">📝</span>
                            Submit Concern
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span class="nav-icon">📋</span>
                            My Concerns
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span class="nav-icon">👤</span>
                            Profile
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span class="nav-icon">📊</span>
                            Reports
                        </a>
                    </li>
                </ul>
            </nav>
            
            <div class="sidebar-footer">
                <div class="user-info">
                    <span class="user-avatar">👤</span>
                    <div class="user-details">
                        <span class="user-name"><?php echo htmlspecialchars($current_user['username']); ?></span>
                        <span class="user-email"><?php echo htmlspecialchars($current_user['email']); ?></span>
                    </div>
                </div>
                <a href="logout.php" class="logout-btn">
                    <span class="nav-icon">🚪</span>
                    Logout
                </a>
            </div>
        </aside>
        
        <!-- Main Content -->
        <main class="main-content">
            <header class="content-header">
                <h1>Welcome, <?php echo htmlspecialchars($current_user['username']); ?>!</h1>
                <p class="subtitle">Student Dashboard - Manage your concerns efficiently</p>
            </header>
            
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon">📝</div>
                    <div class="stat-info">
                        <h3>12</h3>
                        <p>Total Concerns</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-info">
                        <h3>3</h3>
                        <p>Pending</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-info">
                        <h3>8</h3>
                        <p>Resolved</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">🔄</div>
                    <div class="stat-info">
                        <h3>1</h3>
                        <p>In Progress</p>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-content">
                <section class="recent-concerns">
                    <h2>Recent Concerns</h2>
                    <div class="concern-list">
                        <div class="concern-item">
                            <div class="concern-status pending">Pending</div>
                            <h3>Library Access Issue</h3>
                            <p>Having trouble accessing online library resources...</p>
                            <small>Submitted: 2 days ago</small>
                        </div>
                        
                        <div class="concern-item">
                            <div class="concern-status in-progress">In Progress</div>
                            <h3>Class Schedule Conflict</h3>
                            <p>Two classes scheduled at the same time...</p>
                            <small>Submitted: 5 days ago</small>
                        </div>
                        
                        <div class="concern-item">
                            <div class="concern-status resolved">Resolved</div>
                            <h3>Internet Connection Problem</h3>
                            <p>WiFi not working in the dormitory...</p>
                            <small>Submitted: 1 week ago</small>
                        </div>
                    </div>
                </section>
                
                <section class="quick-actions">
                    <h2>Quick Actions</h2>
                    <div class="action-buttons">
                        <a href="submit_concern.php" class="action-btn primary">
                            <span class="btn-icon">➕</span>
                            New Concern
                        </a>
                        <button class="action-btn secondary">
                            <span class="btn-icon">📋</span>
                            View All Concerns
                        </button>
                        <button class="action-btn secondary">
                            <span class="btn-icon">📊</span>
                            Generate Report
                        </button>
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
