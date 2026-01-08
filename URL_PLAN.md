# 🌐 PLAN D'URLS - Danse Normandie

## **📋 Liste complète des URLs à tester**

### **🏠 Pages publiques**
- `/` - Page d'accueil ✅ (200 OK)
- `/stages` - Liste des stages ❌ (500 ERROR)
- `/cours` - Liste des cours ❌ (500 ERROR)
- `/professeurs` - Liste des professeurs ❓ (à tester)
- `/contact` - Contact ❌ (500 ERROR)
- `/faq` - FAQ ❓ (à tester)
- `/tarifs` - Tarifs ❓ (à tester)

### **💃 Pages de danses**
- `/danses/rock` - Rock ❌ (404 NOT FOUND)
- `/danses/salsa` - Salsa ❌ (404 NOT FOUND)
- `/danses/tango` - Tango ❌ (404 NOT FOUND)
- `/danses/valse` - Valse ❌ (404 NOT FOUND)
- `/danses/chachacha` - Cha-cha-cha ❌ (404 NOT FOUND)
- `/danses/rumba` - Rumba ❌ (404 NOT FOUND)

### **👤 Pages utilisateur**
- `/login` - Connexion ❓ (à tester)
- `/register` - Inscription ❓ (à tester)
- `/profile` - Profil ❓ (à tester)
- `/dashboard` - Dashboard utilisateur ❓ (à tester)

### **🛠️ Pages admin**
- `/admin/dashboard` - Dashboard admin ❌ (500 ERROR)
- `/admin/stages` - Gestion stages ❓ (à tester)
- `/admin/cours` - Gestion cours ❓ (à tester)
- `/admin/professeurs` - Gestion professeurs ❓ (à tester)
- `/admin/danses` - Gestion danses ❓ (à tester)

### **🖼️ Images statiques**
- `/images/danses/rock.jpg` ✅ (importée)
- `/images/danses/salsa.jpg` ✅ (importée)
- `/images/danses/tango.jpg` ✅ (importée)
- `/images/danses/valse.jpg` ✅ (importée)
- `/images/danses/chachacha.jpg` ✅ (importée)
- `/images/danses/rumba.jpg` ✅ (importée)
- `/images/professeurs/professeur-1.jpg` ✅ (importée)
- `/images/professeurs/professeur-2.jpg` ✅ (importée)
- `/images/professeurs/professeur-3.jpg` ✅ (importée)
- `/images/stages/stage-1.jpg` ✅ (importée)
- `/images/stages/stage-2.jpg` ✅ (importée)
- `/images/stages/stage-3.jpg` ✅ (importée)

---

## **🚨 Erreurs identifiées**

### **Erreurs 404 (Pages non trouvées)**
- Toutes les pages de danses (`/danses/*`)
- **Cause** : Manque les routes et contrôleurs pour les pages de danses

### **Erreurs 500 (Erreur serveur)**
- `/stages` - Problème dans StageController
- `/cours` - Problème dans CoursController  
- `/contact` - Problème dans ContactController
- `/admin/dashboard` - Problème dans AdminDashboard

### **Solutions nécessaires**
1. **Créer les routes pour les danses**
2. **Créer les contrôleurs manquants**
3. **Vérifier les vues existantes**
4. **Corriger les erreurs de contrôleurs existants**

---

## **🛠️ Script de test automatisé**

```bash
# Lancer le test complet
./scripts/test_website.sh

# Résultats sauvegardés dans :
logs/website_test_YYYYMMDD_HHMMSS.log
```

### **Fonctionnalités du script**
- ✅ Test de **21 URLs** de pages
- ✅ Test de **12 images** statiques
- ✅ Génération de **rapport détaillé**
- ✅ Calcul du **taux de réussite**
- ✅ Identification des **codes d'erreur**

---

## **📊 Statistiques de test**

### **URLs totales** : 33
- **Pages** : 21 URLs
- **Images** : 12 URLs

### **Code de retour attendu**
- **200** ✅ : Succès
- **404** ❌ : Page non trouvée
- **500** ⚠️ : Erreur serveur
- **Connection Error** ❌ : Serveur inaccessible

---

## **🔄 Plan de correction**

### **Phase 1 : Routes manquantes**
```php
// À ajouter dans routes/web.php
Route::get('/danses/{dance}', [DanceController::class, 'show']);
```

### **Phase 2 : Contrôleurs manquants**
- Créer `DanceController.php`
- Créer les vues dans `resources/views/danses/`

### **Phase 3 : Correction erreurs 500**
- Vérifier les contrôleurs existants
- Corriger les erreurs de dépendances

---

*Utiliser `./scripts/test_website.sh` pour valider les corrections*