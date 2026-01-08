#!/bin/bash

echo "🖼️ Extraction des vraies images de la base de données..."

# Création des répertoires
cd backend
mkdir -p public/images/{danses,professeurs,stages}

cd ../old-data-import

# Extraction des images
echo "📸 Extraction des images depuis la base..."

# Extraire les images de professeurs
sqlite3 data.db "
SELECT name FROM files 
WHERE name LIKE 'prof-%' AND mime LIKE '%image%'
" | while IFS='|' read -r name; do
    if [[ -f "$name" ]]; then
        echo "  - Professeur : $name"
        cp "$name" "../backend/public/images/professeurs/"
    else
        echo "  - Fichier non trouvé : $name"
    fi
done

# Extraire les images de stages
sqlite3 data.db "
SELECT name FROM files 
WHERE name LIKE 'stage-%' AND mime LIKE '%image%'
" | while IFS='|' read -r name; do
    if [[ -f "$name" ]]; then
        echo "  - Stage : $name"
        cp "$name" "../backend/public/images/stages/"
    else
        echo "  - Fichier non trouvé : $name"
    fi
done

# Extraire les images de danse (si existent)
sqlite3 data.db "
SELECT name FROM files 
WHERE name LIKE 'danse-%' AND mime LIKE '%image%'
" | while IFS='|' read -r name; do
    if [[ -f "$name" ]]; then
        echo "  - Danse : $name"
        cp "$name" "../backend/public/images/danses/"
    else
        echo "  - Fichier non trouvé : $name"
    fi
done

echo "✅ Extraction terminée !"
echo ""
echo "📁 Répertoires créés :"
cd ../backend
ls -la public/images/
echo ""
echo "📸 Images extraites :"
echo "  Danses : $(ls public/images/danses/ | wc -l | tr -d ' ')"
echo "  Professeurs : $(ls public/images/professeurs/ | wc -l | tr -d ' ')"
echo "  Stages : $(ls public/images/stages/ | wc -l | tr -d ' ')"
echo ""

# Création du fichier de mapping pour les URLs
echo "📝 Création du mapping d'images..."

cat > ../backend/public/images/mapping.json << 'EOF'
{
    "danses": {
EOF

# Mapping des images de danse
sqlite3 data.db "
SELECT name, url FROM files 
WHERE name LIKE 'danse-%' AND mime LIKE '%image%'
" | while IFS='|' read -r name url; do
    if [[ -f "$name" ]]; then
        filename=$(basename "$name")
        echo "        \"$filename\": \"/images/danses/$filename\"," >> ../backend/public/images/mapping.json
    fi
done

# Continue le mapping
cat >> ../backend/public/images/mapping.json << 'EOF'
    },
    "professeurs": {
EOF

# Mapping des images de professeurs
sqlite3 data.db "
SELECT name, url FROM files 
WHERE name LIKE 'prof-%' AND mime LIKE '%image%'
" | while IFS='|' read -r name url; do
    if [[ -f "$name" ]]; then
        filename=$(basename "$name")
        echo "        \"$filename\": \"/images/professeurs/$filename\"," >> ../backend/public/images/mapping.json
    fi
done

# Continue le mapping
cat >> ../backend/public/images/mapping.json << 'EOF'
    },
    "stages": {
EOF

# Mapping des images de stages
sqlite3 data.db "
SELECT name, url FROM files 
WHERE name LIKE 'stage-%' AND mime LIKE '%image%'
" | while IFS='|' read -r name url; do
    if [[ -f "$name" ]]; then
        filename=$(basename "$name")
        echo "        \"$filename\": \"/images/stages/$filename\"," >> ../backend/public/images/mapping.json
    fi
done

# Termine le mapping
cat >> ../backend/public/images/mapping.json << 'EOF'
    }
}
EOF

echo "📋 Mapping d'images créé dans public/images/mapping.json"
echo "✅ Extraction terminée avec succès !"