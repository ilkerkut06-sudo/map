<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Presentations - EvoSmartMap PRO Admin</title>
    <link rel="stylesheet" href="assets/css/admin_theme.css">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">EvoSmartMap</div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="users.php">Users</a></li>
                <li><a href="presentations.php" class="active">Presentations</a></li>
                <li><a href="settings.php">Settings</a></li>
                <li><a href="logs.php">Logs</a></li>
            </ul>
        </nav>
    </div>
    <div class="main-content">
        <h1>Presentation Management</h1>
        <table class="content-table">
            <thead>
                <tr>
                    <th>UID</th>
                    <th>Title</th>
                    <th>Owner (Username)</th>
                    <th>Updated At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="presentations-table-body">
                <!-- Presentation data will be populated here by JavaScript -->
            </tbody>
        </table>
    </div>
    <script src="assets/js/auth_check.js"></script>
    <script src="assets/js/presentations.js"></script>
</body>
</html>
