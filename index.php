<?php
/**
 * 1. CORE SYSTEM INITIALIZATION
 */
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

/**
 * 2. SECURITY GATEKEEPER
 */
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit(); 
}

/**
 * 3. EXTERNAL CONNECTIONS
 */
include 'db_connect.php';

/**
 * 4. SHOPPING BAG LOGIC
 */
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = []; 
}

$show_celebration = false; 
if (isset($_POST['add_to_cart'])) {
    $_SESSION['cart'][] = [
        'id'    => $_POST['product_id'] ?? 0,
        'name'  => $_POST['product_name'] ?? 'Unknown',
        'price' => $_POST['product_price'] ?? 0
    ];
    $show_celebration = true; 
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cartify | Smart Shopping Hub</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    
    <style>
        :root { 
            --primary: #06b6d4; 
            --accent: #a855f7;  
            --dark: #0f172a;    
        }

        /* SIDEBAR & OVERLAY STYLES */
        .sidebar {
            position: fixed; top: 0; left: -320px; width: 300px; height: 100vh;
            background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(15px);
            box-shadow: 20px 0 50px rgba(0,0,0,0.05); transition: 0.5s; z-index: 2000; padding: 40px 25px;
        }
        .sidebar.open { left: 0; } 
        .sidebar a { display: block; padding: 14px 18px; color: #475569; text-decoration: none; font-weight: 600; margin-bottom: 5px; transition: 0.2s; }
        .sidebar a:hover { background: var(--primary); color: white; border-radius: 12px; }
        
        .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.2); display: none; z-index: 1500; }
        .overlay.active { display: block; }

        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            background-attachment: fixed; margin: 0; overflow-x: hidden; 
        }

        .navbar { 
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px);
            height: 80px; display: flex; align-items: center; padding: 0 50px;
            border-bottom: 1px solid rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100;
        }

        .product-grid { 
            display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); 
            gap: 30px; padding: 20px 50px 50px; 
        }
        
        .card { 
            background: white; border-radius: 25px; border: 1px solid #e2e8f0; 
            overflow: hidden; transition: 0.3s; 
        }
        .card:hover { transform: translateY(-10px); box-shadow: 0 20px 30px rgba(0,0,0,0.05); }
        
        .buy-btn { 
            background: linear-gradient(to right, var(--primary), var(--accent)); 
            color: white; border: none; width: 100%; padding: 14px; 
            border-radius: 12px; cursor: pointer; font-weight: 800; 
        }
    </style>
</head>
<body>

    <div class="overlay" id="overlay" onclick="toggleSidebar()"></div>

    <div class="sidebar" id="sidebar">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom:30px;">
    <div style="display: flex; flex-direction: column;">
        <span style="font-size: 20px; font-weight: 800; color: var(--dark); line-height:1;">CARTIFY</span>
        <span style="font-size: 8px; font-weight: 600; color: #64748b; letter-spacing:1px;">SMART SHOPPING</span>
    </div>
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
            
            <img src="logo.png" alt="Cartify Logo" style="height: 45px; width: auto;">
        </a>
        
        <form method="GET" style="flex: 1; margin-left: 40px;">
            <input type="text" name="search" placeholder="Search for products..." 
                   style="padding: 12px 20px; width: 60%; border-radius: 12px; border: 1px solid #e2e8f0; outline:none;"
                   value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
        </form>

        <div style="font-weight: 700; font-size:14px; color: var(--primary);">Hi, <?php echo htmlspecialchars($_SESSION['username']); ?></div>
        
        <a href="checkout.php" style="background: var(--dark); color: white; padding: 10px 20px; border-radius: 12px; text-decoration: none; font-weight: 700; margin-left: 20px;">
            Bag (<?php echo count($_SESSION['cart']); ?>)
        </a>
    </nav>

    <div style="margin: 30px 50px; background: white; border-radius: 30px; padding: 40px; display: flex; align-items: center; justify-content: space-between; border: 1px solid #eee;">
        <div>
            <span style="background: #f59e0b; color: white; padding: 4px 12px; border-radius: 50px; font-size: 10px; font-weight: 800;">BIG SAVINGS</span>
            <h2 style="font-size: 40px; margin: 10px 0;">Starting ₹149</h2>
            <p style="color: #64748b;">Get your Projectors, Solar Banks, and Yoga Mats today!</p>
        </div>
        <img src="https://www.pngplay.com/wp-content/uploads/7/Grocery-Transparent-Background.png" style="height: 180px;">
    </div>

    <div style="padding: 0 50px;">
        <h1 style="font-size: 24px; font-weight: 800; color: var(--dark);">
            <?php echo isset($_GET['cat']) ? ucfirst($_GET['cat']) : "Explore All Products"; ?>
        </h1>
    </div>

    <div class="product-grid">
        <?php
        $cat_filter = isset($_GET['cat']) ? $conn->real_escape_string($_GET['cat']) : "";
        $search_filter = isset($_GET['search']) ? $conn->real_escape_string($_GET['search']) : "";

        $sql = "SELECT * FROM products WHERE 1=1"; 
        if ($cat_filter != "") { $sql .= " AND category = '$cat_filter'"; }
        if ($search_filter != "") { $sql .= " AND name LIKE '%$search_filter%'"; }

        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $p_id = $row['id'] ?? 0;
                $p_img = !empty($row['image']) ? $row['image'] : "https://via.placeholder.com/300x200";

                echo "<div class='card'>
                        <a href='product_details.php?id=$p_id' style='text-decoration:none;'>
                            <img src='$p_img' style='width:100%; height:200px; object-fit:cover;'>
                        </a>

                        <div style='padding: 20px;'>
                            <span style='font-size:10px; color:var(--primary); font-weight:800; text-transform:uppercase;'>".$row['category']."</span>
                            
                            <a href='product_details.php?id=$p_id' style='text-decoration:none; color:inherit;'>
                                <h3 style='margin:5px 0; font-size: 18px;'>".htmlspecialchars($row['name'])."</h3>
                            </a>

                            <p style='font-weight:800; font-size: 20px; color: var(--dark);'>₹".number_format($row['price'], 2)."</p>
                            
                            <form method='POST'>
                                <input type='hidden' name='product_id' value='$p_id'>
                                <input type='hidden' name='product_name' value='".htmlspecialchars($row['name'])."'>
                                <input type='hidden' name='product_price' value='".$row['price']."'>
                                <button type='submit' name='add_to_cart' class='buy-btn'>Add to Bag</button>
                            </form>
                        </div>
                      </div>";
            }
        } else {
            echo "<div style='grid-column: 1/-1; text-align: center; padding: 50px; color: #94a3b8;'>
                    <h2>No Products Found!</h2>
                  </div>";
        }
        ?>
    </div> <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('overlay').classList.toggle('active');
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
    <script>
        <?php if ($show_celebration) echo "confetti({ particleCount: 150, spread: 70, origin: { y: 0.7 }, colors: ['#06b6d4', '#a855f7'] });"; ?>
    </script>
</body>
</html>