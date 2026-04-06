<?php
session_start();

// Define a simple hardcoded user for demonstration purposes
// In a real application, you would check a database
$valid_username = "admin";
$valid_password = "password123";

// Check if user is already logged in via session
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header("Location: index.php");
    exit;
}

// Check if 'remember me' cookie is set and valid
if (isset($_COOKIE['remember_user'])) {
    // For demonstration, we simply check if the cookie matches 'admin'
    // In reality, this should be a secure, hashed token verified against a database
    if ($_COOKIE['remember_user'] === $valid_username) {
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $valid_username;
        header("Location: index.php");
        exit;
    }
}

$error_msg = "";

// Processing form data when form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $remember = isset($_POST['remember']);

    // Validate credentials
    if ($username === $valid_username && $password === $valid_password) {
        // Password is correct, so start a new session
        $_SESSION['loggedin'] = true;
        $_SESSION['username'] = $username;

        // Set a cookie if "Remember Me" was checked
        if ($remember) {
            // Cookie expires in 30 days
            setcookie('remember_user', $username, time() + (86400 * 30), "/");
        }

        // Redirect user to welcome page
        header("Location: index.php");
        exit;
    } else {
        $error_msg = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - PHP Authentication Demo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="login-container">
        <h2>Welcome Back</h2>
        <p>Please login to your account.</p>
        
        <?php if (!empty($error_msg)): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($error_msg); ?></div>
        <?php endif; ?>

        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
                <small style="color: #64748b; font-size: 0.8rem; margin-top: 4px; display: block;">Use: admin</small>
            </div>
            
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
                <small style="color: #64748b; font-size: 0.8rem; margin-top: 4px; display: block;">Use: password123</small>
            </div>
            
            <div class="form-group checkbox-group">
                <input type="checkbox" id="remember" name="remember">
                <label for="remember">Remember Me (Set Cookie)</label>
            </div>
            
            <button type="submit" class="btn">Login to Dashboard</button>
        </form>
    </div>
</body>
</html>
