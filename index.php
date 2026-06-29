<?php
require_once 'EPS.php';

if (isset($_GET['price'], $_GET['productName'], $_GET['productProfile'])) {
    $price = $_GET['price'];
    $productName = $_GET['productName'];
    $productId = $_GET['productProfile'];
    
    $EPSpayment = new EPSpayment();
    $token = $EPSpayment->getToken();

    $merchantTransactionId = 'TXN-'.time(). rand(1000,9999); // UniqueMinimum 10 Digit ---- string Unique ID assigned for every single transition
    $callbackURL = 'http://localhost/eps/'; // EPS Gateway Callback redirection handler

    // customer info -- for live you can take this info from user information
    $customerName = 'Mr Das';
    $customerEmail = 'mrdas@eps.com.bd';
    $customerStreet = 'Mirpur';
    $customerCity = 'Dhaka';
    $customerState = 'Dhaka';
    $customerPostcode = '1216';
    $customerCountry = 'BD';
    $customerPhone = '01712345678';

    $createPayment = $EPSpayment->createPayment($token, $merchantTransactionId, $price, $callbackURL, $customerName, $customerEmail, $customerStreet, $customerCity, $customerState, $customerPostcode, $customerCountry, $customerPhone, $productName, $productId);
    if(isset($createPayment['TransactionId']) && isset($createPayment['RedirectURL'])){
        header('location:'.$createPayment['RedirectURL']);
        exit;
    }
    else{
        header('Location: ?payment_status=failed&message=' . urlencode($createPayment['ErrorMessage']));
        exit;
    }
    
}

// EPS Gateway Callback redirection handler
if (isset($_GET['Status'], $_GET['MerchantTransactionId'])) {
    $status = $_GET['Status'];
    $EPSTransactionId = $_GET['EPSTransactionId_'] ?? $_GET['EPSTransactionId'] ?? '';

    if($status != 'Success'){
        header('Location: ?payment_status=failed&message=' . urlencode($_GET['ErrorMessage']));
        exit;
    }
    else{
        
        $EPSpayment = new EPSpayment();
        $token = $EPSpayment->getToken();
        
        $verifyPayment = $EPSpayment->verifyPayment($token, $_GET['MerchantTransactionId']);
        header('Location: ?payment_status=success&message=' . $verifyPayment);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ApexTech - Premium Store</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Font - Outfit -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-primary: #0b0f19;
            --bg-secondary: #151f32;
            --bg-card: #1e293b;
            --accent-primary: #6366f1; /* Indigo */
            --accent-secondary: #ec4899; /* Pink */
            --accent-glow: rgba(99, 102, 241, 0.15);
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --border-color: rgba(99, 102, 241, 0.15);
        }

        body {
            background-color: var(--bg-primary);
            font-family: 'Outfit', sans-serif;
            color: var(--text-primary);
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Glassmorphism Navigation */
        .glass-nav {
            background: rgba(11, 15, 25, 0.85);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(99, 102, 241, 0.1);
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 800;
            font-size: 1.5rem;
            background: linear-gradient(135deg, var(--accent-primary), var(--accent-secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.5px;
        }

        .nav-link {
            color: var(--text-secondary) !important;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--text-primary) !important;
        }

        /* Hero Banner with Radial Gradients */
        .hero-banner {
            position: relative;
            background: radial-gradient(circle at 80% 20%, rgba(99, 102, 241, 0.15) 0%, transparent 50%),
                        radial-gradient(circle at 10% 80%, rgba(236, 72, 153, 0.1) 0%, transparent 40%),
                        var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 24px;
            padding: 4rem 3rem;
            margin-top: 2rem;
            margin-bottom: 3rem;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        .hero-banner::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(45deg, rgba(99, 102, 241, 0.05) 0%, transparent 100%);
            pointer-events: none;
        }

        .hero-title {
            font-weight: 800;
            font-size: 3rem;
            line-height: 1.1;
            letter-spacing: -1px;
            background: linear-gradient(135deg, #ffffff 50%, var(--text-secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-highlight {
            background: linear-gradient(135deg, #a5b4fc, #fbcfe8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-subtitle {
            color: var(--text-secondary);
            font-size: 1.1rem;
            max-width: 500px;
        }

        /* Product Cards */
        .product-card {
            background-color: var(--bg-secondary);
            border: 1px solid var(--border-color);
            border-radius: 18px;
            overflow: hidden;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(99, 102, 241, 0.2);
            border-color: rgba(99, 102, 241, 0.4);
        }

        .product-image-wrapper {
            position: relative;
            aspect-ratio: 1.1;
            overflow: hidden;
            background-color: #0d1527;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .product-card:hover .product-image {
            transform: scale(1.08);
        }

        .category-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: rgba(11, 15, 25, 0.7);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: var(--text-primary);
            padding: 0.35rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 20px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .product-info {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-title {
            font-weight: 600;
            font-size: 1.15rem;
            margin-bottom: 0.5rem;
            line-height: 1.3;
            color: #ffffff;
        }

        .product-description {
            font-size: 0.88rem;
            color: var(--text-secondary);
            margin-bottom: 1.25rem;
            flex-grow: 1;
        }

        .rating-stars {
            color: #fbbf24;
            font-size: 0.85rem;
            margin-bottom: 1rem;
        }

        .rating-count {
            color: var(--text-secondary);
            font-size: 0.8rem;
            margin-left: 0.35rem;
        }

        .product-price-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: auto;
        }

        .product-price {
            font-size: 1.35rem;
            font-weight: 700;
            background: linear-gradient(135deg, #ffffff, #cbd5e1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Buttons styling */
        .btn-premium {
            background: linear-gradient(135deg, var(--accent-primary) 0%, #4f46e5 100%);
            border: none;
            color: #ffffff;
            font-weight: 600;
            padding: 0.6rem 1.2rem;
            border-radius: 12px;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
        }

        .btn-premium:hover {
            background: linear-gradient(135deg, #4f46e5 0%, var(--accent-primary) 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(99, 102, 241, 0.4);
            color: #ffffff;
        }

        .btn-outline-premium {
            background: transparent;
            border: 1px solid var(--accent-primary);
            color: var(--text-primary);
            font-weight: 600;
            padding: 0.6rem 1.2rem;
            border-radius: 12px;
            transition: all 0.2s ease;
        }

        .btn-outline-premium:hover {
            background: rgba(99, 102, 241, 0.1);
            border-color: var(--accent-primary);
            color: #ffffff;
        }

        /* Shopping Cart Offcanvas */
        .offcanvas-dark {
            background-color: var(--bg-primary) !important;
            border-left: 1px solid var(--border-color) !important;
            color: var(--text-primary) !important;
            width: 420px !important;
            max-width: 100% !important;
        }

        .offcanvas-header {
            border-bottom: 1px solid var(--border-color);
            padding: 1.5rem;
        }

        .offcanvas-title {
            font-weight: 700;
        }

        .cart-item {
            display: flex;
            align-items: center;
            padding: 1.25rem 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .cart-item-img {
            width: 70px;
            height: 70px;
            object-fit: cover;
            border-radius: 10px;
            background: #0d1527;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .cart-item-info {
            flex-grow: 1;
            padding-left: 1rem;
        }

        .cart-item-title {
            font-weight: 600;
            font-size: 0.95rem;
            color: #ffffff;
            margin-bottom: 0.25rem;
        }

        .cart-item-price {
            font-weight: 700;
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        .cart-qty-ctrl {
            display: flex;
            align-items: center;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.05);
        }

        .cart-qty-btn {
            background: transparent;
            border: none;
            color: #ffffff;
            padding: 0.25rem 0.5rem;
            cursor: pointer;
            font-size: 0.85rem;
        }

        .cart-qty-val {
            padding: 0.25rem 0.5rem;
            font-weight: 600;
            font-size: 0.85rem;
            min-width: 25px;
            text-align: center;
        }

        /* Cart Badge in Navbar */
        .cart-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background: linear-gradient(135deg, var(--accent-secondary), #f43f5e);
            color: white;
            font-size: 0.7rem;
            padding: 0.2rem 0.45rem;
            border-radius: 50%;
            font-weight: 700;
            box-shadow: 0 0 10px rgba(236, 72, 153, 0.5);
        }

        /* Alert styling for query string responses */
        .status-alert {
            border-radius: 16px;
            padding: 2.5rem;
            background: var(--bg-secondary);
            border: 1px solid var(--border-color);
            margin-top: 2rem;
            margin-bottom: 2rem;
            text-align: center;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
        }

        .status-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            display: inline-block;
        }

        .status-icon.success {
            color: #10b981;
            text-shadow: 0 0 20px rgba(16, 185, 129, 0.2);
        }

        .status-icon.failed {
            color: #ef4444;
            text-shadow: 0 0 20px rgba(239, 68, 68, 0.2);
        }

        .status-icon.cancelled {
            color: #f59e0b;
            text-shadow: 0 0 20px rgba(245, 158, 11, 0.2);
        }

        .footer {
            border-top: 1px solid var(--border-color);
            padding: 3rem 0;
            color: var(--text-secondary);
            margin-top: 5rem;
            font-size: 0.9rem;
        }

        .partner-logo {
            filter: grayscale(100%) brightness(0.7);
            transition: all 0.3s ease;
            max-height: 25px;
        }

        .partner-logo:hover {
            filter: grayscale(0%) brightness(1);
        }
    </style>
</head>
<body>

    <!-- Sticky Glassmorphic Header Navbar -->
    <nav class="navbar navbar-expand-lg glass-nav sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <i class="bi bi-cpu me-2"></i>
                APEXTECH
            </a>
            <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list fs-2"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarText">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item">
                        <a class="nav-link active" aria-current="page" href="./">Store</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Categories</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Support</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <div class="input-group d-none d-md-flex" style="max-width: 240px;">
                        <span class="input-group-text bg-dark border-secondary text-secondary"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control bg-dark border-secondary text-white" placeholder="Search gadgets...">
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        
        <!-- Status Notices from Gateway Callbacks -->
        <?php if (isset($_GET['payment_status'])): ?>
            <div class="row justify-content-center">
                <div class="col-md-8 col-lg-6">
                    <?php if ($_GET['payment_status'] === 'success'): ?>
                        <div class="status-alert">
                            <span class="status-icon success"><i class="bi bi-check-circle-fill animate__animated animate__zoomIn"></i></span>
                            <h2 class="fw-bold mb-2">Order Confirmed!</h2>
                            <p class="text-secondary mb-4">Thank you for your purchase. Your payment was processed successfully via EPS.</p>
                            <div class="card border-secondary p-3 text-start mb-4">
                                <div class="d-flex justify-content-between mb-2">
                                    <?php
                                        $message = json_decode($_GET['message'],true);
                                        echo '<pre>';
                                        print_r($message);
                                        echo '</pre>';
                                    ?>
                                </div>
                            </div>
                            <a href="index.php" class="btn btn-premium w-100 py-3" onclick="clearCartLocal()">Continue Shopping</a>
                        </div>
                    <?php else: ?>
                        <div class="status-alert">
                            <span class="status-icon failed"><i class="bi bi-x-circle-fill"></i></span>
                            <h2 class="fw-bold mb-2">Payment Failed</h2>
                            <p class="text-secondary mb-4"><?= htmlspecialchars(isset($_GET['message']) ? $_GET['message'] : 'An unknown error occurred during transaction execution.') ?></p>
                            <a href="index.php" class="btn btn-premium w-100 py-3">Try Again</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Hero Section -->
        <?php if (!isset($_GET['payment_status'])): ?>
            <div class="hero-banner">
                <div class="row align-items-center">
                    <div class="col-lg-7 mb-4 mb-lg-0">
                        <span class="badge bg-indigo-subtle border border-indigo-300 text-indigo-200 px-3 py-2 rounded-pill mb-3">
                            <i class="bi bi-stars text-indigo-400 me-1"></i> SEASON SALE IS LIVE
                        </span>
                        <h1 class="hero-title mb-3">
                            Unleash the Power of <br><span class="hero-highlight">Premium Gear</span>
                        </h1>
                        <p class="hero-subtitle mb-4">
                            Explore our curated collection of high-performance gear designed to elevate your workspace and lifestyle. Complete with seamless checkout.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <a href="#store-section" class="btn btn-premium px-4 py-3 rounded-pill fs-6">Explore Products</a>
                            <a href="#store-section" class="btn btn-outline-premium px-4 py-3 rounded-pill fs-6">Special Offers</a>
                        </div>
                    </div>
                    <div class="col-lg-5 text-center d-none d-lg-block">
                        <i class="bi bi-gpu" style="font-size: 10rem; color: rgba(99, 102, 241, 0.4); filter: drop-shadow(0 0 25px rgba(99, 102, 241, 0.6));"></i>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Product Grid -->
        <div id="store-section" class="my-5">
            <div class="d-flex align-items-center justify-content-between mb-4">
                <div>
                    <h3 class="fw-bold m-0">Featured Gadgets</h3>
                    <p class="text-secondary m-0">Handpicked premium tech items</p>
                </div>
            </div>

            <?php
                $products = [
                    1 => [
                        'id' => 1,
                        'name' => 'AeroSound Pro Headphones',
                        'price' => 3500,
                        'rating' => 4.8,
                        'reviews' => 124,
                        'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=600&auto=format&fit=crop&q=80',
                        'description' => 'Experience pure audio bliss with active noise cancellation and 40-hour battery life.'
                    ],
                    2 => [
                        'id' => 2,
                        'name' => 'KeyChron K2 Mechanical Keyboard',
                        'price' => 5500,
                        'rating' => 4.9,
                        'reviews' => 89,
                        'image' => 'https://images.unsplash.com/photo-1587829741301-dc798b83add3?w=600&auto=format&fit=crop&q=80',
                        'description' => 'Tactile wireless mechanical keyboard with customizable RGB backlighting and Gateron switches.'
                    ],
                    3 => [
                        'id' => 3,
                        'name' => 'Horizon Active Smartwatch',
                        'price' => 4200,
                        'rating' => 4.7,
                        'reviews' => 215,
                        'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=600&auto=format&fit=crop&q=80',
                        'description' => 'Track your fitness, sleep, and heart rate with an elegant AMOLED display and 14-day battery.'
                    ],
                    4 => [
                        'id' => 4,
                        'name' => 'Viper Precision Gaming Mouse',
                        'price' => 2500,
                        'rating' => 4.6,
                        'reviews' => 64,
                        'image' => 'https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?w=600&auto=format&fit=crop&q=80',
                        'description' => 'Ultralight gaming mouse featuring a 20K DPI optical sensor and customizable macro keys.'
                    ]
                ];
            ?>

            <div class="row g-4">
                <?php foreach ($products as $id => $product): ?>
                    <div class="col-sm-6 col-lg-3">
                        <div class="product-card">
                            <div class="product-image-wrapper">
                                <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-image">
                            </div>
                            <div class="product-info">
                                <h4 class="product-title"><?= htmlspecialchars($product['name']) ?></h4>
                                <p class="product-description text-truncate-2"><?= htmlspecialchars($product['description']) ?></p>
                                <div class="product-price-row">
                                    <div class="d-flex flex-column">
                                        <div class="rating-stars">
                                            <?php 
                                                $rating = $product['rating'];
                                                $full_stars = floor($rating);
                                                $has_half = ($rating - $full_stars) >= 0.5;
                                                for ($i = 1; $i <= 5; $i++) {
                                                    if ($i <= $full_stars) {
                                                        echo '<i class="bi bi-star-fill"></i>';
                                                    } elseif ($i == $full_stars + 1 && $has_half) {
                                                        echo '<i class="bi bi-star-half"></i>';
                                                    } else {
                                                        echo '<i class="bi bi-star"></i>';
                                                    }
                                                }
                                            ?>
                                            <span class="rating-count">(<?= $product['reviews'] ?>)</span>
                                        </div>
                                        <span class="product-price">৳ <?= number_format($product['price']) ?></span>
                                    </div>
                                    <a class="btn btn-premium btn-sm rounded-pill" href="?price=<?= $product['price'] ?>&productName=<?= $product['name'] ?>&productProfile=<?= $product['id'] ?>">
                                        <i class="bi bi-cart-plus me-1"></i> Buy Now
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container text-center">
            <div class="row align-items-center justify-content-between g-4">
                <div class="col-md-4 text-md-start">
                    <span class="navbar-brand text-white d-block mb-2">APEXTECH</span>
                    <p class="small text-secondary mb-0">Premium retail technology built for enthusiasts. Dynamic performance without compromise.</p>
                </div>
                <div class="col-md-4">
                    <div class="d-flex justify-content-center gap-4 fs-5 mb-3 mb-md-0">
                        <a href="#" class="text-secondary"><i class="bi bi-twitter-x"></i></a>
                        <a href="#" class="text-secondary"><i class="bi bi-instagram"></i></a>
                        <a href="#" class="text-secondary"><i class="bi bi-github"></i></a>
                        <a href="#" class="text-secondary"><i class="bi bi-linkedin"></i></a>
                    </div>
                </div>
                <div class="col-md-4 text-md-end">
                    <p class="small text-secondary mt-2 mb-0">&copy; <?= date('Y'); ?> ApexTech Ltd. All rights reserved.</p>
                </div>
            </div>
        </div>
    </footer>
    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>