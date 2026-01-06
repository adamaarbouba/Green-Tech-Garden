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
        <h1>Create New Theme 🎨</h1>
    </div>

    <div class="form-container">
        <form action="../../../Src/Repository/ThemeRepository.php" method="POST" class="form">
            <div class="form-group">
                <label for="name">Theme Name *</label>
                <input type="text" id="name" name="name" required placeholder="e.g., Work Projects">
            </div>

            <div class="form-group">
                <label for="color">Theme Color *</label>
                <div class="color-picker-group">
                    <input type="color" id="color" name="color" value="#3498db" required>
                    <input type="text" id="colorHex" value="#3498db" readonly class="color-hex">
                </div>
                <div class="color-presets">
                    <button type="button" class="color-preset" style="background: #3498db;" data-color="#3498db"></button>
                    <button type="button" class="color-preset" style="background: #2ecc71;" data-color="#2ecc71"></button>
                    <button type="button" class="color-preset" style="background: #e74c3c;" data-color="#e74c3c"></button>
                    <button type="button" class="color-preset" style="background: #f39c12;" data-color="#f39c12"></button>
                    <button type="button" class="color-preset" style="background: #9b59b6;" data-color="#9b59b6"></button>
                    <button type="button" class="color-preset" style="background: #1abc9c;" data-color="#1abc9c"></button>
                </div>
            </div>

            <div class="form-group">
                <label for="status">Visibility *</label>
                <select id="status" name="status" required>
                    <option value="PRIVATE">Private</option>
                    <option value="PUBLIC">Public</option>
                </select>
                <small class="form-help">Public themes can be viewed by moderators</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Create Theme</button>
                <a href="Themes.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const colorInput = document.getElementById('color');
        const colorHex = document.getElementById('colorHex');
        const colorPresets = document.querySelectorAll('.color-preset');

        colorInput.addEventListener('input', function() {
            colorHex.value = this.value;
        });

        colorPresets.forEach(preset => {
            preset.addEventListener('click', function() {
                const color = this.dataset.color;
                colorInput.value = color;
                colorHex.value = color;
            });
        });
    });
</script>

<?php require_once '../../../Includes/Footer.php'; ?>