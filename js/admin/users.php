// Urban Expansion Project - Shared JavaScript Functions

// Session Management
let currentUser = {
    loggedIn: false,
    role: null,
    name: '',
    email: ''
};

// Check login status on page load
document.addEventListener('DOMContentLoaded', function() {
    loadSession();
    updateNavigation();
    attachEventListeners();
});

function loadSession() {
    const saved = localStorage.getItem('urbanUser');
    if (saved) {
        currentUser = JSON.parse(saved);
    }
}

function saveSession() {
    localStorage.setItem('urbanUser', JSON.stringify(currentUser));
}

function updateNavigation() {
    const navLinks = document.getElementById('navLinks');
    if (!navLinks) return;
    
    if (!currentUser.loggedIn) {
        navLinks.innerHTML = `
            <a href="../index.php">Home</a>
            <a href="../login.php">Login</a>
            <a href="../register.php">Register</a>
        `;
    } else if (currentUser.role === 'resident') {
        navLinks.innerHTML = `
            <a href="dashboard.php">Dashboard</a>
            <a href="info.php">My Info</a>
            <a href="report.php">Reports</a>
            <a href="status.php">Status</a>
            <a href="events.php">Events</a>
            <a href="#" onclick="logout()">Logout</a>
        `;
    } else if (currentUser.role === 'worker') {
        navLinks.innerHTML = `
            <a href="../worker/dashboard.php">Dashboard</a>
            <a href="../worker/assigned.php">Assigned Tasks</a>
            <a href="../worker/update.php">Update Progress</a>
            <a href="../worker/upload.php">Upload</a>
            <a href="../worker/profile.php">Profile</a>
            <a href="#" onclick="logout()">Logout</a>
        `;
    } else if (currentUser.role === 'admin') {
        navLinks.innerHTML = `
            <a href="../admin/dashboard.php">Dashboard</a>
            <a href="../admin/users.php">Users</a>
            <a href="../admin/workers.php">Workers</a>
            <a href="../admin/awareness.php">Awareness</a>
            <a href="../admin/content.php">Content</a>
            <a href="../admin/reports.php">Reports</a>
            <a href="#" onclick="logout()">Logout</a>
        `;
    }
}

function logout() {
    currentUser = { loggedIn: false, role: null, name: '', email: '' };
    localStorage.removeItem('urbanUser');
    window.location.href = '../index.php';
}

function attachEventListeners() {
    // Login form handler
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            
            // Mock authentication
            if (email === 'resident@example.com' && password === '123456') {
                currentUser = { loggedIn: true, role: 'resident', name: 'Rajesh Kumar', email: email };
                saveSession();
                window.location.href = 'user/dashboard.php';
            } else if (email === 'worker@example.com' && password === '123456') {
                currentUser = { loggedIn: true, role: 'worker', name: 'Amit Singh', email: email };
                saveSession();
                window.location.href = 'worker/dashboard.php';
            } else if (email === 'admin@example.com' && password === '123456') {
                currentUser = { loggedIn: true, role: 'admin', name: 'Admin User', email: email };
                saveSession();
                window.location.href = 'admin/dashboard.php';
            } else {
                alert('Invalid credentials! Use:\nResident: resident@example.com / 123456\nWorker: worker@example.com / 123456\nAdmin: admin@example.com / 123456');
            }
        });
    }
    
    // Register form handler
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Registration successful! Please login.');
            window.location.href = '../login.php';
        });
    }
}

// Helper function to display current date
function displayCurrentDate() {
    const dateElement = document.getElementById('currentDate');
    if (dateElement) {
        dateElement.textContent = new Date().toLocaleDateString('en-US', {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric'
        });
    }
}