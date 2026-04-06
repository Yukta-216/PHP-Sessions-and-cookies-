<?php
session_start();

// Check if the user is logged in, if not then redirect them to the login page
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - PHP Authentication Demo</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="dashboard-container">
        <header class="dashboard-header">
            <h2>Dashboard</h2>
            <div class="user-info">
                <span>Welcome, <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong>!</span>
                <a href="logout.php" class="btn btn-logout">Logout</a>
            </div>
        </header>
        
        <div class="dashboard-content">
            <div class="card">
                <h3>Session Status</h3>
                <p>You are successfully logged in and an active PHP session is being maintained. This data is stored on the server.</p>
                <div class="code-block">
                    <pre>$_SESSION['loggedin'] = true;</pre>
                    <pre>$_SESSION['username'] = '<?php echo htmlspecialchars($_SESSION["username"]); ?>';</pre>
                    <pre>session_id() = '<?php echo session_id(); ?>';</pre>
                </div>
            </div>

            <div class="card">
                <h3>Cookie Status</h3>
                <?php if (isset($_COOKIE['remember_user'])): ?>
                    <p>A "Remember Me" cookie was found in your browser. This will keep you logged in even after you close the browser.</p>
                    <div class="code-block">
                        <pre>$_COOKIE['remember_user'] = '<?php echo htmlspecialchars($_COOKIE['remember_user']); ?>';</pre>
                    </div>
                <?php else: ?>
                    <p>No valid "Remember Me" cookie was found. Your session will expire when you close the browser.</p>
                    <div class="code-block">
                        <pre>/* Cookie not set */</pre>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>
