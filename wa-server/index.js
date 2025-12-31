const { Client, LocalAuth, MessageMedia } = require('whatsapp-web.js');
const qrcode = require('qrcode-terminal');
const express = require('express');
const { v4: uuidv4 } = require('uuid');
const cors = require('cors');
const multer = require('multer');
const path = require('path');
const fs = require('fs');

const app = express();
app.use(express.json());
app.use(cors());

const PORT = 3001;

// Configure multer for file uploads
const uploadDir = path.join(__dirname, 'uploads');
if (!fs.existsSync(uploadDir)) {
    fs.mkdirSync(uploadDir, { recursive: true });
}

const storage = multer.diskStorage({
    destination: (req, file, cb) => cb(null, uploadDir),
    filename: (req, file, cb) => cb(null, `${Date.now()}-${file.originalname}`)
});

const upload = multer({
    storage,
    limits: { fileSize: 50 * 1024 * 1024 } // 50MB limit
});

// Store multiple sessions
const sessions = new Map();

// Generate QR as base64
const QRCode = require('qrcode');

/**
 * Create a new WhatsApp session
 */
function createSession(sessionId) {
    return new Promise((resolve, reject) => {
        const client = new Client({
            authStrategy: new LocalAuth({ clientId: sessionId }),
            puppeteer: {
                headless: true,
                args: ['--no-sandbox', '--disable-setuid-sandbox']
            }
        });

        const sessionData = {
            id: sessionId,
            client: client,
            status: 'initializing',
            qr: null,
            info: null
        };

        sessions.set(sessionId, sessionData);

        client.on('qr', async (qr) => {
            console.log(`[${sessionId}] QR Code received`);
            qrcode.generate(qr, { small: true });

            // Generate base64 QR for web display
            try {
                const qrBase64 = await QRCode.toDataURL(qr);
                sessionData.qr = qrBase64;
                sessionData.status = 'waiting_scan';
            } catch (err) {
                console.error('QR generation error:', err);
            }
        });

        client.on('ready', () => {
            console.log(`[${sessionId}] Client is ready!`);
            sessionData.status = 'connected';
            sessionData.qr = null;
            sessionData.info = client.info;
        });

        client.on('authenticated', () => {
            console.log(`[${sessionId}] Authenticated`);
            sessionData.status = 'authenticated';
        });

        client.on('auth_failure', (msg) => {
            console.error(`[${sessionId}] Auth failure:`, msg);
            sessionData.status = 'auth_failure';
        });

        client.on('disconnected', (reason) => {
            console.log(`[${sessionId}] Disconnected:`, reason);
            sessionData.status = 'disconnected';
        });

        client.initialize();
        resolve(sessionData);
    });
}

// ==================== API ENDPOINTS ====================

// Create new session
app.post('/session/start', async (req, res) => {
    try {
        const sessionId = req.body.sessionId || uuidv4();

        if (sessions.has(sessionId)) {
            return res.json({
                status: true,
                message: 'Session already exists',
                sessionId
            });
        }

        await createSession(sessionId);

        res.json({
            status: true,
            message: 'Session created',
            sessionId
        });
    } catch (error) {
        res.status(500).json({ status: false, message: error.message });
    }
});

// Get QR code for session
app.get('/session/qr/:id', (req, res) => {
    const session = sessions.get(req.params.id);

    if (!session) {
        return res.status(404).json({ status: false, message: 'Session not found' });
    }

    res.json({
        status: true,
        qr: session.qr,
        sessionStatus: session.status
    });
});

// Get session status
app.get('/session/status/:id', (req, res) => {
    const session = sessions.get(req.params.id);

    if (!session) {
        return res.status(404).json({ status: false, message: 'Session not found' });
    }

    res.json({
        status: true,
        sessionId: session.id,
        sessionStatus: session.status,
        info: session.info ? {
            pushname: session.info.pushname,
            wid: session.info.wid
        } : null
    });
});

// Get all sessions
app.get('/sessions', (req, res) => {
    const list = [];
    sessions.forEach((session, id) => {
        list.push({
            id: id,
            status: session.status,
            info: session.info ? {
                pushname: session.info.pushname,
                wid: session.info.wid
            } : null
        });
    });
    res.json({ status: true, sessions: list });
});

// Send message via specific session
app.post('/send-message/:id', async (req, res) => {
    try {
        const session = sessions.get(req.params.id);

        if (!session) {
            return res.status(404).json({ status: false, message: 'Session not found' });
        }

        if (session.status !== 'connected') {
            return res.status(400).json({ status: false, message: 'Session not connected' });
        }

        const { number, message } = req.body;

        if (!number || !message) {
            return res.status(400).json({ status: false, message: 'Number and message required' });
        }

        const chatId = number.includes('@c.us') ? number : `${number}@c.us`;
        console.log(`[${req.params.id}] Sending message to ${chatId}: ${message}`);

        try {
            const sentMsg = await session.client.sendMessage(chatId, message);
            console.log(`[${req.params.id}] Message sent successfully: ${sentMsg.id._serialized}`);
            res.json({ status: true, data: { id: sentMsg.id._serialized } });
        } catch (sendError) {
            console.error(`[${req.params.id}] Error sending message:`, sendError);
            throw sendError; // Re-throw to be caught by the outer catch block
        }
    } catch (error) {
        console.error(`[${req.params.id}] API Error:`, error);
        res.status(500).json({ status: false, message: error.message, stack: error.stack });
    }
});

// Legacy endpoint (for backward compatibility)
app.post('/send-message', async (req, res) => {
    const { number, message } = req.body;

    if (!number || !message) {
        return res.status(400).json({ status: false, message: 'Number and message required' });
    }

    // Use first connected session
    let connectedSession = null;
    sessions.forEach((session) => {
        if (session.status === 'connected' && !connectedSession) {
            connectedSession = session;
        }
    });

    if (!connectedSession) {
        return res.status(400).json({ status: false, message: 'No connected session available' });
    }

    try {
        const chatId = number.includes('@c.us') ? number : `${number}@c.us`;
        const sentMsg = await connectedSession.client.sendMessage(chatId, message);
        res.json({ status: true, data: { id: sentMsg.id._serialized } });
    } catch (error) {
        res.status(500).json({ status: false, message: error.message });
    }
});

// Delete session
app.delete('/session/:id', async (req, res) => {
    const session = sessions.get(req.params.id);

    if (!session) {
        return res.status(404).json({ status: false, message: 'Session not found' });
    }

    try {
        await session.client.logout();
        await session.client.destroy();
        sessions.delete(req.params.id);
        res.json({ status: true, message: 'Session deleted' });
    } catch (error) {
        sessions.delete(req.params.id);
        res.json({ status: true, message: 'Session removed' });
    }
});

// Send media (image, video, document)
app.post('/send-media/:id', upload.single('media'), async (req, res) => {
    try {
        const session = sessions.get(req.params.id);

        if (!session) {
            return res.status(404).json({ status: false, message: 'Session not found' });
        }

        if (session.status !== 'connected') {
            return res.status(400).json({ status: false, message: 'Session not connected' });
        }

        const { number, caption } = req.body;

        if (!number || !req.file) {
            return res.status(400).json({ status: false, message: 'Number and media file required' });
        }

        const chatId = number.includes('@c.us') ? number : `${number}@c.us`;

        // Create MessageMedia from file
        const media = MessageMedia.fromFilePath(req.file.path);

        // Send with optional caption
        const sentMsg = await session.client.sendMessage(chatId, media, {
            caption: caption || ''
        });

        // Clean up uploaded file
        fs.unlink(req.file.path, (err) => {
            if (err) console.error('Error deleting temp file:', err);
        });

        res.json({ status: true, data: { id: sentMsg.id._serialized } });
    } catch (error) {
        // Clean up on error
        if (req.file && req.file.path) {
            fs.unlink(req.file.path, () => { });
        }
        res.status(500).json({ status: false, message: error.message });
    }
});

/**
 * Restore existing sessions from .wwebjs_auth folder on startup
 */
async function restoreSessions() {
    const authDir = path.join(__dirname, '.wwebjs_auth');

    if (!fs.existsSync(authDir)) {
        console.log('No existing sessions to restore.');
        return;
    }

    const folders = fs.readdirSync(authDir);
    const sessionFolders = folders.filter(f => f.startsWith('session-'));

    if (sessionFolders.length === 0) {
        console.log('No existing sessions to restore.');
        return;
    }

    console.log(`Found ${sessionFolders.length} session(s) to restore...`);

    for (const folder of sessionFolders) {
        // Extract session ID from folder name (format: session-{sessionId})
        const sessionId = folder.replace('session-', '');

        if (sessions.has(sessionId)) {
            console.log(`[${sessionId}] Session already active, skipping.`);
            continue;
        }

        try {
            console.log(`[${sessionId}] Restoring session...`);
            await createSession(sessionId);
            console.log(`[${sessionId}] Session restored successfully.`);
        } catch (error) {
            console.error(`[${sessionId}] Failed to restore session:`, error.message);
        }
    }
}

app.listen(PORT, async () => {
    console.log(`Multi-Session WA Server running on port ${PORT}`);
    console.log('Checking for existing sessions...');
    await restoreSessions();
});
