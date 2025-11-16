// EvoSmartMap PRO - Presentation Engine
// Author: Jules

let currentPresentation = []; // Array to hold parcel features for the current presentation
let isPlaying = false;
let animationFrameId;

/**
 * Adds a parcel feature to the current presentation list.
 * @param {Object} parcelFeature - The GeoJSON feature to add.
 */
function addParcelToPresentation(parcelFeature) {
    if (!parcelFeature || !parcelFeature.properties) return;

    // Avoid adding duplicates
    if (currentPresentation.some(p => p.properties.id === parcelFeature.properties.id)) {
        alert('Bu parsel zaten sunumda mevcut.');
        return;
    }

    currentPresentation.push(parcelFeature);
    updatePresentationListView();
}

/**
 * Updates the visual list of parcels in the presentation sidebar.
 */
function updatePresentationListView() {
    const listElement = document.getElementById('presentation-list');
    listElement.innerHTML = '';

    currentPresentation.forEach((feature, index) => {
        const listItem = document.createElement('li');
        listItem.textContent = `[${index + 1}] Ada: ${feature.properties.adaNo}, Parsel: ${feature.properties.parselNo}`;
        listElement.appendChild(listItem);
    });
}

/**
 * Saves the current presentation to the backend.
 */
async function savePresentation() {
    const title = document.getElementById('presentation-title').value;
    if (!title) {
        alert('Lütfen sunum için bir başlık girin.');
        return;
    }
    if (currentPresentation.length === 0) {
        alert('Sunuma kaydetmek için en az bir parsel eklemelisiniz.');
        return;
    }

    try {
        const presentationData = {
            title: title,
            parcels_json: currentPresentation.map(f => f.geometry) // Save only geometries
        };
        const result = await apiClient.savePresentation(presentationData);
        alert(`Sunum başarıyla kaydedildi! ID: ${result.presentation_uid}`);
    } catch (error) {
        alert(`Hata: Sunum kaydedilemedi. ${error.error}`);
    }
}

/**
 * Starts the cinematic tour of the parcels in the presentation.
 */
function playPresentation() {
    if (currentPresentation.length === 0) {
        alert('Oynatmak için bir sunum oluşturun.');
        return;
    }

    isPlaying = true;
    let currentIndex = 0;

    const flyToNext = () => {
        if (!isPlaying) return;

        const feature = currentPresentation[currentIndex];
        const bounds = turf.bbox(feature);

        map.fitBounds(bounds, {
            padding: 200,
            pitch: 65,
            bearing: map.getBearing() + 45, // Rotate a bit for each step
            duration: 4000,
            essential: true
        });

        currentIndex = (currentIndex + 1) % currentPresentation.length;

        // Wait for the flight to finish, then pause before the next
        setTimeout(() => flyToNext(), 5000);
    };

    // Start the rotation and the tour
    rotateCamera(0);
    flyToNext();
}

/**
 * Stops the presentation tour.
 */
function stopPresentation() {
    isPlaying = false;
    cancelAnimationFrame(animationFrameId);
}

/**

 * Continuously rotates the camera for a cinematic effect.
 * @param {number} timestamp - The current animation timestamp.
 */
function rotateCamera(timestamp) {
    if (!isPlaying) return;
    map.rotateTo((timestamp / 100) % 360, { duration: 0 });
    animationFrameId = requestAnimationFrame(rotateCamera);
}

// Event listener setup will be in main_app.js
