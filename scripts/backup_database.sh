#!/bin/bash

# Script de sauvegarde de la base de données Laravel
# Usage : ./scripts/backup_database.sh

echo "🗄️ Sauvegarde de la base de données..."

# Date du jour
DATE=$(date +%Y%m%d_%H%M%S)

# Création du dossier de sauvegarde si nécessaire
mkdir -p backups

# Sauvegarde de la base de données SQLite
cd backend
if [ -f "database/database.sqlite" ]; then
    cp database/database.sqlite ../backups/database_$DATE.sqlite
    echo "✅ Base SQLite sauvegardée : backups/database_$DATE.sqlite"
elif [ -f "database/database.sqlite3" ]; then
    cp database/database.sqlite3 ../backups/database_$DATE.sqlite3
    echo "✅ Base SQLite3 sauvegardée : backups/database_$DATE.sqlite3"
else
    echo "⚠️ Aucune base de données SQLite trouvée"
fi

# Sauvegarde MySQL/MariaDB si configuré
if [ ! -z "$DB_DATABASE" ] && [ "$DB_CONNECTION" = "mysql" ]; then
    mysqldump -u $DB_USERNAME -p$DB_PASSWORD $DB_DATABASE > ../backups/database_$DATE.sql
    echo "✅ Base MySQL sauvegardée : backups/database_$DATE.sql"
fi

# Nettoyage des anciennes sauvegardes (garde les 10 dernières)
cd ../backups
ls -t database_* | tail -n +11 | xargs -r rm

echo "🧹 Anciennes sauvegardes nettoyées (10 dernières conservées)"
echo "📋 Liste des sauvegardes disponibles :"
ls -lah database_*

echo "✅ Sauvegarde terminée !"