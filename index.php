<?php
session_start();
require 'config/db.php'; // Ensure your PDO config file is in the same folder

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    try {
        // 1. Check if user exists
        $stmt = $pdo->prepare("SELECT id, password_hash FROM users WHERE username = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            // 2. Success! Set session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['logged_in'] = true;

            // Redirect to your main control page
            header("Location: main.php"); 
            exit();
        } else {
            $_SESSION['login_error'] = "Access Denied: Invalid Credentials";
            header("Location: index.php"); // URL stays clean
            exit();
        }
    } catch (PDOException $e) {
        die("System Error: " . $e->getMessage());
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link rel="stylesheet" href="styles/login.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400..900&display=swap" rel="stylesheet">
</head>
<body>
  <header>
    <img src="assets/images/loginLogo.png" alt="Logo">
    <h1>Robobo</h1>
  </header>
  <main>
    <h2>Take Control<br>Beyond<br>the<br>Screen</h2>

    <div class="login-card">
    <form action="index.php" method="POST"> <div class="user-icon">
            <img src="assets/images/avatarIcon.png" alt="">
        </div>

        <h3>Welcome Back</h3>
        <p class="subtitle">Sign in to your account</p>
        <?php if(isset($_SESSION['login_error'])): ?>
            <div id="errorPopup" class="error-banner">
                <img src="assets/images/emergency.png" alt="err" width="18px">
                <span><?php echo $_SESSION['login_error']; ?></span>
            </div>
            <?php unset($_SESSION['login_error']); // Clear it so it doesn't show again on refresh ?>
        <?php endif; ?>
        <div class="form-group">
            <label>Email Address</label>
            <div class="input-wrapper">
                <span class="field-icon"><img src="assets/images/mail.png" alt="mailIcon" width="29px" height="28px"></span>
                <input type="text" name="email" placeholder="Enter your username" required> 
            </div>
        </div>

        <div class="form-group">
            <label>Password</label>
            <div class="input-wrapper">
                <span class="field-icon"><img src="assets/images/lock.png" alt="lockIcon" width="29px" height="28px"></span>
                <input type="password" name="password" placeholder="Enter your password" required>
            </div>
        </div>

        <div class="flex-row">
            <div class="checkbox-area">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember" style="margin:0; font-size:14px;">Remember me</label>
            </div>
            <a class="forgot-link">Forgot password?</a>
        </div>

        <button type="submit" class="signin-btn">Sign In</button>
    </form>
</div>

  </main>
  <footer>
    
  </footer>
<script>
    const errorPopup = document.getElementById('errorPopup');
    if (errorPopup) {
        setTimeout(() => {
            errorPopup.style.opacity = '0';
            errorPopup.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                errorPopup.remove();
            }, 500); // Wait for fade animation to finish
        }, 3000); // 3 seconds
    }
</script>
</body>
</html>