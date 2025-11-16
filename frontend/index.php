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
        <div class="sidebar-header">
            <h2>EvoSmartMap PRO</h2>
        </div>
        <div class="sidebar-content">
            <!-- Search Panel -->
            <div id="search-panel">
                <h3>Parsel Arama</h3>
                <form id="parcel-search-form">
                    <input type="text" id="il-id" placeholder="İl ID" required>
                    <input type="text" id="ilce-id" placeholder="İlçe ID" required>
                    <input type="text" id="mahalle-id" placeholder="Mahalle ID" required>
                    <input type="text" id="ada" placeholder="Ada" required>
                    <input type="text" id="parsel" placeholder="Parsel" required>
                    <button type="submit">Ara</button>
                </form>
            </div>

            <!-- Info Panel (Initially hidden) -->
            <div id="info-panel" class="hidden">
                <h3>Parsel Bilgileri</h3>
                <div id="parcel-info-content"></div>
                <button id="add-to-presentation-btn">Sunuma Ekle</button>
                <button id="poi-analyze-btn">Çevreyi Analiz Et (POI)</button>
            </div>

            <!-- POI Panel (Initially hidden) -->
            <div id="poi-panel" class="hidden">
                 <h3>Yakın Çevre (POI)</h3>
                 <div id="poi-results"></div>
            </div>

            <!-- Presentation Panel -->
            <div id="presentation-panel">
                 <h3>Sunum Yönetimi</h3>
                 <input type="text" id="presentation-title" placeholder="Sunum Başlığı">
                 <ul id="presentation-list"></ul>
                 <button id="save-presentation-btn">Sunumu Kaydet</button>
                 <button id="play-presentation-btn">Sunumu Oynat</button>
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
