# 🏗️ ARCHITECTURE TECHNIQUE - Danse Normandie

## **STACK TECHNOLOGIQUE**

### **Backend Framework**
- **Laravel** : 12.45.2 (dernière version stable)
- **Livewire** : 3.7 (composants reactifs sans JS)
- **Base de données** : SQLite (dev) / PostgreSQL (production)
- **Authentification** : Laravel Breeze (Jetstream disponible)

### **Frontend Design**
- **CSS Framework** : Tailwind CSS 3.x
- **Design System** : Personnalisé inspiré XEV Agency
- **Composants** : Blade Templates + Livewire
- **Images** : Photos professionnelles (ancien CMS Strapi)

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

## **COMPOSANTS LIVEWIRE**

### **AdminDashboard.php**
- Statistiques en temps réel
- Graphiques des inscriptions
- Dernières activités

### **AdminStages.php**  
- CRUD complet sur les stages
- Recherche et filtrage
- Export CSV

### **AdminCours.php**
- Gestion des cours hebdomadaires
- Planning automatique
- Gestion des niveaux

### **AdminProfesseurs.php**
- Annuaire des professeurs
- Gestion des disponibilités
- Affectation aux stages/cours

---

## **DESIGN SYSTEM**

### **Palette de couleurs**
```css
/* Primaire */
--primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
--primary-500: #667eea;
--primary-600: #5a67d8;

/* Secondaire */
--secondary-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
--secondary-500: #f093fb;

/* Neutres */
--gray-50: #f9fafb;
--gray-900: #111827;
```

### **Composants réutilisables**
- `.btn-primary` : Boutons avec animations
- `.card-dance` : Cartes danses avec hover
- `.hero-section` : Bannières dégradées
- `.admin-table` : Tables avec recherche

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
# Backend
cd backend
composer install
php artisan migrate
php artisan serve --port=8000

# Frontend (si séparé)
npm install
npm run dev
```

### **Production**
- **Serveur** : Laravel Forge/Vapor compatible
- **Base** : PostgreSQL recommandée
- **Cache** : Redis + OPCache
- **Monitoring** : Laravel Telescope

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

*Architecture conçue pour évoluer - Phase I ready for production*