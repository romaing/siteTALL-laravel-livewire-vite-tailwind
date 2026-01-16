# AGENTS.md - État Actuel du Projet Danse Normandie

## 🎯 **STATUT GÉNÉRAL : PRODUCTION READY**

**Dernière mise à jour :** 10 Janvier 2025 (Session corrections UI/UX)
**État :** ✅ **Interface admin optimisée et fonctionnelle**

---

## 🏗️ **TECHNOLOGIE UTILISÉE**

### Stack Technique
- **Framework :** Laravel 12.45.2
- **Frontend :** Bootstrap 5.3 + JavaScript vanilla
- **Base de données :** SQLite (dev) / PostgreSQL (prod)
- **Authentification :** Laravel Breeze
- **Serveur :** PHP 8.x + Composer

### Fonctionnalités Implémentées
- ✅ **CRUD complet** pour toutes les entités (Stages, Cours, Professeurs, FAQ, Tarifs, Danses)
- ✅ **Système de brouillons** avec sauvegarde automatique
- ✅ **Administration complète** avec interface optimisée
- ✅ **Validation Laravel** côté serveur
- ✅ **Sécurité** CSRF, XSS, authentification
- ✅ **Responsive** Bootstrap + design cohérent

### Corrections UI/UX Récentes (Session 10/01/2025)
- ✅ **Vignettes rondes** : Photos de profs, slides, etc. (rounded-circle)
- ✅ **Colonnes séparées** : Photo | Nom, Bouton | Lien | Ordre pour slides
- ✅ **Pagination cohérente** : card-footer sur toutes les pages admin
- ✅ **Alignement vertical** : Centrage parfait des tableaux
- ✅ **Structure uniforme** : Headers, boutons, espacement cohérents
- ✅ **Corrections syntaxe** : Nettoyage des fichiers Blade corrompus

---

## 📊 **ÉTAT DES COMPOSANTS**

### ✅ Base de Données
- **Migrations :** Toutes appliquées
- **Modèles :** Stage, Cours, Professeur, User, FAQ, Tarif, Danse, etc.
- **Relations :** Établies et fonctionnelles
- **Sauvegarde :** Automatique créée (`database_20260110_055451.sqlite`)
- **Pagination :** Implémentée sur tous les contrôleurs CRUD

### ✅ Interface Admin
- **Routes :** `/admin/*` toutes configurées
- **Contrôleurs :** AdminStagesController, AdminCoursController, etc.
- **Vues :** CRUD complet pour chaque entité
- **Navigation :** Cohérente et intuitive

### ✅ Système de Brouillons
- **localStorage :** Sauvegarde automatique + manuelle
- **Restauration :** Confirmation utilisateur
- **Persistance :** Entre sessions et navigations
- **Nettoyage :** Automatique après succès

### ✅ Sécurité & Performance
- **Authentification :** Laravel Breeze opérationnel
- **Middleware :** Protection des routes admin
- **Validation :** Serveur + client
- **Logs :** Nettoyés pour production

---

## 🎯 **COMMANDES UTILISABLES**

### Développement
```bash
# Backend
cd backend
php artisan serve --port=3000

# Assets (si nécessaire)
npm run dev
```

### Base de Données
```bash
# Migrations
php artisan migrate

# Seeders (si disponibles)
php artisan db:seed
```

### Maintenance
```bash
# Vider brouillons corrompus
# Dans console navigateur : localStorage.removeItem('form_draft_/admin/stages/1/edit')

# Créer sauvegarde DB
cp database/database.sqlite database/database_backup_$(date +%Y%m%d_%H%M%S).sqlite
```

---

## 📁 **STRUCTURE ACTUELLE**

```
siteTALL/
├── backend/                    # Application Laravel
│   ├── app/
│   │   ├── Http/Controllers/  # Contrôleurs admin
│   │   ├── Models/           # Modèles Eloquent
│   │   └── Livewire/         # Composants (si utilisés)
│   ├── database/
│   │   ├── migrations/       # ✅ Toutes appliquées
│   │   └── seeds/           # Données initiales
│   ├── resources/views/     # Templates Blade
│   │   ├── admin/           # ✅ Interface complète
│   │   └── layouts/         # ✅ Templates
│   └── routes/web.php       # ✅ Routes configurées
├── documentation/           # 📚 Docs organisées
│   ├── ARCHITECTURE.md      # 🏗️ Structure technique
│   ├── SPEC.md             # 📋 Spécifications fonctionnelles
│   ├── AGENTS.md           # 🎯 État actuel (ce fichier)
│   └── [autres docs...]    # 📖 Documentation spécialisée
└── scripts/                # 🔧 Outils d'automatisation
```

---

## 🎯 **TÂCHES RESTANTES (20%)**

### Phase II (Évolutions Futures)
- **E-commerce :** Intégration Stripe/PayPal complète
- **API REST :** Pour applications mobiles
- **Collecte auto :** Événements Facebook
- **Analytics :** Statistiques détaillées

### Optimisations Phase I
- **Performance :** Cache des requêtes, optimisation images, compression assets
- **UX/UI :** Animations fluides, indicateurs de chargement, messages de confirmation
- **Tests :** Tests fonctionnels approfondis, validation sécurité
- **Monitoring :** Logs d'erreurs, métriques performance

### Maintenance Continue
- **Mises à jour :** Laravel, packages, sécurité
- **Sauvegardes :** Automatisation DB et fichiers
- **Documentation :** Mise à jour selon évolutions

---

## 🔧 **POINTS D'ATTENTION**

### Maintenance
- **Mises à jour :** Laravel et dépendances régulières
- **Sauvegardes :** DB automatiques recommandées
- **Logs :** Monitoring des erreurs
- **Performance :** Optimisation des requêtes

### Sécurité
- **HTTPS :** Obligatoire en production
- **Variables d'environnement :** Fichier `.env` protégé
- **Mises à jour sécurité :** Laravel et packages
- **Logs d'accès :** Monitoring des tentatives

---

## 📞 **CONTACT & SUPPORT**

**État du projet :** Production Ready
**Documentation principale :** `ARCHITECTURE.md`
**Spécifications :** `SPEC.md`
**Issues :** Créer dans le repo Git

---

*Ce fichier reflète l'état actuel du projet au moment de la consultation. Pour l'architecture détaillée, voir `ARCHITECTURE.md`.*
