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
        <h1>Create New Note ✍️</h1>
    </div>

    <div class="form-container">
        <form action="../../../Src/Repository/NoteRepository.php" method="POST" class="form">
            <div class="form-group">
                <label for="theme_id">Theme *</label>
                <select id="theme_id" name="theme_id" required>
                    <option value="">Select a theme</option>
                </select>
                <small class="form-help">Don't have a theme? <a href="AddTheme.php">Create one</a></small>
            </div>

            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" required placeholder="Enter note title">
            </div>

            <div class="form-group">
                <label for="content">Content</label>
                <textarea id="content" name="content" rows="10" placeholder="Write your note here..."></textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="importance">Importance *</label>
                    <div class="importance-picker">
                        <input type="range" id="importance" name="importance" min="0" max="5" value="0">
                        <div class="importance-display">
                            <span id="importanceValue">0</span> / 5
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="visibility">Visibility *</label>
                    <select id="visibility" name="visibility" required>
                        <option value="PRIVATE">Private</option>
                        <option value="PUBLIC">Public</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="is_favorite" value="1">
                    <span>⭐ Mark as favorite</span>
                </label>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Create Note</button>
                <a href="Notes.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const importanceSlider = document.getElementById('importance');
        const importanceValue = document.getElementById('importanceValue');

        importanceSlider.addEventListener('input', function() {
            importanceValue.textContent = this.value;
        });
    });
</script>

<?php require_once '../../../Includes/Footer.php'; ?>