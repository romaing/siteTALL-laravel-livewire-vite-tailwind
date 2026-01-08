# 📚 INDEX DOCUMENTATION

## **📋 Fichiers de documentation**

### **🎯 Plan projet**
- **[PLAN_PHASE_I.md](./plan-projet/PLAN_PHASE_I.md)** 
  - Plan détaillé complet du projet Phase I
  - Statut : 98% terminé
  - Architecture, fonctionnalités, prochaines étapes

### **🏗️ Architecture technique**
- **[ARCHITECTURE.md](./documentation/ARCHITECTURE.md)**
  - Stack technologique complet
  - Structure des dossiers et fichiers
  - Modèles de données et composants Livewire
  - Design system et performances

### **🛠️ Scripts d'automatisation**
- **[SCRIPTS.md](./documentation/SCRIPTS.md)**
  - Documentation des 4 scripts Bash
  - Workflow recommandé
  - Débogage et personnalisation

---

## **🚀 DÉMARRAGE RAPIDE**

### **Installation du projet**
```bash
# 1. Importer les vraies images (recommandé)
./scripts/import_real_images.sh

# 2. Démarrer Laravel Backend
cd backend && php artisan serve --port=8000

# 3. Accéder au site
# Public : http://localhost:3000/
# Admin  : http://localhost:3000/admin/dashboard
```

### **Vérifier l'installation**
```bash
# Vérifier les images
ls -la backend/public/images/{danses,professeurs,stages}/

# Vérifier le mapping
cat backend/public/images/mapping.json

# Tester l'accès
curl http://localhost:3000/images/danses/rock.jpg
```

---

## **📊 ÉTAT ACTUEL DU PROJET**

### **✅ Terminé (98%)**
- [x] Architecture Laravel Livewire complète
- [x] Base de données avec 5 modèles Eloquent  
- [x] Interface admin fonctionnelle
- [x] Design moderne responsive
- [x] Vraies images professionnelles (12 fichiers)
- [x] Scripts d'automatisation documentés
- [x] Organisation des fichiers optimisée

### **🔄 Reste à faire**
- [ ] Pages détaillées danses (4 pages restantes)
- [ ] Tests finaux
- [ ] Documentation utilisateur finale

---

## **📂 ARBORESCENCE CLÉ**

```
siteTALL/
├── 📁 backend/                    # Application Laravel
│   ├── 📁 app/Livewire/           # Composants admin
│   ├── 📁 resources/views/        # Templates Blade
│   └── 📁 public/images/          # Images professionnelles
├── 📁 scripts/                    # 4 scripts Bash
├── 📁 documentation/              # Docs techniques
├── 📁 plan-projet/               # Plan projet
└── 📁 old-data-import/           # Données source
```

---

## **🔗 LIENS UTILES**

### **Accès application**
- **Site public** : http://localhost:3000/
- **Admin dashboard** : http://localhost:3000/admin/dashboard

### **Scripts principaux**
- `./scripts/import_real_images.sh` ⭐ 
- `./scripts/create_local_images.sh`
- `./scripts/extract_images.sh`
- `./scripts/extract_real_images.sh`

### **Fichiers de configuration**
- `backend/public/images/mapping.json` - URLs images
- `backend/routes/web.php` - Routes application
- `backend/.env` - Configuration environnement

---

## **📈 STATISTIQUES**

### **Volumes de code**
- **Backend** : ~15 fichiers PHP/Livewire
- **Frontend** : ~10 templates Blade
- **Images** : 12 fichiers (19.8MB)
- **Scripts** : 4 scripts Bash
- **Documentation** : 3 fichiers markdown

### **Performance**
- **Chargement** : <2s avec images
- **Responsive** : Mobile & desktop
- **Sécurité** : Routes protégées, validation

---

## **🎯 PROCHAINES ÉTAPES**

1. **Finalisation** : 4 pages de danses restantes
2. **Tests** : Validation complète fonctionnelle
3. **Phase II** : E-commerce, réservations, API REST

---

*Dernière mise à jour : 08 Janvier 2026*  
*Projet : Danse Normandie - Phase I*  
*Technologie : Laravel Livewire + Tailwind CSS*