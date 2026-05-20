const DB_NAME = 'vault-chat-keys';
const STORE = 'keypairs';

function openDb() {
    return new Promise((resolve, reject) => {
        const req = indexedDB.open(DB_NAME, 1);
        req.onupgradeneeded = () => req.result.createObjectStore(STORE);
        req.onsuccess = () => resolve(req.result);
        req.onerror = () => reject(req.error);
    });
}

async function getStoredKeyPair() {
    const db = await openDb();
    return new Promise((resolve, reject) => {
        const tx = db.transaction(STORE, 'readonly');
        const req = tx.objectStore(STORE).get('identity');
        req.onsuccess = () => resolve(req.result ?? null);
        req.onerror = () => reject(req.error);
    });
}

async function saveKeyPair(keyPair) {
    const db = await openDb();
    const exported = {
        publicKey: await exportKey(keyPair.publicKey),
        privateKey: await exportKey(keyPair.privateKey),
    };
    return new Promise((resolve, reject) => {
        const tx = db.transaction(STORE, 'readwrite');
        tx.objectStore(STORE).put(exported, 'identity');
        tx.oncomplete = () => resolve(exported);
        tx.onerror = () => reject(tx.error);
    });
}

async function exportKey(key) {
    return crypto.subtle.exportKey('jwk', key);
}

async function importKey(jwk, usages) {
    return crypto.subtle.importKey('jwk', jwk, { name: 'ECDH', namedCurve: 'P-256' }, true, usages);
}

export async function ensureIdentityKeyPair() {
    let stored = await getStoredKeyPair();
    if (stored?.publicKey && stored?.privateKey) {
        return {
            publicKey: await importKey(stored.publicKey, []),
            privateKey: await importKey(stored.privateKey, ['deriveKey', 'deriveBits']),
            publicKeyJwk: stored.publicKey,
        };
    }

    const keyPair = await crypto.subtle.generateKey(
        { name: 'ECDH', namedCurve: 'P-256' },
        true,
        ['deriveKey', 'deriveBits']
    );

    const exported = await saveKeyPair(keyPair);
    return {
        publicKey: keyPair.publicKey,
        privateKey: keyPair.privateKey,
        publicKeyJwk: exported.publicKey,
    };
}

export async function deriveAesKey(theirPublicKeyJwk) {
    const identity = await ensureIdentityKeyPair();
    const theirPublicKey = await importKey(theirPublicKeyJwk, []);

    const sharedSecret = await crypto.subtle.deriveBits(
        { name: 'ECDH', public: theirPublicKey },
        identity.privateKey,
        256
    );

    const keyMaterial = await crypto.subtle.importKey(
        'raw',
        sharedSecret,
        'HKDF',
        false,
        ['deriveKey']
    );

    return crypto.subtle.deriveKey(
        {
            name: 'HKDF',
            hash: 'SHA-256',
            salt: new TextEncoder().encode('vault-chat-v1'),
            info: new TextEncoder().encode('message'),
        },
        keyMaterial,
        { name: 'AES-GCM', length: 256 },
        false,
        ['encrypt', 'decrypt']
    );
}

export async function encryptPayload(plaintext, theirPublicKeyJwk) {
    const key = await deriveAesKey(theirPublicKeyJwk);
    const iv = crypto.getRandomValues(new Uint8Array(12));
    const encoded = new TextEncoder().encode(plaintext);

    const ciphertext = await crypto.subtle.encrypt({ name: 'AES-GCM', iv }, key, encoded);

    return {
        ciphertext: btoa(String.fromCharCode(...new Uint8Array(ciphertext))),
        iv: btoa(String.fromCharCode(...iv)),
    };
}

export async function decryptPayload(ciphertextB64, ivB64, theirPublicKeyJwk) {
    const key = await deriveAesKey(theirPublicKeyJwk);
    const iv = Uint8Array.from(atob(ivB64), (c) => c.charCodeAt(0));
    const ciphertext = Uint8Array.from(atob(ciphertextB64), (c) => c.charCodeAt(0));

    const decrypted = await crypto.subtle.decrypt({ name: 'AES-GCM', iv }, key, ciphertext);

    return new TextDecoder().decode(decrypted);
}

export async function registerPublicKey() {
    const { publicKeyJwk } = await ensureIdentityKeyPair();
    await window.axios.post('/api/keys', {
        public_key: JSON.stringify(publicKeyJwk),
        algorithm: 'ECDH-P256',
    });
    return publicKeyJwk;
}
