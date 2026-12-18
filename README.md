# 📋 Application de Gestion de Stock Pharmacie

Une application mobile Flutter développée dans le cadre d'un projet tutoré universitaire pour la gestion des stocks d'une pharmacie.

## 🎯 Objectif du Projet

Cette application permet aux pharmaciens de gérer efficacement leur inventaire de médicaments, de suivre les stocks en temps réel et de recevoir des notifications pour les produits en rupture de stock.

## 📱 Fonctionnalités Principales

### 🏠 Tableau de Bord
- Statistiques en temps réel du stock
- Nombre de produits en rupture de stock
- Fournisseur le plus fidèle
- Médicament le plus cher
- Navigation rapide vers les sections critiques

### 💊 Gestion des Médicaments
- Liste complète des médicaments avec recherche
- Affichage par catégories
- Ajout et modification par tous les utilisateurs (mise à jour du stock, des prix)
- Suppression réservée à l'administrateur
- Alertes visuelles pour les stocks faibles
- Suivi des prix et fournisseurs

### 📦 Gestion des Catégories
- Organisation des produits par catégories
- Icônes et couleurs personnalisables
- Gestion CRUD complète réservée à l'administrateur

### 🏪 Gestion des Fournisseurs
- Liste des fournisseurs avec informations de contact
- Fonction d'appel direct
- Ajout, modification et suppression des fournisseurs (administrateur)

### 🔔 Notifications Automatiques
- Notifications locales pour les ruptures de stock
- Vérification automatique toutes les 15 minutes
- Navigation directe vers les produits concernés

### 👤 Système d'Utilisateurs
- Authentification avec rôles (Admin/Assistant)
- Gestion des profils utilisateurs
- Permissions différenciées selon le rôle :

| Action | Utilisateur (assistant, responsable stock) | Administrateur (pharmacien) |
|---|:---:|:---:|
| Consulter, rechercher, voir les ruptures, appeler un fournisseur | ✅ | ✅ |
| Ajouter et modifier un médicament (stock, prix) | ✅ | ✅ |
| Supprimer un médicament | ❌ | ✅ |
| Gérer les catégories et les fournisseurs | ❌ | ✅ |

Les utilisateurs gèrent le stock au quotidien, tandis que les suppressions et les données de référence (catégories, fournisseurs) sont réservées à l'administrateur, pour éviter les erreurs.

## 🛠️ Technologies Utilisées

- **Framework**: Flutter/Dart
- **Backend**: PHP avec API REST
- **Notifications**: flutter_local_notifications + WorkManager
- **Stockage local**: SharedPreferences
- **HTTP Client**: http package

## 📋 Prérequis

- Flutter SDK (>=2.12.0)
- Dart SDK
- Android Studio / VS Code
- Serveur web avec PHP pour l'API backend (XAMPP, WAMP, etc.)

## 🚀 Installation

### 1. Configuration du Backend (API PHP)

**⚠️ Important**: Vous devez d'abord configurer l'API backend PHP avant de lancer l'application Flutter.

1. **Installez un serveur local** (XAMPP ou WAMP)
2. **Placez le fichier API** dans le bon répertoire :
   - **Pour XAMPP** : Copiez le fichier `api.php` (situé à la racine du projet) dans `htdocs/pharmacy_api/`
   - **Pour WAMP** : Copiez le fichier `api.php` (situé à la racine du projet) dans `www/pharmacy_api/`
   
3. **Créez la structure** :
   ```
   📁 htdocs/ (ou www/)
   └── 📁 pharmacy_api/
       └── 📄 api.php
   ```

4. **Démarrez votre serveur** (Apache + MySQL)
5. **Configurez votre base de données** MySQL avec les tables nécessaires

### 2. Configuration de l'Application Flutter

1. **Clonez le repository** :
```bash
git clone https://github.com/votre-username/pharmacy-stock-management.git
cd pharmacy-stock-management
```

2. **Installez les dépendances** :
```bash
flutter pub get
```

3. **Configurez l'URL de l'API** dans `lib/Screens/config.dart` :
   - Pour émulateur Android (AVD) : `http://10.0.2.2/pharmacy_api/`
   - Pour appareil physique : `http://votre-ip-locale/pharmacy_api/`

4. **Lancez l'application** :
```bash
flutter run
```

### 3. Test de l'API

Vérifiez que votre API fonctionne en visitant :
- `http://localhost/pharmacy_api/api.php` (sur votre navigateur)
- L'API devrait répondre ou afficher une erreur PHP visible

## 🎓 Contexte Académique

Ce projet a été développé dans le cadre d'un **projet tutoré** en fin d'année de licence, démontrant :
- L'application des connaissances en développement mobile
- La conception d'une solution métier complète
- L'intégration de fonctionnalités avancées (notifications, API REST)
- La gestion des rôles utilisateurs et sécurité

## 📸 Captures d'écran

### Authentification
![Login](./screenshots/login.png)

### Tableau de Bord
![Tableau de bord](./screenshots/home_screen.png)

### Liste des médicaments
![Liste des médicaments](./screenshots/all_medicines_list.png)

### Liste des produits en rupture de stock
![Produits en rupture de stock](./screenshots/out_of_stock.png)

### Gestion des catégories
![Catégories](./screenshots/category_list.png)

### Menu - Catégories
![MAJ Catégorie](./screenshots/update_category.png)

### Gestion des fournisseurs
![Fournisseurs](./screenshots/providers_list.png)

### Contact des fournisseurs
![Contact Fournisseurs](./screenshots/contact_provider.png)

### Compte utilisateur (Admin)
![User Account](./screenshots/user_info.png)

## 👥 Développeur

Projet réalisé par Aya EL HADDAJ dans le cadre de ma formation universitaire.