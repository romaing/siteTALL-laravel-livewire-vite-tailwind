# Organisation des Médias - Site Danse Normandie

## 📁 Structure des Fichiers

### 🖼️ Images Gérées par Storage
Toutes les images sont centralisées dans `storage/app/public/` et accessibles via `/storage/`

```
backend/
├── storage/app/public/
│   ├── images/                 # Images statiques du site
│   │   ├── danses/            # Images des types de danses
│   │   │   ├── rock.jpg
│   │   │   ├── salsa.jpg
│   │   │   ├── tango.jpg
│   │   │   ├── valse.jpg
│   │   │   ├── chachacha.jpg
│   │   │   └── rumba.jpg
│   │   ├── professeurs/       # Photos des professeurs statiques
│   │   │   ├── professeur-1.jpg
│   │   │   ├── professeur-2.jpg
│   │   │   └── professeur-3.jpg
│   │   └── stages/            # Images des stages
│   │       ├── stage-1.jpg
│   │       ├── stage-2.jpg
│   │       └── stage-3.jpg
│   └── media/                 # Images uploadées via admin
│       ├── professeur-3.jpg
│       ├── professeur-4.jpg
│       └── [fichiers uploadés...]
```

### 🔗 Lien Symbolique
Le lien `public/storage -> storage/app/public` permet d'accéder aux fichiers via HTTP.

## 📝 Utilisation dans le Code

### Images Statiques (dans le code)
Utiliser `asset('storage/images/...')` :

```php
// Dans les vues Blade
<img src="{{ asset('storage/images/danses/rock.jpg') }}" alt="Rock">

// Dans les contrôleurs
$imageUrl = asset('storage/images/danses/rock.jpg');
```

### Images Dynamiques (base de données)
Utiliser le modèle `Media` :

```php
// Récupération automatique de l'URL
$media = Media::find(1);
echo $media->url; // Retourne asset('storage/media/fichier.jpg')
```

## 🎯 Types de Médias

### 1. Images Statiques (`storage/images/`)
- **Danses**: Images des types de danse utilisées sur la page d'accueil et cours
- **Professeurs**: Photos par défaut des professeurs
- **Stages**: Images génériques des stages
- **Ces images sont versionnées et ne changent pas**

### 2. Médias Uploadés (`storage/media/`)
- **Professeurs**: Photos réelles des professeurs (via admin)
- **Événements**: Photos des stages et soirées (via admin)
- **Documents**: PDF et autres fichiers (via admin)
- **Ces images sont gérées via la bibliothèque média de l'admin**

## 🔄 Gestion des Médias

### Via l'Administration
1. **Menu Média**: `/admin/media`
2. **Upload**: Fichiers jpeg, jpg, png, gif, webp, svg (max 5MB)
3. **Collections**: Organisation par type (images, documents, etc.)
4. **Suppression**: Vérification d'utilisation avant suppression

### Via le Code
```php
// Création d'un média
$media = Media::create([
    'name' => 'Photo du professeur',
    'file_name' => 'prof_123.jpg',
    'path' => 'media/prof_123.jpg',
    'mime_type' => 'image/jpeg',
    'collection' => 'professeurs'
]);

// Utilisation dans les modèles
class Professeur extends Model {
    public function media() {
        return $this->belongsTo(Media::class);
    }
}
```

## ⚠️ Règles à Respecter

1. **Jamais** utiliser `public/images/` directement
2. **Toujours** passer par `asset('storage/...')`
3. **Respecter** la structure des dossiers
4. **Optimiser** les images avant upload (max 2MB recommandé)
5. **Utiliser** des noms de fichiers explicites

## 🗑️ Nettoyage Régulier

- Les anciens fichiers de `public/build/` sont supprimés automatiquement
- Les médias non utilisés peuvent être identifiés via l'admin
- Les doublons sont automatiquement évités grâce au système de collection

## 🐛 Dépannage

### Images ne s'affichent pas
1. Vérifier que le lien symbolique existe : `ls -la public/storage`
2. Recréer le lien si nécessaire : `php artisan storage:link`
3. Vérifier les permissions : `chmod -R 755 storage/`

### Upload ne fonctionne pas
1. Vérifier la configuration `FILESYSTEM_DISK=public` dans `.env`
2. Vérifier les permissions du dossier `storage/app/public`
3. Consulter les logs Laravel : `tail -f storage/logs/laravel.log`

---

*Dernière mise à jour: 09/01/2026*
*Version: 1.0*
# Intégration des Images de Danse à la Médiathèque

## ✅ Modifications Réalisées

### 1. Migration de la Base de Données
**Fichier :** `database/migrations/2026_01_09_183143_add_media_id_to_dances_table.php`
- Ajout du champ `media_id` (foreign key vers `media.id`)
- Migration automatique des données existantes (champ `image` → relation Media)
- Création des enregistrements Media correspondants

### 2. Modèle Dance Enrichi
**Fichier :** `app/Models/Dance.php`
- Ajout du champ `media_id` dans `$fillable`
- Relation `belongsTo` avec le modèle `Media`
- Accesseur `image_url` pour compatibilité
- Scopes `active()` et `ordered()`

### 3. Vues Blade Modifiées
**Fichiers modifiés :**
- `resources/views/accueil.blade.php` : Cartes dynamiques avec `$dance->image_url`
- `resources/views/cours/index.blade.php` : Utilise la relation Media
- `resources/views/livewire/cours-list.blade.php` : Même logique appliquée
- `resources/views/danses/show.blade.php` : Utilise `$dance->image_url`

## 📊 État Final

### Relations BDD
```
dances.media_id -> media.id
├── Rock Français (media_id: 3) -> images/danses/rock.jpg
├── Salsa Latine (media_id: 5) -> images/danses/salsa.jpg
├── Tango Argentin (media_id: 6) -> images/danses/tango.jpg
├── Valse Viennoise (media_id: 7) -> images/danses/valse.jpg
├── Cha-cha-cha (media_id: 2) -> images/danses/chachacha.jpg
└── Rumba (media_id: 4) -> images/danses/rumba.jpg
```

### Avantages
- ✅ Gestion centralisée via la médiathèque
- ✅ Métadonnées disponibles (taille, type, collection)
- ✅ Réutilisabilité des images
- ✅ Administration facilitée
- ✅ Évolutivité pour futures fonctionnalités

## 🔗 Utilisation dans le Code

```php
// Dans les contrôleurs/vues
$dance = Dance::find(1);
$imageUrl = $dance->image_url; // Utilise automatiquement la relation Media

// Ou directement via la relation
$media = $dance->media;
echo $media->path; // images/danses/rock.jpg
echo $media->url;  // http://localhost:3000/storage/images/danses/rock.jpg
```

---

*Date: 09/01/2026*
*Statut: ✅ TERMINÉ ET FONCTIONNEL*

---

*Documentation fusionnée le 09/01/2026 - Sections Organisation + Intégration Danse*
