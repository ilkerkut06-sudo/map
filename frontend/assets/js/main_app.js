// EvoSmartMap PRO - Main Application Logic
// Author: Jules

document.addEventListener('DOMContentLoaded', () => {
    // DOM Element References
    const loginModal = document.getElementById('login-modal');
    const loginForm = document.getElementById('login-form');
    const loginError = document.getElementById('login-error');
    const parcelSearchForm = document.getElementById('parcel-search-form');

    const addToPresentationBtn = document.getElementById('add-to-presentation-btn');
    const poiAnalyzeBtn = document.getElementById('poi-analyze-btn');
    const savePresentationBtn = document.getElementById('save-presentation-btn');
    const playPresentationBtn = document.getElementById('play-presentation-btn');

    let currentParcelFeature = null; // Store the currently displayed parcel

    // --- Authentication Handling ---
    function showLoginModal() {
        loginModal.style.display = 'flex';
    }

    function hideLoginModal() {
        loginModal.style.display = 'none';
    }

    // Listen for 'auth-error' events dispatched by the api_client
    document.addEventListener('auth-error', showLoginModal);

    loginForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        loginError.textContent = '';
        const email = document.getElementById('login-email').value;
        const password = document.getElementById('login-password').value;

        try {
            const data = await apiClient.login(email, password);
            localStorage.setItem('evo_token', data.token);
            hideLoginModal();
            // You might want to reload or re-initialize parts of the app here
        } catch (error) {
            loginError.textContent = error.error || 'Giriş başarısız.';
        }
    });

    // --- Map Ready Event ---
    document.addEventListener('map-ready', () => {
        if (!localStorage.getItem('evo_token')) {
            showLoginModal();
        }

        // --- Event Listeners for UI ---

        // Parcel Search
        parcelSearchForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const params = {
                ilId: document.getElementById('il-id').value,
                ilceId: document.getElementById('ilce-id').value,
                mahalleId: document.getElementById('mahalle-id').value,
                ada: document.getElementById('ada').value,
                parsel: document.getElementById('parsel').value,
            };

            try {
                const geojson = await apiClient.searchParcel(params);
                if (geojson && geojson.features && geojson.features.length > 0) {
                    currentParcelFeature = geojson.features[0];
                    drawParcelPolygon(map, geojson);
                    addGlowEffect(map, PARCEL_SOURCE_ID);
                    updateParcelInfoPanel(currentParcelFeature);
                } else {
                    alert('Parsel bulunamadı.');
                }
            } catch (error) {
                alert(`Hata: ${error.error}`);
            }
        });

        // Info Panel Buttons
        addToPresentationBtn.addEventListener('click', () => {
            if (currentParcelFeature) {
                addParcelToPresentation(currentParcelFeature);
            }
        });

        poiAnalyzeBtn.addEventListener('click', () => {
            if (currentParcelFeature) {
                analyzeAndShowPOIs(currentParcelFeature);
            }
        });

        // Presentation Panel Buttons
        savePresentationBtn.addEventListener('click', savePresentation);
        playPresentationBtn.addEventListener('click', playPresentation);

    }); // End of map-ready listener

}); // End of DOMContentLoaded listener
