#!/bin/bash

# Test final avec CSS corrigé
echo "🌐 TEST FINAL AVEC CSS CORRIGÉ - Danse Normandie"
echo "============================================="

BASE_URL="http://localhost:8000"
LOG_FILE="logs/css_fixed_test_$(date +%Y%m%d_%H%M%S).log"

mkdir -p logs

# Liste des URLs critiques à tester
declare -a CRITICAL_URLS=(
    "$BASE_URL/"                           # Accueil
    "$BASE_URL/professeurs"                # Professeurs (corrigé)
    "$BASE_URL/login"                      # Login (CSS moderne)
    "$BASE_URL/contact"                    # Contact
    "$BASE_URL/stages"                     # Stages
    "$BASE_URL/danses/rock"                # Rock
    "$BASE_URL/danses/salsa"               # Salsa
    "$BASE_URL/css/app.css"               # CSS (corrigé)
)

echo "📊 Plan de test CSS corrigé :"
echo "  - Pages critiques : ${#CRITICAL_URLS[@]} URLs"
echo "  - Log : $LOG_FILE"
echo ""

# Initialisation du log
echo "TEST CSS FIXÉ - $(date)" > $LOG_FILE
echo "======================================" >> $LOG_FILE

# Test des URLs critiques
echo "🔍 Test des pages critiques :"
echo "" >> $LOG_FILE
echo "🔍 TEST CRITIQUES :" >> $LOG_FILE

SUCCESS_COUNT=0
ERROR_COUNT=0

for url in "${CRITICAL_URLS[@]}"; do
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

# Test rapide de quelques images
echo ""
echo "🖼️ Test des images principales :"

IMAGES=(
    "$BASE_URL/images/danses/rock.jpg"
    "$BASE_URL/images/professeurs/professeur-1.jpg"
    "$BASE_URL/images/stages/stage-1.jpg"
)

for image in "${IMAGES[@]}"; do
    echo -n "  Testing $image ... "
    
    HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$image")
    
    if [ "$HTTP_CODE" = "200" ]; then
        echo "✅ $HTTP_CODE"
        SUCCESS_COUNT=$((SUCCESS_COUNT + 1))
    else
        echo "❌ $HTTP_CODE"
        ERROR_COUNT=$((ERROR_COUNT + 1))
    fi
done

TOTAL_TESTS=$((SUCCESS_COUNT + ERROR_COUNT))

# Résumé
echo ""
echo "📊 RÉSULTATS CSS FIXÉS :"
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
    echo "🎉 TOUS LES TESTS CSS SONT PASSÉS AVEC SUCCÈS !"
    echo "✨ Le CSS est maintenant accessible et fonctionnel !"
else
    echo ""
    echo "⚠️ Erreurs détectées - Voir le log complet : $LOG_FILE"
fi

echo ""
echo "📄 Log complet : $LOG_FILE"
echo ""
echo "🎯 LIENS IMPORTANTS À VÉRIFIER :"
echo "  🌐 Accueil : $BASE_URL/"
echo "  👨‍🏫 Professeurs : $BASE_URL/professeurs"
echo "  🔐 Login : $BASE_URL/login"
echo "  🎭 Admin : $BASE_URL/admin/dashboard (après connexion)"
echo "  🎨 CSS : $BASE_URL/css/app.css"

exit $ERROR_COUNT