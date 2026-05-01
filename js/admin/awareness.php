<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Awareness Events - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-left: 5px solid #2e7d32;
            transition: transform 0.2s;
        }
        .stat-card:hover {
            transform: translateY(-3px);
        }
        .stat-card i {
            font-size: 2.2rem;
            color: #2e7d32;
            margin-bottom: 0.5rem;
        }
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #1b5e20;
        }
        .stat-label {
            color: #666;
            font-size: 0.9rem;
        }

        /* Filter Bar */
        .filter-bar {
            background: white;
            padding: 1.2rem;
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
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #1b5e20;
            margin-bottom: 0.3rem;
        }
        .filter-group input, .filter-group select {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #c8e6c9;
            border-radius: 10px;
            font-family: inherit;
        }
        .filter-group input:focus, .filter-group select:focus {
            outline: none;
            border-color: #0277bd;
        }

        /* Event Cards */
        .event-card {
            background: white;
            border-radius: 20px;
            padding: 1.2rem;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: all 0.2s;
            border-left: 5px solid #0277bd;
        }
        .event-card:hover {
            transform: translateX(5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .event-info {
            flex: 1;
        }
        .event-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #1b5e20;
            margin-bottom: 0.5rem;
        }
        .event-title i {
            margin-right: 8px;
        }
        .event-details {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin: 0.8rem 0;
            font-size: 0.85rem;
            color: #555;
        }
        .event-details span {
            background: #f5f5f5;
            padding: 4px 12px;
            border-radius: 20px;
        }
        .event-details i {
            margin-right: 5px;
            color: #2e7d32;
        }
        .event-description {
            color: #666;
            font-size: 0.9rem;
            margin-top: 0.5rem;
            line-height: 1.4;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            margin-left: 10px;
        }
        .status-upcoming { background: #e3f2fd; color: #0277bd; }
        .status-ongoing { background: #c8e6c9; color: #2e7d32; }
        .status-completed { background: #e0e0e0; color: #666; }
        .event-actions {
            display: flex;
            gap: 0.5rem;
        }
        .event-actions button {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 1.1rem;
            padding: 8px;
            border-radius: 50%;
            transition: 0.2s;
        }
        .event-actions button:hover {
            background: #f0f0f0;
        }
        .btn-view { color: #2e7d32; }
        .btn-edit { color: #0277bd; }
        .btn-delete { color: #d32f2f; }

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
            max-width: 600px;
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
            padding: 10px 12px;
            border: 1px solid #c8e6c9;
            border-radius: 10px;
            font-family: inherit;
        }
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: #0277bd;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        .btn-group {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        .btn-primary {
            background: #2e7d32;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
        }
        .btn-secondary {
            background: #e0e0e0;
            color: #333;
            padding: 10px 20px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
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
        .event-stats {
            display: flex;
            gap: 1rem;
            margin-top: 0.5rem;
            font-size: 0.8rem;
        }
        .event-stats span {
            background: #e8f5e9;
            padding: 2px 8px;
            border-radius: 15px;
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
        <h1><i class="fas fa-bullhorn"></i> Awareness Events</h1>
        <p style="color: #0277bd; margin-bottom: 1.5rem;">Manage community awareness programs, workshops, and campaigns</p>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-calendar-alt"></i>
                <div class="stat-number" id="totalEvents">0</div>
                <div class="stat-label">Total Events</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-clock"></i>
                <div class="stat-number" id="upcomingEvents">0</div>
                <div class="stat-label">Upcoming</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-play-circle"></i>
                <div class="stat-number" id="ongoingEvents">0</div>
                <div class="stat-label">Ongoing</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-check-circle"></i>
                <div class="stat-number" id="completedEvents">0</div>
                <div class="stat-label">Completed</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-users"></i>
                <div class="stat-number" id="totalRegistrations">0</div>
                <div class="stat-label">Total Registrations</div>
            </div>
        </div>

        <!-- Filter Bar -->
        <div class="filter-bar">
            <div class="filter-group">
                <label><i class="fas fa-search"></i> Search</label>
                <input type="text" id="searchInput" placeholder="Title, venue, or description..." onkeyup="filterEvents()">
            </div>
            <div class="filter-group">
                <label><i class="fas fa-filter"></i> Status</label>
                <select id="statusFilter" onchange="filterEvents()">
                    <option value="all">All Status</option>
                    <option value="upcoming">Upcoming</option>
                    <option value="ongoing">Ongoing</option>
                    <option value="completed">Completed</option>
                </select>
            </div>
            <div class="filter-group">
                <label><i class="fas fa-tag"></i> Type</label>
                <select id="typeFilter" onchange="filterEvents()">
                    <option value="all">All Types</option>
                    <option value="Environmental">🌿 Environmental</option>
                    <option value="Social">👥 Social</option>
                    <option value="Educational">📚 Educational</option>
                    <option value="Health">🏥 Health</option>
                    <option value="Cultural">🎭 Cultural</option>
                </select>
            </div>
            <div class="filter-group">
                <label>&nbsp;</label>
                <button class="btn-primary" style="width: 100%;" onclick="openAddModal()">
                    <i class="fas fa-plus"></i> Create Event
                </button>
            </div>
        </div>

        <!-- Events List -->
        <div id="eventsList"></div>
    </div>

    <!-- Add/Edit Event Modal -->
    <div id="eventModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 id="modalTitle"><i class="fas fa-calendar-plus"></i> Create New Event</h3>
                <button class="close-modal" onclick="closeModal()">&times;</button>
            </div>
            <form id="eventForm">
                <input type="hidden" id="eventId">
                <div class="form-group">
                    <label>Event Title *</label>
                    <input type="text" id="eventTitle" required placeholder="e.g., Green Drive 2025">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Event Type *</label>
                        <select id="eventType" required>
                            <option value="Environmental">🌿 Environmental</option>
                            <option value="Social">👥 Social</option>
                            <option value="Educational">📚 Educational</option>
                            <option value="Health">🏥 Health</option>
                            <option value="Cultural">🎭 Cultural</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Venue *</label>
                        <input type="text" id="eventVenue" required placeholder="Location name">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Start Date & Time *</label>
                        <input type="datetime-local" id="eventStartDate" required>
                    </div>
                    <div class="form-group">
                        <label>End Date & Time *</label>
                        <input type="datetime-local" id="eventEndDate" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea id="eventDesc" rows="3" placeholder="Describe the event, activities, and key takeaways..."></textarea>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Max Participants</label>
                        <input type="number" id="eventMaxParticipants" placeholder="Unlimited if empty">
                    </div>
                    <div class="form-group">
                        <label>Registration Fee (₹)</label>
                        <input type="number" id="eventFee" value="0" placeholder="0 for free">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Contact Person</label>
                        <input type="text" id="eventContactPerson" placeholder="Coordinator name">
                    </div>
                    <div class="form-group">
                        <label>Contact Phone</label>
                        <input type="tel" id="eventContactPhone" placeholder="Phone number">
                    </div>
                </div>
                <div class="btn-group">
                    <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Save Event</button>
                    <button type="button" class="btn-secondary" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- View Event Modal -->
    <div id="viewModal" class="modal">
        <div class="modal-content" style="max-width: 550px;">
            <div class="modal-header">
                <h3><i class="fas fa-info-circle"></i> Event Details</h3>
                <button class="close-modal" onclick="closeViewModal()">&times;</button>
            </div>
            <div id="viewContent"></div>
            <div class="btn-group" style="margin-top: 1.5rem;">
                <button class="btn-secondary" onclick="closeViewModal()">Close</button>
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
        // Sample Events Data
        let events = [
            {
                id: 1,
                title: "Green Drive 2025",
                type: "Environmental",
                startDate: "2025-04-20T09:00",
                endDate: "2025-04-20T13:00",
                venue: "Green Valley Park, Sector B",
                description: "Join us for a massive tree plantation drive. Learn about urban forestry and its benefits. Free saplings will be provided to all participants.",
                maxParticipants: 200,
                registeredCount: 145,
                fee: 0,
                contactPerson: "Dr. Sharma",
                contactPhone: "9876543210"
            },
            {
                id: 2,
                title: "Water Conservation Workshop",
                type: "Environmental",
                startDate: "2025-05-05T15:00",
                endDate: "2025-05-05T17:00",
                venue: "Community Center, Sector C",
                description: "Learn practical techniques for rainwater harvesting, water recycling, and conservation at home. Expert demonstration included.",
                maxParticipants: 100,
                registeredCount: 78,
                fee: 0,
                contactPerson: "Ms. Priya Mehta",
                contactPhone: "9876543211"
            },
            {
                id: 3,
                title: "Urban Planning Seminar",
                type: "Educational",
                startDate: "2025-05-15T11:00",
                endDate: "2025-05-15T14:00",
                venue: "City Hall Auditorium",
                description: "Expert talk on sustainable urban development, smart city initiatives, and future expansion plans. Q&A session included.",
                maxParticipants: 300,
                registeredCount: 210,
                fee: 0,
                contactPerson: "Prof. Verma",
                contactPhone: "9876543212"
            },
            {
                id: 4,
                title: "Waste Management Drive",
                type: "Environmental",
                startDate: "2025-05-25T08:00",
                endDate: "2025-05-25T12:00",
                venue: "Multiple Sectors (A, B, C)",
                description: "Segregation awareness campaign and cleanliness drive. Learn proper waste disposal methods and recycling techniques.",
                maxParticipants: 150,
                registeredCount: 92,
                fee: 0,
                contactPerson: "Mr. Rajesh Kumar",
                contactPhone: "9876543213"
            },
            {
                id: 5,
                title: "Free Health Checkup Camp",
                type: "Health",
                startDate: "2025-04-10T10:00",
                endDate: "2025-04-10T16:00",
                venue: "Urban Health Center",
                description: "Free health checkup camp for residents. BP, sugar, eye checkup, and general consultation available.",
                maxParticipants: 500,
                registeredCount: 320,
                fee: 0,
                contactPerson: "Dr. Mehta",
                contactPhone: "9876543214"
            },
            {
                id: 6,
                title: "Community Festival",
                type: "Cultural",
                startDate: "2025-06-01T10:00",
                endDate: "2025-06-01T20:00",
                venue: "Central Plaza",
                description: "Celebrate community spirit with cultural performances, food stalls, and family activities.",
                maxParticipants: 1000,
                registeredCount: 450,
                fee: 50,
                contactPerson: "Ms. Neha Gupta",
                contactPhone: "9876543215"
            }
        ];

        let nextId = 7;

        // Helper Functions
        function getEventStatus(startDate, endDate) {
            const now = new Date();
            const start = new Date(startDate);
            const end = new Date(endDate);
            if (now < start) return 'upcoming';
            if (now >= start && now <= end) return 'ongoing';
            return 'completed';
        }

        function getStatusBadge(status) {
            const badges = {
                upcoming: '<span class="status-badge status-upcoming"><i class="fas fa-clock"></i> Upcoming</span>',
                ongoing: '<span class="status-badge status-ongoing"><i class="fas fa-play"></i> Ongoing</span>',
                completed: '<span class="status-badge status-completed"><i class="fas fa-check"></i> Completed</span>'
            };
            return badges[status] || '';
        }

        function formatDateTime(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleString('en-US', { 
                month: 'short', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        function formatDateLong(dateStr) {
            const date = new Date(dateStr);
            return date.toLocaleString('en-US', { 
                weekday: 'long',
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }

        function getTypeIcon(type) {
            const icons = {
                Environmental: 'fa-leaf',
                Social: 'fa-users',
                Educational: 'fa-graduation-cap',
                Health: 'fa-heartbeat',
                Cultural: 'fa-mask'
            };
            return icons[type] || 'fa-calendar';
        }

        function updateStatistics() {
            const total = events.length;
            const upcoming = events.filter(e => getEventStatus(e.startDate, e.endDate) === 'upcoming').length;
            const ongoing = events.filter(e => getEventStatus(e.startDate, e.endDate) === 'ongoing').length;
            const completed = events.filter(e => getEventStatus(e.startDate, e.endDate) === 'completed').length;
            const totalRegistrations = events.reduce((sum, e) => sum + (e.registeredCount || 0), 0);
            
            document.getElementById('totalEvents').textContent = total;
            document.getElementById('upcomingEvents').textContent = upcoming;
            document.getElementById('ongoingEvents').textContent = ongoing;
            document.getElementById('completedEvents').textContent = completed;
            document.getElementById('totalRegistrations').textContent = totalRegistrations;
        }

        function renderEvents(filteredEvents) {
            const container = document.getElementById('eventsList');
            const eventsToShow = filteredEvents || events;
            
            if (eventsToShow.length === 0) {
                container.innerHTML = '<div class="empty-state"><i class="fas fa-calendar-times" style="font-size: 3rem; margin-bottom: 1rem;"></i><p>No events found. Click "Create Event" to add one.</p></div>';
                return;
            }
            
            container.innerHTML = '';
            eventsToShow.forEach(event => {
                const status = getEventStatus(event.startDate, event.endDate);
                const typeIcon = getTypeIcon(event.type);
                const registrationText = `${event.registeredCount || 0}/${event.maxParticipants || '∞'} registered`;
                
                container.innerHTML += `
                    <div class="event-card">
                        <div class="event-info">
                            <div class="event-title">
                                <i class="fas ${typeIcon}" style="color: #2e7d32;"></i>
                                ${event.title}
                                ${getStatusBadge(status)}
                            </div>
                            <div class="event-details">
                                <span><i class="fas fa-calendar"></i> ${formatDateTime(event.startDate)} - ${formatDateTime(event.endDate)}</span>
                                <span><i class="fas fa-map-marker-alt"></i> ${event.venue}</span>
                                <span><i class="fas fa-tag"></i> ${event.type}</span>
                            </div>
                            <div class="event-stats">
                                <span><i class="fas fa-users"></i> ${registrationText}</span>
                                <span><i class="fas fa-rupee-sign"></i> ${event.fee === 0 ? 'Free' : '₹' + event.fee}</span>
                                <span><i class="fas fa-user"></i> ${event.contactPerson || 'N/A'}</span>
                            </div>
                            <div class="event-description">
                                ${event.description ? event.description.substring(0, 100) + (event.description.length > 100 ? '...' : '') : 'No description'}
                            </div>
                        </div>
                        <div class="event-actions">
                            <button class="btn-view" onclick="viewEvent(${event.id})" title="View Details"><i class="fas fa-eye"></i></button>
                            <button class="btn-edit" onclick="editEvent(${event.id})" title="Edit Event"><i class="fas fa-edit"></i></button>
                            <button class="btn-delete" onclick="deleteEvent(${event.id})" title="Delete Event"><i class="fas fa-trash"></i></button>
                        </div>
                    </div>
                `;
            });
        }

        function filterEvents() {
            const searchTerm = document.getElementById('searchInput').value.toLowerCase();
            const statusFilter = document.getElementById('statusFilter').value;
            const typeFilter = document.getElementById('typeFilter').value;
            
            let filtered = [...events];
            
            if (searchTerm) {
                filtered = filtered.filter(e => 
                    e.title.toLowerCase().includes(searchTerm) || 
                    e.venue.toLowerCase().includes(searchTerm) ||
                    (e.description && e.description.toLowerCase().includes(searchTerm))
                );
            }
            
            if (statusFilter !== 'all') {
                filtered = filtered.filter(e => getEventStatus(e.startDate, e.endDate) === statusFilter);
            }
            
            if (typeFilter !== 'all') {
                filtered = filtered.filter(e => e.type === typeFilter);
            }
            
            renderEvents(filtered);
        }

        function showToast(message) {
            document.getElementById('toastMsg').textContent = message;
            const toast = document.getElementById('toast');
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 2500);
        }

        function openAddModal() {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-calendar-plus"></i> Create New Event';
            document.getElementById('eventForm').reset();
            document.getElementById('eventId').value = '';
            document.getElementById('eventFee').value = '0';
            document.getElementById('eventModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('eventModal').style.display = 'none';
        }

        function closeViewModal() {
            document.getElementById('viewModal').style.display = 'none';
        }

        function viewEvent(id) {
            const event = events.find(e => e.id === id);
            if (event) {
                const status = getEventStatus(event.startDate, event.endDate);
                const statusText = status === 'upcoming' ? 'Upcoming' : (status === 'ongoing' ? 'Ongoing' : 'Completed');
                
                document.getElementById('viewContent').innerHTML = `
                    <div style="line-height: 1.6;">
                        <p><strong><i class="fas fa-tag"></i> Type:</strong> ${event.type}</p>
                        <p><strong><i class="fas fa-calendar"></i> Start:</strong> ${formatDateLong(event.startDate)}</p>
                        <p><strong><i class="fas fa-calendar-check"></i> End:</strong> ${formatDateLong(event.endDate)}</p>
                        <p><strong><i class="fas fa-map-marker-alt"></i> Venue:</strong> ${event.venue}</p>
                        <p><strong><i class="fas fa-align-left"></i> Description:</strong><br>${event.description || 'No description provided.'}</p>
                        <p><strong><i class="fas fa-users"></i> Registration:</strong> ${event.registeredCount || 0} / ${event.maxParticipants || 'Unlimited'} participants</p>
                        <p><strong><i class="fas fa-rupee-sign"></i> Fee:</strong> ${event.fee === 0 ? 'Free' : '₹' + event.fee}</p>
                        <p><strong><i class="fas fa-user"></i> Contact Person:</strong> ${event.contactPerson || 'Not specified'}</p>
                        <p><strong><i class="fas fa-phone"></i> Contact Phone:</strong> ${event.contactPhone || 'Not specified'}</p>
                        <p><strong><i class="fas fa-chart-line"></i> Status:</strong> <span class="status-badge ${status === 'upcoming' ? 'status-upcoming' : (status === 'ongoing' ? 'status-ongoing' : 'status-completed')}">${statusText}</span></p>
                    </div>
                `;
                document.getElementById('viewModal').style.display = 'flex';
            }
        }

        function editEvent(id) {
            const event = events.find(e => e.id === id);
            if (event) {
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Event';
                document.getElementById('eventId').value = event.id;
                document.getElementById('eventTitle').value = event.title;
                document.getElementById('eventType').value = event.type;
                document.getElementById('eventVenue').value = event.venue;
                document.getElementById('eventStartDate').value = event.startDate;
                document.getElementById('eventEndDate').value = event.endDate;
                document.getElementById('eventDesc').value = event.description || '';
                document.getElementById('eventMaxParticipants').value = event.maxParticipants || '';
                document.getElementById('eventFee').value = event.fee || 0;
                document.getElementById('eventContactPerson').value = event.contactPerson || '';
                document.getElementById('eventContactPhone').value = event.contactPhone || '';
                document.getElementById('eventModal').style.display = 'flex';
            }
        }

        function deleteEvent(id) {
            if (confirm('Are you sure you want to delete this event? This action cannot be undone.')) {
                events = events.filter(e => e.id !== id);
                updateStatistics();
                filterEvents();
                showToast('Event deleted successfully!');
            }
        }

        // Form Submit Handler
        document.getElementById('eventForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const id = document.getElementById('eventId').value;
            const eventData = {
                id: id ? parseInt(id) : nextId++,
                title: document.getElementById('eventTitle').value,
                type: document.getElementById('eventType').value,
                venue: document.getElementById('eventVenue').value,
                startDate: document.getElementById('eventStartDate').value,
                endDate: document.getElementById('eventEndDate').value,
                description: document.getElementById('eventDesc').value,
                maxParticipants: document.getElementById('eventMaxParticipants').value ? parseInt(document.getElementById('eventMaxParticipants').value) : null,
                fee: parseInt(document.getElementById('eventFee').value) || 0,
                contactPerson: document.getElementById('eventContactPerson').value,
                contactPhone: document.getElementById('eventContactPhone').value,
                registeredCount: id ? (events.find(e => e.id === parseInt(id))?.registeredCount || 0) : 0
            };
            
            if (id) {
                const index = events.findIndex(e => e.id === parseInt(id));
                if (index !== -1) {
                    eventData.registeredCount = events[index].registeredCount;
                    events[index] = eventData;
                }
                showToast('Event updated successfully!');
            } else {
                events.push(eventData);
                showToast('Event created successfully!');
            }
            
            updateStatistics();
            filterEvents();
            closeModal();
        });

        // Close modals on outside click
        window.onclick = function(e) {
            if (e.target === document.getElementById('eventModal')) closeModal();
            if (e.target === document.getElementById('viewModal')) closeViewModal();
        };

        // Initialize
        updateStatistics();
        renderEvents();
        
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