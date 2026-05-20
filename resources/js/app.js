import './bootstrap';
import '../css/vault.css';

import Alpine from 'alpinejs';
import { initVaultLuxury } from './vault/app.js';
import { registerVaultAlpineComponents } from './vault/alpine.js';

window.Alpine = Alpine;
registerVaultAlpineComponents(Alpine);

document.addEventListener('DOMContentLoaded', () => {
    if (document.querySelector('.vault-app')) {
        initVaultLuxury();
    }
});

Alpine.start();
