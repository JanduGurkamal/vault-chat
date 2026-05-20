import { encryptPayload, registerPublicKey } from './crypto.js';

let pendingSnapFile = null;

export function registerVaultAlpineComponents(Alpine) {
    Alpine.data('chatList', () => ({
        conversations: [],
        loading: true,
        async load() {
            const { data } = await window.axios.get('/api/conversations');
            this.conversations = data.conversations;
            this.loading = false;
        },
    }));

    Alpine.data('requestsApp', () => ({
        requests: [],
        loading: true,
        async load() {
            const { data } = await window.axios.get('/api/message-requests');
            this.requests = data.requests.map((r) => ({ ...r, preview: null }));
            this.loading = false;
            for (const req of this.requests) {
                try {
                    if (req.from_user?.public_key) {
                        const key = JSON.parse(req.from_user.public_key);
                        req.preview = await decryptPayload(req.ciphertext, req.iv, key);
                    } else {
                        req.preview = 'Encrypted message';
                    }
                } catch {
                    req.preview = 'Unable to decrypt message';
                }
            }
        },
        async accept(id) {
            const { data } = await window.axios.post(`/api/message-requests/${id}/accept`);
            window.location.href = data.redirect;
        },
        async decline(id) {
            await window.axios.post(`/api/message-requests/${id}/decline`);
            this.requests = this.requests.filter((r) => r.id !== id);
        },
    }));

    Alpine.data('discoverApp', () => ({
        query: '',
        results: [],
        requestModal: false,
        requestText: '',
        targetVaultId: null,
        init() {
            registerPublicKey();
        },
        async search() {
            if (this.query.length < 2) {
                this.results = [];
                return;
            }
            const { data } = await window.axios.get('/api/users/search', { params: { q: this.query } });
            this.results = data.users;
        },
        async startChat(vaultId) {
            const { data } = await window.axios.post('/api/conversations/start', { vault_id: vaultId });
            if (data.requires_request) {
                this.targetVaultId = vaultId;
                this.requestModal = true;
                return;
            }
            window.location.href = data.redirect;
        },
        async sendRequest() {
            if (!this.requestText.trim() || !this.targetVaultId) return;
            const { data: userData } = await window.axios.get(`/api/users/${this.targetVaultId}`);
            const key = JSON.parse(userData.user.public_key);
            const { ciphertext, iv } = await encryptPayload(this.requestText, key);
            await window.axios.post('/api/message-requests', {
                vault_id: this.targetVaultId,
                ciphertext,
                iv,
            });
            this.requestModal = false;
            this.requestText = '';
            alert('Message request sent.');
        },
    }));

    Alpine.data('snapsApp', () => ({
        snaps: [],
        viewerOpen: false,
        sendModal: false,
        recipientVaultId: '',
        async load() {
            await registerPublicKey();
            const { data } = await window.axios.get('/api/snaps');
            this.snaps = data.snaps;
        },
        async openSnap(id) {
            const { data } = await window.axios.post(`/api/snaps/${id}/open`);
            const viewer = document.getElementById('snap-viewer');
            viewer.innerHTML = '';
            const el = data.snap.media_mime?.startsWith('video/')
                ? Object.assign(document.createElement('video'), {
                      src: data.snap.media_url,
                      controls: true,
                      className: 'max-w-full',
                  })
                : Object.assign(document.createElement('img'), {
                      src: data.snap.media_url,
                      className: 'max-w-full',
                  });
            viewer.appendChild(el);
            this.viewerOpen = true;
            this.snaps = this.snaps.filter((s) => s.id !== id);
        },
        sendSnap(event) {
            pendingSnapFile = event.target.files?.[0];
            if (pendingSnapFile) {
                this.sendModal = true;
            }
        },
        async confirmSend() {
            if (!pendingSnapFile || !this.recipientVaultId) return;
            const vaultId = this.recipientVaultId.replace('@', '').trim();
            const { data: userData } = await window.axios.get(`/api/users/${vaultId}`);
            const key = JSON.parse(userData.user.public_key);
            const { ciphertext, iv } = await encryptPayload('snap', key);
            const form = new FormData();
            form.append('vault_id', vaultId);
            form.append('ciphertext', ciphertext);
            form.append('iv', iv);
            form.append('file', pendingSnapFile);
            await window.axios.post('/api/snaps', form);
            this.sendModal = false;
            pendingSnapFile = null;
            this.recipientVaultId = '';
            alert('Snap sent.');
        },
    }));
}
