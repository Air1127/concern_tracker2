<?php
require_once 'auth_guard.php';

// Ensure user is an admin
checkRole('admin');

$current_user = getCurrentUser();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ConcernTrack</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="dashboard-page">
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h2>ConcernTrack</h2>
                <p class="user-role">Admin Portal</p>
            </div>
            
            <nav class="sidebar-nav">
                <ul>
                    <li class="active">
                        <a href="admin_dashboard.php">
                            <span class="nav-icon">🏠</span>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span class="nav-icon">📋</span>
                            All Concerns
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span class="nav-icon">👥</span>
                            Manage Students
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span class="nav-icon">📊</span>
                            Analytics
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span class="nav-icon">⚙️</span>
                            Settings
                        </a>
                    </li>
                    <li>
                        <a href="#">
                            <span class="nav-icon">👤</span>
                            Profile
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
                <p class="subtitle">Admin Dashboard - System Overview & Management</p>
            </header>
            
            <div class="dashboard-stats">
                <div class="stat-card">
                    <div class="stat-icon">📝</div>
                    <div class="stat-info">
                        <h3>156</h3>
                        <p>Total Concerns</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">⏳</div>
                    <div class="stat-info">
                        <h3>23</h3>
                        <p>Pending</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">✅</div>
                    <div class="stat-info">
                        <h3>118</h3>
                        <p>Resolved</p>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon">🔄</div>
                    <div class="stat-info">
                        <h3>15</h3>
                        <p>In Progress</p>
                    </div>
                </div>
            </div>
            
            <div class="dashboard-content">
                <section class="admin-overview">
                    <div class="overview-grid">
                        <div class="overview-card">
                            <h3>Recent Activities</h3>
                            <div class="activity-list">
                                <div class="activity-item">
                                    <span class="activity-time">2 hours ago</span>
                                    <p>New concern submitted by student1</p>
                                </div>
                                <div class="activity-item">
                                    <span class="activity-time">5 hours ago</span>
                                    <p>Concern #142 resolved by admin2</p>
                                </div>
                                <div class="activity-item">
                                    <span class="activity-time">1 day ago</span>
                                    <p>New student account created</p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="overview-card">
                            <h3>System Statistics</h3>
                            <div class="stats-list">
                                <div class="stat-item">
                                    <span>Active Students:</span>
                                    <strong>245</strong>
                                </div>
                                <div class="stat-item">
                                    <span>Admin Staff:</span>
                                    <strong>8</strong>
                                </div>
                                <div class="stat-item">
                                    <span>Avg Response Time:</span>
                                    <strong>2.3 days</strong>
                                </div>
                                <div class="stat-item">
                                    <span>Resolution Rate:</span>
                                    <strong>87.5%</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                
                <section class="recent-concerns">
                    <h2>Recent Concerns (All Students)</h2>
                    <div class="concern-list">
                        <div class="concern-item">
                            <div class="concern-meta">
                                <div class="concern-status pending">Pending</div>
                                <span class="student-name">student1</span>
                            </div>
                            <h3>Library Access Issue</h3>
                            <p>Having trouble accessing online library resources from dorm...</p>
                            <small>Submitted: 2 hours ago</small>
                            <div class="concern-actions">
                                <button class="action-btn small">View Details</button>
                                <button class="action-btn small primary">Assign to Me</button>
                            </div>
                        </div>
                        
                        <div class="concern-item">
                            <div class="concern-meta">
                                <div class="concern-status in-progress">In Progress</div>
                                <span class="student-name">student2</span>
                            </div>
                            <h3>Class Schedule Conflict</h3>
                            <p>Two classes scheduled at the same time on Wednesday...</p>
                            <small>Submitted: 5 hours ago</small>
                            <div class="concern-actions">
                                <button class="action-btn small">View Details</button>
                                <button class="action-btn small">Update Status</button>
                            </div>
                        </div>
                        
                        <div class="concern-item">
                            <div class="concern-meta">
                                <div class="concern-status resolved">Resolved</div>
                                <span class="student-name">student3</span>
                            </div>
                            <h3>Internet Connection Problem</h3>
                            <p>WiFi not working in Building A, Room 201...</p>
                            <small>Submitted: 1 day ago</small>
                            <div class="concern-actions">
                                <button class="action-btn small">View Details</button>
                                <button class="action-btn small">Reopen</button>
                            </div>
                        </div>
                    </div>
                </section>
                
                <section class="quick-actions">
                    <h2>Admin Actions</h2>
                    <div class="action-buttons">
                        <button class="action-btn primary">
                            <span class="btn-icon">👥</span>
                            Manage Students
                        </button>
                        <button class="action-btn secondary">
                            <span class="btn-icon">📊</span>
                            Generate Reports
                        </button>
                        <button class="action-btn secondary">
                            <span class="btn-icon">⚙️</span>
                            System Settings
                        </button>
                        <button class="action-btn secondary">
                            <span class="btn-icon">📧</span>
                            Send Notifications
                        </button>
                    </div>
                </section>
            </div>
        </main>
    </div>
</body>
</html>
