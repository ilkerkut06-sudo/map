// EvoSmartMap PRO - Admin Login Logic
// Author: Jules

document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('login-form');
    const errorMessage = document.getElementById('error-message');

    // Redirect if already logged in
    const token = localStorage.getItem('evo_admin_token');
    if (token) {
        // A more robust check would be to validate the token with a backend endpoint
        // For now, we assume if a token exists, the user is logged in.
        window.location.href = 'index.php';
    }

    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        errorMessage.textContent = ''; // Clear previous errors

        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;

        try {
            const response = await fetch('../backend/api/login.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ email, password }),
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.error || 'Login failed.');
            }

            // IMPORTANT: Check if the user has the 'admin' role
            if (!data.user || data.user.role !== 'admin') {
                 throw new Error('Access denied. You do not have admin privileges.');
            }

            // Store the token and redirect on successful login
            localStorage.setItem('evo_admin_token', data.token);
            window.location.href = 'index.php';

        } catch (error) {
            errorMessage.textContent = error.message;
        }
    });
});
