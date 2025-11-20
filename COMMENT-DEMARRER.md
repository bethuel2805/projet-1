# 🚀 Comment Démarrer le Serveur

## ⚠️ IMPORTANT : Arrêter l'ancien serveur d'abord

Si vous avez déjà un serveur en cours d'exécution :
1. Allez dans le terminal où le serveur tourne
2. Appuyez sur **Ctrl + C** pour l'arrêter
3. Attendez que le processus s'arrête complètement

## 🎯 Méthode 1 : Script Automatique (RECOMMANDÉ)

Double-cliquez sur le fichier : **`start-server.bat`**

Ce script va :
- ✅ Nettoyer tous les caches
- ✅ Régénérer l'autoloader
- ✅ Démarrer le serveur Laravel

## 🎯 Méthode 2 : Commandes Manuelles

Ouvrez un terminal (PowerShell ou CMD) dans le dossier du projet et tapez :

```bash
# Étape 1 : Nettoyer les caches
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Étape 2 : Régénérer l'autoloader
composer dump-autoload

# Étape 3 : Démarrer le serveur
php artisan serve
```

## ✅ Vérifier que ça fonctionne

Vous devriez voir ce message :

```
INFO  Server running on [http://127.0.0.1:8000].

Press Ctrl+C to stop the server
```

## 🌐 Accéder au Site

Une fois le serveur démarré, ouvrez votre navigateur et allez à :

### 👉 **http://localhost:8000**

Vous devriez voir :
- ✨ Le titre "Découvrez Nos Produits"
- 📦 Une grille de produits cosmétiques
- 🎨 Un design élégant en or et marron

## 🔍 Pages à Tester

- **Accueil** : http://localhost:8000
- **Soins** : http://localhost:8000/products/category/soins
- **Maquillage** : http://localhost:8000/products/category/maquillage
- **Parfums** : http://localhost:8000/products/category/parfums
- **Détail d'un produit** : Cliquez sur n'importe quel produit

## ❌ Si vous voyez toujours la page Laravel par défaut

### Solution 1 : Vider le cache du navigateur
- **Chrome/Edge** : Ctrl + Shift + R (Windows)
- **Firefox** : Ctrl + F5

### Solution 2 : Mode navigation privée
Ouvrez une fenêtre de navigation privée et testez

### Solution 3 : Vérifier les routes
Tapez dans le terminal :
```bash
php artisan route:list
```

Vous devriez voir :
```
GET|HEAD  /                    home › ProductController@index
GET|HEAD  products/{id}        products.show › ProductController@show
GET|HEAD  products/category/{category}  products.category › ProductController@byCategory
```

### Solution 4 : Redémarrer complètement
1. Arrêter le serveur (Ctrl + C)
2. Fermer le terminal
3. Ouvrir un nouveau terminal
4. Relancer : `php artisan serve`

## 🛑 Arrêter le Serveur

Dans le terminal où le serveur tourne :
- Appuyez sur **Ctrl + C**
- Attendez le message de confirmation

## 📝 Problèmes Courants

### "Address already in use"
Le port 8000 est déjà utilisé. Solutions :
```bash
# Utiliser un autre port
php artisan serve --port=8080

# Ou trouver et arrêter le processus PHP
Get-Process | Where-Object {$_.ProcessName -like "*php*"} | Stop-Process
```

### "Route [home] not defined"
```bash
composer dump-autoload
php artisan route:clear
php artisan config:clear
```

### Page blanche
```bash
php artisan view:clear
composer dump-autoload
```

## 💡 Conseil

**Toujours démarrer le serveur avec `start-server.bat` pour éviter les problèmes !**

---

🎉 Une fois le serveur démarré, votre magnifique site de cosmétiques sera accessible !

