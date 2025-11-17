# 🖥️ Pixel Position
**Application web de gestion d’offres d’emploi**  
Développée avec **Laravel**, **Blade** et **TailwindCSS**

---

## 🚀 Présentation

**Pixel Position** est une application web permettant aux employeurs de créer un compte, gérer leur profil et publier des offres d’emploi.  
Le projet a été développé entièrement **à partir de zéro**, sans Breeze ni Jetstream, incluant une authentification manuelle.

Technologies principales :
- Laravel 12
- Blade
- TailwindCSS
- MySQL
- Stockage Laravel pour les logos

---

## ✨ Fonctionnalités

### 🔐 Authentification
- Création de compte employeur
- Connexion / Déconnexion
- Validation complète des données
- Sessions sécurisées

### 🧑‍💼 Gestion employeur
- Profil employeur
- Upload du logo (stockage public + symlink)
- Relation 1-N avec les offres

### 💼 Gestion des offres d’emploi
- CRUD complet sur les offres
- Association des tags (relation Many-to-Many)
- Listing des offres
- Affichage du logo employeur
- Composants Blade (`x-job`, `x-tag`)

### 🎨 Interface utilisateur
- TailwindCSS pour un design moderne
- Pages responsives
- Composants réutilisables

---

## 🛠️ Stack technique

| Technologie | Description |
|------------|-------------|
| Laravel 12 | Backend, routes, controlleurs, Eloquent |
| Blade | Moteur de templates |
| TailwindCSS | Styles et UI |
| MySQL | Base de données |
| Eloquent ORM | Relations (1-N, N-N) |
| Storage Laravel | Gestion des fichiers (logos) |

---

## ⚙️ Installation
Configurer le fichier .env pour la connexion à la Base de données de votre choix(mysql)

### 1️⃣ Installer les dépendances

```bash
composer install
npm install
npm run build
npm run dev
php artisan serve
php artisan migrate --seed
php artisan storage:link
```

