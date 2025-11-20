# 🚀 Guide de Démarrage Rapide

## Installation en 5 étapes

### 1️⃣ Installer les dépendances
```bash
composer install
```

### 2️⃣ Générer la clé d'application
```bash
php artisan key:generate
```

### 3️⃣ Créer les tables de la base de données
```bash
php artisan migrate
```

### 4️⃣ Remplir avec des données d'exemple
```bash
php artisan db:seed
```

### 5️⃣ Lancer le serveur
```bash
php artisan serve
```

## ✅ C'est prêt !

Ouvrez votre navigateur et accédez à : **http://localhost:8000**

## 📸 Ajouter vos propres images

1. Placez vos images dans le dossier : `public/images/products/`
2. Nommez-les selon les noms dans le seeder (ex: `creme-hydratante.jpg`)
3. Formats acceptés : JPG, PNG, SVG
4. Taille recommandée : 800x800 pixels

## 🎨 Personnaliser

### Modifier les couleurs
Éditez `public/css/style.css` et changez les variables dans `:root`

### Ajouter des produits
Modifiez `database/seeders/ProductSeeder.php` et relancez :
```bash
php artisan migrate:fresh --seed
```

## 🔧 Commandes utiles

- **Réinitialiser la base de données** : `php artisan migrate:fresh --seed`
- **Vider le cache** : `php artisan cache:clear`
- **Voir les routes** : `php artisan route:list`

## 📱 Accès au site

- **Page d'accueil** : http://localhost:8000
- **Catégorie Soins** : http://localhost:8000/products/category/soins
- **Catégorie Maquillage** : http://localhost:8000/products/category/maquillage
- **Catégorie Parfums** : http://localhost:8000/products/category/parfums

## ❓ Problèmes courants

### Le serveur ne démarre pas
- Vérifiez que le port 8000 n'est pas déjà utilisé
- Essayez : `php artisan serve --port=8080`

### Les images ne s'affichent pas
- Vérifiez que les images sont bien dans `public/images/products/`
- Vérifiez les noms des fichiers

### Erreur de base de données
- Vérifiez que le fichier `database/database.sqlite` existe
- Relancez : `php artisan migrate:fresh --seed`

---

💡 **Conseil** : Consultez le fichier README.md pour plus de détails !

