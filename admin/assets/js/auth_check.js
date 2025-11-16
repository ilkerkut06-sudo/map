// EvoSmartMap PRO - Admin Auth Check
// Author: Jules

(function() {
    const token = localStorage.getItem('evo_admin_token');

    // If no token is found, redirect to the login page.
    // The current page check prevents an infinite redirect loop if login.php includes this script by mistake.
    if (!token && !window.location.pathname.endsWith('login.php')) {
        window.location.href = 'login.php';
        return;
    }

    // Optional: Add a function to validate the token with the backend.
    // This is useful to check if the token has been revoked or expired.
    // For example:
    // validateTokenOnServer(token).then(isValid => {
    //     if (!isValid) {
    //         localStorage.removeItem('evo_admin_token');
    //         window.location.href = 'login.php';
    //     }
    // });
})();

// A global helper function to make authenticated API calls
async function fetchAdminAPI(url, options = {}) {
    const token = localStorage.getItem('evo_admin_token');

    const headers = {
        'Content-Type': 'application/json',
        'Authorization': `Bearer ${token}`,
        ...options.headers,
    };

    const response = await fetch(url, { ...options, headers });

    if (response.status === 401) {
        // Token is invalid or expired, redirect to login
        localStorage.removeItem('evo_admin_token');
        window.location.href = 'login.php';
        throw new Error('Unauthorized');
    }

    return response;
}
