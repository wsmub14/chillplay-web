<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta Kabupaten Sampang - Laravel</title>
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        crossorigin=""
    />
    <style>
        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background: #0f172a;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        #map {
            width: 100vw;
            height: 100dvh;
            background: #0f172a;
        }

        .map-overlay {
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1000;
            background: rgba(15, 23, 42, 0.88);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            color: #f8fafc;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
            pointer-events: auto;
        }

        .map-overlay h1 {
            font-size: 1rem;
            font-weight: 700;
            line-height: 1.3;
            margin: 0;
            color: #ffffff;
        }

        .map-overlay p {
            font-size: 0.8125rem;
            margin: 0.2rem 0 0;
            color: #cbd5e1;
        }

        .badge {
            display: inline-block;
            margin-top: 0.45rem;
            padding: 0.2rem 0.6rem;
            font-size: 0.75rem;
            font-weight: 500;
            border-radius: 9999px;
            background: rgba(244, 63, 94, 0.2);
            color: #fda4af;
            border: 1px solid rgba(244, 63, 94, 0.35);
        }
    </style>
</head>
<body>
    <header class="map-overlay">
        <h1>Peta Kabupaten Sampang</h1>
        <p>Madura, Jawa Timur</p>
        <span class="badge">Hello World • Laravel v{{ app()->version() }}</span>
    </header>

    <main id="map" role="region" aria-label="Peta interaktif penuh layar Kabupaten Sampang"></main>

    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        crossorigin=""
    ></script>
    <script src="/sampang-boundary.js"></script>
    <script>
        const map = L.map('map', {
            zoomControl: false,
            minZoom: 10,
            maxZoom: 18,
            maxBoundsViscosity: 1.0
        });

        L.control.zoom({ position: 'topright' }).addTo(map);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        const boundary = window.SAMPANG_BOUNDARY;
        const sampangLayer = L.geoJSON(boundary, {
            style: {
                color: '#38bdf8',
                weight: 2.5,
                opacity: 0.95,
                fillColor: '#38bdf8',
                fillOpacity: 0.05
            }
        }).addTo(map);

        // Mask everything outside Kabupaten Sampang
        const worldRing = [
            [-180, -90],
            [180, -90],
            [180, 90],
            [-180, 90],
            [-180, -90]
        ];
        const holes = boundary.geometry.coordinates.map((polygon) => polygon[0]);
        L.geoJSON({
            type: 'Feature',
            geometry: {
                type: 'Polygon',
                coordinates: [worldRing, ...holes]
            }
        }, {
            interactive: false,
            style: {
                stroke: false,
                fillColor: '#0f172a',
                fillOpacity: 0.92
            }
        }).addTo(map);

        const bounds = sampangLayer.getBounds();
        map.fitBounds(bounds, { padding: [24, 24] });
        map.setMaxBounds(bounds.pad(0.08));

        L.marker([-7.1872, 113.2394])
            .addTo(map)
            .bindPopup('<strong>Kabupaten Sampang</strong><br>Madura, Jawa Timur')
            .openPopup();
    </script>
</body>
</html>
