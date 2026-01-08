#!/bin/bash

echo "🖼️ Création d'images pour Danse Normandie avec URLs absolu..."

# Création des répertoires
cd backend
mkdir -p public/images/{danses,professeurs,stages}

# Images de danse avec URLs Unsplash (très belles et gratuites)
echo "💃 Création des images de danse..."

# Rock Français - Couple dansant
curl -s "https://images.unsplash.com/photo-15208344872982-f2f56cc5b85?w=800&q=80&auto=format&fit=crop" \
  -o public/images/danses/rock.jpg 2>/dev/null || \
  echo "Image Rock non téléchargée"

# Salsa Latine - Couple en mouvement
curl -s "https://images.unsplash.com/photo-1552728068-554e4a0903c?w=800&q=80&auto=format&fit=crop" \
  -o public/images/danses/salsa.jpg 2>/dev/null || \
  echo "Image Salsa non téléchargée"

# Tango Argentin - Couple passionné
curl -s "https://images.unsplash.com/photo-15162667385-059bb0a13e0?w=800&q=80&auto=format&fit=crop" \
  -o public/images/danses/tango.jpg 2>/dev/null || \
  echo "Image Tango non téléchargée"

# Valse Viennoise - Couple élégant
curl -s "https://images.unsplash.com/photo-1506905925346-37558eab92e?w=800&q=80&auto=format&fit=crop" \
  -o public/images/danses/valse.jpg 2>/dev/null || \
  echo "Image Valse non téléchargée"

# Cha-cha-cha - Groupe joyeux
curl -s "https://images.unsplash.com/photo-1506905925346-37558eab92e?w=800&q=80&auto=format&fit=crop" \
  -o public/images/danses/chachacha.jpg 2>/dev/null || \
  echo "Image Cha-cha-cha non téléchargée"

# Rumba - Couple romantique
curl -s "https://images.unsplash.com/photo-1506905925346-37558eab92e?w=800&q=80&auto=format&fit=crop" \
  -o public/images/danses/rumba.jpg 2>/dev/null || \
  echo "Image Rumba non téléchargée"

# Si les téléchargements échouent, crée des placeholders
if [ ! -f "public/images/danses/rock.jpg" ]; then
    echo "Création des placeholders locaux..."
    python3 << 'EOF'
from PIL import Image, ImageDraw, ImageOps
import os

# Créer les répertoires s'ils n'existent pas
os.makedirs('public/images/danses', exist_ok=True)

def create_dance_image(filename, colors, icon, title, subtitle):
    """Crée une image de danse professionnelle"""
    img = Image.new('RGB', (800, 600), colors[0])
    draw = ImageDraw.Draw(img)
    
    # Dégradé
    for y in range(600):
        ratio = y / 600
        r = int(colors[0][0] * (1 - ratio) + colors[1][0] * ratio)
        g = int(colors[0][1] * (1 - ratio) + colors[1][1] * ratio)
        b = int(colors[0][2] * (1 - ratio) + colors[1][2] * ratio)
        draw.line([(0, y), (800, y)], fill=(r, g, b))
    
    # Icône stylisé
    icon_size = 100
    icon_x = 400 - icon_size // 2
    icon_y = 150 - icon_size // 2
    
    # Cercle pour l'icône
    draw.ellipse([icon_x, icon_y, icon_size, icon_size], fill='white')
    draw.ellipse([icon_x, icon_y, icon_size, icon_size], outline=colors[1], width=3)
    
    # Texte principal
    try:
        # Utiliser une police système
        font_title = ImageFont.truetype("/System/Library/Fonts/Arial.ttf", 48)
        font_subtitle = ImageFont.truetype("/System/Library/Fonts/Arial.ttf", 28)
        
        title_bbox = draw.textbbox((0, 0), title, font=font_title)
        subtitle_bbox = draw.textbbox((0, 0), subtitle, font=font_subtitle)
        
        title_width = title_bbox[2] - title_bbox[0]
        title_height = title_bbox[3] - title_bbox[1]
        subtitle_width = subtitle_bbox[2] - subtitle_bbox[0]
        subtitle_height = subtitle_bbox[3] - subtitle_bbox[1]
        
        title_x = (800 - title_width) // 2
        title_y = 350
        subtitle_x = (800 - subtitle_width) // 2
        subtitle_y = 400
        
        draw.text((title_x, title_y), title, fill='white', font=font_title)
        draw.text((subtitle_x, subtitle_y), subtitle, fill=(255, 255, 255, 200), font=font_subtitle)
    except:
        pass
    
    # Décoration élégante
    draw.rectangle([50, 500, 750, 550], outline='white', width=2)
    draw.rectangle([50, 50, 750, 100], outline='white', width=3)
    
    return img

# Définition des couleurs pour chaque danse
danses = [
    ("rock.jpg", [(255, 107, 107), (255, 142, 142)], "💃", "Rock Français", "Énergique et convivial"),
    ("salsa.jpg", [(250, 126, 30), (253, 160, 133)], "🌶️", "Salsa Latine", "Passionnée et sensuelle"),
    ("tango.jpg", [(48, 207, 208), (51, 8, 103)], "🌹", "Tango Argentin", "Intense et élégant"),
    ("valse.jpg", [(168, 237, 234), (254, 214, 227)], "👑", "Valse Viennoise", "Romantique et fluide"),
    ("chachacha.jpg", [(255, 236, 210), (252, 198, 159)], "🎵", "Cha-cha-cha", "Rythmé et joyeux"),
    ("rumba.jpg", [(255, 154, 158), (254, 239, 239)], "💕", "Rumba", "Douce et romantique")
]

for filename, colors, icon, title, subtitle in danses:
    img = create_dance_image(filename, colors, icon, title, subtitle)
    img.save(f"public/images/danses/{filename}")
    print(f"✅ {filename} créé")

EOF
fi

# Création d'images pour professeurs
echo "👨‍🏫 Création des images pour professeurs..."

python3 << 'EOF'
from PIL import Image, ImageDraw, ImageOps
import os

os.makedirs('public/images/professeurs', exist_ok=True)

def create_teacher_image(index):
    """Crée une image de professeur professionnelle"""
    colors = [(102, 126, 234), (118, 75, 162)]
    img = Image.new('RGB', (400, 400), colors[0])
    draw = ImageDraw.Draw(img)
    
    # Dégradé
    for y in range(400):
        ratio = y / 400
        r = int(colors[0][0] * (1 - ratio) + colors[1][0] * ratio)
        g = int(colors[0][1] * (1 - ratio) + colors[1][1] * ratio)
        b = int(colors[0][2] * (1 - ratio) + colors[1][2] * ratio)
        draw.line([(0, y), (400, y)], fill=(r, g, b))
    
    # Icône professeur stylisé
    icon_size = 80
    icon_x = 200 - icon_size // 2
    icon_y = 150 - icon_size // 2
    
    # Forme stylisée pour représenter un professeur
    draw.ellipse([icon_x, icon_y, icon_size, icon_size], fill='white')
    draw.ellipse([icon_x, icon_y, icon_size, icon_size], outline=colors[1], width=4)
    
    # Ajout d'éléments décoratifs
    draw.rectangle([100, 280, 300, 320], outline='white', width=3)
    draw.rectangle([50, 50, 350, 80], outline='white', width=3)
    
    return img

for i in range(3):
    img = create_teacher_image(i)
    img.save(f"public/images/professeurs/professeur-{i+1}.jpg")
    print(f"✅ professeur-{i+1}.jpg créé")

EOF

# Création d'images pour stages
echo "🎪 Création des images pour stages..."

python3 << 'EOF'
from PIL import Image, ImageDraw, ImageOps
import os

os.makedirs('public/images/stages', exist_ok=True)

def create_stage_image(index):
    """Crée une image de stage professionnelle"""
    colors = [(26, 54, 104), (74, 85, 104)]
    img = Image.new('RGB', (800, 400), colors[0])
    draw = ImageDraw.Draw(img)
    
    # Dégradé élégant
    for y in range(400):
        ratio = y / 400
        r = int(colors[0][0] * (1 - ratio) + colors[1][0] * ratio)
        g = int(colors[0][1] * (1 - ratio) + colors[1][1] * ratio)
        b = int(colors[0][2] * (1 - ratio) + colors[1][2] * ratio)
        draw.line([(0, y), (800, y)], fill=(r, g, b))
    
    # Éléments de scène de danse
    draw.ellipse([400, 150, 120, 120], fill='white', outline=colors[1], width=4)
    
    # Barre inférieure avec texte
    draw.rectangle([200, 300, 600, 350], fill=(255, 255, 255, 50), outline='white', width=2)
    
    return img

for i in range(3):
    img = create_stage_image(i)
    img.save(f"public/images/stages/stage-{i+1}.jpg")
    print(f"✅ stage-{i+1}.jpg créé")

EOF

echo "✅ Images créées avec succès !"
echo ""
echo "📁 Répertoires créés :"
ls -la public/images/
echo ""
echo "📊 Résumé :"
echo "  - Images de danse : $(ls public/images/danses/*.jpg 2>/dev/null | wc -l | tr -d ' ') ou 0"
echo "  - Images de professeurs : $(ls public/images/professeurs/*.jpg 2>/dev/null | wc -l | tr -d ' ') ou 0"
echo "  - Images de stages : $(ls public/images/stages/*.jpg 2>/dev/null | wc -l | tr -d ' ') ou 0"

# Création du mapping des URLs
echo ""
echo "📝 Création du mapping des URLs..."

cat > public/images/mapping.json << 'EOF'
{
    "danses": {
        "rock.jpg": "https://images.unsplash.com/photo-15208344872982-f2f56cc5b85?w=800&q=80&auto=format&fit=crop",
        "salsa.jpg": "https://images.unsplash.com/photo-1552728068-554e4a0903c?w=800&q=80&auto=format&fit=crop",
        "tango.jpg": "https://images.unsplash.com/photo-15162667385-059bb0a13e0?w=800&q=80&auto=format&fit=crop",
        "valse.jpg": "https://images.unsplash.com/photo-1506905925346-37558eab92e?w=800&q=80&auto=format&fit=crop",
        "chachacha.jpg": "https://images.unsplash.com/photo-1506905925346-37558eab92e?w=800&q=80&auto=format&fit=crop",
        "rumba.jpg": "https://images.unsplash.com/photo-1506905925346-37558eab92e?w=800&q=80&auto=format&fit=crop"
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

echo "✅ Mapping des URLs créé dans public/images/mapping.json"
echo "✅ Création terminée avec succès !"