<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assigned Tasks - Worker Panel</title>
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

        /* Filter Bar */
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
            font-family: inherit;
        }

        /* Task Cards */
        .task-card {
            background: white;
            border-radius: 20px;
            padding: 1.2rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: all 0.2s;
            border-left: 5px solid;
        }
        .task-card:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .task-status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            margin-left: 10px;
        }
        .status-pending { background: #fff3e0; color: #f57c00; border-left-color: #f57c00; }
        .status-in-progress { background: #e3f2fd; color: #0277bd; border-left-color: #0277bd; }
        .status-completed { background: #c8e6c9; color: #2e7d32; border-left-color: #2e7d32; }
        .status-on-hold { background: #ffebee; color: #d32f2f; border-left-color: #d32f2f; }
        
        .task-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-bottom: 0.8rem;
        }
        .task-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: #1b5e20;
        }
        .task-title i {
            margin-right: 8px;
            color: #2e7d32;
        }
        .task-details {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 0.8rem;
            font-size: 0.85rem;
            color: #666;
        }
        .task-details span {
            background: #f5f5f5;
            padding: 3px 10px;
            border-radius: 20px;
        }
        .task-details i {
            margin-right: 5px;
            color: #2e7d32;
        }
        .task-description {
            color: #555;
            font-size: 0.9rem;
            margin-bottom: 1rem;
            line-height: 1.4;
        }
        .task-progress {
            margin: 1rem 0;
        }
        .progress-label {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.3rem;
            font-size: 0.8rem;
        }
        .progress-bar {
            background: #e0e0e0;
            border-radius: 10px;
            height: 6px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            border-radius: 10px;
            transition: width 0.3s;
        }
        .task-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: 1rem;
            flex-wrap: wrap;
        }
        .task-actions button {
            padding: 6px 16px;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            font-size: 0.8rem;
            font-weight: 500;
            transition: 0.2s;
        }
        .btn-start { background: #0277bd; color: white; }
        .btn-start:hover { background: #01579b; }
        .btn-update { background: #f57c00; color: white; }
        .btn-update:hover { background: #e65100; }
        .btn-complete { background: #2e7d32; color: white; }
        .btn-complete:hover { background: #1b5e20; }
        .btn-view { background: #e0e0e0; color: #333; }
        .btn-view:hover { background: #bdbdbd; }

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
            max-width: 550px;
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
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #1b5e20;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #c8e6c9;
            border-radius: 10px;
            font-family: inherit;
        }
        .btn-submit {
            background: #2e7d32;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            width: 100%;
            font-weight: 600;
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
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #999;
        }
        .priority-high { border-left-color: #d32f2f; }
        .priority-medium { border-left-color: #f57c00; }
        .priority-low { border-left-color: #2e7d32; }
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
        <h1><i class="fas fa-tasks"></i> My Assigned Tasks</h1>
        <p style="color: #0277bd; margin-bottom: 1.5rem;">Track and manage your construction and site tasks</p>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-clock"></i>
                <div class="stat-number" id="totalTasks">0</div>
                <div class="stat-label">Total Tasks</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-spinner"></i>
                <div class="stat-number" id="pendingTasks">0</div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-play-circle"></i>
                <div class="stat-number" id="inProgressTasks">0</div>
                <div class="stat-label">In Progress</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-check-circle"></i>
                <div class="stat-number" id="completedTasks">0</div>
                <div class="stat-label">Completed</div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="filter-bar">
            <div class="filter-group">
                <label><i class="fas fa-search"></i> Search</label>
                <input type="text" id="searchInput" placeholder="Search by title or location..." onkeyup="filterTasks()">
            </div>
            <div class="filter-group">
                <label><i class="fas fa-filter"></i> Status</label>
                <select id="statusFilter" onchange="filterTasks()">
                    <option value="all">All Status</option>
                    <option value="pending">Pending</option>
                    <option value="in-progress">In Progress</option>
                    <option value="completed">Completed</option>
                    <option value="on-hold">On Hold</option>
                </select>
            </div>
            <div class="filter-group">
                <label><i class="fas fa-flag"></i> Priority</label>
                <select id="priorityFilter" onchange="filterTasks()">
                    <option value="all">All Priorities</option>
                    <option value="high">High</option>
                    <option value="medium">Medium</option>
                    <option value="low">Low</option>
                </select>
            </div>
        </div>

        <!-- Tasks List -->
        <div id="tasksList"></div>
    </div>

    <!-- Update Progress Modal -->
    <div id="updateModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-edit"></i> Update Task Progress</h3>
                <button class="close-modal" onclick="closeUpdateModal()">&times;</button>
            </div>
            <form id="updateForm">
                <input type="hidden" id="updateTaskId">
                <div class="form-group">
                    <label>Progress Percentage</label>
                    <input type="range" id="progressPercent" min="0" max="100" value="0" oninput="updateProgressValue(this.value)">
                    <div style="text-align: center; margin-top: 5px;"><span id="progressValue">0</span>%</div>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select id="updateStatus">
                        <option value="pending">Pending</option>
                        <option value="in-progress">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="on-hold">On Hold</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Update Comments</label>
                    <textarea id="updateComments" rows="3" placeholder="Describe what work has been completed..."></textarea>
                </div>
                <button type="submit" class="btn-submit"><i class="fas fa-save"></i> Update Progress</button>
            </form>
        </div>
    </div>

    <!-- View Task Modal -->
    <div id="viewModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-info-circle"></i> Task Details</h3>
                <button class="close-modal" onclick="closeViewModal()">&times;</button>
            </div>
            <div id="viewContent"></div>
            <div style="margin-top: 1rem;">
                <button class="btn-submit" onclick="closeViewModal()" style="background: #666;">Close</button>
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
        // Mock Tasks Data
        let tasks = [
            {
                id: 1,
                title: "Site Inspection - Sector B",
                location: "Sector B, Plot 12-15",
                description: "Inspect the foundation work and soil quality. Check for any structural issues and report findings.",
                priority: "high",
                status: "in-progress",
                progress: 65,
                assignedDate: "2025-04-01",
                deadline: "2025-04-25",
                assignedBy: "Project Manager",
                materials: ["Inspection Kit", "Measuring Tape", "Camera"]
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
                assignedBy: "Site Engineer",
                materials: ["PVC Pipes", "Fittings", "Wrenches"]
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
                assignedBy: "Environmental Officer",
                materials: ["Saplings", "Fertilizer", "Watering Cans"]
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
                assignedBy: "Project Manager",
                materials: ["Asphalt", "Roller", "Leveling Tools"]
            },
            {
                id: 5,
                title: "Quality Check - Building Materials",
                location: "Material Warehouse",
                description: "Inspect incoming construction materials for quality compliance.",
                priority: "low",
                status: "completed",
                progress: 100,
                assignedDate: "2025-03-20",
                deadline: "2025-03-30",
                assignedBy: "Quality Supervisor",
                materials: ["Testing Kit", "Checklist"]
            },
            {
                id: 6,
                title: "Drainage System Maintenance",
                location: "Sector A, Behind Market",
                description: "Clean and maintain drainage channels. Remove debris and check for blockages.",
                priority: "medium",
                status: "pending",
                progress: 0,
                assignedDate: "2025-04-15",
                deadline: "2025-05-01",
                assignedBy: "Maintenance Head",
                materials: ["Cleaning Tools", "Safety Gear"]
            },
            {
                id: 7,
                title: "Electrical Wiring - Residential Block",
                location: "Sector B, Block 3",
                description: "Install electrical wiring in new residential buildings. Follow safety standards.",
                priority: "high",
                status: "on-hold",
                progress: 25,
                assignedDate: "2025-04-08",
                deadline: "2025-04-28",
                assignedBy: "Electrical Engineer",
                materials: ["Wires", "Switches", "Distribution Box"]
            }
        ];

        // Helper Functions
        function getPriorityClass(priority) {
            return priority === 'high' ? 'priority-high' : (priority === 'medium' ? 'priority-medium' : 'priority-low');
        }

        function getStatusBadge(status) {
            const badges = {
                'pending': '<span class="task-status status-pending"><i class="fas fa-clock"></i> Pending</span>',
                'in-progress': '<span class="task-status status-in-progress"><i class="fas fa-play"></i> In Progress</span>',
                'completed': '<span class="task-status status-completed"><i class="fas fa-check"></i> Completed</span>',
                'on-hold': '<span class="task-status status-on-hold"><i class="fas fa-pause"></i> On Hold</span>'
            };
            return badges[status] || '';
        }

        function getStatusBorderColor(status) {
            const colors = {
                'pending': '#f57c00',
                'in-progress': '#0277bd',
                'completed': '#2e7d32',
                'on-hold': '#d32f2f'
            };
            return colors[status] || '#666';
        }

        function formatDate(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
        }

        function updateStatistics() {
            const total = tasks.length;
            const pending = tasks.filter(t => t.status === 'pending').length;
            const inProgress = tasks.filter(t => t.status === 'in-progress').length;
            const completed = tasks.filter(t => t.status === 'completed').length;
            
            document.getElementById('totalTasks').textContent = total;
            document.getElementById('pendingTasks').textContent = pending;
            document.getElementById('inProgressTasks').textContent = inProgress;
            document.getElementById('completedTasks').textContent = completed;
        }

        function renderTasks(filteredTasks) {
            const container = document.getElementById('tasksList');
            const tasksToShow = filteredTasks || tasks;
            
            if (tasksToShow.length === 0) {
                container.innerHTML = '<div class="empty-state"><i class="fas fa-tasks" style="font-size: 3rem; margin-bottom: 1rem;"></i><p>No tasks found matching your criteria.</p></div>';
                return;
            }
            
            container.innerHTML = '';
            tasksToShow.forEach(task => {
                const priorityClass = getPriorityClass(task.priority);
                const statusBorder = getStatusBorderColor(task.status);
                const isCompleted = task.status === 'completed';
                
                container.innerHTML += `
                    <div class="task-card" style="border-left-color: ${statusBorder};">
                        <div class="task-header">
                            <div class="task-title">
                                <i class="fas fa-hard-hat"></i>
                                ${task.title}
                                ${getStatusBadge(task.status)}
                            </div>
                            <div class="priority-indicator">
                                ${task.priority === 'high' ? '<i class="fas fa-flag" style="color:#d32f2f;"></i> High Priority' : 
                                  (task.priority === 'medium' ? '<i class="fas fa-flag" style="color:#f57c00;"></i> Medium Priority' :
                                   '<i class="fas fa-flag" style="color:#2e7d32;"></i> Low Priority')}
                            </div>
                        </div>
                        <div class="task-details">
                            <span><i class="fas fa-map-marker-alt"></i> ${task.location}</span>
                            <span><i class="fas fa-calendar-alt"></i> Assigned: ${formatDate(task.assignedDate)}</span>
                            <span><i class="fas fa-hourglass-end"></i> Deadline: ${formatDate(task.deadline)}</span>
                            <span><i class="fas fa-user"></i> By: ${task.assignedBy}</span>
                        </div>
                        <div class="task-description">
                            ${task.description}
                        </div>
                        ${!isCompleted ? `
                            <div class="task-progress">
                                <div class="progress-label">
                                    <span>Progress</span>
                                    <span>${task.progress}%</span>
                                </div>
                                <div class="progress-bar">
                                    <div class="progress-fill" style="width: ${task.progress}%; background: ${task.status === 'in-progress' ? '#0277bd' : '#f57c00'};"></div>
                                </div>
                            </div>
                        ` : ''}
                        <div class="task-actions">
                            <button class="btn-view" onclick="viewTask(${task.id})"><i class="fas fa-eye"></i> View Details</button>
                            ${!isCompleted ? `
                                <button class="btn-update" onclick="openUpdateModal(${task.id})"><i class="fas fa-edit"></i> Update Progress</button>
                                ${task.status === 'pending' ? `<button class="btn-start" onclick="startTask(${task.id})"><i class="fas fa-play"></i> Start Task</button>` : ''}
                                ${task.status === 'in-progress' ? `<button class="btn-complete" onclick="completeTask(${task.id})"><i class="fas fa-check"></i> Mark Complete</button>` : ''}
                            ` : ''}
                        </div>
                    </div>
                `;
            });
        }

        function filterTasks() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            const priorityFilter = document.getElementById('priorityFilter').value;
            
            let filtered = [...tasks];
            
            if (searchTerm) {
                filtered = filtered.filter(t => 
                    t.title.toLowerCase().includes(searchTerm) || 
                    t.location.toLowerCase().includes(searchTerm) ||
                    t.description.toLowerCase().includes(searchTerm)
                );
            }
            
            if (statusFilter !== 'all') {
                filtered = filtered.filter(t => t.status === statusFilter);
            }
            
            if (priorityFilter !== 'all') {
                filtered = filtered.filter(t => t.priority === priorityFilter);
            }
            
            renderTasks(filtered);
        }

        function showToast(message) {
            document.getElementById('toastMsg').textContent = message;
            const toast = document.getElementById('toast');
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 2500);
        }

        // Task Actions
        let currentTaskId = null;

        function openUpdateModal(taskId) {
            const task = tasks.find(t => t.id === taskId);
            if (task) {
                currentTaskId = taskId;
                document.getElementById('updateTaskId').value = taskId;
                document.getElementById('progressPercent').value = task.progress;
                document.getElementById('progressValue').textContent = task.progress;
                document.getElementById('updateStatus').value = task.status;
                document.getElementById('updateComments').value = '';
                document.getElementById('updateModal').style.display = 'flex';
            }
        }

        function closeUpdateModal() {
            document.getElementById('updateModal').style.display = 'none';
            currentTaskId = null;
        }

        function updateProgressValue(value) {
            document.getElementById('progressValue').textContent = value;
        }

        function startTask(taskId) {
            if (confirm('Are you ready to start this task?')) {
                const task = tasks.find(t => t.id === taskId);
                if (task) {
                    task.status = 'in-progress';
                    task.progress = 10;
                    updateStatistics();
                    filterTasks();
                    showToast(`Task "${task.title}" has been started!`);
                }
            }
        }

        function completeTask(taskId) {
            if (confirm('Mark this task as completed? Make sure all work is done.')) {
                const task = tasks.find(t => t.id === taskId);
                if (task) {
                    task.status = 'completed';
                    task.progress = 100;
                    updateStatistics();
                    filterTasks();
                    showToast(`Task "${task.title}" marked as completed! Great work!`);
                }
            }
        }

        // Update form submit
        document.getElementById('updateForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const taskId = parseInt(document.getElementById('updateTaskId').value);
            const task = tasks.find(t => t.id === taskId);
            
            if (task) {
                const newProgress = parseInt(document.getElementById('progressPercent').value);
                const newStatus = document.getElementById('updateStatus').value;
                const comments = document.getElementById('updateComments').value;
                
                task.progress = newProgress;
                task.status = newStatus;
                
                updateStatistics();
                filterTasks();
                closeUpdateModal();
                showToast(`Progress updated for "${task.title}"! ${comments ? 'Comments saved.' : ''}`);
            }
        });

        // View Task
        function viewTask(taskId) {
            const task = tasks.find(t => t.id === taskId);
            if (task) {
                const isOverdue = new Date(task.deadline) < new Date() && task.status !== 'completed';
                document.getElementById('viewContent').innerHTML = `
                    <div style="line-height: 1.6;">
                        <p><strong><i class="fas fa-tag"></i> Task ID:</strong> #${task.id}</p>
                        <p><strong><i class="fas fa-heading"></i> Title:</strong> ${task.title}</p>
                        <p><strong><i class="fas fa-map-marker-alt"></i> Location:</strong> ${task.location}</p>
                        <p><strong><i class="fas fa-align-left"></i> Description:</strong><br>${task.description}</p>
                        <p><strong><i class="fas fa-calendar"></i> Assigned Date:</strong> ${formatDate(task.assignedDate)}</p>
                        <p><strong><i class="fas fa-hourglass-end"></i> Deadline:</strong> ${formatDate(task.deadline)} ${isOverdue ? '<span style="color:#d32f2f;">(Overdue)</span>' : ''}</p>
                        <p><strong><i class="fas fa-user"></i> Assigned By:</strong> ${task.assignedBy}</p>
                        <p><strong><i class="fas fa-chart-line"></i> Progress:</strong> ${task.progress}%</p>
                        <p><strong><i class="fas fa-flag"></i> Priority:</strong> ${task.priority.toUpperCase()}</p>
                        <p><strong><i class="fas fa-tools"></i> Materials/Tools Required:</strong><br>
                        <ul style="margin-left: 1.5rem;">
                            ${task.materials.map(m => `<li>${m}</li>`).join('')}
                        </ul>
                        </p>
                        <p><strong><i class="fas fa-info-circle"></i> Status:</strong> ${task.status.toUpperCase()}</p>
                    </div>
                `;
                document.getElementById('viewModal').style.display = 'flex';
            }
        }

        function closeViewModal() {
            document.getElementById('viewModal').style.display = 'none';
        }

        // Close modals on outside click
        window.onclick = function(e) {
            if (e.target === document.getElementById('updateModal')) closeUpdateModal();
            if (e.target === document.getElementById('viewModal')) closeViewModal();
        };

        // Initialize
        updateStatistics();
        renderTasks();
        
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