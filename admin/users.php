<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - EvoSmartMap PRO Admin</title>
    <link rel="stylesheet" href="assets/css/admin_theme.css">
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">EvoSmartMap</div>
        <nav class="sidebar-nav">
            <ul>
                <li><a href="index.php">Dashboard</a></li>
                <li><a href="users.php" class="active">Users</a></li>
                <li><a href="presentations.php">Presentations</a></li>
                <li><a href="settings.php">Settings</a></li>
                <li><a href="logs.php">Logs</a></li>
            </ul>
        </nav>
    </div>
    <div class="main-content">
        <h1>User Management</h1>
        <table class="content-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Username</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody id="users-table-body">
                <!-- User data will be populated here by JavaScript -->
            </tbody>
        </table>
    </div>
    <script src="assets/js/auth_check.js"></script>
    <script src="assets/js/users.js"></script>
</body>
</html>
