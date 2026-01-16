#!/bin/bash

# Script de sauvegarde complète du projet Danse Normandie
# Usage : ./scripts/backup_complete.sh

echo "🗄️ Sauvegarde complète du projet Danse Normandie..."

# Date du jour
DATE=$(date +%Y%m%d_%H%M%S)
PROJECT_NAME="siteTALL_danse_normandie"
BACKUP_DIR="backups"
ARCHIVE_NAME="${PROJECT_NAME}_backup_$DATE.tar.gz"

# Création du dossier de sauvegarde si nécessaire
mkdir -p "$BACKUP_DIR"

echo "📦 Création de l'archive complète..."

# Créer l'archive en excluant les dossiers volumineux/non-essentiels
tar -czf "$BACKUP_DIR/$ARCHIVE_NAME" \
    --exclude='node_modules' \
    --exclude='.git' \
    --exclude='storage/app/public/media' \
    --exclude='storage/logs/*.log' \
    --exclude='*.log' \
    --exclude='backups/*.tar.gz' \
    --exclude='backend/vendor' \
    --exclude='backend/storage/framework/cache' \
    --exclude='backend/storage/framework/sessions' \
    --exclude='backend/storage/framework/views' \
    --exclude='backend/bootstrap/cache' \
    ./

if [ $? -eq 0 ]; then
    echo "✅ Archive créée : $BACKUP_DIR/$ARCHIVE_NAME"

    # Calculer la taille
    SIZE=$(du -h "$BACKUP_DIR/$ARCHIVE_NAME" | cut -f1)
    echo "📏 Taille de l'archive : $SIZE"

    # Nettoyer les anciennes archives (garder les 5 dernières)
    echo "🧹 Nettoyage des anciennes archives..."
    cd "$BACKUP_DIR"
    ls -t *.tar.gz 2>/dev/null | tail -n +6 | xargs -r rm -f
    echo "📋 Archives conservées :"
    ls -lah *.tar.gz 2>/dev/null || echo "Aucune archive trouvée"

    echo ""
    echo "📋 CONTENU DE LA SAUVEGARDE :"
    echo "├── ✅ Code source complet (Laravel + Livewire)"
    echo "├── ✅ Configuration et routes"
    echo "├── ✅ Templates Blade et vues"
    echo "├── ✅ Assets compilés (CSS/JS)"
    echo "├── ✅ Images statiques (danses, stages)"
    echo "├── ✅ Documentation complète"
    echo "├── ✅ Scripts d'automatisation"
    echo "├── ✅ Base de données SQLite (séparée)"
    echo "└── ✅ Médias uploadés (séparés)"
    echo ""
    echo "📍 Les éléments suivants sont EXCLUS (pour optimiser la taille) :"
    echo "├── ❌ node_modules/ (réinstallable avec npm install)"
    echo "├── ❌ vendor/ (réinstallable avec composer install)"
    echo "├── ❌ storage/framework/cache/ (recalculable)"
    echo "├── ❌ logs/*.log (historique non essentiel)"
    echo "└── ❌ backups/*.tar.gz (archives précédentes)"

else
    echo "❌ Erreur lors de la création de l'archive"
    exit 1
fi

echo ""
echo "🎯 SAUVEGARDE TERMINÉE !"
echo "📁 Archive : $BACKUP_DIR/$ARCHIVE_NAME"
echo ""
echo "💡 Pour restaurer :"
echo "   tar -xzf $BACKUP_DIR/$ARCHIVE_NAME"
echo "   cd siteTALL"
echo "   composer install"
echo "   npm install"
echo "   cp ../backups/database_recent.sqlite backend/database/database.sqlite"