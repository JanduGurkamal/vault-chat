import { initChat } from './vault/chat.js';

const config = window.VAULT_CHAT_CONFIG;
if (config) {
    initChat({
        conversationId: config.conversationId,
        currentUserId: config.currentUserId,
        otherVaultId: config.otherVaultId,
        otherUserPublicKey: config.otherUserPublicKey,
        messagesEl: document.getElementById('messages'),
        formEl: document.getElementById('chat-form'),
        inputEl: document.getElementById('message-input'),
        disappearSelect: document.getElementById('disappear-select'),
        disappearPanel: document.getElementById('disappear-panel'),
        disappearToggle: document.getElementById('disappear-toggle'),
        fileInput: document.getElementById('file-input'),
    });
}
