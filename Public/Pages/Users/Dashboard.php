<?php
session_start();
require_once '../../../Includes/Header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: ../Login.php');
    exit;
}
?>

<div class="dashboard">
    <div class="dashboard-header">
        <h1>Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>! 🌱</h1>
        <div class="header-actions">
            <a href="AddTheme.php" class="btn btn-primary">+ New Theme</a>
            <a href="AddNote.php" class="btn btn-secondary">+ New Note</a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">📚</div>
            <div class="stat-info">
                <h3>Total Themes</h3>
                <p class="stat-number">0</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📝</div>
            <div class="stat-info">
                <h3>Total Notes</h3>
                <p class="stat-number">0</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">⭐</div>
            <div class="stat-info">
                <h3>Favorites</h3>
                <p class="stat-number">0</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🌍</div>
            <div class="stat-info">
                <h3>Public Notes</h3>
                <p class="stat-number">0</p>
            </div>
        </div>
    </div>

    <div class="dashboard-content">
        <div class="section">
            <div class="section-header">
                <h2>Recent Notes</h2>
                <a href="Notes.php" class="link">View all →</a>
            </div>
            <div class="notes-preview">
                <p class="empty-state">No notes yet. Create your first note!</p>
            </div>
        </div>

        <div class="section">
            <div class="section-header">
                <h2>Your Themes</h2>
                <a href="Themes.php" class="link">View all →</a>
            </div>
            <div class="themes-preview">
                <p class="empty-state">No themes yet. Create your first theme!</p>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../../Includes/Footer.php'; ?>
