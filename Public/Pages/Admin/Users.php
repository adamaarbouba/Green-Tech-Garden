<?php
session_start();
require_once '../../../Includes/Header.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../Login.php');
    exit;
}
?>

<div class="page-container">
    <div class="page-header">
        <h1>User Management 👥</h1>
    </div>

    <div class="filters">
        <div class="search-box">
            <input type="text" id="searchUsers" placeholder="Search users...">
        </div>
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all">All</button>
            <button class="filter-btn" data-filter="pending">Pending</button>
            <button class="filter-btn" data-filter="active">Active</button>
            <button class="filter-btn" data-filter="blocked">Blocked</button>
        </div>
    </div>

    <div class="section">
        <div class="table-container">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th>Registration Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="usersTable">
                    <tr>
                        <td>1</td>
                        <td>john_doe</td>
                        <td>john@example.com</td>
                        <td><span class="badge badge-pending">Pending</span></td>
                        <td>2026-01-03 10:30:00</td>
                        <td>
                            <button class="btn btn-sm btn-success">Validate</button>
                            <button class="btn btn-sm btn-danger">Block</button>
                        </td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>jane_smith</td>
                        <td>jane@example.com</td>
                        <td><span class="badge badge-active">Active</span></td>
                        <td>2026-01-02 14:20:00</td>
                        <td>
                            <button class="btn btn-sm btn-danger">Block</button>
                            <button class="btn btn-sm btn-secondary">View Details</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../../../Includes/Footer.php'; ?>