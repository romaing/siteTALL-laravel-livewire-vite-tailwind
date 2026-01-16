import './bootstrap';

// Désactiver les source maps en développement pour éviter les erreurs 404
if (typeof window !== 'undefined') {
    // Supprimer les références aux source maps problématiques
    delete window.installHook;
    delete window.__vite_plugin_react_preamble_installed__;

    // Éviter les conflits avec les instances multiples d'Alpine
    if (window.Alpine && window.Alpine.version) {
        console.log('Alpine.js v' + window.Alpine.version + ' already loaded');
    }
}

import Alpine from 'alpinejs';
import { Livewire, Alpine as AlpineLivewire } from '../../vendor/livewire/livewire/dist/livewire.esm.js';

window.Alpine = Alpine;

Alpine.start();

// Démarrer Livewire avec Alpine
Livewire.start();
