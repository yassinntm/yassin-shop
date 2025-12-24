<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Collections - Elegant Shop</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- ================== STYLE CSS DYAL DESIGN ================== -->
    <style>
        body { margin: 0; font-family: 'Montserrat', sans-serif; background-color: #fff; color: #333; }
        .page-wrapper { max-width: 1100px; margin: 0 auto; padding: 0 20px; }
        .main-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; border-bottom: 1px solid #eaeaea; margin-bottom: 60px; }
        .main-header .logo { font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; text-decoration: none; color: #000; }
        .main-header nav ul { margin: 0; padding: 0; list-style: none; display: flex; gap: 30px; }
        .main-header nav a { text-decoration: none; color: #333; font-size: 14px; }
        .main-header nav a.active { font-weight: bold; }
        .main-header .header-icons { display: flex; gap: 20px; font-size: 18px; }
        .intro-section { text-align: center; margin-bottom: 50px; }
        .intro-section h1 { font-family: 'Playfair Display', serif; font-size: 42px; margin-bottom: 15px; }
        .intro-section p { font-size: 16px; color: #666; max-width: 500px; margin: 0 auto; line-height: 1.6; }
        .grid-container { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 30px; }
        .card { background-color: white; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden; text-decoration: none; color: #333; display: flex; flex-direction: column; transition: transform 0.2s, box-shadow 0.2s; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
        .card-image-container { background-color: #f0f0f0; display: flex; align-items: center; justify-content: center; height: 240px; padding: 20px; }
        .card-image-container img { max-width: 80%; max-height: 80%; object-fit: contain; }
        .card-title { background-color: #fff; padding: 20px; text-align: center; font-weight: bold; border-top: 1px solid #eaeaea; }
    </style>
</head>
<body>

    <header class="main-header page-wrapper">
        <a href="index.html" class="logo">Elegant shop</a>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="#" class="active">Catalog</a></li>
                <li><a href="#">Contact</a></li>
            </ul>
        </nav>
        <div class="header-icons">
            <i class="fas fa-search"></i>
            <i class="fas fa-user"></i>
            <i class="fas fa-shopping-bag"></i>
        </div>
    </header>

    <main class="page-wrapper">
        <section class="intro-section">
            <h1>Our Main Collections</h1>
            <p>Explore our diverse range of jewelry, categorized to suit your every need and desire.</p>
        </section>

        <!-- ================== HNA FIN KADIR LES DIVS B YEDDEK ================== -->
        <div class="grid-container">
            
            <!-- ====== KARTA 1: PANDORA ====== -->
            <!-- beddel "pandora-page.html" b l-lien dyalek -->
            <!-- beddel "images/brands/pandora-logo.png" b l-path dyal tswira dyalek -->
            <a href="pandora.html" class="card">
                <div class="card-image-container">
                    <img src="pandora logo.png" alt="Pandora Logo">
                </div>
                <div class="card-title">
                    Pandora
                </div>
            </a>
            
            <!-- ====== KARTA 2: SWAROVSKI ====== -->
            <a href="swarovski-page.html" class="card">
                <div class="card-image-container">
                    <img src="swarovski logo.png" alt="Swarovski Logo">
                </div>
                <div class="card-title">
                    Swarovski
                </div>
            </a>
            
            <!-- ====== KARTA 3: DIOR ====== -->
            <a href="dior-page.html" class="card">
                <div class="card-image-container">
                    <img src="dior logo.png" alt="Dior Logo">
                </div>
                <div class="card-title">
                    Dior
                </div>
            </a>
            
            <!-- ====== KARTA 4: CARTIER ====== -->
            <a href="cartier-page.html" class="card">
                <div class="card-image-container">
                    <img src="cartiar logo.png" alt="Cartier Logo">
                </div>
                <div class="card-title">
                    Cartier
                </div>
            </a>

            <!-- ====== KARTA 5: VAN CLEEF ====== -->
            <a href="van-cleef-page.html" class="card">
                <div class="card-image-container">
                    <img src="van cleef  logo.png" alt="Van Cleef Logo">
                </div>
                <div class="card-title">
                    Van Cleef
                </div>
            </a>

            <!-- ====== KARTA 6: TIFFANY & CO. ====== -->
            <a href="tiffany-page.html" class="card">
                <div class="card-image-container">
                    <img src="tiffany logo.png" alt="Tiffany & Co. Logo">
                </div>
                <div class="card-title">
                    Tiffany & Co.
                </div>
            </a>
            
        </div>
    </main>
</body>
</html>