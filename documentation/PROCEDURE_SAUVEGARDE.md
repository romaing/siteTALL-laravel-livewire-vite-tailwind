# 📋 PROCÉDURE DE SAUVEGARDE COMPLÈTE

## **🎯 Objectif**

Procédure standardisée pour sauvegarder complètement le projet avec toutes les modifications, base, données et historique.

---

## **📝 Checklist de Sauvegarde**

### **1. Mise à jour de la Documentation**

```bash
# Vérifier et mettre à jour le README.md
- [ ] Fonctionnalités récentes ajoutées
- [ ] Statistiques du projet mises à jour
- [ ] Date de dernière mise à jour
- [ ] Statut du projet actuel
```

### **2. Sauvegarde de la Base de Données**

```bash
# Exécuter le script de sauvegarde
cd /path/to/project
./scripts/backup_database.sh

# Vérifications post-sauvegarde
- [ ] Fichier créé dans backups/
- [ ] Taille du fichier cohérente
- [ ] Anciennes sauvegardes nettoyées (max 10)
```

### **3. Préparation du Commit**

```bash
# Vérifier l'état des fichiers
git status

# Stager tous les changements
git add .

# Vérifications avant commit
- [ ] Aucun fichier sensible stagé (.env, clés, etc.)
- [ ] Tous les fichiers nécessaires présents
- [ ] Messages d'erreur/erreurs corrigés
```

### **4. Création du Commit**

```bash
# Format du message de commit
git commit -m "✨ [Titre concis]

[Description détaillée des changements]
- 🎯 Fonctionnalités ajoutées
- 🔧 Améliorations techniques
- 🐛 Corrections de bugs
- 📚 Documentation mise à jour
- 💾 Données sauvegardées

[Impact sur l'utilisateur/développeur]"

# Exemples de types de commits :
# ✨ Nouvelle fonctionnalité
# 🐛 Correction de bug
# 🔧 Amélioration technique
# 📚 Documentation
# 🎨 Amélioration UI/UX
# 🔄 Refactoring
# 💾 Sauvegarde/Données
```

### **5. Vérifications Post-Commit**

```bash
# Vérifier l'historique
git log --oneline -5

# Vérifications
- [ ] Commit créé avec le bon message
- [ ] Tous les fichiers inclus
- [ ] Historique propre et lisible
- [ ] Pas de fichiers non désirés
```

---

## **🚨 Points d'Attention**

### **Fichiers à NE PAS committer**

- ❌ `.env` (variables d'environnement)
- ❌ Clés API privées
- ❌ Fichiers de cache (`storage/framework/cache/`)
- ❌ Logs sensibles
- ❌ Données de production réelles

### **Fichiers à VÉRIFIER avant commit**

- ✅ Scripts fonctionnels (`scripts/*.sh`)
- ✅ Migrations de base de données
- ✅ Configuration Vite/Laravel
- ✅ Assets optimisés
- ✅ Tests (si présents)

---

## **📊 Métriques de Suivi**

### **Évolution du projet**

- **Commits** : [Nombre actuel]
- **Fichiers** : [Nombre de fichiers trackés]
- **Taille repo** : [Taille actuelle]
- **Sauvegardes DB** : [Nombre de sauvegardes]

### **Couverture fonctionnelle**

- ✅ Architecture Laravel Livewire
- ✅ Interface admin complète
- ✅ Gestionnaire de médias
- ✅ Relations base de données
- ✅ Scripts d'automatisation
- ✅ Documentation complète

---

## **🔄 Procédure d'Urgence**

### **Si commit problématique**

```bash
# Annuler le dernier commit (soft reset)
git reset --soft HEAD~1

# Vérifier les fichiers
git status

# Refaire le commit correctement
git add [fichiers]
git commit -m "[message corrigé]"
```

### **Si sauvegarde corrompue**

```bash
# Restaurer depuis une sauvegarde précédente
cp backups/database_[date].sqlite database/database.sqlite

# Vérifier l'intégrité
php artisan tinker --execute="echo 'Tables: ' . \DB::select('SELECT name FROM sqlite_master WHERE type=\"table\"')"

# Relancer les migrations si nécessaire
php artisan migrate:fresh --seed
```

---

## **📈 Améliorations Futures**

- [ ] Automatisation complète du processus
- [ ] Tests automatiques avant commit
- [ ] Validation des migrations
- [ ] Nettoyage automatique des anciens fichiers
- [ ] Notifications de sauvegarde réussie

---

_Procédure créée le : 09 Janvier 2026_
_Dernière mise à jour : 09 Janvier 2026_
_Version : 1.0_
