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
        <h1>My Notes 📝</h1>
        <a href="AddNote.php" class="btn btn-primary">+ New Note</a>
    </div>

    <div class="filters">
        <div class="search-box">
            <input type="text" id="searchNotes" placeholder="Search notes...">
        </div>
        <select id="filterTheme" class="filter-select">
            <option value="">All Themes</option>
        </select>
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="active">Active</button>
            <button class="filter-btn" data-filter="favorites">⭐ Favorites</button>
            <button class="filter-btn" data-filter="archived">Archived</button>
        </div>
    </div>

    <div class="notes-list" id="notesContainer">
        <div class="note-card">
            <div class="note-header">
                <div class="note-theme-badge" style="background-color: #3498db;">
                    Example Theme
                </div>
                <div class="note-actions">
                    <button class="btn-icon" title="Favorite">⭐</button>
                    <button class="btn-icon" title="Report">🚩</button>
                </div>
            </div>
            <h3 class="note-title">Example Note Title</h3>
            <p class="note-preview">This is a preview of the note content...</p>
            <div class="note-footer">
                <div class="note-meta">
                    <span class="importance">Importance: ⭐⭐⭐⭐⭐</span>
                    <span class="badge badge-private">Private</span>
                </div>
                <div class="note-date">2 days ago</div>
            </div>
            <div class="note-buttons">
                <button class="btn btn-sm btn-secondary">Edit</button>
                <button class="btn btn-sm btn-danger">Archive</button>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../../Includes/Footer.php'; ?>