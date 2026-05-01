<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worker Dashboard - Urban Expansion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-city"></i> Urban<span style="color:#0277bd;">Expand</span>
        </div>
  <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .search-bar {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        .search-bar input {
            flex: 1;
            margin: 0;
        }
        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        .status-approved { background: #c8e6c9; color: #2e7d32; }
        .status-pending { background: #fff3e0; color: #f57c00; }
        .status-review { background: #e3f2fd; color: #0277bd; }
        .status-rejected { background: #ffebee; color: #d32f2f; }
        .action-icons i {
            margin: 0 5px;
            cursor: pointer;
            font-size: 1.1rem;
        }
        .action-icons i.fa-edit { color: #0277bd; }
        .action-icons i.fa-trash { color: #d32f2f; }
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
            border-radius: 20px;
            max-width: 500px;
            width: 90%;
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
        <h1><i class="fas fa-users"></i> Manage Residents</h1>
        
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="🔍 Search by name, email, or plot number..." onkeyup="filterUsers()">
            <button class="btn btn-primary" onclick="openAddModal()"><i class="fas fa-plus"></i> Add Resident</button>
        </div>

        <div class="card">
            <div style="overflow-x: auto;">
                <table style="width: 100%;">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Plot</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody"></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div id="userModal" class="modal">
        <div class="modal-content">
            <h3 id="modalTitle"><i class="fas fa-user-plus"></i> Add Resident</h3>
            <form id="userForm">
                <input type="hidden" id="userId">
                <label>Full Name *</label>
                <input type="text" id="userName" required>
                <label>Email *</label>
                <input type="email" id="userEmail" required>
                <label>Phone</label>
                <input type="tel" id="userPhone">
                <label>Plot Number</label>
                <input type="text" id="userPlot">
                <label>Status</label>
                <select id="userStatus">
                    <option value="Approved">Approved</option>
                    <option value="Pending Verification">Pending Verification</option>
                    <option value="Under Review">Under Review</option>
                    <option value="Rejected">Rejected</option>
                </select>
                <div style="display: flex; gap: 1rem; margin-top: 1.5rem;">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <button type="button" class="btn btn-outline" onclick="closeModal()">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2025 Urban Expansion Project | Admin Portal</p>
    </div>

    <script src="../js/script.js"></script>
    <script>
        let residents = [
            { id: 1, name: "Rajesh Kumar", email: "rajesh@example.com", phone: "9876543210", plot: "A-101", status: "Approved" },
            { id: 2, name: "Priya Sharma", email: "priya@example.com", phone: "9876543211", plot: "B-205", status: "Pending Verification" },
            { id: 3, name: "Amit Verma", email: "amit@example.com", phone: "9876543212", plot: "C-308", status: "Under Review" },
            { id: 4, name: "Sneha Patel", email: "sneha@example.com", phone: "9876543213", plot: "A-112", status: "Approved" },
            { id: 5, name: "Vikram Singh", email: "vikram@example.com", phone: "9876543214", plot: "D-401", status: "Rejected" },
        ];

        function getStatusClass(status) {
            if (status === 'Approved') return 'status-approved';
            if (status === 'Pending Verification') return 'status-pending';
            if (status === 'Under Review') return 'status-review';
            return 'status-rejected';
        }

        function renderTable(data) {
            const tbody = document.getElementById('usersTableBody');
            tbody.innerHTML = '';
            (data || residents).forEach(user => {
                const row = tbody.insertRow();
                row.innerHTML = `
                    <td>${user.id}</td>
                    <td>${user.name}</td>
                    <td>${user.email}</td>
                    <td>${user.phone || '-'}</td>
                    <td>${user.plot || '-'}</td>
                    <td><span class="status-badge ${getStatusClass(user.status)}">${user.status}</span></td>
                    <td class="action-icons">
                        <i class="fas fa-edit" onclick="editUser(${user.id})"></i>
                        <i class="fas fa-trash" onclick="deleteUser(${user.id})"></i>
                    </td>
                `;
            });
        }

        function filterUsers() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            const filtered = residents.filter(u => 
                u.name.toLowerCase().includes(search) || 
                u.email.toLowerCase().includes(search) || 
                (u.plot && u.plot.toLowerCase().includes(search))
            );
            renderTable(filtered);
        }

        function openAddModal() {
            document.getElementById('modalTitle').innerHTML = '<i class="fas fa-user-plus"></i> Add Resident';
            document.getElementById('userForm').reset();
            document.getElementById('userId').value = '';
            document.getElementById('userModal').style.display = 'flex';
        }

        function closeModal() {
            document.getElementById('userModal').style.display = 'none';
        }

        function editUser(id) {
            const user = residents.find(u => u.id === id);
            if (user) {
                document.getElementById('modalTitle').innerHTML = '<i class="fas fa-edit"></i> Edit Resident';
                document.getElementById('userId').value = user.id;
                document.getElementById('userName').value = user.name;
                document.getElementById('userEmail').value = user.email;
                document.getElementById('userPhone').value = user.phone;
                document.getElementById('userPlot').value = user.plot;
                document.getElementById('userStatus').value = user.status;
                document.getElementById('userModal').style.display = 'flex';
            }
        }

        function deleteUser(id) {
            if (confirm('Delete this resident permanently?')) {
                residents = residents.filter(u => u.id !== id);
                renderTable();
                alert('User deleted!');
            }
        }

        document.getElementById('userForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const id = document.getElementById('userId').value;
            const newUser = {
                id: id ? parseInt(id) : residents.length + 1,
                name: document.getElementById('userName').value,
                email: document.getElementById('userEmail').value,
                phone: document.getElementById('userPhone').value,
                plot: document.getElementById('userPlot').value,
                status: document.getElementById('userStatus').value
            };
            if (id) {
                const index = residents.findIndex(u => u.id === parseInt(id));
                if (index !== -1) residents[index] = newUser;
            } else {
                residents.push(newUser);
            }
            renderTable();
            closeModal();
            alert('User saved!');
        });

        window.onclick = function(e) {
            if (e.target === document.getElementById('userModal')) closeModal();
        };

        renderTable();
        
        if (typeof currentUser !== 'undefined') {
            currentUser.loggedIn = true;
            currentUser.role = 'admin';
            if (typeof saveSession === 'function') saveSession();
            if (typeof updateNavigation === 'function') updateNavigation();
        }
    </script>
</body>
</html>      <div class="nav-links" id="navLinks"></