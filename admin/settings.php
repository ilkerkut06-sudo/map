<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - EvoSmartMap PRO Admin</title>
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
                <li><a href="settings.php" class="active">Settings</a></li>
                <li><a href="logs.php">Logs</a></li>
            </ul>
        </nav>
    </div>
    <div class="main-content">
        <h1>System Settings</h1>
        <form id="settings-form" class="settings-form">
            <div class="form-group">
                <label for="mapbox_token">Mapbox Token</label>
                <input type="text" id="mapbox_token" name="mapbox_token" required>
            </div>
            <div class="form-group">
                <label for="base_url">Base URL</label>
                <input type="text" id="base_url" name="base_url" required>
            </div>
            <div class="form-group">
                <label for="default_region">Default Region</label>
                <input type="text" id="default_region" name="default_region">
            </div>
            <div class="form-group">
                <label for="logo_path">Logo Path</label>
                <input type="text" id="logo_path" name="logo_path">
            </div>
            <button type="submit" class="btn-save">Save Settings</button>
        </form>
        <div id="feedback-message" style="margin-top: 20px;"></div>
    </div>
    <script src="assets/js/auth_check.js"></script>
    <script src="assets/js/settings.js"></script>
</body>
</html>
