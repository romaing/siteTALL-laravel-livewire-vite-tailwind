# 🏗️ ARCHITECTURE TECHNIQUE - Danse Normandie

## **STACK TECHNOLOGIQUE**

### **Backend Framework**

- **Laravel** : 12.45.2 (dernière version stable)
- **Livewire** : 3.7 (composants reactifs sans JS)
- **Base de données** : SQLite (dev) / PostgreSQL (production)
- **Authentification** : Laravel Breeze (Jetstream disponible)

### **Frontend Design**

- **CSS Framework** : Bootstrap 5.3 + CSS personnalisé
- **Design System** : Interface admin cohérente avec badges et cartes
- **Composants** : Blade Templates avec JavaScript vanilla
- **UI/UX** : Interface intuitive avec feedback utilisateur
- **Images** : Photos organisées avec mapping automatique

---

## **STRUCTURE DES DOSSIERS**

```
siteTALL/
├── backend/                        # Application Laravel principale
│   ├── app/
│   │   ├── Http/Controllers/      # Contrôleurs HTTP
│   │   ├── Livewire/             # Composants interactifs
│   │   │   ├── AdminDashboard.php
│   │   │   ├── AdminStages.php
│   │   │   ├── AdminCours.php
│   │   │   ├── AdminProfesseurs.php
│   │   │   └── AdminDanses.php
│   │   └── Models/               # Modèles Eloquent
│   │       ├── Stage.php
│   │       ├── Cours.php
│   │       ├── Professeur.php
│   │       ├── Inscription.php
│   │       └── Paiement.php
│   ├── database/
│   │   ├── migrations/           # Migrations de base
│   │   └── seeders/             # Données initiales
│   ├── resources/
│   │   ├── views/
│   │   │   ├── layouts/         # Templates principaux
│   │   │   │   ├── public.blade.php
│   │   │   │   └── admin.blade.php
│   │   │   ├── accueil.blade.php # Page d'accueil
│   │   │   ├── danses/          # Pages de danses
│   │   │   └── admin/           # Vues admin
│   │   └── css/                 # Styles personnalisés
│   ├── routes/
│   │   └── web.php              # Routes principales
│   └── public/
│       ├── images/              # Images organisées
│       │   ├── danses/          # 6 images de danses
│       │   ├── professeurs/     # 3 photos professeurs
│       │   ├── stages/          # 3 photos stages
│       │   └── mapping.json     # Mapping des URLs
│       └── storage/             # Uploads utilisateurs
├── scripts/                      # Scripts d'automatisation
│   ├── import_real_images.sh    # ✅ Script principal
│   ├── create_local_images.sh
│   ├── extract_images.sh
│   └── extract_real_images.sh
├── logs/                         # Logs d'application
├── temp/                         # Fichiers temporaires
├── plan-projet/                 # Documentation projet
├── documentation/               # Documentation technique
└── old-data-import/             # Données source Strapi
    ├── data.db                  # Base SQLite avec métadonnées
    └── uploads/                 # Images originales
```

---

## **MODÈLES DE DONNÉES**

### **Relations Eloquent**

```php
// Stage → Professeurs (Many-to-Many)
Stage::belongsToMany(Professeur::class);

// Cours → Professeur (Many-to-Many)
Cours::belongsToMany(Professeur::class);

// Stage → Inscriptions (One-to-Many)
Stage::hasMany(Inscription::class);

// Inscription → Paiement (One-to-One)
Inscription::hasOne(Paiement::class);
```

### **Champs principaux**

**Stage**

- id, titre, description, date_debut, date_fin
- lieu, prix, nombre_places
- created_at, updated_at

**Cours**

- id, nom, description, niveau, jour_heure
- prix_par_seance, nombre_seances
- created_at, updated_at

**Professeur**

- id, nom, prenom, bio, photo_url
- email, telephone, specialites
- created_at, updated_at

---

## **CONTRÔLEURS ADMIN**

### **Architecture MVC Traditionnelle**

Au lieu de composants Livewire, l'application utilise des contrôleurs Laravel classiques pour une meilleure maintenabilité et performance.

### **AdminStagesController.php**

- CRUD complet sur les stages (index, create, store, show, edit, update, destroy)
- Validation Laravel avec messages d'erreur contextuels
- Système de brouillons intégré
- Pagination et recherche

### **AdminCoursController.php**

- Gestion complète des cours
- Association professeurs/cours
- Validation des niveaux et horaires

### **AdminProfesseursController.php**

- Annuaire des professeurs
- Gestion des spécialités et biographies
- Upload et gestion des photos

### **AdminSlidesController.php**

- Gestion du carrousel d'images
- Drag & drop pour réorganiser
- Upload et optimisation d'images

### **Contrôleurs Spécialisés**

- **AdminMediaController** : Gestion centralisée des médias
- **AdminTarifsController** : Configuration des tarifs
- **AdminFaqController** : Gestion des questions fréquentes
- **AdminContactsController** : Gestion des messages de contact

---

## **DESIGN SYSTEM**

### **Design System Bootstrap**

- **Couleurs** : Palette Bootstrap standard (primary, success, danger, etc.)
- **Badges** : Indicateurs de statut colorés
- **Cartes** : Layout cohérent avec header/body/footer
- **Boutons** : Icônes Bootstrap + texte descriptif

### **Composants réutilisables**

- `.card.shadow` : Cartes d'administration standard
- `.btn-primary/.btn-success` : Actions principales/secondaires
- `.table` : Tables avec pagination
- `.alert` : Notifications de feedback
- `.badge` : Indicateurs de statut

### **Responsive Breakpoints**

- Mobile : < 768px
- Tablet : 768px - 1024px
- Desktop : > 1024px

---

## **PERFORMANCES & SÉCURITÉ**

### **Optimisations**

- **Images** : Compression WebP + Lazy loading
- **CSS** : Tailwind purgé (PurgeCSS)
- **Cache** : Redis disponible pour production
- **CDN** : Images statiques sur Cloudflare possible

### **Sécurité**

- **Authentification** : Laravel Sanctum/Breeze
- **Routes admin** : Middleware `auth` + `admin`
- **CSRF** : Protection automatique Laravel
- **XSS** : Échappement automatique Blade
- **SQL Injection** : Eloquent ORM sécurisé

---

## **DÉPLOIEMENT**

### **Environnement de développement**

```bash
# Installation
cd backend
composer install
npm install

# Base de données
php artisan migrate
php artisan db:seed  # Si seeders disponibles

# Développement
php artisan serve --port=3000  # Backend
npm run dev                    # Frontend (Vite)
```

### **Production**

- **Serveur** : Laravel Forge/Vapor compatible
- **Base** : PostgreSQL recommandée
- **Cache** : Redis + OPCache
- **Monitoring** : Laravel Telescope

---

## **FONCTIONNALITÉS AVANCÉES**

### **🛡️ Système de Brouillons**

#### **Vue d'ensemble**

Le système de brouillons permet aux utilisateurs de sauvegarder automatiquement leur travail en cours dans les formulaires d'administration, évitant ainsi toute perte de données lors de navigations accidentelles ou d'interruptions.

#### **Architecture Technique**

- **Stockage** : `localStorage` du navigateur
- **Clé** : `form_draft_[pathname]` (ex: `form_draft_/admin/stages/1/edit`)
- **Format** : JSON avec tous les champs du formulaire
- **Déclenchement** : Auto-save toutes les 30 secondes + manuel

#### **États du Système**

1. **Chargement page** → Valeurs DB affichées (Laravel)
2. **Modification** → Sauvegarde auto déclenchée
3. **Navigation** → Détection et proposition de restauration
4. **Choix utilisateur** → Restaurer OU Ignorer

#### **Interface Utilisateur**

```
┌─────────────────────────────────────┐
│ 🔄 Brouillon détecté              ❌ │
│                                     │
│ 15 champ(s) sauvegardé(s)           │
│ précédemment                         │
│                                     │
│ [Restaurer] [Ignorer]               │
└─────────────────────────────────────┘
```

- **"Restaurer"** : Applique les brouillons par-dessus les valeurs DB
- **"Ignorer"** : Supprime les brouillons, conserve valeurs DB
- **Fermer (X)** : Garde les brouillons sans action

#### **Maintenance & Dépannage**

```javascript
// Vider les brouillons corrompus
localStorage.removeItem("form_draft_/admin/stages/1/edit");

// Voir les brouillons existants
Object.keys(localStorage).filter((key) => key.startsWith("form_draft_"));
```

---

## **EXTENSIBILITÉ**

### **Phase II prévue**

- **E-commerce** : Stripe/PayPal integration
- **Réservations** : Calendrier interactif
- **API REST** : Application mobile
- **Notifications** : Emails/SMS

### **Modules découplés**

- Système de paiement
- Gestion des abonnements
- CRM intégré
- Analytics avancées

---

_Architecture conçue pour évoluer - Phase I avec fonctionnalités avancées prêtes_
