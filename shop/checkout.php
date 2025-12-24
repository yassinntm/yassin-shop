<?php
// ========== L-LIGNES L-MOHIMMIN L-WELANIN ==========
ini_set('display_errors', 1);
error_reporting(E_ALL);
// =========================================================

$message = '';
$productName = '';
$productPrice = '';

// ========== L-LOGIQUE DYAL PHP (M9ADA) ==========

// L-KHADMA 1: ILA L-CLIENT 3EMMER L-FORMULAIRE W KLIKA "CONFIRM ORDER"
if (isset($_POST['submit_order'])) {
    
    $servername = "localhost"; $username = "root"; $password = "root"; $dbname = "shop";
    $conn = new mysqli($servername, $username, $password, $dbname);
    if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

    $fullName = $_POST['fullname'];
    $phone    = $_POST['phone'];
    $address  = $_POST['address'];
    $email    = $_POST['email']; 
    $productName = $_POST['product_name'];
    $productPrice = $_POST['product_price'];

    $stmt = $conn->prepare("INSERT INTO orders (full_name, phone_number, email, address, product_name, product_price) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sssssd", $fullName, $phone, $email, $address, $productName, $productPrice);

    if ($stmt->execute()) {
        $message = "Shukran! Talab dyalek daz b naja7.";
    } else {
        $message = "3afwan! Wa9a3 khata2: " . htmlspecialchars($stmt->error);
    }
    $stmt->close();
    $conn->close();

// L-KHADMA 2: ILA L-CLIENT YALLAH JA MEN LA PAGE DYAL PRODUIT
} elseif (isset($_POST['product_name'])) {
    $productName = $_POST['product_name'];
    $productPrice = $_POST['product_price'];
} else {
    // ILA CHI 7ED DKHOL L-PAGE DIRECT
    die("Error: Please select a product first by clicking 'Buy Now'.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Order - Elegant Shop</title>
    
    <!-- Google Fonts (Mohimmin l-design) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    
    <!-- Font Awesome (L-Icons dyal l-header) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- ================== STYLE CSS Jdid dyal Checkout ================== -->
    <style>
        body { margin: 0; font-family: 'Montserrat', sans-serif; background-color: #fff; color: #333; }
        .page-wrapper { max-width: 1100px; margin: 0 auto; padding: 0 20px; }

        /* Header Style */
        .main-header { display: flex; justify-content: space-between; align-items: center; padding: 20px 0; border-bottom: 1px solid #eaeaea; margin-bottom: 40px; }
        .main-header .logo { font-family: 'Playfair Display', serif; font-size: 24px; font-weight: 700; text-decoration: none; color: #000; }
        .main-header nav ul { margin: 0; padding: 0; list-style: none; display: flex; gap: 30px; }
        .main-header nav a { text-decoration: none; color: #333; font-size: 14px; }
        .main-header .header-icons { display: flex; gap: 20px; font-size: 18px; }

        /* Checkout Container Style */
        .checkout-container { max-width: 600px; margin: 40px auto; }
        .checkout-container h1 { font-family: 'Playfair Display', serif; text-align: center; font-size: 36px; margin-bottom: 40px; }

        /* Product Summary Box */
        .product-summary { background-color: #f9f9f9; border: 1px solid #eaeaea; border-radius: 8px; padding: 20px; margin-bottom: 30px; text-align: center; }
        .product-summary h3 { margin: 0 0 10px 0; font-size: 18px; }
        .product-summary .price { font-size: 20px; font-weight: bold; color: #333; }

        /* Form Style */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: bold; margin-bottom: 8px; font-size: 14px; }
        .form-group input { width: 100%; padding: 12px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; font-size: 16px; font-family: 'Montserrat', sans-serif; }
        .form-group input:focus { border-color: #333; outline: none; box-shadow: 0 0 5px rgba(0,0,0,0.1); }
        
        /* Button Style */
        .confirm-button { width: 100%; padding: 15px; background-color: #222; color: white; border: none; border-radius: 5px; font-size: 16px; font-weight: bold; cursor: pointer; text-transform: uppercase; letter-spacing: 1px; transition: background-color 0.3s; }
        .confirm-button:hover { background-color: #444; }

        /* Message Style */
        .feedback-message { padding: 20px; margin-bottom: 30px; border-radius: 5px; text-align: center; font-weight: bold; }
        .feedback-message.success { background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .feedback-message.error { background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; }
        
        .back-link { display: block; text-align: center; margin-top: 20px; text-decoration: none; color: #666; }
    </style>
</head>
<body>
    <header class="main-header page-wrapper">
        <a href="index.html" class="logo">Elegant shop</a>
        <nav>
            <ul>
                <li><a href="index.html">Home</a></li>
                <li><a href="catalog.php">Catalog</a></li>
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
        <div class="checkout-container">
            
            <?php if (!empty($message)): ?>
                <!-- Afficher le message de succès wla l-erreur -->
                <div class="feedback-message success">
                    <p><?php echo $message; ?></p>
                </div>
                <a href="index.html" class="back-link">Return to Shop</a>
            <?php else: ?>
                <!-- Afficher le formulaire -->
                <h1>Complete Your Order</h1>

                <div class="product-summary">
                    <h3><?php echo htmlspecialchars($productName); ?></h3>
                    <p class="price"><?php echo htmlspecialchars($productPrice); ?> DH</p>
                </div>
            
                <form action="checkout.php" method="POST">
                    <!-- Les inputs l-mkhbiyin bach ybqa 3aqel 3la l-produit -->
                    <input type="hidden" name="product_name" value="<?php echo htmlspecialchars($productName); ?>">
                    <input type="hidden" name="product_price" value="<?php echo htmlspecialchars($productPrice); ?>">

                    <div class="form-group">
                        <label for="fullname">Full Name</label>
                        <input type="text" id="fullname" name="fullname" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Phone Number</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address" required>
                    </div>

                    <button type="submit" name="submit_order" class="confirm-button">Confirm Order</button>
                </form>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>