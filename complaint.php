<?php
/**
 * 1. STARTUP & SECURITY
 * Standard initialization for any protected page.
 */
session_start();
include 'db_connect.php'; 

// Redirect non-logged-in users back to login
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$show_success = false;

/**
 * 2. SUBMISSION LOGIC
 * Processes the form when the user clicks 'Submit Complaint'.
 */
if (isset($_POST['send_complaint'])) {
    $user = $_SESSION['username'];
    
    // Security: Escaping strings prevents SQL Injection attacks.
    $subject = $conn->real_escape_string($_POST['subject']); 
    $message = $conn->real_escape_string($_POST['message']);

    // Database Insert Command
    $sql = "INSERT INTO complaints (username, subject, message) 
            VALUES ('$user', '$subject', '$message')";
    
    if ($conn->query($sql)) {
        $show_success = true; 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Care | Cartify</title>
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

        /* --- SIDEBAR CSS (Matches index.php) --- */
        .sidebar {
            position: fixed; top: 0; left: -320px; width: 300px; height: 100vh;
            background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(15px);
            box-shadow: 20px 0 50px rgba(0,0,0,0.05); transition: 0.5s;
            z-index: 2000; padding: 40px 25px;
        }
        .sidebar.open { left: 0; } 
        
        .sidebar a { 
            display: block; padding: 14px 18px; color: #475569; 
            text-decoration: none; font-weight: 600; margin-bottom: 5px; 
            transition: 0.2s;
        }
        .sidebar a:hover { background: var(--primary); color: white; border-radius: 12px; }
        
        .overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.2); display: none; z-index: 1500; }
        .overlay.active { display: block; }

        /* --- NAVBAR CSS --- */
        .navbar { 
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px);
            height: 80px; display: flex; align-items: center; padding: 0 50px;
            border-bottom: 1px solid rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 100;
        }

        /* --- COMPLAINT FORM STYLES --- */
        .container {
            display: flex; justify-content: center; padding: 50px 20px;
        }
        .card { 
            background: white; padding: 40px; border-radius: 25px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.05); width: 100%; max-width: 500px; 
            border: 1px solid #e2e8f0;
        }
        input, textarea { 
            width: 100%; padding: 14px; margin: 10px 0 20px 0; 
            border: 1px solid #e2e8f0; border-radius: 12px; box-sizing: border-box;
            outline-color: var(--primary);
        }
        .btn { 
            background: linear-gradient(to right, var(--primary), var(--accent)); 
            color: white; border: none; padding: 16px; width: 100%; 
            border-radius: 12px; cursor: pointer; font-weight: 800; 
            transition: 0.3s;
        }
        .btn:hover { transform: scale(1.02); opacity: 0.9; }
        .success { background: #dcfce7; color: #166534; padding: 15px; border-radius: 12px; margin-bottom: 20px; text-align: center; font-weight: 600; }
        .logo-img { height: 40px; }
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
        
        <a href="complaint.php" style="background: #f1f5f9; color: var(--accent);">🎧 Customer Care</a> 
        
        <hr style="border:0; border-top:1px solid #eee; margin: 20px 0;">
        <a href="logout.php" style="color:#ef4444;">🚪 Logout</a>
    </div>

    <nav class="navbar">
        <button onclick="toggleSidebar()" style="background:none; border:1px solid #ddd; padding:8px 12px; border-radius:8px; cursor:pointer; font-size: 20px;">☰</button>
        
        <a href="index.php" style="display:flex; align-items:center; text-decoration:none; margin-left:20px; gap:12px;">
            <img src="logo.png" alt="Cartify Logo" class="logo-img">
            <span style="font-size: 20px; font-weight: 800; color: var(--dark);">CARTIFY</span>
        </a>

        <div style="flex: 1;"></div>

        <div style="font-weight: 700; font-size:14px; color: var(--primary); margin-right: 20px;">
            Hi, <?php echo htmlspecialchars($_SESSION['username']); ?>
        </div>
        
        <a href="checkout.php" style="background: var(--dark); color: white; padding: 10px 20px; border-radius: 12px; text-decoration: none; font-weight: 700;">
            Bag (<?php echo count($_SESSION['cart'] ?? []); ?>)
        </a>
    </nav>

    <div class="container">
        <div class="card">
            <h2 style="margin-top: 0; color: var(--dark);">🎧 Customer Care</h2>
            <p style="color: #64748b; margin-bottom: 30px;">Need help? Our team is here to support you.</p>

            <?php if ($show_success): ?>
                <div class="success">✅ Message sent! We will help you soon.</div>
            <?php endif; ?>

            <form method="POST">
                <label style="font-weight: 600; font-size: 14px; color: var(--dark);">What is the issue?</label>
                <input type="text" name="subject" placeholder="e.g. Refund, Missing Item" required>

                <label style="font-weight: 600; font-size: 14px; color: var(--dark);">Explain in detail</label>
                <textarea name="message" rows="5" placeholder="Type your message here..." required></textarea>

                <button type="submit" name="send_complaint" class="btn">Submit Complaint</button>
            </form>
            
            <div style="text-align: center; margin-top: 25px;">
                <a href="index.php" style="text-decoration: none; color: #64748b; font-size: 14px; font-weight: 600;">← Back to Shopping</a>
            </div>
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
            document.getElementById('overlay').classList.toggle('active');
        }
    </script>

</body>
</html>