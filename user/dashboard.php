<?php
session_start();

// Security check
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['user'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>User Dashboard</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

<style>

/* Body */
body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #f1f8f4;
}

/* Navbar */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #2e7d32;
    padding: 15px 30px;
    color: white;
}

.logo {
    font-size: 1.5rem;
    font-weight: bold;
}

.logout-btn {
    background: #1b5e20;
    padding: 8px 15px;
    border-radius: 5px;
    color: white;
    text-decoration: none;
}

.logout-btn:hover {
    background: #145a1a;
}

/* Container */
.container {
    padding: 20px;
}

/* Welcome box */
.welcome {
    background: #e8f5e9;
    padding: 20px;
    border-left: 6px solid #2e7d32;
    border-radius: 8px;
    margin-bottom: 20px;
}

/* Cards */
.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 20px;
}

.card-link {
    text-decoration: none;
    color: inherit;
}

.card-box {
    background: white;
    padding: 20px;
    border-radius: 10px;
    text-align: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.card-box:hover {
    transform: translateY(-5px);
}

.card-box i {
    font-size: 2rem;
    color: #2e7d32;
    margin-bottom: 10px;
}

/* Footer */
.footer {
    text-align: center;
    padding: 15px;
    background: #2e7d32;
    color: white;
    margin-top: 30px;
}

</style>

</head>

<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="logo">
        <i class="fas fa-city"></i> Urban<span style="color:#a5d6a7;">Expand</span>
    </div>

    <a href="../logout.php" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</nav>

<!-- Dashboard -->
<div class="container">

    <div class="welcome">
        <h2>Welcome, <?php echo $username; ?> 👋</h2>
        <p>This is your dashboard. Manage your activities here.</p>
    </div>

    <div class="cards">

        <a href="events.php" class="card-link">
            <div class="card-box">
                <i class="fas fa-calendar-alt"></i>
                <h3>Events</h3>
                <p>View upcoming events</p>
            </div>
        </a>

        <a href="info.php" class="card-link">
            <div class="card-box">
                <i class="fas fa-info-circle"></i>
                <h3>Information</h3>
                <p>Check important updates</p>
            </div>
        </a>

        <a href="status.php" class="card-link">
            <div class="card-box">
                <i class="fas fa-tasks"></i>
                <h3>Status</h3>
                <p>Track your request status</p>
            </div>
        </a>

        <a href="report.php" class="card-link">
            <div class="card-box">
                <i class="fas fa-exclamation-circle"></i>
                <h3>Report Issue</h3>
                <p>Submit complaints or issues</p>
            </div>
        </a>

    </div>

</div>

<!-- Footer -->
<div class="footer">
    <p>&copy; 2025 Urban Expansion Project</p>
</div>

</body>
</html>