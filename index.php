<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Urban Expansion Project | Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <!-- Removed problematic external CSS link that was causing 404 error -->
    
    <style>
        /* Complete built-in styles - no external CSS file needed */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #333;
            background: #f5f5f5;
        }
        
        .navbar {
            background: #1a1a2e;
            color: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            position: sticky;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: bold;
        }
        
        .nav-links {
            display: flex;
            gap: 2rem;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
            font-weight: 500;
        }
        
        .nav-links a:hover {
            color: #0277bd;
        }
        
        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }
        
        .hero {
            background: linear-gradient(135deg, #2e7d32, #0277bd);
            color: white;
            padding: 3rem;
            border-radius: 20px;
            text-align: center;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .hero h1 {
            color: white;
            margin-bottom: 1rem;
            font-size: 2.5rem;
        }
        
        .hero p {
            font-size: 1.2rem;
            margin: 1rem 0;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 24px;
            border-radius: 5px;
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
            border: none;
            font-weight: bold;
        }
        
        .btn-primary {
            background: white;
            color: #2e7d32;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid #2e7d32;
            color: #2e7d32;
        }
        
        .btn-outline:hover {
            background: #2e7d32;
            color: white;
            transform: translateY(-2px);
        }
        
        .grid-3, .grid-2 {
            display: grid;
            gap: 2rem;
            margin-top: 2rem;
        }
        
        .grid-3 {
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        }
        
        .grid-2 {
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        }
        
        .card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            text-align: center;
        }
        
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        .card i {
            margin-bottom: 1rem;
        }
        
        .card h3 {
            margin-bottom: 1rem;
            color: #1a1a2e;
        }
        
        .card p {
            color: #666;
            line-height: 1.6;
        }
        
        .footer {
            background: #1a1a2e;
            color: white;
            text-align: center;
            padding: 1.5rem;
            margin-top: 3rem;
        }
        
        /* Mobile menu button styles */
        .mobile-menu-btn {
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
            display: none;
        }
        
        /* Responsive design */
        @media (max-width: 768px) {
            .navbar {
                flex-direction: row;
                justify-content: space-between;
                gap: 1rem;
                position: relative;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .nav-links {
                display: none;
                flex-direction: column;
                width: 100%;
                position: absolute;
                top: 100%;
                left: 0;
                background: #1a1a2e;
                padding: 1rem;
                gap: 1rem;
                text-align: center;
                z-index: 999;
                box-shadow: 0 5px 10px rgba(0,0,0,0.2);
            }
            
            .nav-links.active {
                display: flex;
            }
            
            .hero h1 {
                font-size: 1.8rem;
            }
            
            .hero p {
                font-size: 1rem;
            }
            
            .hero {
                padding: 2rem;
            }
            
            .grid-3, .grid-2 {
                gap: 1rem;
            }
            
            .card {
                padding: 1.5rem;
            }
        }
        
        /* Animations */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .card {
            animation: fadeIn 0.6s ease-out;
        }
        
        .card:nth-child(2) {
            animation-delay: 0.2s;
        }
        
        .card:nth-child(3) {
            animation-delay: 0.4s;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-city"></i> Urban<span style="color:#0277bd;">Expand</span>
        </div>
        <button class="mobile-menu-btn" id="mobileMenuBtn" aria-label="Toggle menu">
            <i class="fas fa-bars"></i>
        </button>
        <div class="nav-links" id="navLinks">
            <a href="index.php">Home</a>
            <a href="login.php">Login</a>
            <a href="register.php">Register</a>
        </div>
    </nav>

    <div class="container">
        <div class="hero">
            <h1>Welcome to Urban Expansion Project</h1>
            <p>Building Sustainable Cities with Green & Blue Infrastructure</p>
            <a href="login.php" class="btn btn-primary">Get Started</a>
        </div>

        <div class="grid-3">
            <div class="card">
                <i class="fas fa-leaf" style="font-size: 2.5rem; color: #2e7d32;"></i>
                <h3>Green Corridors</h3>
                <p>Eco-friendly urban planning with parks and vertical gardens across the city to enhance biodiversity and reduce carbon footprint.</p>
            </div>
            <div class="card">
                <i class="fas fa-water" style="font-size: 2.5rem; color: #0277bd;"></i>
                <h3>Blue Infrastructure</h3>
                <p>Sustainable water management systems and rainwater harvesting for efficient water conservation and flood control.</p>
            </div>
            <div class="card">
                <i class="fas fa-chart-line" style="font-size: 2.5rem; color: #2e7d32;"></i>
                <h3>Smart Monitoring</h3>
                <p>Real-time tracking of expansion progress and environmental impact using IoT sensors and AI analytics.</p>
            </div>
        </div>

        <div class="grid-2">
            <div class="card">
                <h3><i class="fas fa-users"></i> For Residents</h3>
                <p>Track your plot allocation, view reports, and participate in community events. Stay updated with project milestones and provide feedback on urban development initiatives.</p>
                <a href="login.php" class="btn btn-outline" style="margin-top: 1rem; display: inline-block;">Resident Login</a>
            </div>
            <div class="card">
                <h3><i class="fas fa-hard-hat"></i> For Workers</h3>
                <p>Manage assigned tasks, update progress, and upload project documents. Access construction schedules, safety guidelines, and submit daily work reports.</p>
                <a href="login.php" class="btn btn-outline" style="margin-top: 1rem; display: inline-block;">Worker Login</a>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2025 Urban Expansion Project. Building greener, smarter cities together. | All Rights Reserved</p>
    </div>

    <script>
        // Complete JavaScript functionality - no external JS file needed
        (function() {
            'use strict';
            
            console.log('Urban Expansion Project - Home page loaded successfully');
            
            // Mobile menu functionality
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const navLinks = document.getElementById('navLinks');
            
            if (mobileMenuBtn && navLinks) {
                mobileMenuBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    navLinks.classList.toggle('active');
                    
                    // Toggle icon between bars and times
                    const icon = this.querySelector('i');
                    if (icon.classList.contains('fa-bars')) {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-times');
                    } else {
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                });
                
                // Close mobile menu when clicking outside
                document.addEventListener('click', function(event) {
                    if (!navLinks.contains(event.target) && !mobileMenuBtn.contains(event.target)) {
                        if (navLinks.classList.contains('active')) {
                            navLinks.classList.remove('active');
                            const icon = mobileMenuBtn.querySelector('i');
                            icon.classList.remove('fa-times');
                            icon.classList.add('fa-bars');
                        }
                    }
                });
                
                // Close mobile menu when window is resized above mobile breakpoint
                window.addEventListener('resize', function() {
                    if (window.innerWidth > 768 && navLinks.classList.contains('active')) {
                        navLinks.classList.remove('active');
                        const icon = mobileMenuBtn.querySelector('i');
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                });
            }
            
            // Add smooth scroll behavior for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    if (href !== '#' && href !== '#/') {
                        e.preventDefault();
                        const target = document.querySelector(href);
                        if (target) {
                            target.scrollIntoView({ 
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    }
                });
            });
            
            // Add hover effect animation for cards
            const cards = document.querySelectorAll('.card');
            cards.forEach(card => {
                card.addEventListener('mouseenter', function() {
                    this.style.transition = 'transform 0.3s ease, box-shadow 0.3s ease';
                });
            });
            
            // Form validation helper (for login/register pages)
            const validateEmail = (email) => {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            };
            
            const validatePassword = (password) => {
                return password && password.length >= 6;
            };
            
            // Expose validation functions globally
            window.UrbanExpand = {
                validateEmail: validateEmail,
                validatePassword: validatePassword,
                version: '1.0.0'
            };
            
            // Add page load animation
            document.body.style.opacity = '0';
            document.body.style.transition = 'opacity 0.5s ease-in-out';
            
            window.addEventListener('load', () => {
                document.body.style.opacity = '1';
                
                // Add some interactive console messages
                console.log('✓ Page loaded successfully');
                console.log('✓ Urban Expansion Project is ready');
                console.log('✓ Responsive features enabled');
            });
            
            // Prevent any console errors from missing files
            window.addEventListener('error', function(e) {
                if (e.target.tagName === 'LINK' || e.target.tagName === 'SCRIPT') {
                    console.warn('Resource loading issue (non-critical):', e.target.src || e.target.href);
                    e.preventDefault();
                }
            });
            
            // Add keyboard navigation support
            document.addEventListener('keydown', (e) => {
                // Close mobile menu with Escape key
                if (e.key === 'Escape') {
                    if (navLinks && navLinks.classList.contains('active')) {
                        mobileMenuBtn.click();
                    }
                }
                
                // Quick navigation with numbers (accessibility feature)
                if (e.altKey) {
                    switch(e.key) {
                        case '1':
                            window.location.href = 'index.php';
                            break;
                        case '2':
                            window.location.href = 'login.php';
                            break;
                        case '3':
                            window.location.href = 'register.php';
                            break;
                    }
                }
            });
            
            // Add loading indicator for external links
            const externalLinks = document.querySelectorAll('a[href^="http"]');
            externalLinks.forEach(link => {
                link.addEventListener('click', function() {
                    console.log('Navigating to external site:', this.href);
                });
            });
            
            // Track user engagement (simple analytics)
            let pageViews = localStorage.getItem('pageViews') || 0;
            pageViews++;
            localStorage.setItem('pageViews', pageViews);
            console.log(`Page views: ${pageViews}`);
            
        })();
    </script>
</body>
</html>