<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - EvoSmartMap PRO</title>
    <link rel="stylesheet" href="assets/css/admin_theme.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1>EvoSmartMap PRO</h1>
            <h2>Admin Panel Login</h2>
            <form id="login-form">
                <div class="input-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" required>
                </div>
                <button type="submit">Login</button>
            </form>
            <div id="error-message" class="error-message"></div>
        </div>
    </div>
    <script src="assets/js/login.js"></script>
</body>
</html>
