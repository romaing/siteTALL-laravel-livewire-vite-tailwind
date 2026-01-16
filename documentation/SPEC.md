# Spécifications Techniques - Site de Danse "Danse Normandie"

## 📋 Brief de Base

### Phase I
Refonte complète du site existant avec une architecture moderne, une interface éditable et un système de gestion des inscriptions et paiements.

**Objectif** : Créer un site moderne, responsive et facilement éditable pour présenter les stages de danse de salon, gérer les inscriptions et les paiements en ligne.

### Phase II (Évolutions futures)
- Collecte automatique d'événements de danse en Normandie
- Agrégation de données depuis diverses sources (Facebook, sites spécialisés)
- Mise à jour automatique du calendrier des événements
---


## 🏗️ Structure et Arborescence

### Architecture proposée

```
/
├── Accueil
├── Stages
│   ├── Liste des stages
│   ├── Détail d'un stage
│   │   ├── Description
│   │   ├── Dates et lieu
│   │   ├── Programme
│   │   ├── Tarifs
│   │   └── Inscription (avec paiement)
│   └── Calendrier des stages
├── Cours et Professeurs
│   ├── Présentation des professeurs
│   ├── Types de danses enseignées
│   ├── Niveaux de cours
│   └── Horaires et lieux
├── Les Akto
│   └── [Section à définir avec le client]
├── Tarifs
│   ├── Tarifs des stages
│   ├── Tarifs des cours
│   └── Conditions de paiement
├── Inscription / Souscription
│   ├── Inscription à un stage
│   ├── Souscription aux cours
│   └── Gestion du compte utilisateur
├── Contact
│   ├── Formulaire de contact
│   ├── Coordonnées
│   ├── Horaires de disponibilité
│   └── Plan d'accès
└── FAQ
    └── Questions fréquentes
```

### Pages principales

1. **Accueil**
   - Présentation du site et de l'école
   - Stages à venir (mise en avant)
   - Actualités
   - Formulaire de contact rapide

2. **Stages**
   - Liste des stages avec filtres (date, lieu, type)
   - Vue calendrier
   - Détail de chaque stage :
     - Description complète
     - Dates et durée
     - Lieu et hébergement
     - Programme détaillé
     - Niveaux acceptés
     - Tarifs détaillés
     - Photos/vidéos
     - Bouton d'inscription

3. **Cours et Professeurs**
   - Profil de chaque professeur (photo, bio, spécialités)
   - Liste des danses enseignées avec descriptions
   - Planning des cours
   - Niveaux (débutant, intermédiaire, avancé)
   - Lieux de cours

4. **Les Akto**
   - [À compléter selon les besoins spécifiques]

5. **Tarifs**
   - Tableau comparatif des tarifs
   - Options de paiement
   - Réductions et promotions
   - Conditions d'annulation

6. **Inscription / Souscription**
   - Formulaire d'inscription aux stages
   - Formulaire de souscription aux cours
   - Système de paiement intégré
   - Confirmation par email
   - Espace membre pour suivre les inscriptions

7. **Contact**
   - Formulaire de contact
   - Coordonnées complètes
   - Horaires de disponibilité
   - Carte interactive (si applicable)

8. **FAQ**
   - Questions/réponses organisées par catégories

---

## ⚙️ Fonctionnalités Principales

### 1. Gestion des Stages
- **Présentation** des stages avec descriptions, dates, lieux
- **Calendrier** des événements de danse
- **Filtres** par date, lieu, type de danse, niveau
- **Gestion des inscriptions** en ligne

### 2. Système d'Inscription et Paiement
- **Inscription en ligne** aux stages et cours
- **Paiement sécurisé** intégré (Stripe, PayPal, etc.)
- **Confirmation automatique** par email
- **Gestion des places** et listes d'attente

### 3. Gestion des Cours et Professeurs
- **Profils détaillés** des professeurs avec photos
- **Planning des cours** par niveau et type de danse
- **Inscription aux cours** réguliers
- **Présentation des spécialités**

### 4. Interface d'Administration
- **Gestion du contenu** (stages, cours, professeurs)
- **Système d'édition** intuitive
- **Gestion des médias** (photos, documents)
- **Suivi des inscriptions** et paiements

### 5. Fonctionnalités Utilisateur
- **Espace membre** pour suivre les inscriptions
- **Historique des paiements**
- **Modification des informations personnelles**

---

## 💳 Système de Paiement

### Fonctionnalités Requises

1. **Paiement Sécurisé**
   - Chiffrement SSL/TLS
   - Conformité aux standards de sécurité
   - Pas de stockage des données sensibles

2. **Options de Paiement**
   - Paiement complet ou acompte
   - Possibilité de paiement échelonné
   - Abonnements pour cours réguliers

3. **Gestion des Transactions**
   - Historique des paiements par utilisateur
   - Confirmation automatique par email
   - Support des remboursements

4. **Notifications**
   - Email de confirmation après paiement
   - Rappels pour paiements en attente
   - Notifications administrateur

---

## 🏗️ Contraintes Techniques

### Technologies Générales
- **Framework moderne** (Laravel, Next.js, etc.)
- **Base de données** relationnelle (MySQL, PostgreSQL)
- **Paiement intégré** (Stripe, PayPal)
- **Interface responsive** et accessible

### Hébergement
- **Serveur sécurisé** avec SSL
- **Sauvegarde automatique** des données
- **Monitoring** des performances

### Maintenance
- **Interface d'administration** intuitive
- **Mises à jour** régulières de sécurité
- **Support technique** disponible
