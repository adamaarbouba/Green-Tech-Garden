<?php
session_start();
require_once '../../../Includes/Header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'moderator') {
    header('Location: ../Login.php');
    exit;
}
?>

<div class="page-container">
    <div class="page-header">
        <h1>Reports Management 🚩</h1>
    </div>

    <div class="filters">
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="pending">Pending</button>
            <button class="filter-btn" data-filter="reviewed">Reviewed</button>
            <button class="filter-btn" data-filter="ignored">Ignored</button>
        </div>
    </div>

    <div class="reports-container">
        <div class="report-card">
            <div class="report-header">
                <span class="badge badge-note">Note</span>
                <span class="report-status pending">Pending</span>
            </div>
            <div class="report-content">
                <h3>Reported Content: "Example Public Note"</h3>
                <p class="report-reason"><strong>Reason:</strong> Spam content</p>
                <p class="report-meta">
                    Reported by: <strong>user@example.com</strong><br>
                    Date: 1 day ago
                </p>
            </div>
            <div class="report-actions">
                <button class="btn btn-sm btn-success">Ignore Report</button>
                <button class="btn btn-sm btn-danger">Archive Content</button>
                <button class="btn btn-sm btn-secondary">View Content</button>
            </div>
        </div>

        <div class="report-card">
            <div class="report-header">
                <span class="badge badge-theme">Theme</span>
                <span class="report-status pending">Pending</span>
            </div>
            <div class="report-content">
                <h3>Reported Content: "Public Theme Example"</h3>
                <p class="report-reason"><strong>Reason:</strong> Misleading information</p>
                <p class="report-meta">
                    Reported by: <strong>another@example.com</strong><br>
                    Date: 3 hours ago
                </p>
            </div>
            <div class="report-actions">
                <button class="btn btn-sm btn-success">Ignore Report</button>
                <button class="btn btn-sm btn-danger">Archive Content</button>
                <button class="btn btn-sm btn-secondary">View Content</button>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../../Includes/Footer.php'; ?>