<?php
/**
 * 1. CORE SYSTEM INITIALIZATION
 */
session_start();

// Security check: ensure user is logged in
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

/**
 * 2. LOGIC: REMOVE ITEM FROM BAG
 * Triggered when the user clicks 'Remove'
 */
if (isset($_GET['remove'])) {
    $index_to_remove = $_GET['remove'];
    if (isset($_SESSION['cart'][$index_to_remove])) {
        unset($_SESSION['cart'][$index_to_remove]);
        // Re-index the array so the numbers 0, 1, 2... don't have gaps
        $_SESSION['cart'] = array_values($_SESSION['cart']);
    }
    header("Location: checkout.php");
    exit();
}

/**
 * 3. LOGIC: CONFIRM PURCHASE
 * Triggered when user clicks 'Confirm Purchase'
 */
$order_success = false;
if (isset($_POST['confirm_btn'])) {
    $_SESSION['cart'] = []; // Empty the bag after purchase
    $order_success = true;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Bag | Cartify</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        /* --- GLOBAL THEME VARIABLES --- */
        :root { 
            --primary: #06b6d4; 
            --accent: #a855f7;  
            --dark: #0f172a;    
        }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            background-attachment: fixed;
            margin: 0; 
            overflow-x: hidden; 
        }

        /* --- SIDEBAR CSS (Consistent across all pages) --- */
        .sidebar {
            position: fixed; top: 0; left: -320px; width: 300px; height: 100vh;
            background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(15px);
            box-shadow: 20px 0 50px rgba(0,0,0,0.05); transition: 0.5s;
            z-index: 2000; padding: 40px 25px;
        }
        .sidebar.open { left: 0; } 
        .sidebar a { display: block; padding: 14px 18px; color: #475569; text-decoration: none; font-weight: 600; margin-bottom: 5px; transition: 0.2s; }
        .sidebar a:hover { background: var(--primary); color: white; border-radius: 12px; }
        .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.2); display: none; z-index: 1500; }
        .overlay.active { display: block; }

        /* --- NAVBAR CSS --- */
        .navbar { 
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px);
            height: 80px; display: flex; align-items: center; padding: 0 50px;
            border-bottom: 1px solid rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100;
        }

        /* --- CHECKOUT SPECIFIC STYLES --- */
        .checkout-container { 
            max-width: 800px; margin: 50px auto; background: white; 
            padding: 40px; border-radius: 30px; border: 1px solid #e2e8f0;
            box-shadow: 0px 10px 30px rgba(0,0,0,0.05); 
        }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th { text-align: left; color: #64748b; font-size: 12px; text-transform: uppercase; letter-spacing: 1px; padding: 15px; border-bottom: 2px solid #f1f5f9; }
        td { padding: 20px 15px; border-bottom: 1px solid #f1f5f9; font-weight: 600; }
        
        .total-section { margin-top: 30px; padding-top: 20px; border-top: 2px solid #f1f5f9; text-align: right; }
        .total-label { font-size: 14px; color: #64748b; font-weight: 600; }
        .total-price { font-size: 32px; font-weight: 800; color: var(--dark); display: block; }

        .confirm-btn { 
            width: 100%; padding: 18px; background: linear-gradient(to right, var(--primary), var(--accent)); 
            color: white; border: none; border-radius: 15px; cursor: pointer; 
            font-size: 1.1em; margin-top: 20px; font-weight: 800; transition: 0.3s;
        }
        .confirm-btn:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(6, 182, 212, 0.3); }
        
        .remove-link { color: #ef4444; text-decoration: none; font-weight: 700; font-size: 0.85em; background: #fef2f2; padding: 8px 12px; border-radius: 8px; transition: 0.2s; }
        .remove-link:hover { background: #ef4444; color: white; }
    </style>
</head>
<body>

    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>
    <div class="sidebar" id="sidebar">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:30px;">
            <img src="logo.png" alt="Logo" style="height:35px;">
            <span style="font-weight:800; font-size:20px; color: var(--dark);">CARTIFY</span>
        </div>
        <a href="index.php">💎 All Products</a>
        <a href="index.php?cat=gadgets">🔌 Gadgets</a>
        <a href="index.php?cat=sports">⚽ Sports</a>
        <a href="index.php?cat=clothing">👕 Clothing</a>
        <a href="complaint.php" style="color: var(--accent);">🎧 Customer Care</a> 
        <hr style="border:0; border-top:1px solid #eee; margin: 20px 0;">
        <a href="logout.php" style="color:#ef4444;">🚪 Logout</a>
    </div>

    <nav class="navbar">
        <button onclick="toggleSidebar()" style="background:none; border:1px solid #ddd; padding:8px 12px; border-radius:8px; cursor:pointer; font-size: 20px;">☰</button>
        <a href="index.php" style="display:flex; align-items:center; text-decoration:none; margin-left:20px; gap:12px;">
            <img src="logo.png" alt="Cartify Logo" style="height:40px;">
            <span style="font-size: 20px; font-weight: 800; color: var(--dark);">CARTIFY</span>
        </a>
    </nav>

    <div class="checkout-container">
        <?php if ($order_success): ?>
            <div style="text-align: center; padding: 40px 0;">
                <h1 style="font-size: 80px; margin: 0;">🎉</h1>
                <h1 style="color: var(--dark); font-weight: 800;">Order Confirmed!</h1>
                <p style="color: #64748b; margin-bottom: 30px;">Thank you, <b><?php echo $_SESSION['username']; ?></b>. We've started preparing your items.</p>
                <a href="index.php" class="confirm-btn" style="display:block; text-decoration:none;">Return to Shop</a>
            </div>

        <?php elseif (!empty($_SESSION['cart'])): ?>
            <h1 style="margin-top:0; font-weight: 800;">Review Your Bag</h1>
            <p style="color: #64748b;">You have <?php echo count($_SESSION['cart']); ?> items in your bag.</p>

            <table>
                <thead>
                    <tr>
                        <th>Product Details</th>
                        <th>Price</th>
                        <th style="text-align: right;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $total = 0;
                    foreach ($_SESSION['cart'] as $index => $item) {
                        echo "<tr>
                                <td>" . htmlspecialchars($item['name']) . "</td>
                                <td>₹" . number_format($item['price'], 2) . "</td>
                                <td style='text-align: right;'><a href='checkout.php?remove=$index' class='remove-link'>Remove</a></td>
                              </tr>";
                        $total += $item['price'];
                    }
                    ?>
                </tbody>
            </table>
            
            <div class="total-section">
                <span class="total-label">Grand Total</span>
                <span class="total-price">₹<?php echo number_format($total, 2); ?></span>
            </div>
            
            <form method="POST">
                <button type="submit" name="confirm_btn" class="confirm-btn">Confirm Purchase</button>
            </form>

        <?php else: ?>
            <div style="text-align: center; padding: 60px 0;">
                <div style="font-size: 60px; margin-bottom: 20px;">🛍️</div>
                <h2 style="color: var(--dark);">Your bag is empty</h2>
                <p style="color: #64748b; margin-bottom: 30px;">Looks like you haven't added anything to your bag yet.</p>
                <a href="index.php" style="color: var(--primary); font-weight: 800; text-decoration: none;">← Start Shopping</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('overlay').classList.toggle('active');
        }
    </script>

    <?php if ($order_success): ?>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <script>
        confetti({
            particleCount: 150,
            spread: 70,
            origin: { y: 0.6 },
            colors: ['#06b6d4', '#a855f7', '#ffffff']
        });
    </script>
    <?php endif; ?>

</body>
</html>