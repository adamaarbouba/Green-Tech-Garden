<?php
session_start();
require_once '../../../Includes/Header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'moderator') {
    header('Location: ../Login.php');
    exit;
}
?>

<div class="dashboard">
    <div class="dashboard-header">
        <h1>Moderator Dashboard 🟣</h1>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">🚩</div>
            <div class="stat-info">
                <h3>Pending Reports</h3>
                <p class="stat-number">0</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">✅</div>
            <div class="stat-info">
                <h3>Reports Reviewed</h3>
                <p class="stat-number">0</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">🌍</div>
            <div class="stat-info">
                <h3>Public Themes</h3>
                <p class="stat-number">0</p>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">📝</div>
            <div class="stat-info">
                <h3>Public Notes</h3>
                <p class="stat-number">0</p>
            </div>
        </div>
    </div>

    <div class="dashboard-content">
        <div class="section">
            <div class="section-header">
                <h2>Recent Reports</h2>
                <a href="Reports.php" class="link">View all →</a>
            </div>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Reporter</th>
                            <th>Reason</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="reportsTable">
                        <tr>
                            <td colspan="5" class="empty-state">No reports yet</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="section">
            <div class="section-header">
                <h2>Recent Public Content</h2>
                <a href="PublicContent.php" class="link">View all →</a>
            </div>
            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Title</th>
                            <th>Owner</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="publicContentTable">
                        <tr>
                            <td colspan="5" class="empty-state">No public content yet</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../../Includes/Footer.php'; ?>

