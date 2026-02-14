<?php
include 'db_connect.php';
$msg = "";
$msg_type = ""; // To track if the message is 'error' or 'success'

if (isset($_POST['register'])) {
    $user = $conn->real_escape_string($_POST['username']);
    $email = $conn->real_escape_string($_POST['email']);
    $pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    /**
     * 1. THE CLASH CHECK
     * We look for the username in the database first.
     */
    $check_sql = "SELECT * FROM users WHERE username = '$user'";
    $check_result = $conn->query($check_sql);

    if ($check_result->num_rows > 0) {
        // If a row exists, the name is already taken!
        $msg = "❌ This username is already taken. Please choose another.";
        $msg_type = "error";
    } else {
        // If no row exists, we proceed with registration
        $sql = "INSERT INTO users (username, email, password) VALUES ('$user', '$email', '$pass')";
        
        if ($conn->query($sql) === TRUE) {
            $msg = "✅ Registration successful! <a href='login.php'>Login here</a>";
            $msg_type = "success";
        } else {
            $msg = "Error: " . $conn->error;
            $msg_type = "error";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Sign Up | Prime</title>
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8fafc; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .form-box { background: white; padding: 40px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 350px; }
        h2 { margin-top: 0; color: #0f172a; }
        input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 8px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #2563eb; color: white; border: none; border-radius: 8px; cursor: pointer; font-weight: bold; margin-top: 10px; }
        button:hover { background: #1d4ed8; }
        .msg { padding: 10px; border-radius: 6px; margin-bottom: 15px; font-size: 14px; }
        .error { background: #fee2e2; color: #ef4444; border: 1px solid #fca5a5; }
        .success { background: #dcfce7; color: #16a34a; border: 1px solid #86efac; }
    </style>
</head>
<body>
    <div class="form-box">
        <h2>Create Account</h2>
        
        <?php if ($msg): ?>
            <div class="msg <?php echo $msg_type; ?>"><?php echo $msg; ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Choose Username" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Create Password" required>
            <button type="submit" name="register">Sign Up</button>
        </form>
        <p style="font-size: 14px; text-align: center;">Already have an account? <a href="login.php">Login</a></p>
    </div>
</body>
</html>