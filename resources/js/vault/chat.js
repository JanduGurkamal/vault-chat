import { decryptPayload, encryptPayload, registerPublicKey } from './crypto.js';

export function initChat(config) {
    const {
        conversationId,
        currentUserId,
        otherUserPublicKey,
        otherVaultId,
        messagesEl,
        formEl,
        inputEl,
        disappearSelect,
        disappearPanel,
        disappearToggle,
        fileInput,
    } = config;

    let theirKey = otherUserPublicKey ? JSON.parse(otherUserPublicKey) : null;
    const messages = new Map();
    let lastMessageId = 0;
    let pollTimer = null;

    async function loadTheirKey() {
        if (theirKey) return theirKey;
        const { data } = await window.axios.get(`/api/users/${otherVaultId}`);
        theirKey = data.user.public_key ? JSON.parse(data.user.public_key) : null;
        return theirKey;
    }

    disappearToggle?.addEventListener('click', () => {
        disappearPanel?.classList.toggle('hidden');
        disappearToggle.classList.toggle('active', !disappearPanel?.classList.contains('hidden'));
    });

    function trackMessageId(id) {
        lastMessageId = Math.max(lastMessageId, id);
    }

    async function renderMessage(msg) {
        if (messages.has(msg.id)) {
            return;
        }

        const isSent = msg.sender_id === currentUserId;
        const el = document.createElement('div');
        el.className = `vault-message-bubble ${isSent ? 'sent' : 'received'}`;
        el.dataset.messageId = String(msg.id);

        const key = await loadTheirKey();

        if (msg.type === 'image' && msg.media_url) {
            const img = document.createElement('img');
            img.src = msg.media_url;
            img.alt = msg.file_name || 'Image';
            img.className = 'rounded-lg max-w-full';
            img.loading = 'lazy';
            el.appendChild(img);
        } else if (msg.type === 'video' && msg.media_url) {
            const video = document.createElement('video');
            video.src = msg.media_url;
            video.controls = true;
            video.className = 'rounded-lg max-w-full max-h-64';
            el.appendChild(video);
        } else if ((msg.type === 'file' || msg.media_url) && msg.media_url) {
            const link = document.createElement('a');
            link.href = msg.media_url;
            link.textContent = msg.file_name || 'Download file';
            link.className = 'vault-gold-text underline';
            link.target = '_blank';
            link.rel = 'noopener';
            el.appendChild(link);
        } else if (key) {
            try {
                const body = await decryptPayload(msg.ciphertext, msg.iv, key);
                const text = document.createElement('p');
                text.textContent = body;
                text.className = 'whitespace-pre-wrap break-words';
                el.appendChild(text);
            } catch {
                const text = document.createElement('p');
                text.textContent = 'Unable to decrypt';
                text.className = 'text-[var(--vault-muted)] italic';
                el.appendChild(text);
            }
        } else {
            const text = document.createElement('p');
            text.textContent = '[Encrypted]';
            text.className = 'text-[var(--vault-muted)] italic';
            el.appendChild(text);
        }

        if (msg.disappear_seconds) {
            const badge = document.createElement('span');
            badge.className = 'text-xs text-[var(--vault-muted)] block mt-2';
            badge.textContent = `Disappears in ${formatDisappear(msg.disappear_seconds)}`;
            el.appendChild(badge);
        }

        messagesEl.appendChild(el);
        messagesEl.scrollTop = messagesEl.scrollHeight;
        messages.set(msg.id, el);
        trackMessageId(msg.id);
    }

    function formatDisappear(seconds) {
        if (seconds >= 3600) return `${Math.round(seconds / 3600)}h`;
        if (seconds >= 60) return `${Math.round(seconds / 60)}m`;
        return `${seconds}s`;
    }

    async function ingestMessages(list) {
        for (const msg of list) {
            await renderMessage(msg);
        }
    }

    async function fetchMessages() {
        const { data } = await window.axios.get(`/api/conversations/${conversationId}/messages`);
        messagesEl.innerHTML = '';
        messages.clear();
        lastMessageId = 0;
        await ingestMessages(data.messages);
    }

    async function pollNewMessages() {
        if (!lastMessageId) return;

        try {
            const { data } = await window.axios.get(
                `/api/conversations/${conversationId}/messages?after=${lastMessageId}`
            );
            if (data.messages?.length) {
                await ingestMessages(data.messages);
            }
        } catch {
            // Polling is a fallback when WebSockets are unavailable
        }
    }

    function startPolling() {
        if (pollTimer) return;
        pollTimer = window.setInterval(pollNewMessages, 4000);
    }

    function subscribeToEcho() {
        if (!window.Echo) return;

        window.Echo.private(`conversation.${conversationId}`)
            .listen('.message.sent', async (e) => {
                const msg = e.message;
                if (msg.sender_id !== currentUserId) {
                    await renderMessage(msg);
                }
            });
    }

    subscribeToEcho();
    startPolling();

    formEl?.addEventListener('submit', async (e) => {
        e.preventDefault();
        const text = inputEl.value.trim();
        if (!text) return;

        const key = await loadTheirKey();
        if (!key) {
            alert('Recipient has not registered encryption keys yet.');
            return;
        }

        const { ciphertext, iv } = await encryptPayload(text, key);
        const payload = new FormData();
        payload.append('type', 'text');
        payload.append('ciphertext', ciphertext);
        payload.append('iv', iv);
        if (disappearSelect?.value) {
            payload.append('disappear_seconds', disappearSelect.value);
        }

        const { data } = await window.axios.post(
            `/api/conversations/${conversationId}/messages`,
            payload
        );

        await renderMessage(data.message);
        inputEl.value = '';
    });

    fileInput?.addEventListener('change', async () => {
        const file = fileInput.files?.[0];
        if (!file) return;

        const key = await loadTheirKey();
        if (!key) {
            alert('Recipient has not registered encryption keys yet.');
            return;
        }

        const { ciphertext, iv } = await encryptPayload('[media]', key);

        const payload = new FormData();
        payload.append('type', file.type.startsWith('image/') ? 'image' : file.type.startsWith('video/') ? 'video' : 'file');
        payload.append('ciphertext', ciphertext);
        payload.append('iv', iv);
        payload.append('file', file);
        payload.append('file_name', file.name);
        if (disappearSelect?.value) {
            payload.append('disappear_seconds', disappearSelect.value);
        }

        const { data } = await window.axios.post(
            `/api/conversations/${conversationId}/messages`,
            payload,
            { headers: { 'Content-Type': 'multipart/form-data' } }
        );

        await renderMessage(data.message);
        fileInput.value = '';
    });

    registerPublicKey().then(fetchMessages);
}
