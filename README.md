# Site de Présentation de Produits Cosmétiques

Un site web élégant développé avec Laravel pour présenter des produits cosmétiques avec images.

## 🌟 Fonctionnalités

- **Page d'accueil** : Affichage de tous les produits dans une grille moderne
- **Page de détail** : Affichage détaillé de chaque produit
- **Filtrage par catégorie** : Soins, Maquillage, Parfums
- **Design moderne et responsive** : Interface élégante adaptée à tous les écrans
- **Base de données SQLite** : Facile à configurer et à utiliser

## 📋 Prérequis

- PHP >= 8.2
- Composer
- Extensions PHP : PDO, SQLite, Mbstring, OpenSSL

## 🚀 Installation

### 1. Installer les dépendances

```bash
composer install
```

### 2. Générer la clé d'application

```bash
php artisan key:generate
```

### 3. Créer la base de données

La base de données SQLite est déjà créée dans `database/database.sqlite`

### 4. Exécuter les migrations

```bash
php artisan migrate
```

### 5. Remplir la base de données avec des exemples

```bash
php artisan db:seed
```

### 6. Lancer le serveur de développement

```bash
php artisan serve
```

Le site sera accessible à l'adresse : `http://localhost:8000`

## 📁 Structure du Projet

```
projet 1/
├── app/
│   ├── Http/Controllers/
│   │   └── ProductController.php
│   └── Models/
│       └── Product.php
├── database/
│   ├── migrations/
│   │   └── 2025_11_20_000001_create_products_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── ProductSeeder.php
├── public/
│   ├── css/
│   │   └── style.css
│   └── images/
│       └── products/
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       └── products/
│           ├── index.blade.php
│           └── show.blade.php
├── routes/
│   └── web.php
└── README.md
```

## 🎨 Catégories de Produits

- **Soins** : Crèmes, sérums, masques
- **Maquillage** : Rouges à lèvres, fonds de teint, mascaras
- **Parfums** : Eaux de parfum

## 📸 Ajouter des Images de Produits

1. Placez vos images dans le dossier `public/images/products/`
2. Nommez vos images selon le nom indiqué dans le seeder
3. Format recommandé : JPG ou PNG, taille 800x800px minimum

## 🎨 Personnalisation

### Modifier les couleurs

Éditez le fichier `public/css/style.css` et modifiez les variables CSS dans `:root` :

```css
:root {
    --primary-color: #d4a574;      /* Couleur principale */
    --secondary-color: #8b6f47;    /* Couleur secondaire */
    --text-dark: #2c2c2c;          /* Texte foncé */
}
```

### Ajouter des produits

Vous pouvez ajouter des produits directement dans la base de données ou modifier le fichier `database/seeders/ProductSeeder.php`

## 📱 Responsive Design

Le site est entièrement responsive et s'adapte à tous les types d'écrans :
- Desktop (> 768px)
- Tablette (768px)
- Mobile (< 480px)

## 🛠️ Technologies Utilisées

- **Laravel 12** - Framework PHP
- **SQLite** - Base de données
- **Blade** - Moteur de templates
- **CSS3** - Styles modernes
- **Google Fonts** - Playfair Display & Montserrat

## 📝 Routes Disponibles

- `/` - Page d'accueil (liste de tous les produits)
- `/products/{id}` - Détail d'un produit
- `/products/category/{category}` - Produits par catégorie

## 👨‍💻 Développement

Pour contribuer au projet :

1. Créez une branche pour votre fonctionnalité
2. Faites vos modifications
3. Testez soigneusement
4. Créez une pull request

## 📄 Licence

Ce projet est un template de démonstration libre d'utilisation.

## 🆘 Support

Pour toute question ou problème, consultez la documentation de Laravel : https://laravel.com/docs

---

Développé avec ❤️ pour présenter des produits cosmétiques de manière élégante.

