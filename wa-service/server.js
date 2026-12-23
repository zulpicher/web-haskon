import express from 'express';
import fs from 'node:fs';
import path from 'node:path';
import pino from 'pino';
import QRCode from 'qrcode';
import * as Baileys from 'baileys';

const makeWASocket =
    Baileys.makeWASocket ||
    Baileys.default?.makeWASocket ||
    (typeof Baileys.default === 'function' ? Baileys.default : null);

const useMultiFileAuthState =
    Baileys.useMultiFileAuthState || Baileys.default?.useMultiFileAuthState;

const makeCacheableSignalKeyStore =
    Baileys.makeCacheableSignalKeyStore || Baileys.default?.makeCacheableSignalKeyStore;

const fetchLatestWaWebVersion =
    Baileys.fetchLatestWaWebVersion || Baileys.default?.fetchLatestWaWebVersion;

const fetchLatestBaileysVersion =
    Baileys.fetchLatestBaileysVersion || Baileys.default?.fetchLatestBaileysVersion;

const DisconnectReason = Baileys.DisconnectReason || Baileys.default?.DisconnectReason || {
    loggedOut: 401,
    restartRequired: 515,
};

const browserConfig = Baileys.Browsers?.ubuntu
    ? Baileys.Browsers.ubuntu('Chrome')
    : ['Ubuntu', 'Chrome', '22.04.4'];

const PORT = Number(process.env.PORT || 3000);
const API_KEY = process.env.WA_API_KEY || 'haskon-wa-internal-secret';
const AUTH_DIR = path.resolve('/app/auth_info');

const logger = pino({ level: process.env.LOG_LEVEL || 'warn' });
const app = express();
app.use(express.json({ limit: '1mb' }));

let sock = null;
let connectionState = 'starting';
let qrDataUrl = null;
let qrUpdatedAt = null;
let connectedAt = null;
let botUser = null;
let lastError = null;
let isStartingSocket = false;
let reconnectTimer = null;

// In-memory cache for WhatsApp Multi-Device retry receipts
const sentMessagesCache = new Map();

// Anti-spam burst queue (2.5s - 4.5s spacing during bursts)
let sendChain = Promise.resolve();
let pendingQueueCount = 0;
let nextAllowedSendAt = 0;

function rememberSentMessage(msg) {
    const id = msg?.key?.id;
    if (!id || !msg?.message) return;
    sentMessagesCache.set(id, msg.message);
    if (sentMessagesCache.size > 250) {
        const oldestKey = sentMessagesCache.keys().next().value;
        sentMessagesCache.delete(oldestKey);
    }
}

function sleep(ms) {
    return new Promise((resolve) => setTimeout(resolve, ms));
}

function randomDelayMs(min = 2500, max = 4500) {
    return Math.floor(Math.random() * (max - min + 1)) + min;
}

function normalizePhone(raw) {
    if (!raw) return null;
    let digits = String(raw).trim().replace(/\D+/g, '');
    if (!digits) return null;

    if (digits.startsWith('00')) {
        digits = digits.slice(2);
    }
    if (digits.startsWith('0')) {
        digits = '62' + digits.slice(1);
    } else if (digits.startsWith('8')) {
        digits = '62' + digits;
    }

    return digits;
}

function clearAuthDirectory() {
    try {
        if (!fs.existsSync(AUTH_DIR)) {
            fs.mkdirSync(AUTH_DIR, { recursive: true });
            return;
        }
        for (const entry of fs.readdirSync(AUTH_DIR)) {
            fs.rmSync(path.join(AUTH_DIR, entry), { recursive: true, force: true });
        }
    } catch (err) {
        console.error('[WA] Failed clearing auth directory:', err.message);
    }
}

function cleanupSocket() {
    if (!sock) return;
    try {
        sock.ev.removeAllListeners();
        sock.ws?.close();
    } catch {
        // Ignore teardown errors
    }
    sock = null;
}

function scheduleReconnect(delayMs = 2000) {
    if (reconnectTimer) {
        clearTimeout(reconnectTimer);
    }
    reconnectTimer = setTimeout(() => {
        reconnectTimer = null;
        connectToWhatsApp();
    }, delayMs);
}

async function connectToWhatsApp() {
    if (isStartingSocket) return;
    isStartingSocket = true;

    try {
        cleanupSocket();
        fs.mkdirSync(AUTH_DIR, { recursive: true });

        const { state, saveCreds } = await useMultiFileAuthState(AUTH_DIR);

        let version;
        const resolveVersion = fetchLatestWaWebVersion || fetchLatestBaileysVersion;
        if (typeof resolveVersion === 'function') {
            try {
                const latest = await resolveVersion();
                if (latest?.isLatest && Array.isArray(latest.version)) {
                    version = latest.version;
                }
            } catch {
                version = undefined;
            }
        }

        if (connectionState !== 'qr_ready') {
            connectionState = 'connecting';
        }

        const authKeys = typeof makeCacheableSignalKeyStore === 'function'
            ? makeCacheableSignalKeyStore(state.keys, logger)
            : state.keys;

        const socketConfig = {
            auth: {
                creds: state.creds,
                keys: authKeys,
            },
            logger,
            browser: browserConfig,
            syncFullHistory: false,
            markOnlineOnConnect: false,
            generateHighQualityLinkPreview: false,
            getMessage: async (key) => {
                if (!key?.id) return undefined;
                return sentMessagesCache.get(key.id);
            },
        };

        if (version) {
            socketConfig.version = version;
        }

        sock = makeWASocket(socketConfig);

        sock.ev.on('creds.update', saveCreds);

        sock.ev.on('connection.update', async (update) => {
            const { connection, lastDisconnect, qr } = update;

            if (qr) {
                try {
                    qrDataUrl = await QRCode.toDataURL(qr, {
                        width: 300,
                        margin: 2,
                        color: {
                            dark: '#0f172a',
                            light: '#ffffff',
                        },
                    });
                    qrUpdatedAt = new Date().toISOString();
                    connectionState = 'qr_ready';
                    lastError = null;
                } catch (err) {
                    lastError = 'Failed to render QR code: ' + err.message;
                }
            }

            if (connection === 'open') {
                const rawId = sock?.user?.id || '';
                const phone = rawId.split('@')[0].split(':')[0] || null;

                botUser = {
                    phone,
                    name: sock?.user?.name || 'HASKON WhatsApp Bot',
                    jid: rawId,
                    lid: sock?.user?.lid || null,
                };
                qrDataUrl = null;
                qrUpdatedAt = null;
                connectedAt = new Date().toISOString();
                connectionState = 'connected';
                lastError = null;
                console.log(`[WA] Connected as +${phone}`);
            }

            if (connection === 'close') {
                const statusCode = lastDisconnect?.error?.output?.statusCode;
                const reasonMsg = lastDisconnect?.error?.message || 'Connection closed';

                botUser = null;
                connectedAt = null;

                if (statusCode === DisconnectReason.loggedOut) {
                    console.warn('[WA] Device logged out. Clearing session & generating fresh QR...');
                    qrDataUrl = null;
                    connectionState = 'disconnected';
                    lastError = 'Session logged out from phone. Generating a new QR code...';
                    clearAuthDirectory();
                    scheduleReconnect(1500);
                } else if (statusCode === DisconnectReason.restartRequired) {
                    qrDataUrl = null;
                    connectionState = 'connecting';
                    scheduleReconnect(800);
                } else {
                    console.warn(`[WA] Disconnected (code: ${statusCode ?? 'unknown'}): ${reasonMsg}. Reconnecting...`);
                    if (connectionState !== 'qr_ready') {
                        connectionState = 'connecting';
                    }
                    lastError = `Disconnected (${statusCode ?? 'network'}). Reconnecting automatically...`;
                    scheduleReconnect(3000);
                }
            }
        });
    } catch (err) {
        connectionState = 'disconnected';
        lastError = err.message || 'Failed to initialize WhatsApp socket';
        console.error('[WA] Init error:', err);
        scheduleReconnect(5000);
    } finally {
        isStartingSocket = false;
    }
}

function enqueueSend(taskFn) {
    pendingQueueCount += 1;

    const run = sendChain.then(async () => {
        const waitMs = nextAllowedSendAt - Date.now();
        if (waitMs > 0) {
            await sleep(waitMs);
        }

        try {
            const result = await taskFn();
            nextAllowedSendAt = Date.now() + randomDelayMs(2500, 4500);
            return result;
        } finally {
            pendingQueueCount = Math.max(0, pendingQueueCount - 1);
        }
    });

    sendChain = run.catch(() => {});

    return run;
}

async function performSend(rawPhone, message) {
    if (connectionState !== 'connected' || !sock) {
        const err = new Error('WhatsApp Gateway is not connected. Please scan the QR code first.');
        err.statusCode = 503;
        throw err;
    }

    const digits = normalizePhone(rawPhone);
    if (!digits || !/^62\d{8,15}$/.test(digits)) {
        const err = new Error(`Invalid WhatsApp number format: ${rawPhone}`);
        err.statusCode = 422;
        throw err;
    }

    let targetJid = `${digits}@s.whatsapp.net`;
    const isSelfNumber = Boolean(botUser?.phone && digits === botUser.phone);

    if (isSelfNumber && sock.user?.id) {
        const cleanMe = sock.user.id.split('@')[0].split(':')[0];
        targetJid = `${cleanMe}@s.whatsapp.net`;
    } else if (typeof sock.onWhatsApp === 'function') {
        try {
            const check = await sock.onWhatsApp(digits);
            if (Array.isArray(check)) {
                if (check.length === 0 || check[0]?.exists === false) {
                    const notRegErr = new Error(`Number +${digits} is not registered on WhatsApp.`);
                    notRegErr.statusCode = 422;
                    throw notRegErr;
                }
                if (check[0]?.jid) {
                    targetJid = check[0].jid;
                }
            }
        } catch (err) {
            if (err.statusCode === 422) {
                throw err;
            }
            console.warn(`[WA] onWhatsApp lookup warning for +${digits}:`, err.message);
        }
    }

    const sent = await sock.sendMessage(targetJid, { text: String(message) });
    rememberSentMessage(sent);

    return {
        message_id: sent?.key?.id || null,
        to: digits,
        jid: targetJid,
    };
}

app.get('/health', (_req, res) => {
    res.json({ ok: true, state: connectionState });
});

app.use((req, res, next) => {
    const providedKey = req.header('X-API-Key');
    if (!API_KEY || providedKey !== API_KEY) {
        return res.status(401).json({ ok: false, error: 'Unauthorized gateway request.' });
    }
    next();
});

app.get('/status', (_req, res) => {
    res.json({
        ok: true,
        state: connectionState,
        connected: connectionState === 'connected',
        user: botUser,
        qr: connectionState === 'qr_ready' ? qrDataUrl : null,
        qr_updated_at: qrUpdatedAt,
        connected_at: connectedAt,
        queue_size: pendingQueueCount,
        last_error: lastError,
    });
});

app.post('/send', async (req, res) => {
    const { phone, message } = req.body || {};

    if (!phone || !message || String(message).trim() === '') {
        return res.status(422).json({
            ok: false,
            error: 'Both phone and message fields are required.',
        });
    }

    if (connectionState !== 'connected' || !sock) {
        return res.status(503).json({
            ok: false,
            error: 'WhatsApp bot is currently disconnected.',
        });
    }

    try {
        const result = await enqueueSend(() => performSend(phone, message));
        return res.json({
            ok: true,
            ...result,
        });
    } catch (err) {
        console.error('[WA] Send message error:', err);
        return res.status(err.statusCode || 500).json({
            ok: false,
            error: err.message || 'Failed to send WhatsApp message.',
        });
    }
});

app.post('/logout', async (_req, res) => {
    try {
        if (reconnectTimer) {
            clearTimeout(reconnectTimer);
            reconnectTimer = null;
        }
        if (sock && connectionState === 'connected') {
            try {
                await sock.logout();
            } catch {
                // Ignore if already closed
            }
        }
        cleanupSocket();
        clearAuthDirectory();

        botUser = null;
        qrDataUrl = null;
        connectedAt = null;
        connectionState = 'starting';
        lastError = null;

        scheduleReconnect(600);

        return res.json({
            ok: true,
            message: 'WhatsApp session reset. Generating a new QR code...',
        });
    } catch (err) {
        return res.status(500).json({
            ok: false,
            error: err.message || 'Failed to reset WhatsApp session.',
        });
    }
});

app.post('/reconnect', async (_req, res) => {
    qrDataUrl = null;
    lastError = null;
    connectionState = 'starting';
    scheduleReconnect(300);

    return res.json({
        ok: true,
        message: 'Reconnecting WhatsApp gateway...',
    });
});

app.listen(PORT, '0.0.0.0', () => {
    console.log(`[WA] HASKON Baileys Gateway listening on port ${PORT}`);
    connectToWhatsApp();
});
