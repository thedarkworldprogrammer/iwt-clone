<?php
// dashboard.php: Protected dashboard

session_start();

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: index.html');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="dashboard-header">
        <h1 id="welcome-message">Welcome, Admin</h1>
        <div>
            <button id="theme-toggle" class="btn">Toggle Theme</button>
            <a href="logout.php" class="btn logout-btn">Logout</a>
        </div>
    </header>
    
    <main class="dashboard-main">
        <!-- User Profile Card -->
        <section class="profile-card">
            <h2>User Profile</h2>
            <p><strong>Name:</strong> Admin</p>
            <p><strong>Email:</strong> admin@example.com</p>
            <p><strong>Role:</strong> Administrator</p>
        </section>
        
        <!-- Statistics Section -->
        <section class="stats-section">
            <h2>Statistics</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Users</h3>
                    <p>1,250</p>
                </div>
                <div class="stat-card">
                    <h3>Revenue</h3>
                    <p>$45,000</p>
                </div>
                <div class="stat-card">
                    <h3>Active Tasks</h3>
                    <p>32</p>
                </div>
                <div class="stat-card">
                    <h3>Pending Orders</h3>
                    <p>18</p>
                </div>
            </div>
        </section>
    </main>
    
    <script src="script.js"></script>
</body>
</html>