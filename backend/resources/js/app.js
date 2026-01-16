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

// Alpine is included in Livewire, avoid duplicate
import { Livewire } from '../../vendor/livewire/livewire/dist/livewire.esm.js';

// Démarrer Livewire avec gestion d'erreurs
try {
    Livewire.start();
} catch (error) {
    console.error('Erreur lors du démarrage de Livewire:', error);
}
