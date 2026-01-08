#!/bin/bash

# Script de test complet du site Danse Normandie
# Usage : ./scripts/test_website.sh

echo "🌐 Test complet du site Danse Normandie"
echo "=========================================="

BASE_URL="http://localhost:8000"
LOG_FILE="logs/website_test_$(date +%Y%m%d_%H%M%S).log"

# Création du dossier de logs si nécessaire
mkdir -p logs

# URLs à tester
declare -a URLS=(
    "$BASE_URL/"                           # Accueil
    "$BASE_URL/stages"                     # Liste stages
    "$BASE_URL/cours"                      # Liste cours
    "$BASE_URL/professeurs"                # Liste professeurs
    "$BASE_URL/contact"                    # Contact
    "$BASE_URL/faq"                        # FAQ
    "$BASE_URL/tarifs"                     # Tarifs
    "$BASE_URL/danses/rock"                # Danse Rock
    "$BASE_URL/danses/salsa"               # Danse Salsa
    "$BASE_URL/danses/tango"               # Danse Tango
    "$BASE_URL/danses/valse"               # Danse Valse
    "$BASE_URL/danses/chachacha"           # Danse Cha-cha-cha
    "$BASE_URL/danses/rumba"               # Danse Rumba
    "$BASE_URL/admin/dashboard"            # Admin Dashboard
    "$BASE_URL/admin/stages"               # Admin Stages
    "$BASE_URL/admin/cours"                # Admin Cours
    "$BASE_URL/admin/professeurs"          # Admin Professeurs
    "$BASE_URL/admin/danses"               # Admin Danses
    "$BASE_URL/login"                      # Login
    "$BASE_URL/register"                   # Register
    "$BASE_URL/profile"                    # Profile
    "$BASE_URL/dashboard"                  # User Dashboard
)

# Images à tester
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

# Variables de comptage
TOTAL_URLS=${#URLS[@]}
TOTAL_IMAGES=${#IMAGES[@]}
TOTAL_TESTS=$((TOTAL_URLS + TOTAL_IMAGES))
SUCCESS_COUNT=0
ERROR_COUNT=0

echo "📊 Plan de test :"
echo "  - $TOTAL_URLS URLs de pages"
echo "  - $TOTAL_IMAGES images"
echo "  - $TOTAL_TESTS tests au total"
echo "  - Log : $LOG_FILE"
echo ""

# Initialisation du log
echo "Test du site Danse Normandie - $(date)" > $LOG_FILE
echo "Base URL: $BASE_URL" >> $LOG_FILE
echo "==========================================" >> $LOG_FILE
echo "" >> $LOG_FILE

# Test des pages
echo "📄 Test des pages ($TOTAL_URLS URLs) :"
echo "📄 Test des pages ($TOTAL_URLS URLs) :" >> $LOG_FILE

for url in "${URLS[@]}"; do
    echo -n "  Testing $url ... "
    
    # Test de l'URL
    HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$url")
    CURL_EXIT_CODE=$?
    
    if [ $CURL_EXIT_CODE -eq 0 ]; then
        if [ "$HTTP_CODE" = "200" ]; then
            echo "✅ $HTTP_CODE"
            echo "✅ $url - $HTTP_CODE" >> $LOG_FILE
            SUCCESS_COUNT=$((SUCCESS_COUNT + 1))
        elif [ "$HTTP_CODE" = "404" ]; then
            echo "❌ $HTTP_CODE - NOT FOUND"
            echo "❌ $url - $HTTP_CODE - NOT FOUND" >> $LOG_FILE
            ERROR_COUNT=$((ERROR_COUNT + 1))
        elif [ "$HTTP_CODE" = "500" ]; then
            echo "⚠️ $HTTP_CODE - SERVER ERROR"
            echo "⚠️ $url - $HTTP_CODE - SERVER ERROR" >> $LOG_FILE
            ERROR_COUNT=$((ERROR_COUNT + 1))
        else
            echo "⚠️ $HTTP_CODE"
            echo "⚠️ $url - $HTTP_CODE" >> $LOG_FILE
            ERROR_COUNT=$((ERROR_COUNT + 1))
        fi
    else
        echo "❌ CONNECTION ERROR"
        echo "❌ $url - CONNECTION ERROR" >> $LOG_FILE
        ERROR_COUNT=$((ERROR_COUNT + 1))
    fi
done

echo ""
echo "🖼️ Test des images ($TOTAL_IMAGES images) :"
echo "🖼️ Test des images ($TOTAL_IMAGES images) :" >> $LOG_FILE

for image in "${IMAGES[@]}"; do
    echo -n "  Testing $image ... "
    
    # Test de l'image
    HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$image")
    CURL_EXIT_CODE=$?
    
    if [ $CURL_EXIT_CODE -eq 0 ]; then
        if [ "$HTTP_CODE" = "200" ]; then
            echo "✅ $HTTP_CODE"
            echo "✅ $image - $HTTP_CODE" >> $LOG_FILE
            SUCCESS_COUNT=$((SUCCESS_COUNT + 1))
        else
            echo "❌ $HTTP_CODE"
            echo "❌ $image - $HTTP_CODE" >> $LOG_FILE
            ERROR_COUNT=$((ERROR_COUNT + 1))
        fi
    else
        echo "❌ CONNECTION ERROR"
        echo "❌ $image - CONNECTION ERROR" >> $LOG_FILE
        ERROR_COUNT=$((ERROR_COUNT + 1))
    fi
done

# Résumé
echo ""
echo "📈 RÉSULTATS :"
echo "  ✅ Succès : $SUCCESS_COUNT/$TOTAL_TESTS"
echo "  ❌ Erreurs : $ERROR_COUNT/$TOTAL_TESTS"
echo "  📊 Taux de réussite : $(( SUCCESS_COUNT * 100 / TOTAL_TESTS ))%"

echo "" >> $LOG_FILE
echo "📈 RÉSULTATS :" >> $LOG_FILE
echo "  ✅ Succès : $SUCCESS_COUNT/$TOTAL_TESTS" >> $LOG_FILE
echo "  ❌ Erreurs : $ERROR_COUNT/$TOTAL_TESTS" >> $LOG_FILE
echo "  📊 Taux de réussite : $(( SUCCESS_COUNT * 100 / TOTAL_TESTS ))%" >> $LOG_FILE

if [ $ERROR_COUNT -gt 0 ]; then
    echo ""
    echo "⚠️ Erreurs détectées - Voir le log complet : $LOG_FILE"
    
    # Afficher les erreurs seulement
    echo ""
    echo "🔍 Détail des erreurs :"
    grep -E "(❌|⚠️)" "$LOG_FILE" | tail -20
else
    echo ""
    echo "🎉 Tous les tests sont passés avec succès !"
fi

echo ""
echo "📄 Log complet disponible dans : $LOG_FILE"

return $ERROR_COUNT