<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Worker Profile - Urban Expansion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        /* Profile Header */
        .profile-header {
            background: linear-gradient(135deg, #2e7d32, #0277bd);
            border-radius: 24px;
            padding: 2rem;
            color: white;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        .profile-header::before {
            content: "";
            position: absolute;
            top: -50%;
            right: -10%;
            width: 200px;
            height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
        }
        .profile-avatar {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }
        .avatar-img {
            width: 100px;
            height: 100px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
            color: #2e7d32;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }
        .profile-info h2 {
            color: white;
            margin-bottom: 0.3rem;
        }
        .profile-info p {
            color: rgba(255,255,255,0.9);
            margin-bottom: 0;
        }
        .profile-badge {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            margin-top: 0.5rem;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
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

        /* Profile Sections */
        .profile-section {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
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
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
        }
        .info-item {
            padding: 0.8rem;
            background: #f9fff9;
            border-radius: 12px;
        }
        .info-label {
            font-size: 0.8rem;
            color: #666;
            margin-bottom: 0.3rem;
        }
        .info-value {
            font-size: 1rem;
            font-weight: 500;
            color: #1b5e20;
        }
        .info-value i {
            margin-right: 5px;
            color: #2e7d32;
        }

        /* Skills Section */
        .skills-list {
            display: flex;
            flex-wrap: wrap;
            gap: 0.8rem;
        }
        .skill-tag {
            background: #e8f5e9;
            color: #2e7d32;
            padding: 6px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .skill-tag i {
            margin-right: 5px;
        }

        /* Certification Cards */
        .cert-card {
            background: #f9fff9;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            border-left: 3px solid #0277bd;
        }
        .cert-info h4 {
            margin-bottom: 0.3rem;
        }
        .cert-date {
            font-size: 0.7rem;
            color: #999;
        }
        .cert-badge {
            background: #c8e6c9;
            color: #2e7d32;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.7rem;
        }

        /* Edit Modal */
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
        .edit-icon {
            cursor: pointer;
            color: #0277bd;
            margin-left: 10px;
            font-size: 0.9rem;
        }
        .edit-icon:hover {
            color: #01579b;
        }
        .attendance-bar {
            background: #e0e0e0;
            border-radius: 10px;
            height: 8px;
            margin-top: 0.5rem;
        }
        .attendance-fill {
            background: #2e7d32;
            height: 100%;
            border-radius: 10px;
            width: 0%;
        }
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
        <!-- Profile Header -->
        <div class="profile-header">
            <div class="profile-avatar">
                <div class="avatar-img">
                    <i class="fas fa-user-tie"></i>
                </div>
                <div class="profile-info">
                    <h2 id="workerName">Amit Singh</h2>
                    <p><i class="fas fa-briefcase"></i> Senior Site Engineer</p>
                    <p><i class="fas fa-id-badge"></i> Employee ID: W-SE-0421</p>
                    <span class="profile-badge"><i class="fas fa-check-circle"></i> Active</span>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-tasks"></i>
                <div class="stat-number" id="totalTasks">0</div>
                <div class="stat-label">Total Tasks</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-check-circle"></i>
                <div class="stat-number" id="completedTasks">0</div>
                <div class="stat-label">Completed</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-star"></i>
                <div class="stat-number" id="completionRate">0%</div>
                <div class="stat-label">Completion Rate</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-calendar-alt"></i>
                <div class="stat-number" id="experience">0</div>
                <div class="stat-label">Years Experience</div>
            </div>
        </div>

        <div class="grid-2">
            <!-- Left Column -->
            <div>
                <!-- Personal Information -->
                <div class="profile-section">
                    <div class="section-title">
                        <i class="fas fa-user-circle"></i> Personal Information
                        <i class="fas fa-edit edit-icon" onclick="openEditModal('personal')"></i>
                    </div>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Full Name</div>
                            <div class="info-value" id="displayName"><i class="fas fa-user"></i> Amit Singh</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Employee ID</div>
                            <div class="info-value"><i class="fas fa-id-card"></i> W-SE-0421</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Designation</div>
                            <div class="info-value" id="displayDesignation"><i class="fas fa-briefcase"></i> Senior Site Engineer</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Department</div>
                            <div class="info-value"><i class="fas fa-building"></i> Construction & Infrastructure</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Email</div>
                            <div class="info-value" id="displayEmail"><i class="fas fa-envelope"></i> amit.singh@urbanexpand.com</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Phone</div>
                            <div class="info-value" id="displayPhone"><i class="fas fa-phone"></i> +91 98765 43210</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Date of Joining</div>
                            <div class="info-value"><i class="fas fa-calendar"></i> March 15, 2022</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Reporting To</div>
                            <div class="info-value"><i class="fas fa-user-tie"></i> Mr. Rajesh Kumar (Project Manager)</div>
                        </div>
                    </div>
                </div>

                <!-- Skills & Expertise -->
                <div class="profile-section">
                    <div class="section-title">
                        <i class="fas fa-code-branch"></i> Skills & Expertise
                        <i class="fas fa-plus edit-icon" onclick="openAddSkillModal()"></i>
                    </div>
                    <div class="skills-list" id="skillsList">
                        <!-- Skills will be loaded here -->
                    </div>
                </div>

                <!-- Attendance Record -->
                <div class="profile-section">
                    <div class="section-title">
                        <i class="fas fa-calendar-check"></i> Attendance Record
                    </div>
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">This Month</div>
                            <div class="info-value" id="attendanceThisMonth">18/22 days</div>
                            <div class="attendance-bar">
                                <div class="attendance-fill" id="attendanceFill" style="width: 82%;"></div>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Last Month</div>
                            <div class="info-value">20/24 days (83%)</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Total Present</div>
                            <div class="info-value" id="totalPresent">215 days</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Leave Balance</div>
                            <div class="info-value">12 days</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div>
                <!-- Certifications -->
                <div class="profile-section">
                    <div class="section-title">
                        <i class="fas fa-certificate"></i> Certifications
                        <i class="fas fa-plus edit-icon" onclick="openAddCertModal()"></i>
                    </div>
                    <div id="certificationsList"></div>
                </div>

                <!-- Recent Achievements -->
                <div class="profile-section">
                    <div class="section-title">
                        <i class="fas fa-trophy"></i> Recent Achievements
                    </div>
                    <div id="achievementsList"></div>
                </div>

                <!-- Documents -->
                <div class="profile-section">
                    <div class="section-title">
                        <i class="fas fa-folder-open"></i> Documents
                        <i class="fas fa-upload edit-icon" onclick="openUploadModal()"></i>
                    </div>
                    <div id="documentsList"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Personal Info Modal -->
    <div id="editPersonalModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-user-edit"></i> Edit Personal Information</h3>
                <button class="close-modal" onclick="closeEditModal('personal')">&times;</button>
            </div>
            <form id="editPersonalForm">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" id="editName" required>
                </div>
                <div class="form-group">
                    <label>Designation</label>
                    <input type="text" id="editDesignation" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="editEmail" required>
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="tel" id="editPhone" required>
                </div>
                <button type="submit" class="btn-submit">Save Changes</button>
            </form>
        </div>
    </div>

    <!-- Add Skill Modal -->
    <div id="addSkillModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-plus-circle"></i> Add New Skill</h3>
                <button class="close-modal" onclick="closeAddSkillModal()">&times;</button>
            </div>
            <form id="addSkillForm">
                <div class="form-group">
                    <label>Skill Name</label>
                    <input type="text" id="skillName" placeholder="e.g., AutoCAD, Project Management" required>
                </div>
                <div class="form-group">
                    <label>Proficiency Level</label>
                    <select id="skillLevel">
                        <option value="Beginner">Beginner</option>
                        <option value="Intermediate">Intermediate</option>
                        <option value="Advanced">Advanced</option>
                        <option value="Expert">Expert</option>
                    </select>
                </div>
                <button type="submit" class="btn-submit">Add Skill</button>
            </form>
        </div>
    </div>

    <!-- Add Certification Modal -->
    <div id="addCertModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-certificate"></i> Add Certification</h3>
                <button class="close-modal" onclick="closeAddCertModal()">&times;</button>
            </div>
            <form id="addCertForm">
                <div class="form-group">
                    <label>Certification Name</label>
                    <input type="text" id="certName" required>
                </div>
                <div class="form-group">
                    <label>Issued By</label>
                    <input type="text" id="certIssuer" required>
                </div>
                <div class="form-group">
                    <label>Issue Date</label>
                    <input type="date" id="certDate" required>
                </div>
                <button type="submit" class="btn-submit">Add Certification</button>
            </form>
        </div>
    </div>

    <!-- Upload Document Modal -->
    <div id="uploadModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3><i class="fas fa-cloud-upload-alt"></i> Upload Document</h3>
                <button class="close-modal" onclick="closeUploadModal()">&times;</button>
            </div>
            <form id="uploadForm">
                <div class="form-group">
                    <label>Document Title</label>
                    <input type="text" id="docTitle" required>
                </div>
                <div class="form-group">
                    <label>Document Type</label>
                    <select id="docType">
                        <option value="Certificate">Certificate</option>
                        <option value="ID Proof">ID Proof</option>
                        <option value="Report">Report</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Select File</label>
                    <input type="file" id="docFile" accept=".pdf,.doc,.docx,.jpg,.png">
                </div>
                <button type="submit" class="btn-submit">Upload Document</button>
            </form>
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
        // Worker Profile Data
        let workerProfile = {
            name: "Amit Singh",
            designation: "Senior Site Engineer",
            email: "amit.singh@urbanexpand.com",
            phone: "+91 98765 43210",
            skills: [
                { name: "AutoCAD", level: "Expert" },
                { name: "Project Management", level: "Advanced" },
                { name: "Site Supervision", level: "Expert" },
                { name: "Quality Control", level: "Advanced" },
                { name: "Safety Compliance", level: "Expert" }
            ],
            certifications: [
                { name: "PMP Certification", issuer: "PMI", date: "2023-06-15" },
                { name: "AutoCAD Professional", issuer: "Autodesk", date: "2023-03-10" },
                { name: "Construction Safety", issuer: "NSC", date: "2023-01-20" }
            ],
            achievements: [
                { title: "Employee of the Month", date: "March 2025", description: "For exceptional performance on Sector B project" },
                { title: "Safety Champion", date: "December 2024", description: "Zero safety violations for 6 consecutive months" },
                { title: "Innovation Award", date: "August 2024", description: "For proposing cost-saving construction technique" }
            ],
            documents: [
                { name: "Degree Certificate", type: "Certificate", date: "2022-03-15" },
                { name: "ID Proof - Aadhar", type: "ID Proof", date: "2022-03-20" }
            ],
            taskStats: {
                total: 47,
                completed: 38
            }
        };

        // Update statistics
        function updateStats() {
            const total = workerProfile.taskStats.total;
            const completed = workerProfile.taskStats.completed;
            const rate = total > 0 ? Math.round((completed / total) * 100) : 0;
            const experience = new Date().getFullYear() - 2022;
            
            document.getElementById('totalTasks').textContent = total;
            document.getElementById('completedTasks').textContent = completed;
            document.getElementById('completionRate').textContent = rate + '%';
            document.getElementById('experience').textContent = experience;
        }

        // Render skills
        function renderSkills() {
            const container = document.getElementById('skillsList');
            container.innerHTML = '';
            workerProfile.skills.forEach((skill, index) => {
                container.innerHTML += `
                    <div class="skill-tag">
                        <i class="fas fa-check-circle"></i> ${skill.name} (${skill.level})
                        <i class="fas fa-times-circle" style="color: #d32f2f; margin-left: 8px; cursor: pointer;" onclick="removeSkill(${index})"></i>
                    </div>
                `;
            });
        }

        // Render certifications
        function renderCertifications() {
            const container = document.getElementById('certificationsList');
            container.innerHTML = '';
            workerProfile.certifications.forEach((cert, index) => {
                const date = new Date(cert.date).toLocaleDateString('en-US', { year: 'numeric', month: 'short' });
                container.innerHTML += `
                    <div class="cert-card">
                        <div class="cert-info">
                            <h4><i class="fas fa-certificate" style="color: #0277bd;"></i> ${cert.name}</h4>
                            <div class="cert-date">Issued by: ${cert.issuer} | ${date}</div>
                        </div>
                        <div>
                            <span class="cert-badge">Verified</span>
                            <i class="fas fa-trash" style="color: #d32f2f; margin-left: 10px; cursor: pointer;" onclick="removeCertification(${index})"></i>
                        </div>
                    </div>
                `;
            });
            if (workerProfile.certifications.length === 0) {
                container.innerHTML = '<p style="color:#999; text-align:center;">No certifications added yet.</p>';
            }
        }

        // Render achievements
        function renderAchievements() {
            const container = document.getElementById('achievementsList');
            container.innerHTML = '';
            workerProfile.achievements.forEach(achievement => {
                container.innerHTML += `
                    <div class="cert-card" style="border-left-color: #f57c00;">
                        <div class="cert-info">
                            <h4><i class="fas fa-trophy" style="color: #f57c00;"></i> ${achievement.title}</h4>
                            <div class="cert-date">${achievement.date}</div>
                            <p style="font-size: 0.8rem; margin-top: 5px;">${achievement.description}</p>
                        </div>
                    </div>
                `;
            });
        }

        // Render documents
        function renderDocuments() {
            const container = document.getElementById('documentsList');
            container.innerHTML = '';
            workerProfile.documents.forEach(doc => {
                container.innerHTML += `
                    <div class="cert-card" style="border-left-color: #2e7d32;">
                        <div class="cert-info">
                            <h4><i class="fas fa-file-alt"></i> ${doc.name}</h4>
                            <div class="cert-date">${doc.type} | Uploaded: ${doc.date}</div>
                        </div>
                        <div>
                            <i class="fas fa-download" style="color: #2e7d32; cursor: pointer;" onclick="downloadDocument('${doc.name}')"></i>
                        </div>
                    </div>
                `;
            });
            if (workerProfile.documents.length === 0) {
                container.innerHTML = '<p style="color:#999; text-align:center;">No documents uploaded yet.</p>';
            }
        }

        // Display profile info
        function displayProfileInfo() {
            document.getElementById('workerName').textContent = workerProfile.name;
            document.getElementById('displayName').innerHTML = `<i class="fas fa-user"></i> ${workerProfile.name}`;
            document.getElementById('displayDesignation').innerHTML = `<i class="fas fa-briefcase"></i> ${workerProfile.designation}`;
            document.getElementById('displayEmail').innerHTML = `<i class="fas fa-envelope"></i> ${workerProfile.email}`;
            document.getElementById('displayPhone').innerHTML = `<i class="fas fa-phone"></i> ${workerProfile.phone}`;
        }

        // Show toast
        function showToast(message) {
            document.getElementById('toastMsg').textContent = message;
            const toast = document.getElementById('toast');
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 2500);
        }

        // Edit Personal Info Modal
        function openEditModal() {
            document.getElementById('editName').value = workerProfile.name;
            document.getElementById('editDesignation').value = workerProfile.designation;
            document.getElementById('editEmail').value = workerProfile.email;
            document.getElementById('editPhone').value = workerProfile.phone;
            document.getElementById('editPersonalModal').style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('editPersonalModal').style.display = 'none';
        }

        document.getElementById('editPersonalForm').addEventListener('submit', function(e) {
            e.preventDefault();
            workerProfile.name = document.getElementById('editName').value;
            workerProfile.designation = document.getElementById('editDesignation').value;
            workerProfile.email = document.getElementById('editEmail').value;
            workerProfile.phone = document.getElementById('editPhone').value;
            displayProfileInfo();
            closeEditModal();
            showToast('Profile information updated successfully!');
        });

        // Add Skill Modal
        function openAddSkillModal() {
            document.getElementById('addSkillModal').style.display = 'flex';
        }

        function closeAddSkillModal() {
            document.getElementById('addSkillModal').style.display = 'none';
        }

        document.getElementById('addSkillForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const skillName = document.getElementById('skillName').value;
            const skillLevel = document.getElementById('skillLevel').value;
            if (skillName) {
                workerProfile.skills.push({ name: skillName, level: skillLevel });
                renderSkills();
                closeAddSkillModal();
                document.getElementById('addSkillForm').reset();
                showToast('Skill added successfully!');
            }
        });

        function removeSkill(index) {
            if (confirm('Remove this skill?')) {
                workerProfile.skills.splice(index, 1);
                renderSkills();
                showToast('Skill removed');
            }
        }

        // Add Certification Modal
        function openAddCertModal() {
            document.getElementById('addCertModal').style.display = 'flex';
        }

        function closeAddCertModal() {
            document.getElementById('addCertModal').style.display = 'none';
        }

        document.getElementById('addCertForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const certName = document.getElementById('certName').value;
            const certIssuer = document.getElementById('certIssuer').value;
            const certDate = document.getElementById('certDate').value;
            if (certName && certIssuer) {
                workerProfile.certifications.push({ name: certName, issuer: certIssuer, date: certDate });
                renderCertifications();
                closeAddCertModal();
                document.getElementById('addCertForm').reset();
                showToast('Certification added!');
            }
        });

        function removeCertification(index) {
            if (confirm('Remove this certification?')) {
                workerProfile.certifications.splice(index, 1);
                renderCertifications();
                showToast('Certification removed');
            }
        }

        // Upload Document Modal
        function openUploadModal() {
            document.getElementById('uploadModal').style.display = 'flex';
        }

        function closeUploadModal() {
            document.getElementById('uploadModal').style.display = 'none';
        }

        document.getElementById('uploadForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const docTitle = document.getElementById('docTitle').value;
            const docType = document.getElementById('docType').value;
            if (docTitle) {
                workerProfile.documents.push({
                    name: docTitle,
                    type: docType,
                    date: new Date().toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' })
                });
                renderDocuments();
                closeUploadModal();
                document.getElementById('uploadForm').reset();
                showToast('Document uploaded successfully!');
            }
        });

        function downloadDocument(docName) {
            showToast(`Downloading "${docName}"...`);
        }

        // Close modals on outside click
        window.onclick = function(e) {
            if (e.target === document.getElementById('editPersonalModal')) closeEditModal();
            if (e.target === document.getElementById('addSkillModal')) closeAddSkillModal();
            if (e.target === document.getElementById('addCertModal')) closeAddCertModal();
            if (e.target === document.getElementById('uploadModal')) closeUploadModal();
        };

        // Initialize
        updateStats();
        displayProfileInfo();
        renderSkills();
        renderCertifications();
        renderAchievements();
        renderDocuments();

        // Set attendance
        document.getElementById('attendanceThisMonth').innerHTML = '18/22 days (82%)';
        document.getElementById('totalPresent').innerHTML = '215 days';
        document.getElementById('attendanceFill').style.width = '82%';

        // Set worker session
        if (typeof currentUser !== 'undefined') {
            currentUser.loggedIn = true;
            currentUser.role = 'worker';
            currentUser.name = workerProfile.name;
            if (typeof saveSession === 'function') saveSession();
            if (typeof updateNavigation === 'function') updateNavigation();
        }
    </script>
</body>
</html>