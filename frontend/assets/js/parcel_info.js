// EvoSmartMap PRO - Parcel Info Panel Logic
// Author: Jules

/**
 * Updates the info panel with details from the GeoJSON feature.
 * Calculates the area using Turf.js.
 *
 * @param {Object} parcelFeature - The GeoJSON feature of the parcel.
 */
function updateParcelInfoPanel(parcelFeature) {
    const infoContent = document.getElementById('parcel-info-content');
    const infoPanel = document.getElementById('info-panel');

    if (!parcelFeature || !parcelFeature.properties) {
        infoContent.innerHTML = '<p>Seçilen parsele ait bilgi bulunamadı.</p>';
        infoPanel.classList.remove('hidden');
        return;
    }

    const props = parcelFeature.properties;

    // Calculate area using Turf.js
    const area = turf.area(parcelFeature);
    const formattedArea = new Intl.NumberFormat('tr-TR', {
        style: 'decimal',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(area);

    // Populate the panel with data
    infoContent.innerHTML = `
        <p><strong>İl:</strong> ${props.ilAdi || 'N/A'}</p>
        <p><strong>İlçe:</strong> ${props.ilceAdi || 'N/A'}</p>
        <p><strong>Mahalle:</strong> ${props.mahalleAdi || 'N/A'}</p>
        <p><strong>Ada:</strong> ${props.adaNo || 'N/A'}</p>
        <p><strong>Parsel:</strong> ${props.parselNo || 'N/A'}</p>
        <p><strong>Nitelik:</strong> ${props.nitelik || 'N/A'}</p>
        <p><strong>Alan (m²):</strong> ${formattedArea} m²</p>
    `;

    // Show the panel
    document.getElementById('search-panel').classList.add('hidden');
    infoPanel.classList.remove('hidden');
}

/**
 * Hides the info panel and shows the search panel.
 */
function resetInfoPanel() {
    document.getElementById('info-panel').classList.add('hidden');
    document.getElementById('poi-panel').classList.add('hidden');
    document.getElementById('search-panel').classList.remove('hidden');
    document.getElementById('parcel-info-content').innerHTML = '';
}
