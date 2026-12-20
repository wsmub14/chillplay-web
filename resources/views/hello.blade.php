<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peta & Data Kabupaten Sampang - Laravel</title>
    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        crossorigin=""
    />
    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            width: 100%;
            height: 100%;
            margin: 0;
            padding: 0;
            overflow: hidden;
            background: #0f172a;
            color: #f8fafc;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        #map {
            width: 100vw;
            height: 100dvh;
            background: #0f172a;
        }

        .side-panel {
            position: fixed;
            top: 0.875rem;
            left: 0.875rem;
            z-index: 1000;
            width: min(22.5rem, calc(100vw - 1.75rem));
            max-height: calc(100dvh - 1.75rem);
            display: flex;
            flex-direction: column;
            background: rgba(15, 23, 42, 0.92);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 0.875rem;
            box-shadow: 0 16px 40px rgba(0, 0, 0, 0.45);
            overflow: hidden;
        }

        .panel-header {
            padding: 0.875rem 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .panel-header h1 {
            font-size: 1rem;
            font-weight: 700;
            line-height: 1.25;
            margin: 0;
            color: #ffffff;
        }

        .panel-subtitle {
            font-size: 0.8125rem;
            margin: 0.2rem 0 0;
            color: #cbd5e1;
        }

        .badge {
            display: inline-block;
            margin-top: 0.45rem;
            padding: 0.18rem 0.55rem;
            font-size: 0.7rem;
            font-weight: 500;
            border-radius: 9999px;
            background: rgba(244, 63, 94, 0.2);
            color: #fda4af;
            border: 1px solid rgba(244, 63, 94, 0.35);
        }

        .toggle-btn {
            flex-shrink: 0;
            background: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 0.5rem;
            padding: 0.35rem 0.6rem;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
        }

        .toggle-btn:hover {
            background: rgba(255, 255, 255, 0.15);
        }

        .panel-body {
            padding: 0.75rem 1rem 1rem;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .panel-body[hidden] {
            display: none;
        }

        .stat-card {
            background: rgba(30, 41, 59, 0.72);
            border: 1px solid rgba(255, 255, 255, 0.09);
            border-radius: 0.75rem;
            padding: 0.75rem 0.875rem;
        }

        .stat-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #38bdf8;
        }

        .stat-period {
            font-size: 0.6875rem;
            font-weight: 500;
            text-transform: none;
            letter-spacing: 0;
            color: #94a3b8;
        }

        .stat-value {
            margin-top: 0.25rem;
            font-size: 1.375rem;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.2;
        }

        .stat-list {
            margin-top: 0.55rem;
            padding-top: 0.55rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            flex-direction: column;
            gap: 0.3rem;
            font-size: 0.78rem;
            color: #cbd5e1;
        }

        .stat-row {
            display: flex;
            justify-content: space-between;
            gap: 0.5rem;
        }

        .stat-row strong {
            color: #f8fafc;
            font-weight: 600;
            text-align: right;
        }

        .stat-note {
            margin-top: 0.45rem;
            font-size: 0.6875rem;
            line-height: 1.4;
            color: #94a3b8;
        }

        details {
            margin-top: 0.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            padding-top: 0.45rem;
        }

        summary {
            cursor: pointer;
            font-size: 0.78rem;
            font-weight: 600;
            color: #7dd3fc;
            user-select: none;
        }

        .dinas-list {
            margin: 0.45rem 0 0;
            padding-left: 1.15rem;
            font-size: 0.74rem;
            line-height: 1.45;
            color: #cbd5e1;
            display: flex;
            flex-direction: column;
            gap: 0.2rem;
        }
    </style>
</head>
<body>
    <aside class="side-panel" aria-label="Panel Statistik Kabupaten Sampang">
        <header class="panel-header">
            <div>
                <h1>Peta Kabupaten Sampang</h1>
                <p class="panel-subtitle">Madura, Jawa Timur • 14 Kecamatan</p>
                <span class="badge">Hello World • Laravel v{{ app()->version() }}</span>
            </div>
            <button
                type="button"
                class="toggle-btn"
                id="togglePanelBtn"
                aria-expanded="true"
                aria-controls="panelBody"
            >
                Tutup
            </button>
        </header>

        <div class="panel-body" id="panelBody">
            <section class="stat-card" aria-labelledby="stat-pop">
                <div class="stat-label">
                    <span id="stat-pop">Jumlah Penduduk</span>
                    <span class="stat-period">Juni 2025 (Sem I)</span>
                </div>
                <div class="stat-value">1.046.574 jiwa</div>
                <div class="stat-list">
                    <div class="stat-row">
                        <span>Laki-laki (49,52%)</span>
                        <strong>518.241 jiwa</strong>
                    </div>
                    <div class="stat-row">
                        <span>Perempuan (50,48%)</span>
                        <strong>528.333 jiwa</strong>
                    </div>
                    <div class="stat-row">
                        <span>Selisih vs Des 2024 (1.033.926)</span>
                        <strong>+12.648 jiwa</strong>
                    </div>
                    <div class="stat-row">
                        <span>Publikasi BPS Kab. Sampang</span>
                        <strong>1.038.386 jiwa</strong>
                    </div>
                </div>
                <p class="stat-note">Sumber: Dispendukcapil Kab. Sampang (DKB Kemendagri Semester I 2025) &amp; BPS Kab. Sampang.</p>
            </section>

            <section class="stat-card" aria-labelledby="stat-school">
                <div class="stat-label">
                    <span id="stat-school">Jumlah Sekolah</span>
                    <span class="stat-period">14 Kecamatan</span>
                </div>
                <div class="stat-value">2.485 satuan</div>
                <div class="stat-list">
                    <div class="stat-row">
                        <span>TK / Sederajat</span>
                        <strong>619 satuan</strong>
                    </div>
                    <div class="stat-row">
                        <span>SD / Sederajat (SD + MI)</span>
                        <strong>1.118 satuan</strong>
                    </div>
                    <div class="stat-row">
                        <span>SMP / Sederajat (SMP + MTs)</span>
                        <strong>576 satuan</strong>
                    </div>
                    <div class="stat-row">
                        <span>SMA (10 Negeri, 69 Swasta)</span>
                        <strong>79 sekolah</strong>
                    </div>
                    <div class="stat-row">
                        <span>SMK (Negeri &amp; Swasta)</span>
                        <strong>93 sekolah</strong>
                    </div>
                </div>
                <p class="stat-note">Khusus SD saja (BPS 2023/2024): 626 sekolah (513 Negeri, 113 Swasta). Sumber: Dapodik Kemendikdasmen &amp; BPS Kab. Sampang.</p>
            </section>

            <section class="stat-card" aria-labelledby="stat-dinas">
                <div class="stat-label">
                    <span id="stat-dinas">Jumlah Dinas Daerah</span>
                    <span class="stat-period">Pemkab Sampang</span>
                </div>
                <div class="stat-value">16 Dinas</div>
                <div class="stat-list">
                    <div class="stat-row">
                        <span>Dinas Teknis Daerah</span>
                        <strong>16 instansi</strong>
                    </div>
                    <div class="stat-row">
                        <span>Sekretariat, Inspektorat &amp; Badan</span>
                        <strong>8 instansi</strong>
                    </div>
                </div>
                <details>
                    <summary>Lihat daftar 16 Dinas &amp; 8 Badan/Sekretariat</summary>
                    <ol class="dinas-list">
                        <li>Dinas Pendidikan (DISDIK)</li>
                        <li>Dinas Kesehatan dan KB (DINKES KB)</li>
                        <li>Dinas Pekerjaan Umum dan Penataan Ruang (DPUPR)</li>
                        <li>Dinas Perhubungan (DISHUB)</li>
                        <li>Dinas Sosial, PP dan PA (DINSOS PPPA)</li>
                        <li>Dinas Koperasi, Perindustrian, dan Perdagangan (DISKOPINDAG)</li>
                        <li>Dinas Ketahanan Pangan dan Pertanian (DISPERTA KP)</li>
                        <li>Dinas Lingkungan Hidup (DLH)</li>
                        <li>Dinas Kependudukan dan Pencatatan Sipil (DISPENDUKCAPIL)</li>
                        <li>Dinas Pemberdayaan Masyarakat dan Desa (DPMD)</li>
                        <li>Dinas Komunikasi dan Informatika (DISKOMINFO)</li>
                        <li>Dinas Penanaman Modal dan PTSP (DPMPTSP)</li>
                        <li>Dinas Pemuda, Olahraga, Kebudayaan dan Pariwisata (DISPORABUDPAR)</li>
                        <li>Dinas Perpustakaan dan Kearsipan (DISPUSIP)</li>
                        <li>Dinas Perikanan (DISKAN)</li>
                        <li>Dinas Pemadam Kebakaran dan Penyelamatan (DISDAMKAR)</li>
                    </ol>
                    <p class="stat-note">Unsur Sekretariat, Inspektorat &amp; Badan (8): Setda, Setwan DPRD, Inspektorat Daerah, Bappedalitbang, BPPKAD, BKPSDM, Bakesbangpol, BPBD.</p>
                </details>
                <p class="stat-note">Sumber: Portal Resmi Pemkab Sampang (sampangkab.go.id).</p>
            </section>
        </div>
    </aside>

    <main id="map" role="region" aria-label="Peta interaktif penuh layar Kabupaten Sampang"></main>

    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        crossorigin=""
    ></script>
    <script src="/sampang-boundary.js"></script>
    <script>
        const toggleBtn = document.getElementById('togglePanelBtn');
        const panelBody = document.getElementById('panelBody');

        toggleBtn.addEventListener('click', () => {
            const isHidden = panelBody.hasAttribute('hidden');
            if (isHidden) {
                panelBody.removeAttribute('hidden');
                toggleBtn.textContent = 'Tutup';
                toggleBtn.setAttribute('aria-expanded', 'true');
            } else {
                panelBody.setAttribute('hidden', '');
                toggleBtn.textContent = 'Detail';
                toggleBtn.setAttribute('aria-expanded', 'false');
            }
        });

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
