#!/bin/bash

echo "📸 Importation des vraies images depuis old-data-import..."

# Création des dossiers de destination
mkdir -p backend/public/images/danses
mkdir -p backend/public/images/professeurs  
mkdir -p backend/public/images/stages

echo "🎯 Import des images de danses..."
# Danses
cp old-data-import/uploads/danse_rock_couple_724134110e.jpg backend/public/images/danses/rock.jpg
cp old-data-import/uploads/danse_salsa_latin_c67632b3e4.jpg backend/public/images/danses/salsa.jpg  
cp old-data-import/uploads/danse_tango_passion_9e4945d05a.jpg backend/public/images/danses/tango.jpg
cp old-data-import/uploads/danse_valse_elegante_2f0049028c.jpg backend/public/images/danses/valse.jpg
cp old-data-import/uploads/danse_chachacha_joyeux_d776cc69ab.jpg backend/public/images/danses/chachacha.jpg
cp old-data-import/uploads/danse_rumba_romantique_d2d62f251b.jpg backend/public/images/danses/rumba.jpg

echo "👨‍🏫 Import des images professeurs..."
# Professeurs
cp old-data-import/uploads/prof_jonathan_schlienger_10f69585d4.jpg backend/public/images/professeurs/professeur-1.jpg
cp old-data-import/uploads/prof_sophie_martin_70234faa75.jpg backend/public/images/professeurs/professeur-2.jpg
cp old-data-import/uploads/prof_marie_dubois_dda1fea6e0.jpg backend/public/images/professeurs/professeur-3.jpg

echo "🎪 Import des images stages..."
# Stages  
cp old-data-import/uploads/stage_praognan_ski_646701183e.jpg backend/public/images/stages/stage-1.jpg
cp old-data-import/uploads/stage_laguiole_studio_193ce7524a.jpg backend/public/images/stages/stage-2.jpg
cp old-data-import/uploads/stage_royan_plage_4cb7d68314.jpg backend/public/images/stages/stage-3.jpg

echo "📋 Création du mapping JSON..."
# Création du mapping JSON avec URLs locales
cat > backend/public/images/mapping.json << 'EOF'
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

echo "🎉 Import terminé !"
echo "📊 Statistiques:"
echo "  - 6 images de danses importées"
echo "  - 3 images professeurs importées"  
echo "  - 3 images stages importées"
echo "  - Mapping JSON mis à jour"

ls -la backend/public/images/danses/
ls -la backend/public/images/professeurs/
ls -la backend/public/images/stages/