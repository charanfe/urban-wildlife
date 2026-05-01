<?php
session_start();

// 🔒 Protect page (Admin only)
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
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
<title>Admin Dashboard</title>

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

/* Welcome */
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

    <a href="logout.php" class="logout-btn">
        <i class="fas fa-sign-out-alt"></i> Logout
    </a>
</nav>

<!-- Dashboard -->
<div class="container">

    <div class="welcome">
        <h2>Welcome Admin, <?php echo $username; ?> 👋</h2>
        <p>Manage the Urban Expansion system from here.</p>
    </div>

    <div class="cards">

        <a href="users.php" class="card-link">
            <div class="card-box">
                <i class="fas fa-users"></i>
                <h3>Users</h3>
                <p>Manage all users</p>
            </div>
        </a>

        <a href="reports.php" class="card-link">
            <div class="card-box">
                <i class="fas fa-exclamation-circle"></i>
                <h3>Reports</h3>
                <p>View user complaints</p>
            </div>
        </a>

        <a href="awareness.php" class="card-link">
            <div class="card-box">
                <i class="fas fa-bullhorn"></i>
                <h3>Awareness</h3>
                <p>Post awareness content</p>
            </div>
        </a>

        <a href="content.php" class="card-link">
            <div class="card-box">
                <i class="fas fa-file-alt"></i>
                <h3>Content</h3>
                <p>Manage website content</p>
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