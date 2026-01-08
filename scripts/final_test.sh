#!/bin/bash

# Test complet de toutes les URLs du site Danse Normandie
# Version finale avec liste complète détaillée

echo "🌐 TEST COMPLET FINAL - Danse Normandie"
echo "=========================================="

BASE_URL="http://localhost:8000"
LOG_FILE="logs/final_test_$(date +%Y%m%d_%H%M%S).log"

# Création du dossier de logs si nécessaire
mkdir -p logs

# Liste complète TOUTES les URLs du site
declare -a URLS=(
    # Pages principales
    "$BASE_URL/"                           # Accueil
    "$BASE_URL/stages"                     # Liste stages
    "$BASE_URL/cours"                      # Liste cours
    "$BASE_URL/professeurs"                # Liste professeurs
    "$BASE_URL/contact"                    # Contact
    "$BASE_URL/faq"                        # FAQ
    "$BASE_URL/tarifs"                     # Tarifs
    
    # Pages de danses
    "$BASE_URL/danses/rock"                # Rock
    "$BASE_URL/danses/salsa"               # Salsa
    "$BASE_URL/danses/tango"               # Tango
    "$BASE_URL/danses/valse"               # Valse
    "$BASE_URL/danses/chachacha"           # Cha-cha-cha
    "$BASE_URL/danses/rumba"               # Rumba
    
    # Pages utilisateur
    "$BASE_URL/login"                      # Connexion
    "$BASE_URL/register"                   # Inscription
    "$BASE_URL/profile"                    # Profil
    "$BASE_URL/dashboard"                  # Dashboard utilisateur
    
    # Pages admin
    "$BASE_URL/admin/dashboard"            # Dashboard admin
    "$BASE_URL/admin/stages"               # Admin stages
    "$BASE_URL/admin/cours"                # Admin cours
    "$BASE_URL/admin/professeurs"          # Admin professeurs
    "$BASE_URL/admin/danses"               # Admin danses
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
REDIRECT_COUNT=0

echo "📊 Plan de test FINAL :"
echo "  - Pages principales : 7 URLs"
echo "  - Pages de danses : 6 URLs"
echo "  - Pages utilisateur : 4 URLs"
echo "  - Pages admin : 5 URLs"
echo "  - Total pages : $TOTAL_URLS URLs"
echo "  - Images : $TOTAL_IMAGES URLs"
echo "  - Tests au total : $TOTAL_TESTS"
echo "  - Log : $LOG_FILE"
echo ""

# Initialisation du log
echo "TEST FINAL COMPLET - $(date)" > $LOG_FILE
echo "Base URL: $BASE_URL" >> $LOG_FILE
echo "==========================================" >> $LOG_FILE
echo "" >> $LOG_FILE

# Test des pages
echo "📄 TEST DES PAGES ($TOTAL_URLS URLs) :"
echo "" >> $LOG_FILE
echo "📄 TEST DES PAGES :" >> $LOG_FILE

# Tests par catégorie
echo "📍 Pages principales :"
for url in "${URLS[@]:0:7}"; do
    echo -n "  Testing $url ... "
    
    HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$url")
    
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
    elif [ "$HTTP_CODE" = "302" ]; then
        echo "🔄 $HTTP_CODE - REDIRECT (normal)"
        echo "🔄 $url - $HTTP_CODE - REDIRECT" >> $LOG_FILE
        REDIRECT_COUNT=$((REDIRECT_COUNT + 1))
        SUCCESS_COUNT=$((SUCCESS_COUNT + 1)) # Les redirects sont normaux
    else
        echo "⚠️ $HTTP_CODE"
        echo "⚠️ $url - $HTTP_CODE" >> $LOG_FILE
        ERROR_COUNT=$((ERROR_COUNT + 1))
    fi
done

echo ""
echo "💃 Pages de danses :"
for url in "${URLS[@]:7:6}"; do
    echo -n "  Testing $url ... "
    
    HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$url")
    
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
done

echo ""
echo "👤 Pages utilisateur :"
for url in "${URLS[@]:13:4}"; do
    echo -n "  Testing $url ... "
    
    HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$url")
    
    if [ "$HTTP_CODE" = "200" ]; then
        echo "✅ $HTTP_CODE"
        echo "✅ $url - $HTTP_CODE" >> $LOG_FILE
        SUCCESS_COUNT=$((SUCCESS_COUNT + 1))
    elif [ "$HTTP_CODE" = "302" ]; then
        echo "🔄 $HTTP_CODE - REDIRECT (normal)"
        echo "🔄 $url - $HTTP_CODE - REDIRECT" >> $LOG_FILE
        REDIRECT_COUNT=$((REDIRECT_COUNT + 1))
        SUCCESS_COUNT=$((SUCCESS_COUNT + 1))
    else
        echo "⚠️ $HTTP_CODE"
        echo "⚠️ $url - $HTTP_CODE" >> $LOG_FILE
        ERROR_COUNT=$((ERROR_COUNT + 1))
    fi
done

echo ""
echo "🛠️ Pages admin :"
for url in "${URLS[@]:17:5}"; do
    echo -n "  Testing $url ... "
    
    HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$url")
    
    if [ "$HTTP_CODE" = "200" ]; then
        echo "✅ $HTTP_CODE"
        echo "✅ $url - $HTTP_CODE" >> $LOG_FILE
        SUCCESS_COUNT=$((SUCCESS_COUNT + 1))
    elif [ "$HTTP_CODE" = "500" ]; then
        echo "⚠️ $HTTP_CODE - SERVER ERROR"
        echo "⚠️ $url - $HTTP_CODE - SERVER ERROR" >> $LOG_FILE
        ERROR_COUNT=$((ERROR_COUNT + 1))
    elif [ "$HTTP_CODE" = "302" ]; then
        echo "🔄 $HTTP_CODE - REDIRECT (normal)"
        echo "🔄 $url - $HTTP_CODE - REDIRECT" >> $LOG_FILE
        REDIRECT_COUNT=$((REDIRECT_COUNT + 1))
        SUCCESS_COUNT=$((SUCCESS_COUNT + 1))
    else
        echo "⚠️ $HTTP_CODE"
        echo "⚠️ $url - $HTTP_CODE" >> $LOG_FILE
        ERROR_COUNT=$((ERROR_COUNT + 1))
    fi
done

echo ""
echo "🖼️ Test des images ($TOTAL_IMAGES images) :"
echo "" >> $LOG_FILE
echo "🖼️ TEST DES IMAGES :" >> $LOG_FILE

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

# Résumé détaillé
echo ""
echo "📊 RÉSULTATS FINAUX :"
echo "  ✅ Succès : $SUCCESS_COUNT/$TOTAL_TESTS"
echo "  ❌ Erreurs : $ERROR_COUNT/$TOTAL_TESTS"
echo "  🔄 Redirects : $REDIRECT_COUNT (normaux)"
echo "  📈 Taux de réussite : $(( SUCCESS_COUNT * 100 / TOTAL_TESTS ))%"

echo "" >> $LOG_FILE
echo "📊 RÉSULTATS FINAUX :" >> $LOG_FILE
echo "  ✅ Succès : $SUCCESS_COUNT/$TOTAL_TESTS" >> $LOG_FILE
echo "  ❌ Erreurs : $ERROR_COUNT/$TOTAL_TESTS" >> $LOG_FILE
echo "  🔄 Redirects : $REDIRECT_COUNT (normaux)" >> $LOG_FILE
echo "  📈 Taux de réussite : $(( SUCCESS_COUNT * 100 / TOTAL_TESTS ))%" >> $LOG_FILE

# Liste des URLs pour vérification manuelle
echo ""
echo "🔗 LISTE COMPLÈTE DES URLs À VÉRIFIER MANUELLEMENT :"
echo "=================================================="

echo ""
echo "📍 Pages principales :"
echo "  http://localhost:8000/                    # Accueil"
echo "  http://localhost:8000/stages             # Stages"
echo "  http://localhost:8000/cours              # Cours"
echo "  http://localhost:8000/professeurs        # Professeurs"
echo "  http://localhost:8000/contact            # Contact"
echo "  http://localhost:8000/faq                # FAQ"
echo "  http://localhost:8000/tarifs             # Tarifs"

echo ""
echo "💃 Pages de danses :"
echo "  http://localhost:8000/danses/rock        # Rock"
echo "  http://localhost:8000/danses/salsa       # Salsa"
echo "  http://localhost:8000/danses/tango       # Tango"
echo "  http://localhost:8000/danses/valse       # Valse"
echo "  http://localhost:8000/danses/chachacha   # Cha-cha-cha"
echo "  http://localhost:8000/danses/rumba       # Rumba"

echo ""
echo "👤 Pages utilisateur :"
echo "  http://localhost:8000/login               # Connexion"
echo "  http://localhost:8000/register            # Inscription"
echo "  http://localhost:8000/profile             # Profil"
echo "  http://localhost:8000/dashboard           # Dashboard utilisateur"

echo ""
echo "🛠️ Pages admin :"
echo "  http://localhost:8000/admin/dashboard      # Dashboard admin"
echo "  http://localhost:8000/admin/stages         # Admin stages"
echo "  http://localhost:8000/admin/cours          # Admin cours"
echo "  http://localhost:8000/admin/professeurs    # Admin professeurs"
echo "  http://localhost:8000/admin/danses         # Admin danses"

if [ $ERROR_COUNT -gt 0 ]; then
    echo ""
    echo "⚠️ Erreurs détectées - Voir le log complet : $LOG_FILE"
    
    # Afficher les erreurs seulement
    echo ""
    echo "🔍 Détail des erreurs :"
    grep -E "(❌|⚠️)" "$LOG_FILE" | tail -10
else
    echo ""
    echo "🎉 TOUS LES TESTS SONT PASSÉS AVEC SUCCÈS !"
fi

echo ""
echo "📄 Log complet disponible dans : $LOG_FILE"
echo ""
echo "✨ Test terminé - Vérifiez manuellement les URLs ci-dessus !"

exit $ERROR_COUNT