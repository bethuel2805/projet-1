<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dimossi BeautyLux')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="header">
        <nav class="navbar">
            <div class="container">
                <div class="nav-wrapper">
                    <a href="/" class="logo">
                        <h1>Dimossi BeautyLux</h1>
                    </a>
                    <ul class="nav-menu">
                        <li><a href="/" class="nav-link">Accueil</a></li>
                        <li><a href="/products/category/soins" class="nav-link">Soins</a></li>
                        <li><a href="/products/category/maquillage" class="nav-link">Maquillage</a></li>
                        <li><a href="/products/category/parfums" class="nav-link">Parfums</a></li>
                        <li><a href="/contact" class="nav-link">Contact</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="main-content">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Dimossi BeautyLux</h3>
                    <p>Votre destination pour des produits cosmétiques de qualité supérieure.</p>
                </div>
                <div class="footer-section">
                    <h4>Catégories</h4>
                    <ul>
                        <li><a href="/products/category/soins">Soins</a></li>
                        <li><a href="/products/category/maquillage">Maquillage</a></li>
                        <li><a href="/products/category/parfums">Parfums</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <p>Email: contact@cosmetiques-elegance.fr</p>
                    <p>Tél: +33 1 23 45 67 89</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Dimossi BeautyLux. Tous droits réservés.</p>
            </div>
        </div>
    </footer>
</body>
</html>

