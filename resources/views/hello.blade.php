<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hello World - Peta Kabupaten Sampang</title>
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        crossorigin=""
    />
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #f8fafc;
            padding: 1.5rem;
        }

        main {
            text-align: center;
            max-width: 52rem;
            width: 100%;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.12);
            border-radius: 1rem;
            padding: 2.5rem 2rem;
            box-shadow: 0 20px 45px rgba(0, 0, 0, 0.35);
        }

        h1 {
            font-size: clamp(2rem, 5vw, 2.75rem);
            font-weight: 700;
            letter-spacing: -0.02em;
            margin-bottom: 0.5rem;
            color: #ffffff;
        }

        p {
            font-size: 1rem;
            line-height: 1.6;
            color: #cbd5e1;
        }

        .badge {
            display: inline-block;
            margin-top: 1rem;
            padding: 0.375rem 0.875rem;
            font-size: 0.875rem;
            font-weight: 500;
            border-radius: 9999px;
            background: rgba(244, 63, 94, 0.18);
            color: #fda4af;
            border: 1px solid rgba(244, 63, 94, 0.35);
        }

        .map-section {
            margin-top: 2rem;
            text-align: left;
        }

        .map-header {
            display: flex;
            flex-wrap: wrap;
            align-items: baseline;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.75rem;
        }

        .map-header h2 {
            font-size: 1.125rem;
            font-weight: 600;
            color: #f8fafc;
        }

        .map-header span {
            font-size: 0.875rem;
            color: #94a3b8;
        }

        #map {
            width: 100%;
            height: 400px;
            border-radius: 0.75rem;
            border: 1px solid rgba(255, 255, 255, 0.14);
            overflow: hidden;
            background: #0f172a;
        }
    </style>
</head>
<body>
    <main>
        <h1>Hello World!</h1>
        <p>Aplikasi web sederhana ini dibuat menggunakan framework Laravel.</p>
        <span class="badge">Laravel v{{ app()->version() }}</span>

        <section class="map-section" aria-labelledby="map-title">
            <div class="map-header">
                <h2 id="map-title">Peta Kabupaten Sampang</h2>
                <span>Madura, Jawa Timur</span>
            </div>
            <div id="map" role="region" aria-label="Peta interaktif Kabupaten Sampang"></div>
        </section>
    </main>

    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        crossorigin=""
    ></script>
    <script>
        const map = L.map('map').setView([-7.11, 113.25], 10);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 18,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        L.marker([-7.1872, 113.2394])
            .addTo(map)
            .bindPopup('<strong>Kabupaten Sampang</strong><br>Madura, Jawa Timur')
            .openPopup();
    </script>
</body>
</html>
