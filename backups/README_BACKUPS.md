# 📦 SAUVEGARDES - Projet Danse Normandie

**Dernière sauvegarde complète :** 10 Janvier 2026 - 02:56

## 📋 Fichiers de sauvegarde

### 🗄️ Base de données
- **Fichier :** `database_20260110_025556.sqlite`
- **Taille :** 284 KB
- **Contenu :** Toutes les données (professeurs, cours, stages, médias, etc.)
- **Fréquence :** Automatique via script `backup_database.sh`

### 📦 Archive complète du projet
- **Fichier :** `siteTALL_danse_normandie_backup_20260110_025611.tar.gz`
- **Taille :** 43 MB
- **Contenu :** Code source complet + configuration + assets
- **Exclusions :** node_modules, vendor, cache, logs (réinstallables)

### 🖼️ Médias uploadés
- **Fichier :** `medias_uploaded_backup_20260110_025611.tar.gz`
- **Taille :** 1.4 MB
- **Contenu :** Images uploadées par les administrateurs
- **Emplacement :** `backend/storage/app/public/media/`

## 🔄 Scripts disponibles

### Sauvegarde
```bash
# Sauvegarde de la base de données uniquement
./scripts/backup_database.sh

# Sauvegarde complète du projet
./scripts/backup_complete.sh
```

### Restauration
```bash
# Restauration complète (dernière sauvegarde)
./scripts/restore_backup.sh

# Restauration d'une sauvegarde spécifique
./scripts/restore_backup.sh 20260110_025611
```

## 📊 État actuel du projet

### ✅ Fonctionnalités implémentées
- **Architecture complète :** Laravel 12.45.2 + Livewire 3.7.3
- **Interface admin :** SB Admin 2 avec navigation WordPress-like
- **Gestion des contenus :** CRUD complet pour toutes les entités
- **Système de médias :** Upload, organisation, MediaPicker intégré
- **Base de données :** SQLite avec 12 modèles et relations complexes
- **Authentification :** Laravel Breeze (interface à finaliser)
- **Slider hero :** 3 slides dynamiques avec navigation manuelle
- **Responsive :** Compatible mobile/desktop
- **Performance :** Assets optimisés, cache activé

### 📈 Statistiques du projet
- **Code PHP :** ~35 fichiers (12 modèles, contrôleurs Livewire)
- **Templates :** ~25 vues Blade (admin + public)
- **Base de données :** 12 tables avec relations many-to-many
- **Images :** 23 fichiers médias organisés
- **Scripts :** 4 scripts Bash d'automatisation
- **Documentation :** 9 fichiers markdown complets

### 🔧 Technologies utilisées
- **Backend :** Laravel 12.45.2, Livewire 3.7.3, SQLite/PostgreSQL
- **Frontend :** Bootstrap 5.3, JavaScript vanilla, Vite
- **Media :** Gestion avancée avec collections organisées
- **Sécurité :** CSRF, validation, routes protégées

## 🚀 Démarrage rapide (après restauration)

```bash
# Depuis le dossier du projet restauré
cd siteTALL

# Installation des dépendances
composer install
npm install

# Restauration de la base de données
cp ../backups/database_20260110_025556.sqlite backend/database/database.sqlite

# Démarrage des serveurs
cd backend && php artisan serve --port=8000
# Dans un autre terminal :
npm run dev
```

## 📍 URLs d'accès
- **Site public :** http://localhost:3000/
- **Administration :** http://localhost:8000/admin
- **Login admin :** À configurer dans `.env`

## ⚠️ Points d'attention

### Sécurité
- Régénérer les clés d'application après restauration
- Vérifier la configuration `.env`
- Mettre à jour les mots de passe admin

### Performance
- Exécuter `php artisan config:cache` en production
- Optimiser les images avec des outils externes si nécessaire
- Vérifier les permissions des dossiers storage/

### Maintenance
- Sauvegarde automatique recommandée hebdomadaire
- Monitoring des logs d'erreur
- Mise à jour régulière des dépendances

---

**📅 Dernière mise à jour :** 10 Janvier 2026
**🏷️ Version :** Phase I - Production Ready
**📧 Contact :** Pour toute question sur la restauration