// EvoSmartMap PRO - Admin Settings Page Logic
// Author: Jules

document.addEventListener('DOMContentLoaded', () => {
    const settingsForm = document.getElementById('settings-form');
    const feedbackMessage = document.getElementById('feedback-message');

    // Input fields
    const mapboxTokenInput = document.getElementById('mapbox_token');
    const baseUrlInput = document.getElementById('base_url');
    const defaultRegionInput = document.getElementById('default_region');
    const logoPathInput = document.getElementById('logo_path');

    const loadSettings = async () => {
        try {
            const response = await fetchAdminAPI('../backend/api/settings_get.php');
            if (!response.ok) {
                throw new Error('Failed to fetch settings.');
            }
            const settings = await response.json();

            // Populate the form fields
            mapboxTokenInput.value = settings.mapbox_token || '';
            baseUrlInput.value = settings.base_url || '';
            defaultRegionInput.value = settings.default_region || '';
            logoPathInput.value = settings.logo_path || '';

        } catch (error) {
            feedbackMessage.textContent = `Error: ${error.message}`;
            feedbackMessage.style.color = 'var(--accent-color)';
        }
    };

    settingsForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        feedbackMessage.textContent = ''; // Clear previous message

        const settingsData = {
            mapbox_token: mapboxTokenInput.value,
            base_url: baseUrlInput.value,
            default_region: defaultRegionInput.value,
            logo_path: logoPathInput.value,
        };

        try {
            const response = await fetchAdminAPI('../backend/api/settings_save.php', {
                method: 'POST',
                body: JSON.stringify(settingsData),
            });

            const result = await response.json();

            if (!response.ok) {
                throw new Error(result.error || 'Failed to save settings.');
            }

            feedbackMessage.textContent = result.message;
            feedbackMessage.style.color = 'lightgreen';

        } catch (error) {
            feedbackMessage.textContent = `Error: ${error.message}`;
            feedbackMessage.style.color = 'var(--accent-color)';
        }
    });

    // Initial load
    loadSettings();
});
