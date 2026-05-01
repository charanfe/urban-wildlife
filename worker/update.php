<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Progress - Worker Panel</title>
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

        /* Section Titles */
        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1b5e20;
            margin-bottom: 1.2rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid #e8f5e9;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Task Selector */
        .task-selector {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #1b5e20;
        }
        .form-group select, .form-group input, .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #c8e6c9;
            border-radius: 10px;
            font-family: inherit;
        }
        .form-group select:focus, .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: #0277bd;
        }

        /* Progress Slider */
        .progress-slider {
            margin: 1.5rem 0;
        }
        .slider {
            width: 100%;
            height: 8px;
            -webkit-appearance: none;
            background: #e0e0e0;
            border-radius: 10px;
            outline: none;
        }
        .slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 20px;
            height: 20px;
            background: #2e7d32;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .progress-value {
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
            color: #2e7d32;
            margin-top: 0.5rem;
        }

        /* Preview Card */
        .preview-card {
            background: linear-gradient(135deg, #e8f5e9, #e0f2f1);
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
        }
        .preview-item {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }
        .preview-label {
            font-weight: 600;
            color: #1b5e20;
        }
        .preview-value {
            color: #555;
        }

        /* Update History */
        .history-item {
            background: white;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 0.8rem;
            border-left: 3px solid #0277bd;
        }
        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            margin-bottom: 0.5rem;
        }
        .history-date {
            font-size: 0.7rem;
            color: #999;
        }
        .history-progress {
            display: inline-block;
            background: #2e7d32;
            color: white;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
        }
        .history-comment {
            color: #666;
            font-size: 0.85rem;
            margin-top: 0.5rem;
        }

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
            max-width: 500px;
            width: 90%;
            text-align: center;
        }
        .modal-content i {
            font-size: 4rem;
            color: #2e7d32;
            margin-bottom: 1rem;
        }
        .modal-content h3 {
            margin-bottom: 0.5rem;
        }
        .modal-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
            justify-content: center;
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
        .btn-submit {
            background: #2e7d32;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
            width: 100%;
        }
        .btn-submit:hover {
            background: #1b5e20;
        }
        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #999;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }
        .status-pending { background: #fff3e0; color: #f57c00; }
        .status-progress { background: #e3f2fd; color: #0277bd; }
        .status-completed { background: #c8e6c9; color: #2e7d32; }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-city"></i> Urban<span style="color:#0277bd;">Expand</span>
            <span style="font-size: 0.7rem; background: #2e7d32; color: white; padding: 2px 8px; border-radius: 20px; margin-left: 10px;">Worker</span>
        </div>
        <div class="nav-links" id="navLinks"></div>
    </nav>

    <div class="container">
        <h1><i class="fas fa-edit"></i> Update Task Progress</h1>
        <p style="color: #0277bd; margin-bottom: 1.5rem;">Track and update your ongoing construction tasks</p>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-tasks"></i>
                <div class="stat-number" id="activeTasks">0</div>
                <div class="stat-label">Active Tasks</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-chart-line"></i>
                <div class="stat-number" id="avgProgress">0%</div>
                <div class="stat-label">Avg Progress</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-history"></i>
                <div class="stat-number" id="updatesCount">0</div>
                <div class="stat-label">Total Updates</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-week"></i>
                <div class="stat-number" id="updatesThisWeek">0</div>
                <div class="stat-label">This Week</div>
            </div>
        </div>

        <!-- Task Selector -->
        <div class="task-selector">
            <div class="section-title">
                <i class="fas fa-tasks"></i> Select Task to Update
            </div>
            <div class="form-group">
                <label><i class="fas fa-hard-hat"></i> Choose Task</label>
                <select id="taskSelect" onchange="loadTaskDetails()">
                    <option value="">-- Select a task --</option>
                </select>
            </div>
        </div>

        <!-- Update Form (Hidden initially) -->
        <div id="updateFormContainer" style="display: none;">
            <div class="task-selector">
                <div class="section-title">
                    <i class="fas fa-info-circle"></i> Task Details
                </div>
                <div class="preview-card" id="taskPreview"></div>

                <div class="section-title">
                    <i class="fas fa-chart-line"></i> Update Progress
                </div>
                
                <div class="progress-slider">
                    <label>Progress Percentage</label>
                    <input type="range" id="progressSlider" class="slider" min="0" max="100" value="0" oninput="updateProgressValue(this.value)">
                    <div class="progress-value" id="progressValueDisplay">0%</div>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-tag"></i> Status</label>
                    <select id="updateStatus">
                        <option value="pending">Pending</option>
                        <option value="in-progress">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="on-hold">On Hold</option>
                    </select>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-comment"></i> Update Comments</label>
                    <textarea id="updateComments" rows="3" placeholder="Describe what work has been completed, challenges faced, materials used, etc..."></textarea>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-image"></i> Attach Photo (Optional)</label>
                    <input type="file" id="updatePhoto" accept="image/*">
                </div>

                <button class="btn-submit" onclick="submitUpdate()">
                    <i class="fas fa-save"></i> Submit Update
                </button>
            </div>
        </div>

        <!-- Update History -->
        <div id="historyContainer" style="display: none;">
            <div class="task-selector">
                <div class="section-title">
                    <i class="fas fa-history"></i> Update History
                </div>
                <div id="updateHistoryList"></div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <i class="fas fa-check-circle"></i>
            <h3>Update Submitted!</h3>
            <p>Your progress update has been recorded successfully.</p>
            <div class="modal-buttons">
                <button class="btn-submit" onclick="closeSuccessModal()" style="background: #2e7d32;">OK</button>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="toast">
        <i class="fas fa-check-circle"></i> <span id="toastMsg">Success!</span>
    </div>

    <div class="footer">
        <p>&copy; 2025 Urban Expansion Project | Worker Portal</p>
    </div>

    <script src="../js/script.js"></script>
    <script>
        // Mock Tasks Data with Update History
        let tasks = [
            {
                id: 1,
                title: "Site Inspection - Sector B",
                location: "Sector B, Plot 12-15",
                description: "Inspect the foundation work and soil quality. Check for any structural issues.",
                priority: "high",
                status: "in-progress",
                progress: 65,
                assignedDate: "2025-04-01",
                deadline: "2025-04-25",
                updates: [
                    { date: "2025-04-02 10:30 AM", progress: 20, status: "in-progress", comment: "Initial inspection started. Soil samples collected." },
                    { date: "2025-04-05 02:15 PM", progress: 45, status: "in-progress", comment: "Foundation check completed. Minor cracks found need repair." },
                    { date: "2025-04-10 11:00 AM", progress: 65, status: "in-progress", comment: "Repair work in progress. Quality check pending." }
                ]
            },
            {
                id: 2,
                title: "Water Pipeline Installation",
                location: "Sector C, Main Road",
                description: "Install water supply pipelines as per the blueprint. Coordinate with plumbing team.",
                priority: "high",
                status: "pending",
                progress: 0,
                assignedDate: "2025-04-05",
                deadline: "2025-04-30",
                updates: []
            },
            {
                id: 3,
                title: "Tree Plantation Drive Coordination",
                location: "Green Valley Park",
                description: "Coordinate with environmental team for tree plantation. Ensure proper spacing and watering.",
                priority: "medium",
                status: "in-progress",
                progress: 40,
                assignedDate: "2025-04-10",
                deadline: "2025-04-28",
                updates: [
                    { date: "2025-04-12 09:00 AM", progress: 25, status: "in-progress", comment: "Site prepared. Saplings ordered." },
                    { date: "2025-04-15 04:30 PM", progress: 40, status: "in-progress", comment: "100 saplings planted. Watering system set up." }
                ]
            },
            {
                id: 4,
                title: "Road Construction - Phase 2",
                location: "Sector B to Sector C Connector",
                description: "Lay asphalt on the connector road. Ensure proper compaction and leveling.",
                priority: "high",
                status: "pending",
                progress: 0,
                assignedDate: "2025-04-12",
                deadline: "2025-05-15",
                updates: []
            },
            {
                id: 5,
                title: "Drainage System Maintenance",
                location: "Sector A, Behind Market",
                description: "Clean and maintain drainage channels. Remove debris and check for blockages.",
                priority: "medium",
                status: "pending",
                progress: 0,
                assignedDate: "2025-04-15",
                deadline: "2025-05-01",
                updates: []
            }
        ];

        let currentTask = null;
        let updateCount = 0;

        // Calculate statistics
        function calculateStats() {
            const activeTasks = tasks.filter(t => t.status !== 'completed').length;
            const totalProgress = tasks.reduce((sum, t) => sum + t.progress, 0);
            const avgProgress = tasks.length > 0 ? Math.round(totalProgress / tasks.length) : 0;
            
            // Count total updates
            let totalUpdates = 0;
            let updatesThisWeek = 0;
            const oneWeekAgo = new Date();
            oneWeekAgo.setDate(oneWeekAgo.getDate() - 7);
            
            tasks.forEach(task => {
                totalUpdates += task.updates.length;
                task.updates.forEach(update => {
                    const updateDate = new Date(update.date);
                    if (updateDate >= oneWeekAgo) {
                        updatesThisWeek++;
                    }
                });
            });
            
            document.getElementById('activeTasks').textContent = activeTasks;
            document.getElementById('avgProgress').textContent = avgProgress + '%';
            document.getElementById('updatesCount').textContent = totalUpdates;
            document.getElementById('updatesThisWeek').textContent = updatesThisWeek;
            
            updateCount = totalUpdates;
        }

        // Populate task dropdown
        function populateTaskDropdown() {
            const select = document.getElementById('taskSelect');
            select.innerHTML = '<option value="">-- Select a task --</option>';
            tasks.forEach(task => {
                const statusBadge = task.status === 'completed' ? '✓' : (task.status === 'in-progress' ? '▶' : '○');
                select.innerHTML += `<option value="${task.id}">${statusBadge} ${task.title} (${task.progress}%)</option>`;
            });
        }

        // Load task details
        function loadTaskDetails() {
            const taskId = parseInt(document.getElementById('taskSelect').value);
            if (!taskId) {
                document.getElementById('updateFormContainer').style.display = 'none';
                document.getElementById('historyContainer').style.display = 'none';
                return;
            }
            
            currentTask = tasks.find(t => t.id === taskId);
            if (currentTask) {
                displayTaskPreview();
                document.getElementById('progressSlider').value = currentTask.progress;
                document.getElementById('progressValueDisplay').textContent = currentTask.progress + '%';
                document.getElementById('updateStatus').value = currentTask.status;
                document.getElementById('updateComments').value = '';
                document.getElementById('updatePhoto').value = '';
                
                document.getElementById('updateFormContainer').style.display = 'block';
                displayUpdateHistory();
                document.getElementById('historyContainer').style.display = 'block';
            }
        }

        // Display task preview
        function displayTaskPreview() {
            const statusClass = currentTask.status === 'pending' ? 'status-pending' : 
                               (currentTask.status === 'in-progress' ? 'status-progress' : 'status-completed');
            const statusText = currentTask.status === 'pending' ? 'Pending' : 
                              (currentTask.status === 'in-progress' ? 'In Progress' : 'Completed');
            
            const previewHtml = `
                <div class="preview-item">
                    <span class="preview-label"><i class="fas fa-heading"></i> Task Title:</span>
                    <span class="preview-value">${currentTask.title}</span>
                </div>
                <div class="preview-item">
                    <span class="preview-label"><i class="fas fa-map-marker-alt"></i> Location:</span>
                    <span class="preview-value">${currentTask.location}</span>
                </div>
                <div class="preview-item">
                    <span class="preview-label"><i class="fas fa-align-left"></i> Description:</span>
                    <span class="preview-value">${currentTask.description}</span>
                </div>
                <div class="preview-item">
                    <span class="preview-label"><i class="fas fa-flag"></i> Priority:</span>
                    <span class="preview-value">${currentTask.priority.toUpperCase()}</span>
                </div>
                <div class="preview-item">
                    <span class="preview-label"><i class="fas fa-chart-line"></i> Current Progress:</span>
                    <span class="preview-value">${currentTask.progress}%</span>
                </div>
                <div class="preview-item">
                    <span class="preview-label"><i class="fas fa-tag"></i> Status:</span>
                    <span class="preview-value"><span class="status-badge ${statusClass}">${statusText}</span></span>
                </div>
                <div class="preview-item">
                    <span class="preview-label"><i class="fas fa-calendar"></i> Assigned:</span>
                    <span class="preview-value">${currentTask.assignedDate}</span>
                </div>
                <div class="preview-item">
                    <span class="preview-label"><i class="fas fa-hourglass-end"></i> Deadline:</span>
                    <span class="preview-value">${currentTask.deadline}</span>
                </div>
            `;
            document.getElementById('taskPreview').innerHTML = previewHtml;
        }

        // Display update history
        function displayUpdateHistory() {
            const container = document.getElementById('updateHistoryList');
            if (currentTask.updates.length === 0) {
                container.innerHTML = '<div class="empty-state"><i class="fas fa-history"></i><p>No updates yet. Submit your first update!</p></div>';
                return;
            }
            
            container.innerHTML = '';
            // Display updates in reverse chronological order
            [...currentTask.updates].reverse().forEach(update => {
                const statusClass = update.status === 'pending' ? 'status-pending' : 
                                   (update.status === 'in-progress' ? 'status-progress' : 'status-completed');
                const statusText = update.status === 'pending' ? 'Pending' : 
                                  (update.status === 'in-progress' ? 'In Progress' : 'Completed');
                
                container.innerHTML += `
                    <div class="history-item">
                        <div class="history-header">
                            <span><strong>Update</strong></span>
                            <span class="history-date"><i class="far fa-clock"></i> ${update.date}</span>
                        </div>
                        <div class="history-header">
                            <span class="history-progress">${update.progress}% Complete</span>
                            <span class="status-badge ${statusClass}" style="font-size:0.7rem;">${statusText}</span>
                        </div>
                        <div class="history-comment">
                            <i class="fas fa-comment"></i> ${update.comment}
                        </div>
                    </div>
                `;
            });
        }

        // Update progress value display
        function updateProgressValue(value) {
            document.getElementById('progressValueDisplay').textContent = value + '%';
        }

        // Submit update
        function submitUpdate() {
            if (!currentTask) {
                showToast('Please select a task first');
                return;
            }
            
            const newProgress = parseInt(document.getElementById('progressSlider').value);
            const newStatus = document.getElementById('updateStatus').value;
            const comments = document.getElementById('updateComments').value;
            const photoFile = document.getElementById('updatePhoto').files[0];
            
            if (!comments.trim()) {
                showToast('Please enter update comments');
                return;
            }
            
            // Create update record
            const updateRecord = {
                date: new Date().toLocaleString(),
                progress: newProgress,
                status: newStatus,
                comment: comments,
                photo: photoFile ? photoFile.name : null
            };
            
            // Update task
            currentTask.progress = newProgress;
            currentTask.status = newStatus;
            currentTask.updates.push(updateRecord);
            
            // Refresh display
            displayTaskPreview();
            displayUpdateHistory();
            
            // Show success modal
            document.getElementById('successModal').style.display = 'flex';
            
            // Recalculate stats
            calculateStats();
            populateTaskDropdown();
            
            // Reset form
            document.getElementById('updatePhoto').value = '';
            
            // Show success message
            if (photoFile) {
                showToast(`Update submitted with photo "${photoFile.name}"`);
            }
        }

        function closeSuccessModal() {
            document.getElementById('successModal').style.display = 'none';
            showToast('Update submitted successfully!');
        }

        // Show toast notification
        function showToast(message) {
            document.getElementById('toastMsg').textContent = message;
            const toast = document.getElementById('toast');
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 2500);
        }

        // Initialize page
        function init() {
            calculateStats();
            populateTaskDropdown();
        }
        
        init();

        // Set worker session
        if (typeof currentUser !== 'undefined') {
            currentUser.loggedIn = true;
            currentUser.role = 'worker';
            currentUser.name = currentUser.name || 'Amit Singh';
            if (typeof saveSession === 'function') saveSession();
            if (typeof updateNavigation === 'function') updateNavigation();
        }
    </script>
</body>
</html>