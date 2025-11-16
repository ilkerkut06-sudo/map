<?php
// EvoSmartMap PRO - Customer Presentation Viewer
// Author: Jules

// Get the presentation UID from the query string
$presentation_uid = isset($_GET['id']) ? htmlspecialchars($_GET['id']) : '';

if (empty($presentation_uid)) {
    http_response_code(400);
    die("<h1>Geçerli bir sunum ID'si belirtilmedi.</h1>");
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emlak Sunumu</title>
    <link href="https://api.mapbox.com/mapbox-gl-js/v2.16.0/mapbox-gl.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/view.css">
</head>
<body>
    <div id="map"></div>
    <div id="loader">
        <div class="spinner"></div>
        <p>Sunum Yükleniyor...</p>
    </div>

    <!-- Pass PHP variables to JavaScript -->
    <script>
        const PRESENTATION_UID = '<?php echo $presentation_uid; ?>';
    </script>

    <script src="https://api.mapbox.com/mapbox-gl-js/v2.16.0/mapbox-gl.js"></script>
    <script src="https://npmcdn.com/@turf/turf/turf.min.js"></script>
    <script src="assets/js/view_engine.js"></script>
</body>
</html>
