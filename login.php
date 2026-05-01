<?php
session_start();
include "db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {

            $_SESSION['user'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            // 🔥 ROLE-BASED REDIRECT
            if ($user['role'] == 'admin') {
                header("Location: admin/dashboard.php");
            } else {
                header("Location: user/dashboard.php");
            }
            exit();

        } else {
            echo "Invalid password!";
        }
    } else {
        echo "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Urban Expansion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

/* Body */
body {
    background: #f1f8f4;
    color: #333;
}

/* Navbar */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #2e7d32;
    padding: 15px 30px;
    color: #fff;
}

.logo {
    font-size: 1.5rem;
    font-weight: bold;
}

.logo i {
    margin-right: 8px;
}

/* IMPORTANT: Change your inline blue color in HTML to green */
/* Replace #0277bd with #66bb6a in HTML if needed */

.nav-links a {
    color: #fff;
    text-decoration: none;
    margin-left: 20px;
    font-weight: 500;
    transition: 0.3s;
}

.nav-links a:hover {
    color: #c8e6c9;
}

/* Container */
.container {
    padding: 20px;
}

/* Card */
.card {
    background: #fff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}

/* Heading */
.card h2 {
    color: #2e7d32;
    margin-bottom: 20px;
}

/* Labels */
form label {
    display: block;
    margin-top: 10px;
    font-weight: 600;
}

form label i {
    margin-right: 5px;
    color: #2e7d32;
}

/* Inputs */
input, textarea {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 6px;
    outline: none;
    transition: 0.3s;
}

input:focus, textarea:focus {
    border-color: #2e7d32;
    box-shadow: 0 0 5px rgba(46,125,50,0.3);
}

/* Button */
.btn {
    margin-top: 15px;
    padding: 12px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 1rem;
    transition: 0.3s;
}

.btn-primary {
    background: #2e7d32;
    color: #fff;
}

.btn-primary:hover {
    background: #1b5e20;
}

/* Links */
a {
    color: #2e7d32;
    text-decoration: none;
}

a:hover {
    text-decoration: underline;
}

/* Alert Box (for demo credentials) */
.alert-info {
    background: #e8f5e9;
    color: #1b5e20;
    padding: 12px;
    border-radius: 6px;
    border-left: 5px solid #2e7d32;
    font-size: 0.9rem;
}

/* Footer */
.footer {
    text-align: center;
    padding: 15px;
    background: #2e7d32;
    color: #fff;
    margin-top: 30px;
}

/* Responsive */
@media (max-width: 600px) {
    .navbar {
        flex-direction: column;
        align-items: flex-start;
    }

    .nav-links {
        margin-top: 10px;
    }

    .nav-links a {
        display: block;
        margin: 5px 0;
    }
}
</style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-city"></i> Urban<span style="color:#0277bd;">Expand</span>
        </div>
        <div class="nav-links" id="navLinks">
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </div>
    </nav>

    <div class="container">
        <div class="card" style="max-width: 450px; margin: 2rem auto;">
            <h2 style="text-align: center;"><i class="fas fa-sign-in-alt"></i> Login to Your Account</h2>
           <form action="login.php" method="POST">

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit">Login</button>

</form>
            <div class="alert-info" style="margin-top: 1rem;">
                <strong>Demo Credentials:</strong><br>
                Resident: resident@example.com / 123456<br>
                Worker: worker@example.com / 123456<br>
                Admin: admin@example.com / 123456
            </div>
            <p style="text-align: center; margin-top: 1rem;">
                Don't have an account? <a href="register.php">Register here</a>
            </p>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2025 Urban Expansion Project</p>
    </div>

    <script src="js/script.js"></script>
</body>
</html>