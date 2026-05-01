<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Status - Urban Expansion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-city"></i> Urban<span style="color:#0277bd;">Expand</span>
        </div>
        <div class="nav-links" id="navLinks"></div>
    </nav>

    <div class="container">
        <h2><i class="fas fa-chart-line"></i> Application & Plot Status</h2>
        
        <div class="card">
            <h3>Plot Allocation Status</h3>
            <div style="margin: 1rem 0;">
                <p><strong>Current Stage:</strong> Document Verification</p>
                <div style="background: #e0e0e0; border-radius: 10px; height: 10px; margin: 1rem 0;">
                    <div style="width: 40%; background: #2e7d32; height: 10px; border-radius: 10px;"></div>
                </div>
                <ul style="margin-left: 1rem;">
                    <li>✅ Application Received</li>
                    <li>🔄 Document Verification (In Progress)</li>
                    <li>⏳ Land Survey (Pending)</li>
                    <li>⏳ Approval (Pending)</li>
                    <li>⏳ Plot Handover (Pending)</li>
                </ul>
            </div>
        </div>
        
        <div class="grid-2">
            <div class="card">
                <h3><i class="fas fa-check-circle"></i> Documents Verified</h3>
                <ul>
                    <li>Identity Proof ✅</li>
                    <li>Address Proof ✅</li>
                    <li>Income Certificate ⏳</li>
                </ul>
            </div>
            <div class="card">
                <h3><i class="fas fa-clock"></i> Estimated Timeline</h3>
                <p>Document Verification: 2 weeks</p>
                <p>Land Survey: 3 weeks</p>
                <p>Final Approval: 4 weeks</p>
            </div>
        </div>
        
        <div class="alert-info">
            <i class="fas fa-info-circle"></i> You will receive email notifications for each status update.
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2025 Urban Expansion Project</p>
    </div>

    <script src="../js/script.js"></script>
</body>
</html>