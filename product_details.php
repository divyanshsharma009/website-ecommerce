<?php
/**
 * 1. INITIALIZATION & SECURITY
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit(); 
}

include 'db_connect.php';

/**
 * 2. FETCH PRODUCT DATA
 * We get the ID from the URL (e.g., product_details.php?id=5)
 */
$product_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Use a prepared statement to fetch the product by its NEW 'id' column
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    // If no product matches that ID, go back to home
    header("Location: index.php");
    exit();
}

$product = $result->fetch_assoc();

/**
 * 3. ADD TO BAG LOGIC (Specific to this page)
 */
$show_celebration = false; 
if (isset($_POST['add_to_cart'])) {
    $_SESSION['cart'][] = [
        'id'    => $product['id'],
        'name'  => $product['name'],
        'price' => $product['price']
    ];
    $show_celebration = true; 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo $product['name']; ?> | Cartify</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root { --primary: #06b6d4; --accent: #a855f7; --dark: #0f172a; }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #f8fafc; margin: 0; 
        }

        /* Re-using your Navbar Styles */
        .navbar { 
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px);
            height: 80px; display: flex; align-items: center; padding: 0 50px;
            border-bottom: 1px solid rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100;
        }

        /* Product Detail Layout */
        .container {
            max-width: 1200px; margin: 50px auto; padding: 0 20px;
            display: grid; grid-template-columns: 1fr 1fr; gap: 60px;
            align-items: start;
        }

        .product-image-container {
            background: white; border-radius: 30px; overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.03); border: 1px solid #eee;
        }

        .product-image-container img {
            width: 100%; height: auto; display: block;
        }

        .badge {
            display: inline-block; background: #ecfdf5; color: #10b981;
            padding: 6px 14px; border-radius: 50px; font-size: 12px; font-weight: 800;
            margin-bottom: 20px;
        }

        .product-title { font-size: 48px; color: var(--dark); margin: 0 0 10px 0; }
        
        .product-price { 
            font-size: 32px; font-weight: 800; color: var(--primary); 
            margin-bottom: 30px; display: block;
        }

        .description { color: #64748b; line-height: 1.8; font-size: 18px; margin-bottom: 40px; }

        .buy-btn { 
            background: linear-gradient(to right, var(--primary), var(--accent)); 
            color: white; border: none; width: 100%; padding: 20px; 
            border-radius: 16px; cursor: pointer; font-weight: 800; font-size: 18px;
            transition: 0.3s;
        }

        .buy-btn:hover { transform: scale(1.02); box-shadow: 0 10px 20px rgba(6, 182, 212, 0.3); }

        .back-link {
            text-decoration: none; color: #64748b; font-weight: 600;
            display: inline-flex; align-items: center; gap: 8px; margin-bottom: 20px;
        }

        /* Responsive Fix */
        @media (max-width: 768px) {
            .container { grid-template-columns: 1fr; }
            .product-title { font-size: 32px; }
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" style="text-decoration:none; display:flex; align-items:center; gap:12px;">
            <div style="font-weight: 800; color: var(--dark);">← BACK TO SHOP</div>
        </a>
        <div style="flex:1"></div>
        <a href="checkout.php" style="background: var(--dark); color: white; padding: 10px 20px; border-radius: 12px; text-decoration: none; font-weight: 700;">
            Bag (<?php echo count($_SESSION['cart']); ?>)
        </a>
    </nav>

    <div class="container">
        <div class="product-image-container">
            <img src="<?php echo !empty($product['image']) ? $product['image'] : 'https://via.placeholder.com/600x600'; ?>" alt="Product">
        </div>

        <div class="product-info">
            <a href="index.php" class="back-link">← Catalog</a>
            <div class="badge">IN STOCK</div>
            <span style="display:block; color:var(--accent); font-weight:800; text-transform:uppercase; letter-spacing:1px; font-size:12px;">
                <?php echo $product['category']; ?>
            </span>
            <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
            <span class="product-price">₹<?php echo number_format($product['price'], 2); ?></span>
            
            <div class="description">
                <?php echo $product['description'] ?? "Experience the best in class " . $product['name'] . ". This premium product is designed for durability and performance. Perfect for your daily needs."; ?>
            </div>

            <form method="POST">
                <button type="submit" name="add_to_cart" class="buy-btn">Add to Shopping Bag</button>
            </form>

            <div style="margin-top: 30px; display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                <div style="background: #fff; padding: 15px; border-radius: 12px; border: 1px solid #eee; font-size: 13px;">
                    🚚 <strong>Free Delivery</strong><br><span style="color: #94a3b8;">On orders over ₹500</span>
                </div>
                <div style="background: #fff; padding: 15px; border-radius: 12px; border: 1px solid #eee; font-size: 13px;">
                    🛡️ <strong>1 Year Warranty</strong><br><span style="color: #94a3b8;">Genuine products only</span>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <script>
        <?php if ($show_celebration) echo "confetti({ particleCount: 150, spread: 70, origin: { y: 0.7 }, colors: ['#06b6d4', '#a855f7'] });"; ?>
    </script>
</body>
</html>