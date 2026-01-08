#!/bin/bash

# Test final complet sur port 3000
echo "🌐 TEST FINAL COMPLET - Danse Normandie (PORT 3000)"
echo "==============================================="

BASE_URL="http://localhost:3000"
LOG_FILE="logs/port3000_test_$(date +%Y%m%d_%H%M%S).log"

mkdir -p logs

# URLs à tester sur port 3000
declare -a URLS=(
    "$BASE_URL/"                           # Accueil
    "$BASE_URL/stages"                     # Stages
    "$BASE_URL/cours"                      # Cours
    "$BASE_URL/professeurs"                # Professeurs
    "$BASE_URL/contact"                    # Contact
    "$BASE_URL/faq"                    # FAQ
    "$BASE_URL/tarifs"                     # Tarifs
    "$BASE_URL/danses/rock"                # Rock
    "$BASE_URL/danses/salsa"               # Salsa
    "$BASE_URL/danses/tango"               # Tango
    "$BASE_URL/danses/valse"               # Valse
    "$BASE_URL/danses/chachacha"           # Cha-cha-cha
    "$BASE_URL/danses/rumba"               # Rumba
    "$BASE_URL/login"                      # Login
    "$BASE_URL/register"                   # Register
    "$BASE_URL/profile"                    # Profile
    "$BASE_URL/dashboard"                  # Dashboard
    "$BASE_URL/admin/dashboard"            # Admin dashboard
)

# Assets à tester
declare -a ASSETS=(
    "$BASE_URL/css/app.css"                   # CSS principal
    "$BASE_URL/css/tailwindcss/base"           # Tailwind base
    "$BASE_URL/css/tailwindcss/components"       # Tailwind components
    "$BASE_URL/css/tailwindcss/utilities"       # Tailwind utilities
    "$BASE_URL/build/assets/app-CiZ6hk-B.js" # JavaScript Vite
)

# Images locales
declare -a IMAGES=(
    "$BASE_URL/images/danses/rock.jpg"
    "$BASE_URL/images/danses/salsa.jpg"
    "$BASE_URL/images/danses/tango.jpg"
    "$BASE_URL/images/danses/valse.jpg"
    "$BASE_URL/images/danses/chachacha.jpg"
    "$BASE_URL/images/danses/rumba.jpg"
    "$BASE_URL/images/professeurs/professeur-1.jpg"
    "$BASE_URL/images/professeurs/professeur-2.jpg"
    "$BASE_URL/images/professeurs/professeur-3.jpg"
    "$BASE_URL/images/stages/stage-1.jpg"
    "$BASE_URL/images/stages/stage-2.jpg"
    "$BASE_URL/images/stages/stage-3.jpg"
)

TOTAL_URLS=${#URLS[@]}
TOTAL_ASSETS=${#ASSETS[@]}
TOTAL_IMAGES=${#IMAGES[@]}
TOTAL_TESTS=$((TOTAL_URLS + TOTAL_ASSETS + TOTAL_IMAGES))
SUCCESS_COUNT=0
ERROR_COUNT=0

echo "📊 Plan de test PORT 3000 :"
echo "  - Pages : $TOTAL_URLS"
echo "  - Assets : $TOTAL_ASSETS"
echo "  - Images : $TOTAL_IMAGES"
echo "  - Tests au total : $TOTAL_TESTS"
echo "  - Log : $LOG_FILE"
echo ""

# Initialisation du log
echo "TEST PORT 3000 - $(date)" > $LOG_FILE
echo "=================================" >> $LOG_FILE

# Test des pages
echo "📄 Test des pages ($TOTAL_URLS URLs) :"
echo "" >> $LOG_FILE
echo "📄 PAGES :" >> $LOG_FILE

for url in "${URLS[@]}"; do
    echo -n "  Testing $url ... "
    
    HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$url")
    
    if [ "$HTTP_CODE" = "200" ]; then
        echo "✅ $HTTP_CODE"
        echo "✅ $url - $HTTP_CODE" >> $LOG_FILE
        SUCCESS_COUNT=$((SUCCESS_COUNT + 1))
    elif [ "$HTTP_CODE" = "302" ]; then
        echo "🔄 $HTTP_CODE - Redirect (normal)"
        echo "🔄 $url - $HTTP_CODE - Redirect" >> $LOG_FILE
        SUCCESS_COUNT=$((SUCCESS_COUNT + 1))
    else
        echo "❌ $HTTP_CODE"
        echo "❌ $url - $HTTP_CODE" >> $LOG_FILE
        ERROR_COUNT=$((ERROR_COUNT + 1))
    fi
done

# Test des assets
echo ""
echo "🎨 Test des assets ($TOTAL_ASSETS fichiers) :"
echo "" >> $LOG_FILE
echo "🎨 ASSETS :" >> $LOG_FILE

for asset in "${ASSETS[@]}"; do
    echo -n "  Testing $asset ... "
    
    HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$asset")
    
    if [ "$HTTP_CODE" = "200" ]; then
        echo "✅ $HTTP_CODE"
        echo "✅ $asset - $HTTP_CODE" >> $LOG_FILE
        SUCCESS_COUNT=$((SUCCESS_COUNT + 1))
    else
        echo "❌ $HTTP_CODE"
        echo "❌ $asset - $HTTP_CODE" >> $LOG_FILE
        ERROR_COUNT=$((ERROR_COUNT + 1))
    fi
done

# Test des images locales
echo ""
echo "🖼️ Test des images locales ($TOTAL_IMAGES images) :"
echo "" >> $LOG_FILE
echo "🖼️ IMAGES :" >> $LOG_FILE

for image in "${IMAGES[@]}"; do
    echo -n "  Testing $image ... "
    
    HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$image")
    
    if [ "$HTTP_CODE" = "200" ]; then
        echo "✅ $HTTP_CODE"
        echo "✅ $image - $HTTP_CODE" >> $LOG_FILE
        SUCCESS_COUNT=$((SUCCESS_COUNT + 1))
    else
        echo "❌ $HTTP_CODE"
        echo "❌ $image - $HTTP_CODE" >> $LOG_FILE
        ERROR_COUNT=$((ERROR_COUNT + 1))
    fi
done

# Résumé
echo ""
echo "📊 RÉSULTATS PORT 3000 :"
echo "  ✅ Succès : $SUCCESS_COUNT/$TOTAL_TESTS"
echo "  ❌ Erreurs : $ERROR_COUNT/$TOTAL_TESTS"
echo "  📈 Taux de réussite : $(( SUCCESS_COUNT * 100 / TOTAL_TESTS ))%"

echo "" >> $LOG_FILE
echo "📊 RÉSULTATS :" >> $LOG_FILE
echo "  ✅ Succès : $SUCCESS_COUNT/$TOTAL_TESTS" >> $LOG_FILE
echo "  ❌ Erreurs : $ERROR_COUNT/$TOTAL_TESTS" >> $LOG_FILE
echo "  📈 Taux de réussite : $(( SUCCESS_COUNT * 100 / TOTAL_TESTS ))%" >> $LOG_FILE

# Détail des erreurs
if [ $ERROR_COUNT -gt 0 ]; then
    echo ""
    echo "🔍 Détail des erreurs :"
    echo "" >> $LOG_FILE
    echo "🔍 ERREURS :" >> $LOG_FILE
    
    # Pages en erreur
    for url in "${URLS[@]}"; do
        HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$url")
        if [ ! "$HTTP_CODE" = "200" ] && [ ! "$HTTP_CODE" = "302" ]; then
            echo "  ❌ $url - $HTTP_CODE"
        fi
    done
    
    # Assets en erreur
    for asset in "${ASSETS[@]}"; do
        HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$asset")
        if [ "$HTTP_CODE" != "200" ]; then
            echo "  ❌ $asset - $HTTP_CODE"
        fi
    done
    
    # Images en erreur
    for image in "${IMAGES[@]}"; do
        HTTP_CODE=$( -s -o /dev/null -w "%{http_code}" "$image")
        if [ "$HTTP_CODE" != "200" ]; then
            echo "  ❌ $image - $HTTP_CODE"
        fi
    done
else
    echo ""
    echo "🎉 TOUS LES TESTS SONT PASSÉS AVEC SUCCÈS SUR PORT 3000 !"
    echo "✨ Le site Danse Normandie est 100% fonctionnel !"
fi

echo ""
echo "📄 Log complet : $LOG_FILE"
echo ""
echo "🎯 ACCÈS PORT 3000 CONFIRMÉ :"
echo "  🌐 Site : $BASE_URL/"
echo "  🔐 Admin : $BASE_URL/login"
echo "  🎨 CSS : $BASE_URL/css/"
echo "  🖼️ Images : $BASE_URL/images/"

exit $ERROR_COUNT