<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>WhatsApp API Fariz</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            /* Pastel Color Scheme 60-30-10 */
            --primary: #FDF6EC;      /* 60% - Cream background */
            --secondary: #A8D5BA;    /* 30% - Mint green */
            --accent: #FFAB91;       /* 10% - Coral */
            --text-dark: #2D3436;
            --text-light: #636E72;
            --white: #FFFFFF;
            --shadow: rgba(0, 0, 0, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--primary);
            min-height: 100vh;
            color: var(--text-dark);
        }

        /* Header */
        .header {
            background: var(--white);
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px var(--shadow);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .logo-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, var(--secondary), #7BC89B);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
        }

        .logo h1 {
            font-size: 1.25rem;
            font-weight: 600;
        }

        /* Main Container */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
        }

        /* Cards Grid */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background: var(--white);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 20px var(--shadow);
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px var(--shadow);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        /* Status Badge */
        .badge {
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .badge-connected {
            background: rgba(168, 213, 186, 0.3);
            color: #2E7D4A;
        }

        .badge-waiting {
            background: rgba(255, 171, 145, 0.3);
            color: #D84315;
        }

        .badge-disconnected {
            background: rgba(189, 189, 189, 0.3);
            color: #616161;
        }

        /* Buttons */
        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--secondary), #7BC89B);
            color: var(--white);
        }

        .btn-primary:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 15px rgba(168, 213, 186, 0.4);
        }

        .btn-accent {
            background: linear-gradient(135deg, var(--accent), #FF8A65);
            color: var(--white);
        }

        .btn-accent:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 15px rgba(255, 171, 145, 0.4);
        }

        .btn-outline {
            background: transparent;
            border: 2px solid var(--secondary);
            color: var(--text-dark);
        }

        .btn-outline:hover {
            background: var(--secondary);
            color: var(--white);
        }

        .btn-danger {
            background: #FF6B6B;
            color: white;
        }

        /* Form Inputs */
        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--text-light);
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid #E8E8E8;
            border-radius: 12px;
            font-size: 0.95rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--secondary);
            box-shadow: 0 0 0 3px rgba(168, 213, 186, 0.2);
        }

        textarea.form-input {
            resize: vertical;
            min-height: 100px;
        }

        /* QR Code Container */
        .qr-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 2rem;
            background: linear-gradient(135deg, #F8F9FA, #FFFFFF);
            border-radius: 16px;
            border: 2px dashed #E0E0E0;
        }

        .qr-container img {
            max-width: 200px;
            border-radius: 12px;
        }

        .qr-placeholder {
            width: 200px;
            height: 200px;
            background: #F0F0F0;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-light);
            font-size: 0.9rem;
        }

        /* Session List */
        .session-list {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .session-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            background: var(--primary);
            border-radius: 12px;
            transition: background 0.2s;
        }

        .session-item:hover {
            background: #F5EDD9;
        }

        .session-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .session-avatar {
            width: 42px;
            height: 42px;
            background: var(--secondary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .session-name {
            font-weight: 500;
        }

        .session-id {
            font-size: 0.8rem;
            color: var(--text-light);
        }

        /* Modal */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 1rem;
        }

        .modal-overlay.active {
            display: flex;
        }

        .modal {
            background: var(--white);
            border-radius: 20px;
            padding: 2rem;
            max-width: 450px;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .modal-title {
            font-size: 1.25rem;
            font-weight: 600;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-light);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: var(--text-light);
        }

        .empty-state-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        /* Toast Notification */
        .toast {
            position: fixed;
            bottom: 2rem;
            right: 2rem;
            background: var(--text-dark);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 12px;
            display: none;
            animation: slideIn 0.3s ease;
            z-index: 2000;
        }

        .toast.success {
            background: #4CAF50;
        }

        .toast.error {
            background: #F44336;
        }

        .toast.show {
            display: block;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }

            .header {
                padding: 1rem;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 1.25rem;
            }
        }

        /* Loading Spinner */
        .spinner {
            width: 40px;
            height: 40px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid var(--secondary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <div class="logo">
                <div class="logo-icon">📱</div>
                <h1>WhatsApp API By Fariz</h1>
            </div>
            <button class="btn btn-primary" onclick="openNewSessionModal()">
                + Tambah Session
            </button>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container">
        <div class="grid">
            <!-- Sessions Card -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">📋 Daftar Session</h2>
                    <button class="btn btn-outline" onclick="refreshSessions()">🔄 Refresh</button>
                </div>
                <div id="session-list" class="session-list">
                    <div class="empty-state">
                        <div class="empty-state-icon">📭</div>
                        <p>Belum ada session aktif</p>
                    </div>
                </div>
            </div>

            <!-- Send Message Card -->
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title">✉️ Kirim Pesan</h2>
                </div>
                <form id="send-form">
                    <div class="form-group">
                        <label class="form-label">Session</label>
                        <select id="session-select" class="form-input" required>
                            <option value="">Pilih session...</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nomor Tujuan</label>
                        <input type="text" id="phone-number" class="form-input" placeholder="628xxxxxxxxxx" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Pesan / Caption</label>
                        <textarea id="message-text" class="form-input" placeholder="Tulis pesan..."></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">📎 Lampiran (Opsional)</label>
                        <input type="file" id="media-file" class="form-input" accept="image/*,video/*,application/pdf,.doc,.docx" onchange="previewFile(this)">
                        <div id="file-preview" style="margin-top: 0.5rem; display: none;">
                            <div style="display: flex; align-items: center; gap: 0.5rem; padding: 0.5rem; background: var(--primary); border-radius: 8px;">
                                <span id="file-name" style="font-size: 0.85rem; color: var(--text-light);"></span>
                                <button type="button" onclick="clearFile()" style="background: none; border: none; cursor: pointer; color: #FF6B6B;">✕</button>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-accent" style="width: 100%;">
                        🚀 Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </main>

    <!-- New Session Modal -->
    <div id="new-session-modal" class="modal-overlay">
        <div class="modal">
            <div class="modal-header">
                <h3 class="modal-title">Tambah Session Baru</h3>
                <button class="modal-close" onclick="closeModal('new-session-modal')">&times;</button>
            </div>
            <div id="qr-section" class="qr-container">
                <div class="qr-placeholder">
                    <span>Loading...</span>
                </div>
                <p style="margin-top: 1rem; color: var(--text-light); text-align: center;">
                    Scan QR Code dengan WhatsApp
                </p>
            </div>
            <div id="qr-status" style="text-align: center; margin-top: 1rem;">
                <span class="badge badge-waiting">Menunggu scan...</span>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="toast"></div>

    <script>
        const API_URL = 'http://localhost:3001';
        let currentSessionId = null;
        let qrPollInterval = null;

        // Show toast notification
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = `toast show ${type}`;
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Refresh session list
        async function refreshSessions() {
            try {
                const response = await fetch(`${API_URL}/sessions`);
                const data = await response.json();
                
                const listEl = document.getElementById('session-list');
                const selectEl = document.getElementById('session-select');
                
                if (data.sessions.length === 0) {
                    listEl.innerHTML = `
                        <div class="empty-state">
                            <div class="empty-state-icon">📭</div>
                            <p>Belum ada session aktif</p>
                        </div>
                    `;
                    selectEl.innerHTML = '<option value="">Pilih session...</option>';
                    return;
                }

                listEl.innerHTML = data.sessions.map(session => `
                    <div class="session-item">
                        <div class="session-info">
                            <div class="session-avatar">${session.info?.pushname?.[0]?.toUpperCase() || '?'}</div>
                            <div>
                                <div class="session-name">${session.info?.pushname || 'Unknown'}</div>
                                <div class="session-id">${session.id.substring(0, 8)}...</div>
                            </div>
                        </div>
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <span class="badge ${session.status === 'connected' ? 'badge-connected' : 'badge-waiting'}">
                                ${session.status}
                            </span>
                            <button class="btn btn-danger" style="padding: 0.5rem;" onclick="deleteSession('${session.id}')">🗑️</button>
                        </div>
                    </div>
                `).join('');

                selectEl.innerHTML = '<option value="">Pilih session...</option>' + 
                    data.sessions
                        .filter(s => s.status === 'connected')
                        .map(s => `<option value="${s.id}">${s.info?.pushname || s.id.substring(0, 8)}</option>`)
                        .join('');

            } catch (error) {
                console.error('Error fetching sessions:', error);
                showToast('Gagal memuat session. Pastikan server berjalan.', 'error');
            }
        }

        // Open new session modal
        async function openNewSessionModal() {
            document.getElementById('new-session-modal').classList.add('active');
            
            try {
                // Create new session
                const response = await fetch(`${API_URL}/session/start`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' }
                });
                const data = await response.json();
                currentSessionId = data.sessionId;
                
                // Start polling for QR
                pollForQR();
                
            } catch (error) {
                showToast('Gagal membuat session', 'error');
                closeModal('new-session-modal');
            }
        }

        // Poll for QR code
        async function pollForQR() {
            if (qrPollInterval) clearInterval(qrPollInterval);
            
            qrPollInterval = setInterval(async () => {
                try {
                    const response = await fetch(`${API_URL}/session/qr/${currentSessionId}`);
                    const data = await response.json();
                    
                    const qrSection = document.getElementById('qr-section');
                    const statusEl = document.getElementById('qr-status');
                    
                    if (data.sessionStatus === 'connected') {
                        clearInterval(qrPollInterval);
                        showToast('WhatsApp berhasil terhubung! 🎉');
                        closeModal('new-session-modal');
                        refreshSessions();
                        return;
                    }
                    
                    if (data.qr) {
                        qrSection.innerHTML = `
                            <img src="${data.qr}" alt="QR Code">
                            <p style="margin-top: 1rem; color: var(--text-light); text-align: center;">
                                Scan QR Code dengan WhatsApp
                            </p>
                        `;
                        statusEl.innerHTML = '<span class="badge badge-waiting">Menunggu scan...</span>';
                    } else {
                        qrSection.innerHTML = `
                            <div class="spinner"></div>
                            <p style="margin-top: 1rem; color: var(--text-light);">Generating QR Code...</p>
                        `;
                    }
                    
                } catch (error) {
                    console.error('QR poll error:', error);
                }
            }, 2000);
        }

        // Close modal
        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('active');
            if (qrPollInterval) {
                clearInterval(qrPollInterval);
                qrPollInterval = null;
            }
        }

        // Delete session
        async function deleteSession(sessionId) {
            if (!confirm('Yakin ingin menghapus session ini?')) return;
            
            try {
                await fetch(`${API_URL}/session/${sessionId}`, { method: 'DELETE' });
                showToast('Session berhasil dihapus');
                refreshSessions();
            } catch (error) {
                showToast('Gagal menghapus session', 'error');
            }
        }

        // File preview
        function previewFile(input) {
            const preview = document.getElementById('file-preview');
            const fileName = document.getElementById('file-name');
            if (input.files && input.files[0]) {
                fileName.textContent = input.files[0].name;
                preview.style.display = 'block';
            }
        }

        // Clear file
        function clearFile() {
            document.getElementById('media-file').value = '';
            document.getElementById('file-preview').style.display = 'none';
        }

        // Send message (with optional media)
        document.getElementById('send-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            
            const sessionId = document.getElementById('session-select').value;
            const number = document.getElementById('phone-number').value;
            const message = document.getElementById('message-text').value;
            const fileInput = document.getElementById('media-file');
            const hasFile = fileInput.files && fileInput.files[0];
            
            if (!sessionId) {
                showToast('Pilih session terlebih dahulu', 'error');
                return;
            }

            if (!hasFile && !message) {
                showToast('Masukkan pesan atau pilih file', 'error');
                return;
            }
            
            try {
                let response, data;

                if (hasFile) {
                    // Send with media
                    const formData = new FormData();
                    formData.append('number', number);
                    formData.append('caption', message);
                    formData.append('media', fileInput.files[0]);

                    response = await fetch(`${API_URL}/send-media/${sessionId}`, {
                        method: 'POST',
                        body: formData
                    });
                } else {
                    // Send text only
                    response = await fetch(`${API_URL}/send-message/${sessionId}`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ number, message })
                    });
                }
                
                data = await response.json();
                
                if (data.status) {
                    showToast(hasFile ? 'Media berhasil dikirim! 📷' : 'Pesan berhasil dikirim! ✅');
                    document.getElementById('message-text').value = '';
                    clearFile();
                } else {
                    showToast(data.message || 'Gagal mengirim', 'error');
                }
            } catch (error) {
                showToast('Error: ' + error.message, 'error');
            }
        });

        // Close modal on outside click
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) {
                    closeModal(overlay.id);
                }
            });
        });

        // Initial load
        refreshSessions();
    </script>
</body>
</html>
