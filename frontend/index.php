<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EvoSmartMap PRO</title>
    <link href="https://api.mapbox.com/mapbox-gl-js/v2.16.0/mapbox-gl.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>
    <div id="map"></div>

    <div class="sidebar">
        <div class="sidebar-content">
            <!-- Search Panel -->
            <div id="search-panel">
                <form id="parcel-search-form">
                    <input type="text" id="il-id" placeholder="İl" required>
                    <input type="text" id="ilce-id" placeholder="İlçe" required>
                    <input type="text" id="mahalle-id" placeholder="Mahalle" required>
                    <input type="text" id="ada" placeholder="Ada" required>
                    <input type="text" id="parsel" placeholder="Parsel" required>
                    <button type="submit">Sorgula</button>
                </form>
            </div>

            <!-- Info Panel (Initially hidden) -->
            <div id="info-panel" class="hidden">
                <div id="parcel-info-content"></div>
                <div class="info-panel-buttons">
                    <button id="add-to-presentation-btn">Sunuma Ekle</button>
                    <button id="poi-analyze-btn">Çevreyi Analiz Et</button>
                    <button id="back-to-search-btn">Yeni Arama</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Login Modal -->
    <div id="login-modal" class="modal-overlay">
        <div class="modal-content">
            <h2>Giriş Yap</h2>
            <form id="login-form">
                <input type="email" id="login-email" placeholder="Email" required>
                <input type="password" id="login-password" placeholder="Şifre" required>
                <button type="submit">Giriş</button>
                <p id="login-error" class="error-message"></p>
            </form>
        </div>
    </div>

    <script src="https://api.mapbox.com/mapbox-gl-js/v2.16.0/mapbox-gl.js"></script>
    <script src="https://npmcdn.com/@turf/turf/turf.min.js"></script>

    <!-- App Scripts -->
    <script src="assets/js/api_client.js"></script>
    <script src="assets/js/mapbox_init.js"></script>
    <script src="map/draw_polygon.js"></script>
    <script src="map/glow_effect.js"></script>
    <script src="assets/js/parcel_info.js"></script>
    <script src="assets/js/poi_engine.js"></script>
    <script src="assets/js/presentation_engine.js"></script>
    <script src="assets/js/main_app.js"></script>

</body>
</html>
