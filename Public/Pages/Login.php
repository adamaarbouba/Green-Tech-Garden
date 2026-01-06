<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Digital Garden</title>
    <link rel="stylesheet" href="../Assits/CSS/style.css">
</head>

<body class="auth-page">
    <nav class="navbar homepage-nav">
        <div class="navbar-brand">
            <a href="index.php">🌱 Digital Garden</a>
        </div>
        <div class="navbar-user">
            <a href="SignUp.php" class="btn btn-sm btn-secondary">Sign Up</a>
            <a href="../../index.php" class="btn btn-sm btn-primary">Home</a>
        </div>
    </nav>
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h1>🌱 Digital Garden</h1>
                <p>Login to your account</p>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <?php echo htmlspecialchars($_GET['error']); ?>
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <?php echo htmlspecialchars($_GET['success']); ?>
                </div>
            <?php endif; ?>

            <form action="../../Src/Service/AuthService.php" method="POST" class="auth-form">
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required placeholder="your@email.com">
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required placeholder="Enter your password">
                </div>

                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>

            <div class="auth-footer">
                <p>Don't have an account? <a href="SignUp.php">Sign Up</a></p>
            </div>
        </div>
    </div>
    <script src="../Assits/JS/Index.js"></script>
</body>

</html>