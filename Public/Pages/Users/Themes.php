<?php
session_start();
require_once '../../../Includes/Header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'user') {
    header('Location: ../Login.php');
    exit;
}
?>

<div class="page-container">
    <div class="page-header">
        <h1>My Themes 📚</h1>
        <a href="AddTheme.php" class="btn btn-primary">+ New Theme</a>
    </div>

    <div class="filters">
        <div class="search-box">
            <input type="text" id="searchThemes" placeholder="Search themes...">
        </div>
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="private">Private</button>
            <button class="filter-btn" data-filter="public">Public</button>
            <button class="filter-btn" data-filter="archive">Archived</button>
        </div>
    </div>

    <div class="themes-grid" id="themesContainer">
        <div class="theme-card">
            <div class="theme-color" style="background-color: #3498db;"></div>
            <div class="theme-content">
                <h3>Example Theme</h3>
                <p class="theme-meta">5 notes • Created 2 days ago</p>
                <div class="theme-status">
                    <span class="badge badge-private">Private</span>
                </div>
            </div>
            <div class="theme-actions">
                <button class="btn-icon" title="Edit">✏️</button>
                <button class="btn-icon" title="Delete">🗑️</button>
                <button class="btn-icon" title="Archive">📦</button>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../../Includes/Footer.php'; ?>
