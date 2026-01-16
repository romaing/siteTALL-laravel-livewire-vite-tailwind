#!/bin/bash

# Script de restauration du projet Danse Normandie
# Usage : ./scripts/restore_backup.sh [backup_date]
# Exemple : ./scripts/restore_backup.sh 20260110_025611

echo "🔄 Restauration du projet Danse Normandie..."

# Si aucune date n'est spécifiée, utiliser la plus récente
if [ -z "$1" ]; then
    BACKUP_DATE=$(ls backups/ | grep "siteTALL_danse_normandie_backup_" | head -1 | sed 's/siteTALL_danse_normandie_backup_\(.*\)\.tar\.gz/\1/')
    if [ -z "$BACKUP_DATE" ]; then
        echo "❌ Aucune sauvegarde trouvée dans le dossier backups/"
        exit 1
    fi
else
    BACKUP_DATE="$1"
fi

ARCHIVE_NAME="siteTALL_danse_normandie_backup_${BACKUP_DATE}.tar.gz"
MEDIA_ARCHIVE="medias_uploaded_backup_${BACKUP_DATE}.tar.gz"
DATABASE_BACKUP="database_${BACKUP_DATE}.sqlite"

echo "📅 Utilisation de la sauvegarde : $BACKUP_DATE"

# Vérifier que les fichiers existent
if [ ! -f "backups/$ARCHIVE_NAME" ]; then
    echo "❌ Archive principale introuvable : backups/$ARCHIVE_NAME"
    exit 1
fi

echo "📦 Extraction de l'archive principale..."
tar -xzf "backups/$ARCHIVE_NAME"

if [ $? -ne 0 ]; then
    echo "❌ Erreur lors de l'extraction de l'archive principale"
    exit 1
fi

echo "✅ Archive extraite avec succès"

# Restaurer la base de données si elle existe
if [ -f "backups/$DATABASE_BACKUP" ]; then
    echo "🗄️ Restauration de la base de données..."
    cp "backups/$DATABASE_BACKUP" "backend/database/database.sqlite"
    echo "✅ Base de données restaurée"
else
    echo "⚠️ Aucune sauvegarde de base de données trouvée pour cette date"
fi

# Restaurer les médias si l'archive existe
if [ -f "backups/$MEDIA_ARCHIVE" ]; then
    echo "🖼️ Restauration des médias uploadés..."
    mkdir -p backend/storage/app/public/media
    tar -xzf "backups/$MEDIA_ARCHIVE" -C .
    echo "✅ Médias restaurés"
else
    echo "⚠️ Aucune sauvegarde de médias trouvée pour cette date"
fi

echo "📦 Installation des dépendances..."

# Installer les dépendances PHP
if [ -f "backend/composer.json" ]; then
    echo "🔧 Installation des dépendances PHP..."
    cd backend
    composer install --no-dev --optimize-autoloader
    cd ..
    echo "✅ Dépendances PHP installées"
fi

# Installer les dépendances Node.js
if [ -f "package.json" ]; then
    echo "📦 Installation des dépendances Node.js..."
    npm install
    echo "✅ Dépendances Node.js installées"

    echo "🔨 Compilation des assets..."
    npm run build
    echo "✅ Assets compilés"
fi

echo ""
echo "🎯 RESTAURATION TERMINÉE !"
echo ""
echo "🚀 Pour démarrer le projet :"
echo "   cd backend"
echo "   php artisan serve --port=8000"
echo "   # Dans un autre terminal :"
echo "   npm run dev"
echo ""
echo "📍 URLs d'accès :"
echo "   Site public : http://localhost:3000/"
echo "   Administration : http://localhost:8000/admin"
echo ""
echo "⚠️ N'oubliez pas de :"
echo "   - Vérifier la configuration (.env)"
echo "   - Régénérer la clé d'application si nécessaire"
echo "   - Tester les fonctionnalités critiques"