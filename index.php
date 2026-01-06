<?php
session_start();

if (isset($_SESSION['user_id'])) {
    $role = $_SESSION['role'];
    if ($role === 'user') {
        header('Location: Public/Pages/Users/Dashboard.php');
    } elseif ($role === 'admin') {
        header('Location: Public/Pages/Admin/Dashboard.php');
    } elseif ($role === 'moderator') {
        header('Location: Public/Pages/Moderator/Reports.php');
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Garden - Organize Your Thoughts</title>
    <link rel="stylesheet" href="Public/Assits/CSS/style.css">
</head>

<body>
    <nav class="navbar homepage-nav">
        <div class="navbar-brand">
            <a href="index.php">🌱 Digital Garden</a>
        </div>
        <div class="navbar-user">
            <a href="Public/Pages/Login.php" class="btn btn-sm btn-secondary">Login</a>
            <a href="Public/Pages/SignUp.php" class="btn btn-sm btn-primary">Sign Up</a>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>🌱 Digital Garden</h1>
            <p>Organize your thoughts, cultivate your ideas, and watch your knowledge grow</p>
            <div class="hero-buttons">
                <a href="Public/Pages/SignUp.php" class="hero-btn hero-btn-primary">Get Started</a>
                <a href="Public/Pages/Login.php" class="hero-btn hero-btn-secondary">Sign In</a>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="features-container">
            <h2>Why Digital Garden?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">📝</div>
                    <h3>Smart Notes</h3>
                    <p>Create, organize, and archive your notes with themes and importance levels. Never lose track of your ideas.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🎨</div>
                    <h3>Custom Themes</h3>
                    <p>Personalize your workspace with custom color-coded themes to categorize your notes your way.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">⭐</div>
                    <h3>Favorites & Search</h3>
                    <p>Mark important notes as favorites and quickly find anything with powerful search and filtering.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🔒</div>
                    <h3>Privacy First</h3>
                    <p>Keep your notes private or share them publicly. You're always in control of your content.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">📦</div>
                    <h3>Archive System</h3>
                    <p>Archive old notes without deleting them. Restore them anytime you need them back.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🛡️</div>
                    <h3>Safe & Secure</h3>
                    <p>Built with security in mind. Report inappropriate content and let moderators handle it.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="cta-content">
            <h2>Ready to grow your digital garden?</h2>
            <p>Join us today and start organizing your thoughts like never before</p>
            <a href="Public/Pages/SignUp.php" class="hero-btn hero-btn-primary">Create Your Account</a>
        </div>
    </section>

    <footer class="footer">
        <p>&copy; 2026 Digital Garden. All rights reserved.</p>
    </footer>
</body>

</html>