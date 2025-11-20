# 📸 Comment Changer les Images

## Images Actuelles

Actuellement, le site utilise des **images SVG** (vectorielles) que j'ai créées pour chaque produit. Elles sont élégantes et stylisées, mais vous pouvez les remplacer par de vraies photos.

## 🎯 Remplacer par Vos Photos

### Étape 1 : Préparez vos images

**Format recommandé :**
- **Type** : JPG, PNG ou SVG
- **Taille** : 800x800 pixels (carré)
- **Poids** : Moins de 500 KB pour un chargement rapide
- **Qualité** : Haute résolution, fond uni ou transparent

### Étape 2 : Nommez vos fichiers

Les images doivent avoir **exactement** ces noms :

```
creme-hydratante.jpg
serum-anti-age.jpg
rouge-levres.jpg
palette-yeux.jpg
mascara.jpg
parfum-jasmin.jpg
parfum-santal.jpg
masque-argile.jpg
fond-teint.jpg
huile-visage.jpg
eau-micellaire.jpg
blush.jpg
```

### Étape 3 : Placez les fichiers

Copiez vos images dans le dossier :
```
public/images/products/
```

**Sur Windows :**
```
C:\Users\PC\Desktop\Projet TP\laravel\projet 1\public\images\products\
```

### Étape 4 : Remplacez les anciennes

Les nouvelles images écraseront automatiquement les anciennes SVG.

## 🖼️ Changer l'Image Hero

L'image de la section hero se trouve à :
```
public/images/hero-beauty.svg
```

Pour la remplacer :
1. Créez une image **500x500 pixels** (ou plus)
2. Nommez-la `hero-beauty.jpg` (ou .png)
3. Placez-la dans `public/images/`
4. Modifiez dans `resources/views/products/index.blade.php` :

```blade
<!-- Ligne actuelle : -->
<img src="{{ asset('images/hero-beauty.svg') }}" alt="Dimossi BeautyLux">

<!-- Remplacez par : -->
<img src="{{ asset('images/hero-beauty.jpg') }}" alt="Dimossi BeautyLux">
```

## 📐 Conseils pour de Belles Photos

### Pour les Produits :
- ✅ Fond uni (blanc, beige clair)
- ✅ Éclairage doux et uniforme
- ✅ Produit centré
- ✅ Haute résolution
- ✅ Angle légèrement de face ou 3/4

### Pour la Hero Section :
- ✅ Image lifestyle (personne, ambiance spa, produits arrangés)
- ✅ Couleurs harmonieuses avec le site (or, marron, beige)
- ✅ Haute qualité professionnelle
- ✅ Espace pour le texte (si image avec overlay)

## 🌐 Sources d'Images Gratuites

Si vous n'avez pas encore de photos, voici des sites :

### Photos Gratuites :
- **Unsplash** : https://unsplash.com (recherchez "cosmetics", "beauty products")
- **Pexels** : https://pexels.com
- **Pixabay** : https://pixabay.com

### Images Cosmétiques :
- Recherchez : "cosmetic product photography"
- Recherchez : "beauty product white background"
- Recherchez : "skincare product mockup"

## 🎨 Optimiser les Images

Avant d'ajouter vos images, optimisez-les :

### Outils en Ligne :
- **TinyPNG** : https://tinypng.com (compression JPG/PNG)
- **Squoosh** : https://squoosh.app (Google, très puissant)
- **Compressor.io** : https://compressor.io

### Avantages :
- ✅ Chargement plus rapide
- ✅ Moins d'espace disque
- ✅ Meilleure expérience utilisateur

## 🔄 Format des Images par Produit

Voici ce que représente actuellement chaque image SVG :

| Fichier | Représentation Actuelle |
|---------|------------------------|
| `creme-hydratante.jpg` | Pot de crème blanc/beige |
| `serum-anti-age.jpg` | Flacon compte-gouttes doré |
| `rouge-levres.jpg` | Rouge à lèvres rouge dans étui noir |
| `palette-yeux.jpg` | Palette avec 6 teintes nude/marron |
| `mascara.jpg` | Tube de mascara noir |
| `parfum-jasmin.jpg` | Flacon de parfum rose |
| `parfum-santal.jpg` | Flacon de parfum marron/doré |
| `masque-argile.jpg` | Pot vert pour masque |
| `fond-teint.jpg` | Bouteille de fond de teint beige |
| `huile-visage.jpg` | Flacon d'huile dorée |
| `eau-micellaire.jpg` | Grande bouteille bleue |
| `blush.jpg` | Palette ronde de blush rose |

## 💡 Astuce Professionnelle

Pour un look cohérent :
1. Utilisez **le même fond** pour tous les produits
2. Gardez **le même angle** de prise de vue
3. Utilisez **le même éclairage**
4. Maintenez **des proportions similaires**

Cela donnera un aspect **professionnel et harmonieux** à votre catalogue !

## 🆘 Problème d'Affichage ?

Si les images ne s'affichent pas après remplacement :

### Solution 1 : Vider le cache
```bash
php artisan view:clear
php artisan config:clear
```

### Solution 2 : Rafraîchir le navigateur
```
Ctrl + Shift + R (ou Ctrl + F5)
```

### Solution 3 : Vérifier les noms
- Les noms doivent être **exacts** (avec tirets, sans espaces)
- Respectez la **casse** (minuscules)
- Extension correcte (`.jpg`, `.png`, `.svg`)

## 📝 Modifier le Nom ou la Description

Pour changer les informations des produits, éditez :
```
database/seeders/ProductSeeder.php
```

Puis relancez :
```bash
php artisan migrate:fresh --seed
```

⚠️ **Attention** : Cela réinitialisera toute la base de données !

---

**Bon design ! 🎨**

