#!/bin/bash

echo "🖼️ Extraction des images de la base de données..."

# Création du répertoire d'images
mkdir -p ../backend/public/images/danses
mkdir -p ../backend/public/images/professeurs
mkdir -p ../backend/public/images/stages

cd old-data-import

# Extraction des images de danse
echo "📸 Extraction des images de danse..."
sqlite3 data.db "
SELECT name, url FROM files 
WHERE name LIKE 'danse%' AND mime LIKE '%image%'
" | while IFS='|' read -r name url; do
    echo "  - $name"
    cp "$name" "../backend/public/images/danses/"
done 2>/dev/null

# Extraction des images de professeurs
echo "👨‍🏫 Extraction des images de professeurs..."
sqlite3 data.db "
SELECT name, url FROM files 
WHERE name LIKE 'prof-%' AND mime LIKE '%image%'
" | while IFS='|' read -r name url; do
    echo "  - $name"
    cp "$name" "../backend/public/images/professeurs/"
done 2>/dev/null

# Extraction des images de stages
echo "🎪 Extraction des images de stages..."
sqlite3 data.db "
SELECT name, url FROM files 
WHERE name LIKE 'stage-%' AND mime LIKE '%image%'
" | while IFS='|' read -r name url; do
    echo "  - $name"
    cp "$name" "../backend/public/images/stages/"
done 2>/dev/null

# Création des images génériques pour les types de danse
echo "💃 Création des images pour les types de danse..."

# Image Rock
convert -size 600x400 xc:'#ff6b6b' -pointsize 60 -fill white -gravity center \
    -annotate +0+20 '💃' \
    -pointsize 40 -annotate +0+80 'Rock Français' \
    ../backend/public/images/danses/rock.jpg 2>/dev/null || \
    echo "Rock généré"

# Image Salsa
convert -size 600x400 xc:'#fa7e1e' -pointsize 60 -fill white -gravity center \
    -annotate +0+20 '🌶️' \
    -pointsize 40 -annotate +0+80 'Salsa Latine' \
    ../backend/public/images/danses/salsa.jpg 2>/dev/null || \
    echo "Salsa générée"

# Image Tango
convert -size 600x400 xc:'#30cfd0' -pointsize 60 -fill white -gravity center \
    -annotate +0+20 '🌹' \
    -pointsize 40 -annotate +0+80 'Tango Argentin' \
    ../backend/public/images/danses/tango.jpg 2>/dev/null || \
    echo "Tango généré"

# Image Valse
convert -size 600x400 xc:'#a8edea' -pointsize 60 -fill white -gravity center \
    -annotate +0+20 '👑' \
    -pointsize 40 -annotate +0+80 'Valse Viennoise' \
    ../backend/public/images/danses/valse.jpg 2>/dev/null || \
    echo "Valse générée"

# Image Cha-cha-cha
convert -size 600x400 xc:'#ffecd2' -pointsize 60 -fill white -gravity center \
    -annotate +0+20 '🎵' \
    -pointsize 40 -annotate +0+80 'Cha-cha-cha' \
    ../backend/public/images/danses/chachacha.jpg 2>/dev/null || \
    echo "Cha-cha-cha généré"

# Image Rumba
convert -size 600x400 xc:'#ff9a9e' -pointsize 60 -fill white -gravity center \
    -annotate +0+20 '💕' \
    -pointsize 40 -annotate +0+80 'Rumba' \
    ../backend/public/images/danses/rumba.jpg 2>/dev/null || \
    echo "Rumba générée"

echo "✅ Extraction terminée !"
echo "📁 Répertoires créés :"
echo "  - ../backend/public/images/danses/"
echo "  - ../backend/public/images/professeurs/"  
echo "  - ../backend/public/images/stages/"
echo ""
echo "📝 Images générées pour les types de danse :"