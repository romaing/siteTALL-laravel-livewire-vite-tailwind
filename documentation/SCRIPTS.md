# 🛠️ SCRIPTS D'AUTOMATISATION

## **PRÉSENTATION**

4 scripts Bash pour gérer les images et l'automatisation du projet Danse Normandie.

---

## **1. import_real_images.sh** ⭐ **RECOMMANDÉ**

### **Description**
Importe les vraies images professionnelles depuis l'ancien CMS Strapi (`old-data-import/`).

### **Fonctionnalités**
- ✅ Copie les 12 images (danses + professeurs + stages)
- ✅ Crée automatiquement les dossiers de destination
- ✅ Génère le mapping JSON pour les URLs locales
- ✅ Affiche les statistiques d'importation

### **Utilisation**
```bash
# Rendre exécutable (première fois)
chmod +x scripts/import_real_images.sh

# Exécuter l'import
./scripts/import_real_images.sh
```

### **Résultat**
```
📸 Importation des vraies images depuis old-data-import...
🎯 Import des images de danses...
👨‍🏫 Import des images professeurs...
🎪 Import des images stages...
📋 Création du mapping JSON...
🎉 Import terminé !
```

---

## **2. create_local_images.sh**

### **Description**
Crée des images locales avec Python PIL ou ImageMagick si les vraies images ne sont pas disponibles.

### **Fonctionnalités**
- 🎨 Génère des images stylisées avec gradients
- 🔤 Ajoute le texte de chaque danse
- 📊 Crée dégradés et designs modernes
- 🔄 Fallback si PIL/ImageMagick indisponible

### **Utilisation**
```bash
./scripts/create_local_images.sh
```

### **Dépendances**
```bash
# Pour ImageMagick
brew install imagemagick  # macOS
apt-get install imagemagick  # Linux

# Pour Python PIL
pip install Pillow
```

---

## **3. extract_images.sh**

### **Description**
Extrait les images depuis des URLs externes (version simple).

### **Utilisation**
```bash
./scripts/extract_images.sh
```

---

## **4. extract_real_images.sh**

### **Description**
Version améliorée de l'extraction avec gestion d'erreurs et fallbacks.

### **Utilisation**
```bash
./scripts/extract_real_images.sh
```

---

## **📂 ORGANISATION DES SCRIPTS**

### **Permissions**
```bash
# Rendre tous les scripts exécutables
chmod +x scripts/*.sh

# Vérifier les permissions
ls -la scripts/
```

### **Structure de sortie**
```
backend/public/images/
├── danses/          # 6 images : rock, salsa, tango, valse, chachacha, rumba
├── professeurs/     # 3 images : professeur-1, professeur-2, professeur-3
├── stages/          # 3 images : stage-1, stage-2, stage-3
└── mapping.json     # Mapping des URLs locales
```

---

## **🔄 WORKFLOW RECOMMANDÉ**

### **Pour un nouveau projet**
```bash
# 1. Importer les vraies images (recommandé)
./scripts/import_real_images.sh

# 2. Vérifier le mapping généré
cat backend/public/images/mapping.json

# 3. Tester l'affichage sur le site
curl http://localhost:3000/images/danses/rock.jpg
```

### **Si les vraies images ne sont pas disponibles**
```bash
# Fallback vers les images générées
./scripts/create_local_images.sh
```

---

## **📊 STATISTIQUES D'IMPORTATION**

### **Volumes après import**
```bash
# Danses : 16.5MB total
rock.jpg: 28KB
salsa.jpg: 22KB  
tango.jpg: 1.3MB
valse.jpg: 8.2MB
chachacha.jpg: 2.2MB
rumba.jpg: 5.7MB

# Professeurs : 47KB total
professeur-1.jpg: 12KB
professeur-2.jpg: 17KB
professeur-3.jpg: 18KB

# Stages : 3.2MB total
stage-1.jpg: 34KB
stage-2.jpg: 3.1MB
stage-3.jpg: 37KB
```

---

## **🐛 DÉBOGAGE**

### **Problèmes courants**
```bash
# Permission denied
chmod +x scripts/*.sh

# Images non trouvées
ls -la old-data-import/uploads/

# Dossiers manquants
mkdir -p backend/public/images/{danses,professeurs,stages}

# Erreur de mapping
cat backend/public/images/mapping.json
```

### **Logs d'erreur**
```bash
# Rediriger les sorties vers logs
./scripts/import_real_images.sh > logs/import.log 2>&1
```

---

## **🔧 PERSONNALISATION**

### **Modifier les destinations**
Éditer les chemins dans les scripts :
```bash
# Dossier de destination
DEST_DIR="backend/public/images/danses"

# Dossier source  
SOURCE_DIR="old-data-import/uploads"
```

### **Ajouter de nouvelles images**
1. Ajouter les fichiers dans `old-data-import/uploads/`
2. Mettre à jour le script `import_real_images.sh`
3. Reconstruire le mapping JSON

---

## **📝 NOTES**

- **Source des images** : Ancien CMS Strapi (SQLite + uploads/)
- **Formats supportés** : JPG, PNG, SVG
- **Mapping JSON** : Utilisé par les templates Blade
- **Backup** : Anciennes images conservées dans `old-data-import/`

---

*Scripts maintenus dans `scripts/` - Documentation dans `documentation/`*