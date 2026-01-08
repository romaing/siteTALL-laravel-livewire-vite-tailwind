#!/bin/bash

# Test complet avec images locales corrigées
echo "🌐 TEST FINAL IMAGES LOCALES - Danse Normandie"
echo "==============================================="

BASE_URL="http://localhost:8000"
LOG_FILE="logs/images_fixed_test_$(date +%Y%m%d_%H%M%S).log"

mkdir -p logs

# Toutes les URLs à tester
declare -a URLS=(
    "$BASE_URL/"                           # Accueil
    "$BASE_URL/stages"                     # Stages
    "$BASE_URL/cours"                      # Cours
    "$BASE_URL/professeurs"                # Professeurs
    "$BASE_URL/contact"                    # Contact
    "$BASE_URL/faq"                        # FAQ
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

# Fichiers CSS
declare -a CSS=(
    "$BASE_URL/css/app.css"
    "$BASE_URL/css/tailwindcss/base"
    "$BASE_URL/css/tailwindcss/components"
    "$BASE_URL/css/tailwindcss/utilities"
)

TOTAL_URLS=${#URLS[@]}
TOTAL_IMAGES=${#IMAGES[@]}
TOTAL_CSS=${#CSS[@]}
TOTAL_TESTS=$((TOTAL_URLS + TOTAL_IMAGES + TOTAL_CSS))
SUCCESS_COUNT=0
ERROR_COUNT=0

echo "📊 Plan de test IMAGES LOCALES :"
echo "  - Pages : $TOTAL_URLS"
echo "  - Images locales : $TOTAL_IMAGES"
echo "  - CSS fichiers : $TOTAL_CSS"
echo "  - Tests au total : $TOTAL_TESTS"
echo "  - Log : $LOG_FILE"
echo ""

# Initialisation du log
echo "TEST IMAGES LOCALES - $(date)" > $LOG_FILE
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
        echo "🔄 $url - $HTTP_CODE" >> $LOG_FILE
        SUCCESS_COUNT=$((SUCCESS_COUNT + 1))
    else
        echo "❌ $HTTP_CODE"
        echo "❌ $url - $HTTP_CODE" >> $LOG_FILE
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

# Test des CSS
echo ""
echo "🎨 Test des CSS ($TOTAL_CSS fichiers) :"
echo "" >> $LOG_FILE
echo "🎨 CSS :" >> $LOG_FILE

for css in "${CSS[@]}"; do
    echo -n "  Testing $css ... "
    
    HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$css")
    
    if [ "$HTTP_CODE" = "200" ]; then
        echo "✅ $HTTP_CODE"
        echo "✅ $css - $HTTP_CODE" >> $LOG_FILE
        SUCCESS_COUNT=$((SUCCESS_COUNT + 1))
    else
        echo "❌ $HTTP_CODE"
        echo "❌ $css - $HTTP_CODE" >> $LOG_FILE
        ERROR_COUNT=$((ERROR_COUNT + 1))
    fi
done

# Résumé
echo ""
echo "📊 RÉSULTATS FINAUX IMAGES LOCALES :"
echo "  ✅ Succès : $SUCCESS_COUNT/$TOTAL_TESTS"
echo "  ❌ Erreurs : $ERROR_COUNT/$TOTAL_TESTS"
echo "  📈 Taux de réussite : $(( SUCCESS_COUNT * 100 / TOTAL_TESTS ))%"

echo "" >> $LOG_FILE
echo "📊 RÉSULTATS :" >> $LOG_FILE
echo "  ✅ Succès : $SUCCESS_COUNT/$TOTAL_TESTS" >> $LOG_FILE
echo "  ❌ Erreurs : $ERROR_COUNT/$TOTAL_TESTS" >> $LOG_FILE
echo "  📈 Taux de réussite : $(( SUCCESS_COUNT * 100 / TOTAL_TESTS ))%" >> $LOG_FILE

if [ $ERROR_COUNT -eq 0 ]; then
    echo ""
    echo "🎉 TOUS LES TESTS IMAGES LOCALES SONT PASSÉS !"
    echo "✨ Images locales, CSS et pages 100% fonctionnels !"
else
    echo ""
    echo "⚠️ Erreurs détectées - Voir le log complet : $LOG_FILE"
fi

echo ""
echo "📄 Log complet : $LOG_FILE"
echo ""
echo "🎯 LIENS IMPORTANTS :"
echo "  🌐 Site : $BASE_URL/"
echo "  🖼️ Images locales : $BASE_URL/images/"
echo "  🎨 CSS : $BASE_URL/css/"
echo "  🔐 Admin : $BASE_URL/login"

exit $ERROR_COUNT