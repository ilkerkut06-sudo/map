<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logs - EvoSmartMap PRO Admin</title>
    <link rel="stylesheet" href="assets/css/admin_theme.css">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">EvoSmartMap</div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="presentations.php">Presentations</a></li>
                <li><a href="settings.php">Settings</a></li>
                <li><a href="logs.php" class="active">Logs</a></li>
            </ul>
        </nav>
    </div>
    <div class="main-content">
        <h1>System Logs</h1>
        <table class="content-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Level</th>
                    <th>Message</th>
                    <th>IP Address</th>
                    <th>Timestamp</th>
                </tr>
            </thead>
            <tbody id="logs-table-body">
                <!-- Log data will be populated here by JavaScript -->
            </tbody>
        </table>
        <div id="pagination-controls">
            <!-- Pagination will be handled here -->
        </div>
    </div>
    <script src="assets/js/auth_check.js"></script>
    <script src="assets/js/logs.js"></script>
</body>
</html>
