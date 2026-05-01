<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Documents - Worker Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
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

        /* Upload Area */
        .upload-area {
            background: white;
            border-radius: 20px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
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
        .form-group {
            margin-bottom: 1rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #1b5e20;
        }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #c8e6c9;
            border-radius: 10px;
            font-family: inherit;
        }
        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: #0277bd;
        }

        /* Drag & Drop Area */
        .drop-zone {
            border: 2px dashed #c8e6c9;
            border-radius: 16px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            background: #f9fff9;
            margin-bottom: 1rem;
        }
        .drop-zone:hover {
            border-color: #2e7d32;
            background: #f1f8e9;
        }
        .drop-zone.drag-over {
            border-color: #2e7d32;
            background: #e8f5e9;
        }
        .drop-zone i {
            font-size: 3rem;
            color: #2e7d32;
            margin-bottom: 0.5rem;
        }
        .file-preview {
            margin-top: 1rem;
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }
        .file-tag {
            background: #e8f5e9;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .file-tag i {
            cursor: pointer;
            color: #d32f2f;
        }

        /* File Cards */
        .file-card {
            background: white;
            border-radius: 16px;
            padding: 1rem;
            margin-bottom: 0.8rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            border-left: 4px solid #0277bd;
        }
        .file-info {
            flex: 1;
        }
        .file-name {
            font-weight: 600;
            color: #1b5e20;
            margin-bottom: 0.3rem;
        }
        .file-meta {
            font-size: 0.7rem;
            color: #999;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }
        .file-actions {
            display: flex;
            gap: 0.8rem;
        }
        .file-actions i {
            cursor: pointer;
            font-size: 1.1rem;
        }
        .file-actions .fa-download { color: #2e7d32; }
        .file-actions .fa-eye { color: #0277bd; }
        .file-actions .fa-trash { color: #d32f2f; }

        /* Category Tabs */
        .category-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            border-bottom: 2px solid #e8f5e9;
            padding-bottom: 0.5rem;
        }
        .tab-btn {
            background: none;
            border: none;
            padding: 0.6rem 1.2rem;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            border-radius: 30px;
            transition: all 0.2s;
            color: #666;
        }
        .tab-btn.active {
            background: #2e7d32;
            color: white;
        }
        .tab-btn:hover:not(.active) {
            background: #e8f5e9;
            color: #2e7d32;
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
            margin-bottom: 1rem;
        }
        .modal-content .success-icon { color: #2e7d32; }
        .modal-content .error-icon { color: #d32f2f; }
        .modal-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
            justify-content: center;
        }
        .btn-modal {
            padding: 8px 20px;
            border: none;
            border-radius: 30px;
            cursor: pointer;
            font-weight: 600;
        }
        .btn-primary {
            background: #2e7d32;
            color: white;
        }
        .btn-secondary {
            background: #e0e0e0;
            color: #333;
        }

        /* Toast */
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
        .toast.error {
            background: #d32f2f;
        }
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }

        .empty-state {
            text-align: center;
            padding: 2rem;
            color: #999;
        }
        .progress-bar {
            background: #e0e0e0;
            border-radius: 10px;
            height: 4px;
            margin-top: 5px;
            width: 100%;
        }
        .progress-fill {
            background: #2e7d32;
            height: 100%;
            border-radius: 10px;
            width: 0%;
            transition: width 0.3s;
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
        <h1><i class="fas fa-cloud-upload-alt"></i> Upload Documents</h1>
        <p style="color: #0277bd; margin-bottom: 1.5rem;">Upload site photos, progress reports, and project documents</p>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <i class="fas fa-file-alt"></i>
                <div class="stat-number" id="totalFiles">0</div>
                <div class="stat-label">Total Files</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-camera"></i>
                <div class="stat-number" id="photoCount">0</div>
                <div class="stat-label">Photos</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-file-pdf"></i>
                <div class="stat-number" id="reportCount">0</div>
                <div class="stat-label">Reports</div>
            </div>
            <div class="stat-card">
                <i class="fas fa-database"></i>
                <div class="stat-number" id="totalSize">0</div>
                <div class="stat-label">Total Size (MB)</div>
            </div>
        </div>

        <!-- Upload Area -->
        <div class="upload-area">
            <div class="section-title">
                <i class="fas fa-plus-circle"></i> Upload New File
            </div>
            
            <div class="form-group">
                <label><i class="fas fa-tag"></i> Select Category</label>
                <select id="fileCategory">
                    <option value="photo">📸 Site Photo</option>
                    <option value="report">📄 Progress Report</option>
                    <option value="document">📑 Project Document</option>
                    <option value="drawing">📐 Technical Drawing</option>
                </select>
            </div>

            <div class="form-group">
                <label><i class="fas fa-heading"></i> File Title</label>
                <input type="text" id="fileTitle" placeholder="e.g., Foundation Inspection - Sector B">
            </div>

            <div class="form-group">
                <label><i class="fas fa-align-left"></i> Description (Optional)</label>
                <textarea id="fileDesc" rows="2" placeholder="Add a brief description..."></textarea>
            </div>

            <!-- Drag & Drop Area -->
            <div class="drop-zone" id="dropZone" onclick="document.getElementById('fileInput').click()">
                <i class="fas fa-cloud-upload-alt"></i>
                <p>Drag & drop files here or click to browse</p>
                <small>Supported: JPG, PNG, PDF, DOC, XLS (Max 10MB)</small>
                <input type="file" id="fileInput" style="display: none;" accept=".jpg,.jpeg,.png,.pdf,.doc,.docx,.xls,.xlsx" onchange="handleFileSelect(this)">
            </div>

            <div id="selectedFilePreview" class="file-preview"></div>

            <button class="btn-submit" onclick="uploadFile()" style="width: 100%; padding: 12px; background: #2e7d32; color: white; border: none; border-radius: 30px; font-weight: 600; cursor: pointer;">
                <i class="fas fa-cloud-upload-alt"></i> Upload File
            </button>
        </div>

        <!-- File Library -->
        <div class="upload-area">
            <div class="section-title">
                <i class="fas fa-folder-open"></i> My Uploads
            </div>

            <!-- Category Tabs -->
            <div class="category-tabs">
                <button class="tab-btn active" onclick="filterFiles('all')">All Files</button>
                <button class="tab-btn" onclick="filterFiles('photo')">📸 Photos</button>
                <button class="tab-btn" onclick="filterFiles('report')">📄 Reports</button>
                <button class="tab-btn" onclick="filterFiles('document')">📑 Documents</button>
                <button class="tab-btn" onclick="filterFiles('drawing')">📐 Drawings</button>
            </div>

            <!-- Files List -->
            <div id="filesList"></div>
        </div>
    </div>

    <!-- Success Modal -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <i class="fas fa-check-circle success-icon"></i>
            <h3>Upload Successful!</h3>
            <p id="successMessage">Your file has been uploaded successfully.</p>
            <div class="modal-buttons">
                <button class="btn-modal btn-primary" onclick="closeSuccessModal()">OK</button>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="modal">
        <div class="modal-content">
            <i class="fas fa-exclamation-triangle" style="color: #f57c00;"></i>
            <h3>Delete File?</h3>
            <p>Are you sure you want to delete this file? This action cannot be undone.</p>
            <div class="modal-buttons">
                <button class="btn-modal btn-primary" onclick="confirmDelete()">Yes, Delete</button>
                <button class="btn-modal btn-secondary" onclick="closeDeleteModal()">Cancel</button>
            </div>
        </div>
    </div>

    <!-- Preview Modal -->
    <div id="previewModal" class="modal">
        <div class="modal-content" style="max-width: 600px;">
            <i class="fas fa-file-alt" style="color: #2e7d32;"></i>
            <h3 id="previewTitle">File Preview</h3>
            <div id="previewContent"></div>
            <div class="modal-buttons">
                <button class="btn-modal btn-secondary" onclick="closePreviewModal()">Close</button>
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
        // Mock uploaded files data
        let uploadedFiles = [
            {
                id: 1,
                name: "Sector_B_Foundation_Inspection.jpg",
                title: "Foundation Inspection - Sector B",
                category: "photo",
                size: 2.4,
                date: "2025-04-10",
                description: "Initial foundation inspection completed. All parameters satisfactory.",
                downloads: 5
            },
            {
                id: 2,
                name: "Progress_Report_March.pdf",
                title: "March 2025 Progress Report",
                category: "report",
                size: 1.8,
                date: "2025-04-01",
                description: "Monthly progress report detailing completed tasks and upcoming milestones.",
                downloads: 12
            },
            {
                id: 3,
                name: "Pipeline_Blueprint.pdf",
                title: "Water Pipeline Technical Drawing",
                category: "drawing",
                size: 3.2,
                date: "2025-03-28",
                description: "Detailed blueprint for Sector C water pipeline installation.",
                downloads: 8
            },
            {
                id: 4,
                name: "Site_Photo_Day1.jpg",
                title: "Site Photo - Day 1",
                category: "photo",
                size: 1.5,
                date: "2025-04-05",
                description: "Site preparation work in progress at Sector B.",
                downloads: 3
            },
            {
                id: 5,
                name: "Material_Invoice.xlsx",
                title: "Material Procurement Invoice",
                category: "document",
                size: 0.8,
                date: "2025-04-12",
                description: "Invoice for construction materials received.",
                downloads: 2
            }
        ];

        let currentFilter = "all";
        let fileToDelete = null;
        let selectedFile = null;

        // Calculate statistics
        function calculateStats() {
            const total = uploadedFiles.length;
            const photos = uploadedFiles.filter(f => f.category === "photo").length;
            const reports = uploadedFiles.filter(f => f.category === "report").length;
            const totalSize = uploadedFiles.reduce((sum, f) => sum + f.size, 0);
            
            document.getElementById('totalFiles').textContent = total;
            document.getElementById('photoCount').textContent = photos;
            document.getElementById('reportCount').textContent = reports;
            document.getElementById('totalSize').textContent = totalSize.toFixed(1);
        }

        // Render files list
        function renderFiles() {
            const container = document.getElementById('filesList');
            let filteredFiles = uploadedFiles;
            
            if (currentFilter !== "all") {
                filteredFiles = uploadedFiles.filter(f => f.category === currentFilter);
            }
            
            if (filteredFiles.length === 0) {
                container.innerHTML = '<div class="empty-state"><i class="fas fa-folder-open"></i><p>No files found in this category.</p></div>';
                return;
            }
            
            container.innerHTML = '';
            filteredFiles.forEach(file => {
                const categoryIcon = file.category === 'photo' ? 'fa-camera' : 
                                    (file.category === 'report' ? 'fa-file-alt' : 
                                    (file.category === 'drawing' ? 'fa-drafting-compass' : 'fa-file'));
                const color = file.category === 'photo' ? '#2e7d32' : 
                             (file.category === 'report' ? '#0277bd' : '#f57c00');
                
                container.innerHTML += `
                    <div class="file-card">
                        <div class="file-info">
                            <div class="file-name">
                                <i class="fas ${categoryIcon}" style="color: ${color};"></i> ${file.title}
                            </div>
                            <div class="file-meta">
                                <span><i class="fas fa-file"></i> ${file.name}</span>
                                <span><i class="fas fa-database"></i> ${file.size} MB</span>
                                <span><i class="fas fa-calendar"></i> ${file.date}</span>
                                <span><i class="fas fa-download"></i> ${file.downloads} downloads</span>
                            </div>
                            ${file.description ? `<div class="file-meta"><i class="fas fa-comment"></i> ${file.description}</div>` : ''}
                        </div>
                        <div class="file-actions">
                            <i class="fas fa-download" onclick="downloadFile(${file.id})" title="Download"></i>
                            <i class="fas fa-eye" onclick="previewFile(${file.id})" title="Preview"></i>
                            <i class="fas fa-trash" onclick="openDeleteModal(${file.id})" title="Delete"></i>
                        </div>
                    </div>
                `;
            });
        }

        // Filter files by category
        function filterFiles(category) {
            currentFilter = category;
            renderFiles();
            
            // Update active tab styling
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            event.target.classList.add('active');
        }

        // Handle file selection
        function handleFileSelect(input) {
            if (input.files && input.files[0]) {
                selectedFile = input.files[0];
                const preview = document.getElementById('selectedFilePreview');
                const fileSize = (selectedFile.size / (1024 * 1024)).toFixed(2);
                
                preview.innerHTML = `
                    <div class="file-tag">
                        <i class="fas fa-file"></i> ${selectedFile.name}
                        <span style="font-size:0.7rem; color:#666;">(${fileSize} MB)</span>
                        <i class="fas fa-times-circle" onclick="clearSelectedFile()"></i>
                    </div>
                `;
            }
        }

        // Drag and drop functionality
        const dropZone = document.getElementById('dropZone');
        
        dropZone.addEventListener('dragover', (e) => {
            e.preventDefault();
            dropZone.classList.add('drag-over');
        });
        
        dropZone.addEventListener('dragleave', () => {
            dropZone.classList.remove('drag-over');
        });
        
        dropZone.addEventListener('drop', (e) => {
            e.preventDefault();
            dropZone.classList.remove('drag-over');
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                document.getElementById('fileInput').files = files;
                handleFileSelect(document.getElementById('fileInput'));
            }
        });

        function clearSelectedFile() {
            selectedFile = null;
            document.getElementById('fileInput').value = '';
            document.getElementById('selectedFilePreview').innerHTML = '';
        }

        // Upload file
        function uploadFile() {
            const category = document.getElementById('fileCategory').value;
            const title = document.getElementById('fileTitle').value;
            const description = document.getElementById('fileDesc').value;
            
            if (!selectedFile) {
                showToast('Please select a file to upload', 'error');
                return;
            }
            
            if (!title) {
                showToast('Please enter a file title', 'error');
                return;
            }
            
            // Simulate upload progress
            const newFile = {
                id: uploadedFiles.length + 1,
                name: selectedFile.name,
                title: title,
                category: category,
                size: (selectedFile.size / (1024 * 1024)).toFixed(1),
                date: new Date().toISOString().split('T')[0],
                description: description,
                downloads: 0
            };
            
            uploadedFiles.unshift(newFile);
            calculateStats();
            renderFiles();
            
            // Show success modal
            document.getElementById('successMessage').textContent = `File "${title}" uploaded successfully!`;
            document.getElementById('successModal').style.display = 'flex';
            
            // Reset form
            clearSelectedFile();
            document.getElementById('fileTitle').value = '';
            document.getElementById('fileDesc').value = '';
        }

        // Download file
        function downloadFile(id) {
            const file = uploadedFiles.find(f => f.id === id);
            if (file) {
                file.downloads++;
                calculateStats();
                renderFiles();
                showToast(`Downloading "${file.title}"...`);
            }
        }

        // Preview file
        function previewFile(id) {
            const file = uploadedFiles.find(f => f.id === id);
            if (file) {
                document.getElementById('previewTitle').innerHTML = `<i class="fas fa-file-alt"></i> ${file.title}`;
                const categoryIcon = file.category === 'photo' ? 'fa-camera' : 
                                    (file.category === 'report' ? 'fa-file-alt' : 
                                    (file.category === 'drawing' ? 'fa-drafting-compass' : 'fa-file'));
                
                let previewHtml = `
                    <div style="text-align: left; margin-top: 1rem;">
                        <p><strong><i class="fas fa-tag"></i> Category:</strong> ${file.category}</p>
                        <p><strong><i class="fas fa-file"></i> File Name:</strong> ${file.name}</p>
                        <p><strong><i class="fas fa-database"></i> Size:</strong> ${file.size} MB</p>
                        <p><strong><i class="fas fa-calendar"></i> Uploaded:</strong> ${file.date}</p>
                        <p><strong><i class="fas fa-download"></i> Downloads:</strong> ${file.downloads}</p>
                        ${file.description ? `<p><strong><i class="fas fa-comment"></i> Description:</strong><br>${file.description}</p>` : ''}
                    </div>
                `;
                
                if (file.category === 'photo') {
                    previewHtml += `<div style="text-align: center; margin-top: 1rem; background: #f5f5f5; padding: 1rem; border-radius: 12px;">
                        <i class="fas fa-image" style="font-size: 4rem; color: #2e7d32;"></i>
                        <p><small>Image preview not available in demo</small></p>
                    </div>`;
                } else if (file.category === 'report') {
                    previewHtml += `<div style="text-align: center; margin-top: 1rem; background: #f5f5f5; padding: 1rem; border-radius: 12px;">
                        <i class="fas fa-file-pdf" style="font-size: 4rem; color: #d32f2f;"></i>
                        <p><small>PDF preview not available in demo</small></p>
                    </div>`;
                }
                
                document.getElementById('previewContent').innerHTML = previewHtml;
                document.getElementById('previewModal').style.display = 'flex';
            }
        }

        // Delete file
        function openDeleteModal(id) {
            fileToDelete = id;
            document.getElementById('deleteModal').style.display = 'flex';
        }

        function closeDeleteModal() {
            fileToDelete = null;
            document.getElementById('deleteModal').style.display = 'none';
        }

        function confirmDelete() {
            if (fileToDelete) {
                uploadedFiles = uploadedFiles.filter(f => f.id !== fileToDelete);
                calculateStats();
                renderFiles();
                showToast('File deleted successfully');
                closeDeleteModal();
            }
        }

        function closeSuccessModal() {
            document.getElementById('successModal').style.display = 'none';
        }

        function closePreviewModal() {
            document.getElementById('previewModal').style.display = 'none';
        }

        // Show toast notification
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            const toastMsg = document.getElementById('toastMsg');
            toastMsg.textContent = message;
            toast.classList.remove('error');
            if (type === 'error') {
                toast.classList.add('error');
            }
            toast.style.display = 'block';
            setTimeout(() => {
                toast.style.display = 'none';
            }, 2500);
        }

        // Close modals on outside click
        window.onclick = function(e) {
            if (e.target === document.getElementById('successModal')) closeSuccessModal();
            if (e.target === document.getElementById('deleteModal')) closeDeleteModal();
            if (e.target === document.getElementById('previewModal')) closePreviewModal();
        };

        // Initialize
        calculateStats();
        renderFiles();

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