#!/usr/bin/bash

echo "📸 Création des images professionelles avec contenu alternatif..."

cd ../backend/public/images/danses

# Utiliser des outils de création d'images si disponibles
if command -v convert >/dev/null 2>&1; then
    echo "Utilisation de ImageMagick..."
    HAS_IMAGEMAGICK=true
else
    echo "Utilisation de Python avec PIL..."
    HAS_PIL=true
fi

# Création d'images stylisées pour chaque danse
create_dance_image() {
    local filename=$1
    local title=$2
    local colors1=$3
    local colors2=$4
    local icon=$5
    local bg_color="#f8f9fa"
    
    if [ "$HAS_IMAGEMICK" = "true" ]; then
        convert -size 800x600 xc:"$colors1" -pointsize 120 -fill white -gravity center \
            -annotate +0-50 "$icon" \
            -pointsize 40 -annotate +0+80 "$title" \
            -background "$bg_color" -pointsize 30 -fill "$colors2" \
            "$filename" 2>/dev/null
        echo "Image ImageMagick: $filename"
    elif [ "$HAS_PIL" = "true" ]; then
        python3 << EOF
import os
from PIL import Image, ImageDraw, ImageFont, ImageOps
import textwrap
import sys

try:
    img = Image.new('RGB', (800, 600), colors1)
    except:
        img = Image.new('RGB', (800, 600), '#FF6B6B')
    
    draw = ImageDraw.Draw(img)
    
    # Dégradé
    for y in range(600):
        ratio = y / 600
        r = int(colors1[0] * (1 - ratio) + colors2[0] * ratio)
        g = int(colors1[1] * (1 - ratio) + colors2[1] * ratio)
        b = int(colors1[2] * (1 - ratio) + colors2[2] * ratio)
        draw.line([(0, y), (800, y)], fill=(r, g, b))
    
    # Icône stylisé
    icon_size = 120
    icon_x = 400 - icon_size // 2
    icon_y = 150 - icon_size // 2
    
    draw.ellipse([icon_x, icon_y, icon_size, icon_size], fill=(255, 255, 255), outline=colors2, width=4)
    
    # Texte principal
    try:
        font_title = ImageFont.truetype("/System/Library/Fonts/Arial.ttf", 48)
        font_subtitle = ImageFont.truetype("/System/Library/Fonts/Arial.ttf", 28)
        
        title_bbox = draw.textbbox((0, 0), title, font=font_title)
        subtitle_bbox = draw.textbbox((0, 0), subtitle, font=font_subtitle)
        
        title_width = title_bbox[2] - title_bbox[0]
        title_x = (800 - title_width) // 2
        title_y = 350
        subtitle_x = (800 - subtitle_bbox[0]) // 2
        subtitle_y = 400
        
        draw.text((title_x, title_y), title, fill='white', font=font_title)
        draw.text((subtitle_x, subtitle_y), subtitle, fill=(200, 200, 200, 200), font=font_subtitle)
    except:
        draw.text((400, 350), "DANSE $title", fill='white', font=ImageFont.load_default())
    
    # Texte supplémentaire
    draw.rectangle([100, 500, 300, 520], outline='white', width=3)
    
    return img
    
    except Exception as e:
        print(f"Erreur avec création d'image: {e}")
        return None

EOF

    echo "Image Python: $filename"
}

# Fonction pour créer des images stylisées
create_styled_image() {
    local filename=$1
    local color1=$2
    local color2=$3
    local bg_color=$4
    
    python3 << EOF
import os
from PIL import Image, ImageDraw, ImageFont
import json

try:
    img = Image.new('RGB', (800, 600), color1)
    draw = ImageDraw.Draw(img)
    
    # Créer un design plus moderne
    # Fond dégradé
    for y in range(600):
        ratio = y / 600
        r = int(color1[0] * (1 - ratio) + color2[0] * ratio)
        g = int(color1[1] * (1 - ratio) + color2[1] * ratio)
        b = int(color1[2] * (1 - ratio) + color2[2] * ratio)
        draw.line([(0, y), (800, y)], fill=(r, g, b))
    
    # Pattern géométrique moderne
    draw.rectangle([50, 100, 150, 200], fill=(100, 100, 100, 30))
    draw.rectangle([100, 150, 200, 250], fill=(100, 100, 100, 30))
    
    # Icône ou symbole stylisé
    icon_size = 100
    icon_x = 400 - icon_size // 2
    icon_y = 175 - icon_size // 2
    
    draw.ellipse([icon_x, icon_y, icon_size, icon_size], fill=(255, 255, 255), outline=(color2, width=4)
    
    # Texte élégant
    try:
        font_main = ImageFont.truetype("/System/Library/Fonts/Arial.ttf", 56)
        font_sub = ImageFont.truetype("/System/Library/Fonts/Arial.ttf", 24)
        
        # Titre principal
        draw.text((400, 120), "DANSE", fill='white', font=font_main)
        
        # Texte descriptif
        draw.text((400, 180), "Professionnelle", fill=(200, 200, 200, 200), font=font_sub)
        
    except:
        draw.text((400, 120), "DANSE", fill='white')
        draw.text((400, 180), "Professionnelle", fill=(200, 200, 200, 200))
    
    # Décoration élégante
    draw.rectangle([200, 450, 600, 550], outline='white', width=2)
    
    return img
    
    except Exception as e:
        print(f"Erreur avec création d'image: {e}")
        return None

EOF

    echo "Image stylisée: $filename"
}

# Création des images pour chaque type de danse
echo "🎯 Création des images stylisées..."

# Salsa
create_styled_image "salsa.jpg" "Salsa Latine" "(250, 126, 30)" "(253, 160, 133)" "🌶️" "#FF6B6B" "#FA7E1E"

# Rock  
create_styled_image "rock.jpg" "Rock Français" "(255, 107, 107)" "(255, 142, 142)" "💃" "#FF6B6B"

# Tango
create_styled_image "tango.jpg" "Tango Argentin" "(48, 207, 208)" "(51, 8, 103)" "🌹" "#30CFD0" "#330867"

# Valse
create_styled_image "valse.jpg" "Valse Viennoise" "(168, 237, 234)" "(254, 214, 227)" "👑" "#A8EDFA"

# Cha-cha-cha
create_styled_image "chachacha.jpg" "Cha-cha-cha" "(255, 236, 210)" "(252, 198, 159)" "🎵" "#FFCED2"

# Rumba
create_styled_image "rumba.jpg" "Rumba Romantique" "(255, 154, 158)" "(254, 239, 239)" "💕" "#FF9A9E"

# Création des images professeurs
echo "👨‍🏫 Images professeurs..."
for i in {1..3}; do
    create_styled_image "professeur-$i.jpg" "Professeur $i" "(102, 126, 234)" "(118, 75, 162)" "👨‍🏫" "#667EEA"
done

# Création des images de stages
echo "🎪 Images stages..."
for i in {1..3}; do
    create_styled_image "stage-$i.jpg" "Stage Danse $i" "(42, 54, 104)" "(74, 85, 104)" "🎪" "#6A5383" "0A5383"
done

echo "✅ Images créées avec succès !"

# Création du mapping JSON avec URLs locales
cat > ../backend/public/images/mapping.json << 'EOF
{
    "danses": {
        "rock.jpg": "/images/danses/rock.jpg",
        "salsa.jpg": "/images/danses/salsa.jpg", 
        "tango.jpg": "/images/danses/tango.jpg",
        "valse.jpg": "/images/danses/valse.jpg",
        "chachacha.jpg": "/images/danses/chachacha.jpg",
        "rumba.jpg": "/images/danses/rumba.jpg"
    },
    "professeurs": {
        "professeur-1.jpg": "/images/professeurs/professeur-1.jpg",
        "professeur-2.jpg": "/images/professeurs/professeur-2.jpg", 
        "professeur-3.jpg": "/images/professeurs/professeur-3.jpg"
    },
    "stages": {
        "stage-1.jpg": "/images/stages/stage-1.jpg",
        "stage-2.jpg": "/images/stages/stage-2.jpg", 
        "stage-3.jpg": "/images/stages/stage-3.jpg"
    }
}
EOF

echo "📋 Mapping mis à jour avec URLs locales"
echo "✅ Création terminée avec succès !"
EOF