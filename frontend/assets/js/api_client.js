// EvoSmartMap PRO - API Client
// Author: Jules

class ApiClient {
    constructor(baseURL = '../backend/api') {
        this.baseURL = baseURL;
    }

    async _request(endpoint, options = {}) {
        const url = `${this.baseURL}/${endpoint}`;
        const token = localStorage.getItem('evo_token');

        const headers = {
            'Content-Type': 'application/json',
            ...options.headers,
        };

        if (token) {
            headers['Authorization'] = `Bearer ${token}`;
        }

        const config = {
            ...options,
            headers,
        };

        try {
            const response = await fetch(url, config);

            if (response.status === 401) {
                localStorage.removeItem('evo_token');
                // Dispatch a custom event to notify the app to show the login modal
                document.dispatchEvent(new CustomEvent('auth-error'));
                return Promise.reject({ error: 'Unauthorized' });
            }

            const data = await response.json();

            if (!response.ok) {
                return Promise.reject(data);
            }

            return data;
        } catch (error) {
            console.error('API Request Error:', error);
            return Promise.reject({ error: 'Network or server error.' });
        }
    }

    // --- Auth ---
    login(email, password) {
        return this._request('login.php', {
            method: 'POST',
            body: JSON.stringify({ email, password }),
        });
    }

    // --- GIS ---
    searchParcel(params) {
        const query = new URLSearchParams(params).toString();
        return this._request(`parcel_search.php?${query}`);
    }

    getPOIs(lat, lon, radius = 1000) {
        return this._request(`poi.php?lat=${lat}&lon=${lon}&radius=${radius}`);
    }

    // --- Presentations ---
    savePresentation(presentationData) {
        return this._request('presentation_save.php', {
            method: 'POST',
            body: JSON.stringify(presentationData),
        });
    }

    // Additional API methods can be added here...
}

// Global instance for the app to use
const apiClient = new ApiClient();
