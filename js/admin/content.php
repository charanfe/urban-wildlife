<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Content Management - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .content-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 0.5rem;
        }
        .tab-btn {
            background: none;
            border: none;
            padding: 0.8rem 1.5rem;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            border-radius: 30px;
            transition: 0.3s;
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
        .tab-content {
            display: none;
            animation: fadeIn 0.3s;
        }
        .tab-content.active {
            display: block;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .form-group {
            margin-bottom: 1.2rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #1b5e20;
        }
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #c8e6c9;
            border-radius: 10px;
            font-family: inherit;
        }
        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: #0277bd;
        }
        .image-upload-area {
            border: 2px dashed #c8e6c9;
            border-radius: 12px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: 0.3s;
            background: #f9fff9;
        }
        .image-upload-area:hover {
            border-color: #2e7d32;
            background: #f1f8e9;
        }
        .image-preview {
            margin-top: 1rem;
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .preview-img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 10px;
            border: 2px solid #c8e6c9;
        }
        .banner-item, .notice-item, .faq-item {
            background: #f9fff9;
            border: 1px solid #e0e0e0;
            border-radius: 12px;
            padding: 1rem;
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .banner-preview {
            width: 80px;
            height: 50px;
            object-fit: cover;
            border-radius: 8px;
        }
        .action-btns i {
            margin: 0 5px;
            cursor: pointer;
            font-size: 1.1rem;
        }
        .action-btns i.fa-edit { color: #0277bd; }
        .action-btns i.fa-trash { color: #d32f2f; }
        .success-msg {
            background: #c8e6c9;
            color: #1b5e20;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 1rem;
            display: none;
        }
        .ql-editor {
            min-height: 150px;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        .status-published { background: #c8e6c9; color: #2e7d32; }
        .status-draft { background: #fff3e0; color: #f57c00; }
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
        <h1><i class="fas fa-edit"></i> Content Management</h1>
        <p style="color: #0277bd; margin-bottom: 1.5rem;">Manage website content, banners, notices, FAQs, and policies</p>

        <div id="successMsg" class="success-msg">
            <i class="fas fa-check-circle"></i> Content saved successfully!
        </div>

        <!-- Tabs -->
        <div class="content-tabs">
            <button class="tab-btn active" onclick="switchTab('banners')"><i class="fas fa-images"></i> Banners</button>
            <button class="tab-btn" onclick="switchTab('notices')"><i class="fas fa-bullhorn"></i> Notices</button>
            <button class="tab-btn" onclick="switchTab('faq')"><i class="fas fa-question-circle"></i> FAQs</button>
            <button class="tab-btn" onclick="switchTab('policies')"><i class="fas fa-file-contract"></i> Policies</button>
            <button class="tab-btn" onclick="switchTab('homepage')"><i class="fas fa-home"></i> Homepage Content</button>
        </div>

        <!-- Banners Tab -->
        <div id="bannersTab" class="tab-content active">
            <div class="card">
                <h3><i class="fas fa-images"></i> Hero Banners</h3>
                <p>Manage banners displayed on the homepage</p>
                
                <div class="image-upload-area" onclick="document.getElementById('bannerInput').click()">
                    <i class="fas fa-cloud-upload-alt" style="font-size: 2rem; color: #2e7d32;"></i>
                    <p>Click to upload new banner image</p>
                    <small>Recommended size: 1920x600px</small>
                    <input type="file" id="bannerInput" accept="image/*" style="display: none;" onchange="previewBanner(this)">
                </div>
                
                <div id="bannerPreview" class="image-preview"></div>
                
                <div style="margin-top: 1rem;">
                    <label>Banner Title</label>
                    <input type="text" id="bannerTitle" placeholder="Enter banner title">
                    <label>Banner Subtitle</label>
                    <input type="text" id="bannerSubtitle" placeholder="Enter subtitle">
                    <label>Button Text (Optional)</label>
                    <input type="text" id="bannerBtnText" placeholder="e.g., Learn More">
                    <label>Button Link</label>
                    <input type="text" id="bannerBtnLink" placeholder="/login.php">
                    <button class="btn btn-primary" style="margin-top: 1rem;" onclick="saveBanner()"><i class="fas fa-save"></i> Save Banner</button>
                </div>
            </div>

            <div class="card">
                <h3><i class="fas fa-list"></i> Existing Banners</h3>
                <div id="bannersList"></div>
            </div>
        </div>

        <!-- Notices Tab -->
        <div id="noticesTab" class="tab-content">
            <div class="card">
                <h3><i class="fas fa-plus-circle"></i> Add New Notice</h3>
                <div class="form-group">
                    <label>Notice Title</label>
                    <input type="text" id="noticeTitle" placeholder="Enter notice title">
                </div>
                <div class="form-group">
                    <label>Notice Content</label>
                    <textarea id="noticeContent" rows="3" placeholder="Enter notice details..."></textarea>
                </div>
                <div class="form-group">
                    <label>Priority</label>
                    <select id="noticePriority">
                        <option value="High">🔴 High Priority</option>
                        <option value="Medium">🟡 Medium Priority</option>
                        <option value="Low">🟢 Low Priority</option>
                    </select>
                </div>
                <button class="btn btn-primary" onclick="addNotice()"><i class="fas fa-plus"></i> Publish Notice</button>
            </div>

            <div class="card">
                <h3><i class="fas fa-bell"></i> All Notices</h3>
                <div id="noticesList"></div>
            </div>
        </div>

        <!-- FAQ Tab -->
        <div id="faqTab" class="tab-content">
            <div class="card">
                <h3><i class="fas fa-plus-circle"></i> Add FAQ</h3>
                <div class="form-group">
                    <label>Question</label>
                    <input type="text" id="faqQuestion" placeholder="Enter frequently asked question">
                </div>
                <div class="form-group">
                    <label>Answer</label>
                    <textarea id="faqAnswer" rows="3" placeholder="Enter answer..."></textarea>
                </div>
                <button class="btn btn-primary" onclick="addFaq()"><i class="fas fa-plus"></i> Add FAQ</button>
            </div>

            <div class="card">
                <h3><i class="fas fa-question-circle"></i> FAQ List</h3>
                <div id="faqList"></div>
            </div>
        </div>

        <!-- Policies Tab -->
        <div id="policiesTab" class="tab-content">
            <div class="card">
                <h3><i class="fas fa-file-contract"></i> Terms & Policies</h3>
                
                <div class="form-group">
                    <label>Privacy Policy</label>
                    <textarea id="privacyPolicy" rows="6" placeholder="Enter privacy policy content..."></textarea>
                </div>
                
                <div class="form-group">
                    <label>Terms of Service</label>
                    <textarea id="termsService" rows="6" placeholder="Enter terms of service..."></textarea>
                </div>
                
                <div class="form-group">
                    <label>Refund/Cancellation Policy</label>
                    <textarea id="refundPolicy" rows="4" placeholder="Enter refund policy..."></textarea>
                </div>
                
                <button class="btn btn-primary" onclick="savePolicies()"><i class="fas fa-save"></i> Save All Policies</button>
            </div>
        </div>

        <!-- Homepage Content Tab -->
        <div id="homepageTab" class="tab-content">
            <div class="card">
                <h3><i class="fas fa-home"></i> Homepage Customization</h3>
                
                <div class="form-group">
                    <label>Hero Title</label>
                    <input type="text" id="heroTitle" value="Welcome to Urban Expansion Project" placeholder="Main hero title">
                </div>
                
                <div class="form-group">
                    <label>Hero Subtitle</label>
                    <input type="text" id="heroSubtitle" value="Building Sustainable Cities with Green & Blue Infrastructure" placeholder="Hero subtitle">
                </div>
                
                <div class="form-group">
                    <label>About Section Title</label>
                    <input type="text" id="aboutTitle" value="About Our Project">
                </div>
                
                <div class="form-group">
                    <label>About Section Content</label>
                    <textarea id="aboutContent" rows="4" placeholder="Enter about content...">The Urban Expansion Project aims to create sustainable, livable cities through integrated green corridors and blue infrastructure. Our mission is to balance urban development with environmental conservation.</textarea>
                </div>
                
                <div class="form-group">
                    <label>Footer Text</label>
                    <input type="text" id="footerText" value="© 2025 Urban Expansion Project. Building greener, smarter cities together.">
                </div>
                
                <div class="form-group">
                    <label>Contact Email</label>
                    <input type="email" id="contactEmail" value="info@urbanexpand.com">
                </div>
                
                <div class="form-group">
                    <label>Contact Phone</label>
                    <input type="text" id="contactPhone" value="+91 1800 123 4567">
                </div>
                
                <button class="btn btn-primary" onclick="saveHomepageContent()"><i class="fas fa-save"></i> Save Homepage Content</button>
            </div>
        </div>
    </div>

    <div class="footer">
        <p>&copy; 2025 Urban Expansion Project | Admin Portal</p>
    </div>

    <script src="../js/script.js"></script>
    <script>
        // Data stores
        let banners = [
            { id: 1, image: null, title: "Green Urban Future", subtitle: "Sustainable expansion for tomorrow", btnText: "Learn More", btnLink: "/about.php" }
        ];
        let notices = [
            { id: 1, title: "Community Meeting", content: "Join us on April 25th for the quarterly community meeting.", priority: "High", date: "2025-04-20" }
        ];
        let faqs = [
            { id: 1, question: "How do I apply for a plot?", answer: "You can register on our portal and submit the required documents online." },
            { id: 2, question: "What is the project timeline?", answer: "The project is expected to complete by December 2026." }
        ];

        // Load saved data from localStorage
        function loadContentData() {
            const savedBanners = localStorage.getItem('adminBanners');
            const savedNotices = localStorage.getItem('adminNotices');
            const savedFaqs = localStorage.getItem('adminFaqs');
            const savedPolicies = localStorage.getItem('adminPolicies');
            const savedHomepage = localStorage.getItem('adminHomepage');
            
            if (savedBanners) banners = JSON.parse(savedBanners);
            if (savedNotices) notices = JSON.parse(savedNotices);
            if (savedFaqs) faqs = JSON.parse(savedFaqs);
            
            if (savedPolicies) {
                const policies = JSON.parse(savedPolicies);
                document.getElementById('privacyPolicy').value = policies.privacy || '';
                document.getElementById('termsService').value = policies.terms || '';
                document.getElementById('refundPolicy').value = policies.refund || '';
            }
            
            if (savedHomepage) {
                const hp = JSON.parse(savedHomepage);
                document.getElementById('heroTitle').value = hp.heroTitle || '';
                document.getElementById('heroSubtitle').value = hp.heroSubtitle || '';
                document.getElementById('aboutTitle').value = hp.aboutTitle || '';
                document.getElementById('aboutContent').value = hp.aboutContent || '';
                document.getElementById('footerText').value = hp.footerText || '';
                document.getElementById('contactEmail').value = hp.contactEmail || '';
                document.getElementById('contactPhone').value = hp.contactPhone || '';
            }
            
            renderBanners();
            renderNotices();
            renderFaqs();
        }

        function showSuccess() {
            const msg = document.getElementById('successMsg');
            msg.style.display = 'block';
            setTimeout(() => { msg.style.display = 'none'; }, 2000);
        }

        // Banner functions
        let currentBannerImage = null;

        function previewBanner(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    currentBannerImage = e.target.result;
                    const preview = document.getElementById('bannerPreview');
                    preview.innerHTML = `<img src="${e.target.result}" class="preview-img" style="width:100%; max-height:200px; object-fit:cover; border-radius:10px;">`;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function saveBanner() {
            const newBanner = {
                id: banners.length + 1,
                image: currentBannerImage,
                title: document.getElementById('bannerTitle').value,
                subtitle: document.getElementById('bannerSubtitle').value,
                btnText: document.getElementById('bannerBtnText').value,
                btnLink: document.getElementById('bannerBtnLink').value
            };
            if (newBanner.title) {
                banners.unshift(newBanner);
                localStorage.setItem('adminBanners', JSON.stringify(banners));
                renderBanners();
                showSuccess();
                // Clear form
                document.getElementById('bannerTitle').value = '';
                document.getElementById('bannerSubtitle').value = '';
                document.getElementById('bannerBtnText').value = '';
                document.getElementById('bannerBtnLink').value = '';
                document.getElementById('bannerPreview').innerHTML = '';
                currentBannerImage = null;
            } else {
                alert('Please enter banner title');
            }
        }

        function renderBanners() {
            const container = document.getElementById('bannersList');
            if (!container) return;
            container.innerHTML = '';
            banners.forEach(b => {
                container.innerHTML += `
                    <div class="banner-item">
                        <div style="display: flex; align-items: center; gap: 1rem; flex:1;">
                            ${b.image ? `<img src="${b.image}" class="banner-preview">` : '<div style="width:80px;height:50px;background:#e0e0e0;border-radius:8px;"></div>'}
                            <div>
                                <strong>${b.title || 'Untitled'}</strong><br>
                                <small>${b.subtitle || ''}</small>
                            </div>
                        </div>
                        <div class="action-btns">
                            <i class="fas fa-trash" onclick="deleteBanner(${b.id})"></i>
                        </div>
                    </div>
                `;
            });
        }

        function deleteBanner(id) {
            banners = banners.filter(b => b.id !== id);
            localStorage.setItem('adminBanners', JSON.stringify(banners));
            renderBanners();
            showSuccess();
        }

        // Notice functions
        function addNotice() {
            const title = document.getElementById('noticeTitle').value;
            const content = document.getElementById('noticeContent').value;
            const priority = document.getElementById('noticePriority').value;
            
            if (title && content) {
                const newNotice = {
                    id: notices.length + 1,
                    title: title,
                    content: content,
                    priority: priority,
                    date: new Date().toLocaleDateString()
                };
                notices.unshift(newNotice);
                localStorage.setItem('adminNotices', JSON.stringify(notices));
                renderNotices();
                showSuccess();
                document.getElementById('noticeTitle').value = '';
                document.getElementById('noticeContent').value = '';
            } else {
                alert('Please fill all fields');
            }
        }

        function renderNotices() {
            const container = document.getElementById('noticesList');
            if (!container) return;
            container.innerHTML = '';
            notices.forEach(n => {
                const priorityColor = n.priority === 'High' ? '#d32f2f' : (n.priority === 'Medium' ? '#f57c00' : '#2e7d32');
                container.innerHTML += `
                    <div class="notice-item">
                        <div style="flex:1;">
                            <strong style="color: ${priorityColor};">[${n.priority}]</strong>
                            <strong> ${n.title}</strong>
                            <p style="margin: 5px 0; font-size: 0.85rem;">${n.content}</p>
                            <small style="color: #999;">Posted: ${n.date}</small>
                        </div>
                        <div class="action-btns">
                            <i class="fas fa-trash" onclick="deleteNotice(${n.id})"></i>
                        </div>
                    </div>
                `;
            });
        }

        function deleteNotice(id) {
            notices = notices.filter(n => n.id !== id);
            localStorage.setItem('adminNotices', JSON.stringify(notices));
            renderNotices();
            showSuccess();
        }

        // FAQ functions
        function addFaq() {
            const question = document.getElementById('faqQuestion').value;
            const answer = document.getElementById('faqAnswer').value;
            
            if (question && answer) {
                const newFaq = {
                    id: faqs.length + 1,
                    question: question,
                    answer: answer
                };
                faqs.push(newFaq);
                localStorage.setItem('adminFaqs', JSON.stringify(faqs));
                renderFaqs();
                showSuccess();
                document.getElementById('faqQuestion').value = '';
                document.getElementById('faqAnswer').value = '';
            } else {
                alert('Please fill both fields');
            }
        }

        function renderFaqs() {
            const container = document.getElementById('faqList');
            if (!container) return;
            container.innerHTML = '';
            faqs.forEach(f => {
                container.innerHTML += `
                    <div class="faq-item">
                        <div style="flex:1;">
                            <strong><i class="fas fa-question-circle" style="color:#0277bd;"></i> ${f.question}</strong>
                            <p style="margin: 5px 0; font-size: 0.85rem; color: #555;">${f.answer}</p>
                        </div>
                        <div class="action-btns">
                            <i class="fas fa-edit" onclick="editFaq(${f.id})"></i>
                            <i class="fas fa-trash" onclick="deleteFaq(${f.id})"></i>
                        </div>
                    </div>
                `;
            });
        }

        function editFaq(id) {
            const faq = faqs.find(f => f.id === id);
            if (faq) {
                document.getElementById('faqQuestion').value = faq.question;
                document.getElementById('faqAnswer').value = faq.answer;
                deleteFaq(id);
            }
        }

        function deleteFaq(id) {
            faqs = faqs.filter(f => f.id !== id);
            localStorage.setItem('adminFaqs', JSON.stringify(faqs));
            renderFaqs();
            showSuccess();
        }

        // Policies functions
        function savePolicies() {
            const policies = {
                privacy: document.getElementById('privacyPolicy').value,
                terms: document.getElementById('termsService').value,
                refund: document.getElementById('refundPolicy').value
            };
            localStorage.setItem('adminPolicies', JSON.stringify(policies));
            showSuccess();
        }

        // Homepage functions
        function saveHomepageContent() {
            const homepage = {
                heroTitle: document.getElementById('heroTitle').value,
                heroSubtitle: document.getElementById('heroSubtitle').value,
                aboutTitle: document.getElementById('aboutTitle').value,
                aboutContent: document.getElementById('aboutContent').value,
                footerText: document.getElementById('footerText').value,
                contactEmail: document.getElementById('contactEmail').value,
                contactPhone: document.getElementById('contactPhone').value
            };
            localStorage.setItem('adminHomepage', JSON.stringify(homepage));
            showSuccess();
        }

        // Tab switching
        function switchTab(tabName) {
            const tabs = ['banners', 'notices', 'faq', 'policies', 'homepage'];
            tabs.forEach(t => {
                const tabContent = document.getElementById(`${t}Tab`);
                const tabBtn = document.querySelector(`.tab-btn:has(i.fa-${t === 'faq' ? 'question' : (t === 'homepage' ? 'home' : (t === 'banners' ? 'images' : (t === 'notices' ? 'bullhorn' : 'file-contract')))}`);
                if (tabContent) tabContent.classList.remove('active');
            });
            
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.getElementById(`${tabName}Tab`).classList.add('active');
            event.target.classList.add('active');
        }

        // Initialize
        document.addEventListener('DOMContentLoaded', function() {
            loadContentData();
            if (typeof currentUser !== 'undefined') {
                currentUser.loggedIn = true;
                currentUser.role = 'admin';
                if (typeof saveSession === 'function') saveSession();
                if (typeof updateNavigation === 'function') updateNavigation();
            }
        });
    </script>
</body>
</html>