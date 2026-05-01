<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.2rem;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-left: 4px solid #2e7d32;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
        }
        .stat-card i {
            font-size: 2rem;
            color: #2e7d32;
            margin-bottom: 0.5rem;
        }
        .stat-number {
            font-size: 1.8rem;
            font-weight: bold;
            color: #1b5e20;
        }
        .stat-label {
            color: #666;
            font-size: 0.85rem;
        }

        /* Generate Report Section */
        .generate-section {
            background: linear-gradient(135deg, #e8f5e9, #e0f2f1);
            padding: 1.5rem;
            border-radius: 20px;
            margin-bottom: 2rem;
        }
        .generate-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1b5e20;
            margin-bottom: 1rem;
        }
        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }
        .form-group {
            display: flex;
            flex-direction: column;
        }
        .form-group label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #1b5e20;
            margin-bottom: 0.3rem;
        }
        .form-group select, .form-group input {
            padding: 10px;
            border: 1px solid #c8e6c9;
            border-radius: 10px;
            font-family: inherit;
        }
        .form-group select:focus, .form-group input:focus {
            outline: none;
            border-color: #0277bd;
        }
        .btn-generate {
            background: #2e7d32;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            margin-top: 1.5rem;
            width: 100%;
        }
        .btn-generate:hover {
            background: #1b5e20;
        }

        /* Report Filters */
        .filter-bar {
            background: white;
            padding: 1rem;
            border-radius: 16px;
            margin-bottom: 1.5rem;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            align-items: flex-end;
        }
        .filter-group {
            flex: 1;
            min-width: 150px;
        }
        .filter-group label {
            font-size: 0.8rem;
            font-weight: 600;
            color: #1b5e20;
            display: block;
            margin-bottom: 0.3rem;
        }
        .filter-group input, .filter-group select {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #c8e6c9;
            border-radius: 10px;
        }

        /* Report Cards */
        .report-card {
            background: white;
            border-radius: 16px;
            padding: 1.2rem;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: all 0.2s;
            border-left: 5px solid #0277bd;
        }
        .report-card:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .report-info {
            flex: 1;
        }
        .report-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1b5e20;
            margin-bottom: 0.3rem;
        }
        .report-title i {
            margin-right: 8px;
            color: #2e7d32;
        }
        .report-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            font-size: 0.8rem;
            color: #666;
            margin-top: 0.5rem;
        }
        .report-meta span {
            background: #f5f5f5;
            padding: 3px 10px;
            border-radius: 20px;
        }
        .report-actions {
            display: flex;
            gap: 0.5rem;
        }
        .report-actions button {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.1rem;
            padding: 8px;
            border-radius: 50%;
            transition: 0.2s;
        }
        .report-actions button:hover {
            background: #f0f0f0;
        }
        .btn-download { color: #2e7d32; }
        .btn-view { color: #0277bd; }
        .btn-delete { color: #d32f2f; }
        .btn-print { color: #f57c00; }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal-content {
            background: white;
            padding: 2rem;
            border-radius: 24px;
            max-width: 700px;
            width: 90%;
            max-height: 85vh;
            overflow-y: auto;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e8f5e9;
        }
        .modal-header h3 {
            color: #1b5e20;
        }
        .close-modal {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: #999;
        }
        .report-preview {
            line-height: 1.6;
        }
        .report-preview table {
            width: 100%;
            border-collapse: collapse;
            margin: 1rem 0;
        }
        .report-preview th, .report-preview td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .report-preview th {
            background: #e8f5e9;
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #999;
        }
        .toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #2e7d32;
            color: white;
            padding: 12px 24px;
            border-radius: 30px;
            display: none;
            z-index: 1001;
            animation: slideIn 0.3s;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        .chart-container {
            background: #f9f9f9;
            padding: 1rem;
            border-radius: 12px;
            margin: 1rem 0;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-city"></i> Urban<span style="color:#0277bd;">Expand</span>
            <span style="font-size: 0.7rem; background: #2e7d32; color: white; padding: 2px 8px; border-radius: 20px; margin-left: 10px;">Admin</span>
        </div>
        <div class="nav-links" id="navLinks"></div>
    </nav>

    <div class="container">
        <h1><i class="fas fa-chart-line"></i> Reports & Analytics</h1>
        <p style="color: #0277bd; margin-bottom: 1.5rem;">Generate, view, and download project reports</p>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-file-alt"></i>
                <div class="stat-number" id="totalReports">0</div>
                <div class="stat-label">Total Reports</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-download"></i>
                <div class="stat-number" id="totalDownloads">0</div>
                <div class="stat-label">Total Downloads</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-chart-bar"></i>
                <div class="stat-number" id="thisMonthReports">0</div>
                <div class="stat-label">This Month</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-database"></i>
                <div class="stat-number" id="storageUsed">0</div>
                <div class="stat-label">Storage (MB)</div>
            </div>
        </div>

        <!-- Generate Report Section -->
        <div class="generate-section">
            <div class="generate-title">
                <i class="fas fa-plus-circle"></i> Generate New Report
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Report Type</label>
                    <select id="reportType">
                        <option value="residents">Residents Report</option>
                        <option value="workers">Workers Report</option>
                        <option value="financial">Financial Report</option>
                        <option value="project">Project Progress Report</option>
                        <option value="events">Events Report</option>
                        <option value="complaints">Complaints Report</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Start Date</label>
                    <input type="date" id="startDate">
                </div>
                <div class="form-group">
                    <label>End Date</label>
                    <input type="date" id="endDate">
                </div>
                <div class="form-group">
                    <label>Format</label>
                    <select id="reportFormat">
                        <option value="PDF">PDF Document</option>
                        <option value="Excel">Excel Spreadsheet</option>
                        <option value="CSV">CSV File</option>
                    </select>
                </div>
            </div>
            <button class="btn-generate" onclick="generateReport()">
                <i class="fas fa-chart-line"></i> Generate Report
            </button>
        </div>

        <!-- Filter Bar -->
        <div class="filter-bar">
            <div class="filter-group">
                <label><i class="fas fa-search"></i> Search</label>
                <input type="text" id="searchInput" placeholder="Search by title..." onkeyup="filterReports()">
            </div>
            <div class="filter-group">
                <label><i class="fas fa-filter"></i> Report Type</label>
                <select id="typeFilter" onchange="filterReports()">
                    <option value="all">All Types</option>
                    <option value="Residents Report">Residents Report</option>
                    <option value="Workers Report">Workers Report</option>
                    <option value="Financial Report">Financial Report</option>
                    <option value="Project Progress">Project Progress</option>
                    <option value="Events Report">Events Report</option>
                </select>
            </div>
            <div class="filter-group">
                <label><i class="fas fa-calendar"></i> Date Range</label>
                <select id="dateFilter" onchange="filterReports()">
                    <option value="all">All Time</option>
                    <option value="today">Today</option>
                    <option value="week">This Week</option>
                    <option value="month">This Month</option>
                    <option value="year">This Year</option>
                </select>
            </div>
        </div>

        <!-- Reports List -->
        <div id="reportsList"></div>
    </div>

    <!-- Preview Modal -->
    <div id="previewModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-file-alt"></i> Report Preview</h3>
                <button class="close-modal" onclick="closePreviewModal()">&times;</button>
            </div>
            <div id="previewContent" class="report-preview"></div>
            <div class="form-row" style="margin-top: 1.5rem; gap: 1rem;">
                <button class="btn-generate" onclick="downloadFromPreview()" style="margin: 0;">
                    <i class="fas fa-download"></i> Download
                </button>
                <button class="btn-generate" onclick="printReport()" style="margin: 0; background: #0277bd;">
                    <i class="fas fa-print"></i> Print
                </button>
                <button class="btn-generate" onclick="closePreviewModal()" style="margin: 0; background: #999;">
                    <i class="fas fa-times"></i> Close
                </button>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="toast">
        <i class="fas fa-check-circle"></i> <span id="toastMsg">Success!</span>
    </div>

    <div class="footer">
        <p>&copy; 2025 Urban Expansion Project | Admin Portal</p>
    </div>

    <script src="../js/script.js"></script>
    <script>
        // Mock Reports Data
        let reports = [
            {
                id: 1,
                title: "Monthly Progress Report - March 2025",
                type: "Project Progress",
                date: "2025-03-31",
                size: "1.2 MB",
                generatedBy: "System",
                downloads: 45,
                content: {
                    summary: "Project overall progress is at 62% completion. Land acquisition completed for Phase 2.",
                    keyMetrics: {
                        "Land Acquisition": "85%",
                        "Infrastructure": "62%",
                        "Green Zones": "48%",
                        "Water Systems": "71%"
                    }
                }
            },
            {
                id: 2,
                title: "Resident Registration Summary - Q1 2025",
                type: "Residents Report",
                date: "2025-03-30",
                size: "856 KB",
                generatedBy: "Admin",
                downloads: 128,
                content: {
                    summary: "Total 342 new residents registered in Q1 2025. Sector B saw highest registrations.",
                    totalResidents: 1248,
                    newThisMonth: 89
                }
            },
            {
                id: 3,
                title: "Worker Performance Report - February 2025",
                type: "Workers Report",
                date: "2025-02-28",
                size: "634 KB",
                generatedBy: "System",
                downloads: 67,
                content: {
                    summary: "56 active workers. Average task completion rate: 87%.",
                    totalWorkers: 56,
                    avgPerformance: "87%"
                }
            },
            {
                id: 4,
                title: "Financial Expenditure - Q1 2025",
                type: "Financial Report",
                date: "2025-03-25",
                size: "1.5 MB",
                generatedBy: "Admin",
                downloads: 92,
                content: {
                    summary: "Total budget utilized: ₹262 Cr out of ₹450 Cr (58%). On track with financial plan.",
                    totalBudget: "₹450 Cr",
                    utilized: "₹262 Cr",
                    remaining: "₹188 Cr"
                }
            },
            {
                id: 5,
                title: "Environmental Impact Assessment",
                type: "Project Progress",
                date: "2025-03-15",
                size: "2.1 MB",
                generatedBy: "System",
                downloads: 34,
                content: {
                    summary: "Positive environmental impact observed. Green cover increased by 12%.",
                    carbonReduction: "15%",
                    greenCoverIncrease: "12%"
                }
            },
            {
                id: 6,
                title: "Awareness Event Participation Report",
                type: "Events Report",
                date: "2025-03-10",
                size: "445 KB",
                generatedBy: "Admin",
                downloads: 56,
                content: {
                    summary: "Total 845 participants attended 6 awareness events this quarter.",
                    totalEvents: 6,
                    totalParticipants: 845
                }
            },
            {
                id: 7,
                title: "Weekly Progress Report - Week 14",
                type: "Project Progress",
                date: "2025-04-07",
                size: "780 KB",
                generatedBy: "System",
                downloads: 23,
                content: {
                    summary: "Construction of Sector C roads completed. Tree plantation drive started.",
                    tasksCompleted: 12,
                    pendingTasks: 5
                }
            },
            {
                id: 8,
                title: "Resident Satisfaction Survey",
                type: "Residents Report",
                date: "2025-04-01",
                size: "920 KB",
                generatedBy: "Admin",
                downloads: 78,
                content: {
                    summary: "87% residents satisfied with project progress. Feedback incorporated.",
                    satisfactionRate: "87%",
                    totalResponses: 542
                }
            }
        ];

        let totalDownloads = reports.reduce((sum, r) => sum + r.downloads, 0);
        let nextId = 9;

        // Helper Functions
        function formatDate(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
        }

        function getFileSize(sizeStr) {
            return sizeStr;
        }

        function updateStatistics() {
            document.getElementById('totalReports').textContent = reports.length;
            document.getElementById('totalDownloads').textContent = totalDownloads;
            
            const thisMonth = reports.filter(r => {
                const reportDate = new Date(r.date);
                const now = new Date();
                return reportDate.getMonth() === now.getMonth() && reportDate.getFullYear() === now.getFullYear();
            }).length;
            document.getElementById('thisMonthReports').textContent = thisMonth;
            
            const totalSizeMB = reports.reduce((sum, r) => {
                const size = parseFloat(r.size);
                return sum + (isNaN(size) ? 0 : size);
            }, 0);
            document.getElementById('storageUsed').textContent = totalSizeMB.toFixed(1);
        }

        function renderReports(filteredReports) {
            const container = document.getElementById('reportsList');
            const reportsToShow = filteredReports || reports;
            
            if (reportsToShow.length === 0) {
                container.innerHTML = '<div class="empty-state"><i class="fas fa-folder-open" style="font-size: 3rem; margin-bottom: 1rem;"></i><p>No reports found. Generate a new report above.</p></div>';
                return;
            }
            
            container.innerHTML = '';
            reportsToShow.forEach(report => {
                const typeIcon = report.type === 'Residents Report' ? 'fa-users' : 
                                 (report.type === 'Workers Report' ? 'fa-hard-hat' :
                                 (report.type === 'Financial Report' ? 'fa-rupee-sign' :
                                 (report.type === 'Project Progress' ? 'fa-chart-line' : 'fa-calendar')));
                
                container.innerHTML += `
                    <div class="report-card">
                        <div class="report-info">
                            <div class="report-title">
                                <i class="fas ${typeIcon}"></i>
                                ${report.title}
                            </div>
                            <div class="report-meta">
                                <span><i class="fas fa-tag"></i> ${report.type}</span>
                                <span><i class="fas fa-calendar"></i> ${formatDate(report.date)}</span>
                                <span><i class="fas fa-database"></i> ${report.size}</span>
                                <span><i class="fas fa-user"></i> ${report.generatedBy}</span>
                                <span><i class="fas fa-download"></i> ${report.downloads} downloads</span>
                            </div>
                        </div>
                        <div class="report-actions">
                            <button class="btn-view" onclick="previewReport(${report.id})" title="Preview"><i class="fas fa-eye"></i></button>
                            <button class="btn-download" onclick="downloadReport(${report.id})" title="Download"><i class="fas fa-download"></i></button>
                            <button class="btn-print" onclick="printReportById(${report.id})" title="Print"><i class="fas fa-print"></i></button>
                            <button class="btn-delete" onclick="deleteReport(${report.id})" title="Delete"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                `;
            });
        }

        function filterReports() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const typeFilter = document.getElementById('typeFilter').value;
            const dateFilter = document.getElementById('dateFilter').value;
            
            let filtered = [...reports];
            
            if (searchTerm) {
                filtered = filtered.filter(r => r.title.toLowerCase().includes(searchTerm));
            }
            
            if (typeFilter !== 'all') {
                filtered = filtered.filter(r => r.type === typeFilter);
            }
            
            if (dateFilter !== 'all') {
                const now = new Date();
                const today = new Date(now.getFullYear(), now.getMonth(), now.getDate());
                
                filtered = filtered.filter(r => {
                    const reportDate = new Date(r.date);
                    if (dateFilter === 'today') {
                        return reportDate >= today;
                    } else if (dateFilter === 'week') {
                        const weekAgo = new Date(today);
                        weekAgo.setDate(today.getDate() - 7);
                        return reportDate >= weekAgo;
                    } else if (dateFilter === 'month') {
                        return reportDate.getMonth() === now.getMonth() && reportDate.getFullYear() === now.getFullYear();
                    } else if (dateFilter === 'year') {
                        return reportDate.getFullYear() === now.getFullYear();
                    }
                    return true;
                });
            }
            
            renderReports(filtered);
        }

        function showToast(message) {
            document.getElementById('toastMsg').textContent = message;
            const toast = document.getElementById('toast');
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 2500);
        }

        function generateReport() {
            const reportType = document.getElementById('reportType').value;
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            const format = document.getElementById('reportFormat').value;
            
            let reportTitle = '';
            switch(reportType) {
                case 'residents': reportTitle = 'Residents Report'; break;
                case 'workers': reportTitle = 'Workers Report'; break;
                case 'financial': reportTitle = 'Financial Report'; break;
                case 'project': reportTitle = 'Project Progress Report'; break;
                case 'events': reportTitle = 'Events Report'; break;
                case 'complaints': reportTitle = 'Complaints Report'; break;
            }
            
            const dateRange = startDate && endDate ? ` (${startDate} to ${endDate})` : '';
            const newReport = {
                id: nextId++,
                title: `${reportTitle} - ${new Date().toLocaleDateString()}${dateRange}`,
                type: reportTitle,
                date: new Date().toISOString().split('T')[0],
                size: `${Math.floor(Math.random() * 2000 + 500)} KB`,
                generatedBy: 'Admin',
                downloads: 0,
                content: {
                    summary: `Report generated on ${new Date().toLocaleString()}. Contains ${reportTitle.toLowerCase()} data.`,
                    generatedDate: new Date().toISOString()
                }
            };
            
            reports.unshift(newReport);
            totalDownloads += newReport.downloads;
            updateStatistics();
            filterReports();
            showToast(`Report "${newReport.title}" generated successfully in ${format} format!`);
            
            // Reset form
            document.getElementById('startDate').value = '';
            document.getElementById('endDate').value = '';
        }

        let currentPreviewReport = null;

        function previewReport(id) {
            const report = reports.find(r => r.id === id);
            if (report) {
                currentPreviewReport = report;
                
                let contentHtml = `
                    <div style="margin-bottom: 1rem;">
                        <h3 style="color: #1b5e20;">${report.title}</h3>
                        <p><strong>Generated:</strong> ${formatDate(report.date)} | <strong>By:</strong> ${report.generatedBy} | <strong>Size:</strong> ${report.size}</p>
                    </div>
                    <hr>
                    <div style="margin: 1rem 0;">
                        <h4>Executive Summary</h4>
                        <p>${report.content.summary || 'No summary available.'}</p>
                    </div>
                `;
                
                // Add specific content based on report type
                if (report.type === 'Project Progress' && report.content.keyMetrics) {
                    contentHtml += `
                        <div class="chart-container">
                            <h4>Key Metrics</h4>
                            <table>
                                <tr><th>Parameter</th><th>Progress</th></tr>
                                ${Object.entries(report.content.keyMetrics).map(([key, value]) => `
                                    <tr><td>${key}</td><td>${value}</td></tr>
                                `).join('')}
                            </table>
                        </div>
                    `;
                } else if (report.type === 'Residents Report' && report.content.totalResidents) {
                    contentHtml += `
                        <div class="chart-container">
                            <h4>Resident Statistics</h4>
                            <table>
                                <tr><td><strong>Total Residents</strong></td><td>${report.content.totalResidents}</td></tr>
                                <tr><td><strong>New Registrations (This Month)</strong></td><td>${report.content.newThisMonth || 0}</td></tr>
                            </table>
                        </div>
                    `;
                } else if (report.type === 'Workers Report' && report.content.totalWorkers) {
                    contentHtml += `
                        <div class="chart-container">
                            <h4>Workforce Statistics</h4>
                            <table>
                                <tr><td><strong>Total Workers</strong></td><td>${report.content.totalWorkers}</td></tr>
                                <tr><td><strong>Average Performance</strong></td><td>${report.content.avgPerformance || 'N/A'}</td></tr>
                            </table>
                        </div>
                    `;
                } else if (report.type === 'Financial Report' && report.content.totalBudget) {
                    contentHtml += `
                        <div class="chart-container">
                            <h4>Financial Summary</h4>
                            <table>
                                <tr><td><strong>Total Budget</strong></td><td>${report.content.totalBudget}</td></tr>
                                <tr><td><strong>Utilized</strong></td><td>${report.content.utilized}</td></tr>
                                <tr><td><strong>Remaining</strong></td><td>${report.content.remaining}</td></tr>
                            </table>
                        </div>
                    `;
                } else if (report.type === 'Events Report' && report.content.totalEvents) {
                    contentHtml += `
                        <div class="chart-container">
                            <h4>Events Summary</h4>
                            <table>
                                <tr><td><strong>Total Events</strong></td><td>${report.content.totalEvents}</td></tr>
                                <tr><td><strong>Total Participants</strong></td><td>${report.content.totalParticipants}</td></tr>
                            </table>
                        </div>
                    `;
                }
                
                contentHtml += `
                    <div style="margin-top: 1rem; padding: 0.5rem; background: #f5f5f5; border-radius: 8px; font-size: 0.8rem; text-align: center;">
                        <i class="fas fa-chart-line"></i> Urban Expansion Project - Official Report
                    </div>
                `;
                
                document.getElementById('previewContent').innerHTML = contentHtml;
                document.getElementById('previewModal').style.display = 'flex';
            }
        }

        function closePreviewModal() {
            document.getElementById('previewModal').style.display = 'none';
            currentPreviewReport = null;
        }

        function downloadReport(id) {
            const report = reports.find(r => r.id === id);
            if (report) {
                report.downloads++;
                totalDownloads++;
                updateStatistics();
                showToast(`Downloading "${report.title}"...`);
                // Simulate download
                setTimeout(() => {
                    showToast(`"${report.title}" downloaded successfully!`);
                }, 1000);
            }
        }

        function downloadFromPreview() {
            if (currentPreviewReport) {
                downloadReport(currentPreviewReport.id);
            }
        }

        function printReport() {
            if (currentPreviewReport) {
                const printWindow = window.open('', '_blank');
                printWindow.document.write(`
                    <html>
                        <head>
                            <title>${currentPreviewReport.title}</title>
                            <style>
                                body { font-family: Arial, sans-serif; padding: 2rem; }
                                h1 { color: #2e7d32; }
                                table { border-collapse: collapse; width: 100%; margin: 1rem 0; }
                                th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                                th { background: #e8f5e9; }
                                .header { text-align: center; margin-bottom: 2rem; }
                                .footer { text-align: center; margin-top: 2rem; font-size: 0.8rem; color: #666; }
                            </style>
                        </head>
                        <body>
                            <div class="header">
                                <h1>Urban Expansion Project</h1>
                                <h2>${currentPreviewReport.title}</h2>
                                <p>Generated: ${formatDate(currentPreviewReport.date)} | By: ${currentPreviewReport.generatedBy}</p>
                            </div>
                            <div id="printContent">${document.getElementById('previewContent').innerHTML}</div>
                            <div class="footer">
                                <p>Urban Expansion Project - Official Report</p>
                            </div>
                        </body>
                    </html>
                `);
                printWindow.document.close();
                printWindow.print();
            }
        }

        function printReportById(id) {
            const report = reports.find(r => r.id === id);
            if (report) {
                currentPreviewReport = report;
                printReport();
            }
        }

        function deleteReport(id) {
            if (confirm('Are you sure you want to delete this report permanently?')) {
                reports = reports.filter(r => r.id !== id);
                updateStatistics();
                filterReports();
                showToast('Report deleted successfully!');
            }
        }

        // Close modal on outside click
        window.onclick = function(e) {
            if (e.target === document.getElementById('previewModal')) closePreviewModal();
        };

        // Initialize
        updateStatistics();
        renderReports();
        
        // Set Admin Session
        if (typeof currentUser !== 'undefined') {
            currentUser.loggedIn = true;
            currentUser.role = 'admin';
            if (typeof saveSession === 'function') saveSession();
            if (typeof updateNavigation === 'function') updateNavigation();
        }
    </script>
</body>
</html>