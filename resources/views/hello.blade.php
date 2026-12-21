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
            width: min(23rem, calc(100vw - 1.75rem));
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
            gap: 0.5rem;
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

        .header-actions {
            display: flex;
            gap: 0.35rem;
            flex-shrink: 0;
        }

        .toggle-btn {
            background: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 0.5rem;
            padding: 0.35rem 0.55rem;
            font-size: 0.72rem;
            font-weight: 600;
            cursor: pointer;
        }

        .toggle-btn:hover {
            background: rgba(255, 255, 255, 0.16);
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
            padding-top: 0.5rem;
        }

        summary {
            cursor: pointer;
            font-size: 0.78rem;
            font-weight: 600;
            color: #7dd3fc;
            user-select: none;
        }

        .dinas-items {
            margin-top: 0.55rem;
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
        }

        .dinas-btn {
            width: 100%;
            text-align: left;
            background: rgba(15, 23, 42, 0.65);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 0.55rem;
            padding: 0.55rem 0.65rem;
            color: #f8fafc;
            cursor: pointer;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }

        .dinas-btn:hover,
        .dinas-btn.active {
            background: rgba(56, 189, 248, 0.16);
            border-color: rgba(56, 189, 248, 0.65);
        }

        .dinas-name {
            display: block;
            font-size: 0.78rem;
            font-weight: 600;
            color: #ffffff;
            line-height: 1.3;
        }

        .dinas-addr {
            display: block;
            margin-top: 0.2rem;
            font-size: 0.7rem;
            line-height: 1.35;
            color: #cbd5e1;
        }

        .school-controls {
            margin-top: 0.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
        }

        .school-search {
            width: 100%;
            padding: 0.42rem 0.6rem;
            border-radius: 0.45rem;
            border: 1px solid rgba(255, 255, 255, 0.16);
            background: rgba(15, 23, 42, 0.85);
            color: #f8fafc;
            font-size: 0.75rem;
        }

        .school-search::placeholder {
            color: #94a3b8;
        }

        .filter-row {
            display: flex;
            flex-wrap: wrap;
            gap: 0.3rem;
        }

        .filter-pill {
            background: rgba(15, 23, 42, 0.7);
            color: #cbd5e1;
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 9999px;
            padding: 0.22rem 0.55rem;
            font-size: 0.6875rem;
            font-weight: 600;
            cursor: pointer;
        }

        .filter-pill.active {
            background: rgba(56, 189, 248, 0.22);
            color: #7dd3fc;
            border-color: rgba(56, 189, 248, 0.65);
        }

        .school-scroll {
            margin-top: 0.45rem;
            max-height: 18rem;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 0.4rem;
            padding-right: 0.15rem;
        }

        .school-meta {
            display: inline-block;
            margin-left: 0.35rem;
            padding: 0.08rem 0.35rem;
            border-radius: 0.3rem;
            font-size: 0.625rem;
            font-weight: 600;
            background: rgba(56, 189, 248, 0.16);
            color: #7dd3fc;
            vertical-align: middle;
        }

        .school-meta.smk {
            background: rgba(16, 185, 129, 0.18);
            color: #6ee7b7;
        }

        .cctv-marker-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #dc2626;
            border: 2px solid #ffffff;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.55);
            cursor: pointer;
        }

        .cctv-marker-icon.publik {
            background: #0284c7;
            box-shadow: 0 4px 12px rgba(2, 132, 199, 0.55);
        }

        .cctv-popup {
            width: 300px;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        }

        .cctv-popup-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            margin-bottom: 0.25rem;
        }

        .cctv-popup-title {
            font-size: 0.875rem;
            font-weight: 700;
            color: #0f172a;
        }

        .cctv-status {
            font-size: 0.6875rem;
            font-weight: 700;
            padding: 0.12rem 0.45rem;
            border-radius: 9999px;
            background: #fef3c7;
            color: #92400e;
        }

        .cctv-status.live {
            background: #dcfce7;
            color: #166534;
        }

        .cctv-status.error {
            background: #fee2e2;
            color: #991b1b;
        }

        .cctv-popup-loc {
            font-size: 0.75rem;
            color: #475569;
            margin-bottom: 0.45rem;
        }

        .cctv-cams {
            display: flex;
            flex-wrap: wrap;
            gap: 0.25rem;
            margin-bottom: 0.45rem;
        }

        .cctv-cam-btn {
            border: 1px solid #cbd5e1;
            background: #f8fafc;
            color: #334155;
            border-radius: 0.35rem;
            padding: 0.2rem 0.45rem;
            font-size: 0.7rem;
            font-weight: 600;
            cursor: pointer;
        }

        .cctv-cam-btn.active {
            background: #0284c7;
            border-color: #0284c7;
            color: #ffffff;
        }

        .cctv-video {
            width: 100%;
            aspect-ratio: 16 / 9;
            background: #0f172a;
            border-radius: 0.45rem;
            display: block;
        }

        .map-top-controls {
            position: fixed;
            top: 0.875rem;
            right: 3.5rem;
            z-index: 1000;
            display: flex;
            gap: 0.4rem;
        }

        .map-pill-btn {
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(10px);
            color: #f8fafc;
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 0.5rem;
            padding: 0.42rem 0.7rem;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.35);
        }

        .map-pill-btn:hover {
            background: rgba(30, 41, 59, 0.95);
        }

        .kec-legend {
            position: fixed;
            bottom: 1.75rem;
            right: 0.875rem;
            z-index: 1000;
            background: rgba(15, 23, 42, 0.9);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 0.75rem;
            padding: 0.65rem 0.85rem;
            font-size: 0.72rem;
            color: #f8fafc;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.4);
        }

        .kec-legend-title {
            font-weight: 700;
            font-size: 0.75rem;
            margin-bottom: 0.4rem;
            color: #ffffff;
        }

        .kec-legend-item {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            margin-top: 0.25rem;
            color: #cbd5e1;
        }

        .kec-swatch {
            width: 12px;
            height: 12px;
            border-radius: 3px;
            flex-shrink: 0;
            border: 1px solid rgba(255, 255, 255, 0.4);
        }

        .kec-detail-card {
            position: fixed;
            top: 3.6rem;
            right: 0.875rem;
            z-index: 1000;
            width: min(19rem, calc(100vw - 1.75rem));
            max-height: calc(100dvh - 13rem);
            background: rgba(15, 23, 42, 0.94);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(56, 189, 248, 0.45);
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 16px 36px rgba(0, 0, 0, 0.48);
            display: flex;
            flex-direction: column;
        }

        .kec-detail-card[hidden] {
            display: none;
        }

        .kec-detail-head {
            background: #2563eb;
            color: #ffffff;
            padding: 0.65rem 0.85rem;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 0.5rem;
        }

        .kec-detail-head h3 {
            margin: 0;
            font-size: 0.875rem;
            font-weight: 700;
        }

        .kec-detail-head span {
            font-size: 0.72rem;
            opacity: 0.9;
        }

        .kec-close-btn {
            background: rgba(255, 255, 255, 0.18);
            border: none;
            color: #ffffff;
            border-radius: 0.35rem;
            width: 24px;
            height: 24px;
            font-weight: 700;
            cursor: pointer;
            flex-shrink: 0;
        }

        .kec-detail-body {
            padding: 0.75rem 0.85rem;
            overflow-y: auto;
            font-size: 0.76rem;
        }

        .kec-village-list {
            margin: 0.45rem 0 0;
            padding-left: 0;
            list-style: none;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.3rem;
            color: #cbd5e1;
            font-size: 0.71rem;
        }

        .village-btn {
            width: 100%;
            text-align: left;
            background: rgba(15, 23, 42, 0.7);
            border: 1px solid rgba(192, 132, 252, 0.25);
            border-radius: 0.35rem;
            padding: 0.25rem 0.4rem;
            color: #e2e8f0;
            font-size: 0.7rem;
            cursor: pointer;
        }

        .village-btn:hover,
        .village-btn.active {
            background: rgba(192, 132, 252, 0.22);
            border-color: #c084fc;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <aside class="side-panel" aria-label="Panel Statistik Kabupaten Sampang">
        <header class="panel-header">
            <div>
                <h1>Peta Kabupaten Sampang</h1>
                <p class="panel-subtitle">Madura, Jawa Timur • 14 Kecamatan</p>
            </div>
            <div class="header-actions">
                <button
                    type="button"
                    class="toggle-btn"
                    id="resetMapBtn"
                    title="Kembalikan tampilan peta penuh Kabupaten Sampang"
                >
                    Reset
                </button>
                <button
                    type="button"
                    class="toggle-btn"
                    id="togglePanelBtn"
                    aria-expanded="true"
                    aria-controls="panelBody"
                >
                    Tutup
                </button>
            </div>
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
                <details>
                    <summary id="schoolSummary">Daftar 172 SMA &amp; SMK (klik untuk arahkan ke peta)</summary>
                    <div class="school-controls">
                        <input
                            type="search"
                            id="schoolSearch"
                            class="school-search"
                            placeholder="Cari nama sekolah, NPSN, desa, atau kecamatan..."
                            aria-label="Cari sekolah SMA atau SMK"
                        />
                        <div class="filter-row" id="schoolFilters">
                            <button type="button" class="filter-pill active" data-filter="ALL">Semua (172)</button>
                            <button type="button" class="filter-pill" data-filter="SMA">SMA (79)</button>
                            <button type="button" class="filter-pill" data-filter="SMK">SMK (93)</button>
                            <button type="button" class="filter-pill" data-filter="NEGERI">Negeri</button>
                            <button type="button" class="filter-pill" id="toggleAllPinsBtn">Pin Semua di Peta</button>
                        </div>
                    </div>
                    <div class="school-scroll" id="schoolList"></div>
                </details>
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
                <details open>
                    <summary>Daftar 16 Dinas (klik untuk arahkan ke peta)</summary>
                    <div class="dinas-items" id="dinasList"></div>
                </details>
                <details open>
                    <summary>Daftar 8 Sekretariat, Inspektorat &amp; Badan (klik untuk arahkan ke peta)</summary>
                    <div class="dinas-items" id="badanList"></div>
                </details>
                <p class="stat-note">Sumber: Portal Resmi Pemkab Sampang (sampangkab.go.id).</p>
            </section>

            <section class="stat-card" aria-labelledby="stat-cctv">
                <div class="stat-label">
                    <span id="stat-cctv">CCTV Pemkab Sampang</span>
                    <span class="stat-period">8 Titik • 36 Kamera</span>
                </div>
                <div class="stat-value">8 Lokasi Pantau</div>
                <details open>
                    <summary>Daftar 5 CCTV Lantas (klik untuk buka video)</summary>
                    <div class="dinas-items" id="cctvList"></div>
                </details>
                <details open>
                    <summary>Daftar 3 CCTV Area Publik (klik untuk buka video)</summary>
                    <div class="dinas-items" id="cctvPublikList"></div>
                </details>
                <p class="stat-note">Sumber: CCTV Pemkab Sampang (sampangkab.go.id/cctv).</p>
            </section>
        </div>
    </aside>

    <div class="map-top-controls">
        <button type="button" class="map-pill-btn" id="desaToggleBtn">Batas Desa</button>
        <button type="button" class="map-pill-btn" id="basemapToggleBtn">Peta Jalan</button>
    </div>

    <aside class="kec-detail-card" id="kecDetailCard" hidden aria-label="Detail Kecamatan">
        <div class="kec-detail-head">
            <div>
                <h3 id="kecDetailTitle">KECAMATAN</h3>
                <span id="kecDetailCount">0 Desa/Kelurahan</span>
            </div>
            <button type="button" class="kec-close-btn" id="kecCloseBtn" aria-label="Tutup detail kecamatan">&times;</button>
        </div>
        <div class="kec-detail-body">
            <div class="stat-row">
                <span>Penduduk</span>
                <strong id="kecDetailPop">-</strong>
            </div>
            <div class="stat-row" style="margin-top:0.25rem;">
                <span>Kepadatan</span>
                <strong id="kecDetailDensity">-</strong>
            </div>
            <div style="margin-top:0.55rem;padding-top:0.5rem;border-top:1px solid rgba(255,255,255,0.1);font-weight:600;color:#7dd3fc;">
                Daftar Desa / Kelurahan
            </div>
            <ol class="kec-village-list" id="kecVillageList"></ol>
        </div>
    </aside>

    <div class="kec-legend" aria-label="Legenda Kepadatan Penduduk">
        <div class="kec-legend-title">Legenda Kepadatan</div>
        <div class="kec-legend-item"><span class="kec-swatch" style="background:#10b981;"></span>Rendah (&le; 500/km&sup2;)</div>
        <div class="kec-legend-item"><span class="kec-swatch" style="background:#f59e0b;"></span>Sedang (501–1.000/km&sup2;)</div>
        <div class="kec-legend-item"><span class="kec-swatch" style="background:#ef4444;"></span>Tinggi (&gt; 1.000/km&sup2;)</div>
        <div class="kec-legend-item" style="margin-top:0.35rem;padding-top:0.3rem;border-top:1px solid rgba(255,255,255,0.12);"><span class="kec-swatch" style="background:#2563eb;"></span>Kecamatan Terpilih</div>
        <div class="kec-legend-item"><span class="kec-swatch" style="background:#c084fc;"></span>Batas Desa / Kel.</div>
    </div>

    <main id="map" role="region" aria-label="Peta interaktif penuh layar Kabupaten Sampang"></main>

    <script
        src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        crossorigin=""
    ></script>
    <script src="https://cdn.jsdelivr.net/npm/hls.js@1.5.18/dist/hls.min.js" crossorigin=""></script>
    <script src="/sampang-boundary.js"></script>
    <script src="/sampang-kecamatan.js"></script>
    <script src="/sampang-desa.js"></script>
    <script src="/sma-smk-data.js"></script>
    <script src="/cctv-lantas-data.js?v=2"></script>
    <script>
        const DINAS_DATA = [
            {
                name: 'Dinas Pendidikan (DISDIK)',
                address: 'Jl. Jaksa Agung Suprapto No. 77, Tanggumong, Kec. Sampang 69213',
                lat: -7.185633,
                lng: 113.2383987
            },
            {
                name: 'Dinas Kesehatan dan Keluarga Berencana (DINKES KB)',
                address: 'Jl. KH. Wahid Hasyim No. 53, Gn. Sekar, Kec. Sampang 69213',
                lat: -7.1869903,
                lng: 113.2404541
            },
            {
                name: 'Dinas Pekerjaan Umum dan Penataan Ruang (DPUPR)',
                address: 'Jl. Jaksa Agung Suprapto No. 9A, Kec. Sampang',
                lat: -7.1825008,
                lng: 113.2354275
            },
            {
                name: 'Dinas Perhubungan (DISHUB)',
                address: 'Jl. Raya Pliyang No. 1A, Tanggumong, Kec. Sampang',
                lat: -7.1769428,
                lng: 113.2271453
            },
            {
                name: 'Dinas Sosial, Pemberdayaan Perempuan & PA (DINSOS PPPA)',
                address: 'Jl. Rajawali No. 7, Bledanah, Karang Dalem, Kec. Sampang 69216',
                lat: -7.1972856,
                lng: 113.2439994
            },
            {
                name: 'Dinas Koperasi, Perindustrian & Perdagangan (DISKOPINDAG)',
                address: 'Jl. Diponegoro No. 52A, Randar Kumalas, Banyuanyar, Kec. Sampang 69216',
                lat: -7.2117878,
                lng: 113.2633517
            },
            {
                name: 'Dinas Pertanian dan Ketahanan Pangan (DISPERTA KP)',
                address: 'Jl. Jaksa Agung Suprapto No. 59, Gn. Sekar, Kec. Sampang 69216',
                lat: -7.1835956,
                lng: 113.2359626
            },
            {
                name: 'Dinas Lingkungan Hidup (DLH)',
                address: 'Jl. Barisan Indah No. 26, Gn. Sekar, Kec. Sampang 69216',
                lat: -7.1831448,
                lng: 113.2384435
            },
            {
                name: 'Dinas Kependudukan dan Pencatatan Sipil (DISPENDUKCAPIL)',
                address: 'Jl. Kusuma Bangsa No. 17A, Kec. Sampang 69213',
                lat: -7.1821409,
                lng: 113.2374519
            },
            {
                name: 'Dinas Pemberdayaan Masyarakat dan Desa (DPMD)',
                address: 'Kompleks Perkantoran Pemkab, Jl. Jaksa Agung Suprapto No. 51, Sampang',
                lat: -7.1827591,
                lng: 113.2350152
            },
            {
                name: 'Dinas Komunikasi dan Informatika (DISKOMINFO)',
                address: 'Jl. Raya Pliyang No. 20, Tanggumong, Kec. Sampang 69216',
                lat: -7.1773608,
                lng: 113.2271024
            },
            {
                name: 'Dinas Penanaman Modal dan PTSP (DPMPTSP)',
                address: 'Jl. KH. Wahid Hasyim No. 143, Kec. Sampang',
                lat: -7.1902715,
                lng: 113.2464173
            },
            {
                name: 'Dinas Pemuda, Olahraga, Kebudayaan & Pariwisata (DISPORABUDPAR)',
                address: 'Jl. Rajawali No. 8, RT. 04, Karang Dalem, Kec. Sampang',
                lat: -7.199794,
                lng: 113.2417002
            },
            {
                name: 'Dinas Perpustakaan dan Kearsipan (DISPUSIP)',
                address: 'Jl. Merapi, Rw. III, Rong Tengah, Kec. Sampang, Kabupaten Sampang, Jawa Timur 69216',
                lat: -7.1962116,
                lng: 113.2510913
            },
            {
                name: 'Dinas Perikanan (DISKAN)',
                address: 'Jl. Jaksa Agung Suprapto No. 55, Tanggumong, Kec. Sampang 69216',
                lat: -7.1805968,
                lng: 113.2325941
            },
            {
                name: 'Dinas Pemadam Kebakaran dan Penyelamatan (DISDAMKAR)',
                address: 'Jl. Kusuma Bangsa No. 24, Gn. Sekar, Kec. Sampang 69216',
                lat: -7.1814666,
                lng: 113.2375354
            }
        ];

        const BADAN_DATA = [
            {
                name: 'Sekretariat Daerah (SETDA)',
                address: 'Jl. Jamaluddin No. 1A, Gn. Sekar, Kec. Sampang 69213',
                lat: -7.1881434,
                lng: 113.2372156
            },
            {
                name: 'Sekretariat DPRD (SETWAN)',
                address: 'Jl. Wijaya Kusuma No. 1C, Gn. Sekar, Kec. Sampang 69216',
                lat: -7.1877616,
                lng: 113.2397224
            },
            {
                name: 'Inspektorat Daerah',
                address: 'Jl. Rajawali No. 36, Bledanah, Karang Dalem, Kec. Sampang 69216',
                lat: -7.1962858,
                lng: 113.2444877
            },
            {
                name: 'Bappedalitbang',
                address: 'Jl. Jamaluddin No. 1B, Gn. Sekar, Kec. Sampang 69212',
                lat: -7.1870887,
                lng: 113.2374312
            },
            {
                name: 'BPPKAD',
                address: 'Jl. Rajawali No. 4, Bledanah, Karang Dalem, Kec. Sampang 69216',
                lat: -7.1958337,
                lng: 113.2446816
            },
            {
                name: 'BKPSDM',
                address: 'Jl. KH. Wahid Hasyim No. 43, Gn. Sekar, Kec. Sampang 69213',
                lat: -7.1881521,
                lng: 113.2426628
            },
            {
                name: 'Bakesbangpol',
                address: 'Jl. Trunojoyo, Rw. V, Rong Tengah, Kec. Sampang 69216',
                lat: -7.1982326,
                lng: 113.2505854
            },
            {
                name: 'BPBD',
                address: 'Jl. Kusuma Bangsa No. 24, Rw. II, Gn. Sekar, Kec. Sampang 69216',
                lat: -7.1804434,
                lng: 113.2378475
            }
        ];

        const toggleBtn = document.getElementById('togglePanelBtn');
        const panelBody = document.getElementById('panelBody');
        const resetMapBtn = document.getElementById('resetMapBtn');
        const dinasListEl = document.getElementById('dinasList');
        const badanListEl = document.getElementById('badanList');

        function setPanelOpen(open) {
            if (open) {
                panelBody.removeAttribute('hidden');
                toggleBtn.textContent = 'Tutup';
                toggleBtn.setAttribute('aria-expanded', 'true');
            } else {
                panelBody.setAttribute('hidden', '');
                toggleBtn.textContent = 'Detail';
                toggleBtn.setAttribute('aria-expanded', 'false');
            }
        }

        toggleBtn.addEventListener('click', () => {
            setPanelOpen(panelBody.hasAttribute('hidden'));
        });

        const map = L.map('map', {
            zoomControl: false,
            zoomSnap: 0.25,
            zoomDelta: 0.5,
            minZoom: 10,
            maxZoom: 19,
            maxBoundsViscosity: 1.0
        });

        L.control.zoom({ position: 'topright' }).addTo(map);

        const hybridLayer = L.tileLayer('https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
            maxZoom: 19,
            attribution: '&copy; Google Maps | Sumber: CKAN Pemkab Sampang'
        }).addTo(map);

        const osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        });

        let useHybrid = true;
        const basemapToggleBtn = document.getElementById('basemapToggleBtn');
        basemapToggleBtn.addEventListener('click', () => {
            useHybrid = !useHybrid;
            if (useHybrid) {
                map.removeLayer(osmLayer);
                hybridLayer.addTo(map);
                basemapToggleBtn.textContent = 'Peta Jalan';
            } else {
                map.removeLayer(hybridLayer);
                osmLayer.addTo(map);
                basemapToggleBtn.textContent = 'Satelit';
            }
        });

        const boundary = window.SAMPANG_BOUNDARY;
        const sampangLayer = L.geoJSON(boundary, {
            interactive: false,
            style: {
                color: '#38bdf8',
                weight: 2.5,
                opacity: 0.95,
                fillOpacity: 0
            }
        }).addTo(map);

        const kecDetailCard = document.getElementById('kecDetailCard');
        const kecDetailTitle = document.getElementById('kecDetailTitle');
        const kecDetailCount = document.getElementById('kecDetailCount');
        const kecDetailPop = document.getElementById('kecDetailPop');
        const kecDetailDensity = document.getElementById('kecDetailDensity');
        const kecVillageList = document.getElementById('kecVillageList');
        const kecCloseBtn = document.getElementById('kecCloseBtn');
        let selectedKecLayer = null;

        function getDensityColor(kepadatan) {
            if (kepadatan <= 500) return '#10b981';
            if (kepadatan <= 1000) return '#f59e0b';
            return '#ef4444';
        }

        function styleKecamatan(feature) {
            return {
                color: '#ffffff',
                weight: 1.5,
                dashArray: '3',
                opacity: 0.9,
                fillColor: getDensityColor(feature.properties.kepadatan || 0),
                fillOpacity: 0.4
            };
        }

        const kecGeo = window.SAMPANG_KECAMATAN_GEO;
        const desaGeo = window.SAMPANG_DESA_GEO;
        const desaLayer = L.layerGroup().addTo(map);
        const desaToggleBtn = document.getElementById('desaToggleBtn');
        let showAllDesa = false;
        let selectedDesaLayer = null;

        function styleDesa(isSelected) {
            return isSelected
                ? { color: '#ffffff', weight: 2.2, dashArray: '', fillColor: '#a855f7', fillOpacity: 0.55 }
                : { color: '#ffffff', weight: 1.2, dashArray: '3', fillColor: '#c084fc', fillOpacity: 0.28 };
        }

        function renderDesaPolygons(kecNameFilter) {
            desaLayer.clearLayers();
            selectedDesaLayer = null;
            if (!desaGeo) return;

            const normFilter = kecNameFilter ? kecNameFilter.replace(/\s+/g, '') : null;
            const features = normFilter
                ? desaGeo.features.filter((f) => (f.properties.kec || '').replace(/\s+/g, '') === normFilter)
                : desaGeo.features;

            const geoLayer = L.geoJSON({ type: 'FeatureCollection', features }, {
                style: () => styleDesa(false),
                onEachFeature: (feature, layer) => {
                    const p = feature.properties;
                    layer.bindTooltip(
                        `<strong>DESA / KEL. ${p.name}</strong><br>Kec. ${p.kec}`,
                        { sticky: true }
                    );
                    layer.bindPopup(
                        `<strong>Desa / Kel. ${p.name}</strong><br>Kecamatan: ${p.kec}<br>Kabupaten: Sampang<br>Luas Wilayah: ${Number(p.area_m2).toLocaleString('id-ID')} m&sup2;`
                    );

                    layer.on('mouseover', () => {
                        if (selectedDesaLayer !== layer) {
                            layer.setStyle(styleDesa(true));
                        }
                    });
                    layer.on('mouseout', () => {
                        if (selectedDesaLayer !== layer) {
                            geoLayer.resetStyle(layer);
                        }
                    });
                    layer.on('click', (e) => {
                        L.DomEvent.stopPropagation(e);
                        if (selectedDesaLayer) {
                            geoLayer.resetStyle(selectedDesaLayer);
                        }
                        selectedDesaLayer = layer;
                        layer.setStyle(styleDesa(true));

                        const isDesktop = window.innerWidth >= 768;
                        map.fitBounds(layer.getBounds(), {
                            paddingTopLeft: isDesktop ? [395, 24] : [20, 20],
                            paddingBottomRight: [24, 24]
                        });
                        layer.openPopup();
                    });
                }
            }).addTo(desaLayer);
            return geoLayer;
        }

        desaToggleBtn.addEventListener('click', () => {
            showAllDesa = !showAllDesa;
            desaToggleBtn.textContent = showAllDesa ? 'Sembunyikan Desa' : 'Batas Desa';
            if (showAllDesa) {
                renderDesaPolygons(null);
            } else if (selectedKecLayer) {
                renderDesaPolygons(selectedKecLayer.feature.properties.name);
            } else {
                desaLayer.clearLayers();
            }
        });

        const kecLayer = kecGeo ? L.geoJSON(kecGeo, {
            style: styleKecamatan,
            onEachFeature: (feature, layer) => {
                const p = feature.properties;
                layer.bindTooltip(
                    `<strong>KEC. ${p.name}</strong><br>Penduduk: ${Number(p.penduduk).toLocaleString('id-ID')} jiwa`,
                    { sticky: true }
                );

                layer.on('mouseover', () => {
                    if (selectedKecLayer !== layer) {
                        layer.setStyle({ fillColor: '#2563eb', fillOpacity: 0.55, weight: 2 });
                    }
                });

                layer.on('mouseout', () => {
                    if (selectedKecLayer !== layer) {
                        kecLayer.resetStyle(layer);
                    }
                });

                layer.on('click', () => {
                    if (selectedKecLayer) {
                        kecLayer.resetStyle(selectedKecLayer);
                    }
                    selectedKecLayer = layer;
                    layer.setStyle({ fillColor: '#2563eb', fillOpacity: 0.35, weight: 2.5, dashArray: '' });

                    const activeDesaGeoLayer = renderDesaPolygons(p.name);

                    kecDetailTitle.textContent = `KEC. ${p.name}`;
                    kecDetailCount.textContent = `${(p.villages || []).length} Desa / Kelurahan`;
                    kecDetailPop.textContent = `${Number(p.penduduk).toLocaleString('id-ID')} jiwa`;
                    kecDetailDensity.textContent = `${Number(p.kepadatan).toLocaleString('id-ID')} /km²`;
                    kecVillageList.innerHTML = '';
                    (p.villages || []).forEach((v) => {
                        const li = document.createElement('li');
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'village-btn';
                        btn.textContent = v;
                        btn.addEventListener('click', () => {
                            document.querySelectorAll('.village-btn.active').forEach((b) => b.classList.remove('active'));
                            btn.classList.add('active');
                            if (!activeDesaGeoLayer) return;
                            const vNorm = v.toLowerCase().replace(/[^a-z0-9]/g, '');
                            let matched = null;
                            activeDesaGeoLayer.eachLayer((dl) => {
                                const dNorm = (dl.feature.properties.name || '').toLowerCase().replace(/[^a-z0-9]/g, '');
                                if (dNorm === vNorm || dNorm.includes(vNorm) || vNorm.includes(dNorm)) {
                                    matched = dl;
                                }
                            });
                            if (matched) {
                                matched.fire('click');
                            }
                        });
                        li.appendChild(btn);
                        kecVillageList.appendChild(li);
                    });
                    kecDetailCard.removeAttribute('hidden');

                    const isDesktop = window.innerWidth >= 768;
                    map.fitBounds(layer.getBounds(), {
                        paddingTopLeft: isDesktop ? [395, 24] : [20, 20],
                        paddingBottomRight: [24, 24]
                    });
                });
            }
        }).addTo(map) : null;

        kecCloseBtn.addEventListener('click', () => {
            kecDetailCard.setAttribute('hidden', '');
            if (selectedKecLayer && kecLayer) {
                kecLayer.resetStyle(selectedKecLayer);
                selectedKecLayer = null;
            }
            if (showAllDesa) {
                renderDesaPolygons(null);
            } else {
                desaLayer.clearLayers();
            }
            fitSampangView();
        });

        // Focus initial zoom tightly on mainland Kabupaten Sampang
        const mainlandBounds = L.geoJSON({
            type: 'Feature',
            geometry: {
                type: 'Polygon',
                coordinates: boundary.geometry.coordinates[0]
            }
        }).getBounds();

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

        const fullBounds = sampangLayer.getBounds();
        map.setMaxBounds(fullBounds.pad(0.08));

        function fitSampangView() {
            const isDesktop = window.innerWidth >= 768;
            map.fitBounds(mainlandBounds, {
                paddingTopLeft: isDesktop ? [395, 14] : [14, 14],
                paddingBottomRight: [14, 14]
            });
        }

        fitSampangView();

        const activeMarker = L.marker([-7.1872, 113.2394])
            .addTo(map)
            .bindPopup('<strong>Kabupaten Sampang</strong><br>Madura, Jawa Timur')
            .openPopup();

        resetMapBtn.addEventListener('click', () => {
            document.querySelectorAll('.dinas-btn.active').forEach((el) => el.classList.remove('active'));
            activeMarker
                .setLatLng([-7.1872, 113.2394])
                .bindPopup('<strong>Kabupaten Sampang</strong><br>Madura, Jawa Timur')
                .openPopup();
            fitSampangView();
        });

        function renderOpdList(items, containerEl) {
            items.forEach((item, index) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'dinas-btn';
                btn.innerHTML = `<span class="dinas-name">${index + 1}. ${item.name}</span><span class="dinas-addr">${item.address}</span>`;

                btn.addEventListener('click', () => {
                    document.querySelectorAll('.dinas-btn.active').forEach((el) => el.classList.remove('active'));
                    btn.classList.add('active');

                    if (window.innerWidth < 768) {
                        setPanelOpen(false);
                    }

                    const gmapsUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(item.name + ', ' + item.address + ', Jawa Timur')}`;
                    activeMarker
                        .setLatLng([item.lat, item.lng])
                        .bindPopup(`<strong>${item.name}</strong><br>${item.address}<br><a href="${gmapsUrl}" target="_blank" rel="noopener noreferrer" style="color:#0284c7;font-weight:600;display:inline-block;margin-top:4px;">Buka di Google Maps &rarr;</a>`)
                        .openPopup();

                    map.flyTo([item.lat, item.lng], 16, { duration: 0.85 });
                });

                containerEl.appendChild(btn);
            });
        }

        renderOpdList(DINAS_DATA, dinasListEl);
        renderOpdList(BADAN_DATA, badanListEl);

        const SCHOOLS = window.SMA_SMK_DATA || [];
        const schoolListEl = document.getElementById('schoolList');
        const schoolSearchEl = document.getElementById('schoolSearch');
        const toggleAllPinsBtn = document.getElementById('toggleAllPinsBtn');
        const schoolPinLayer = L.layerGroup().addTo(map);
        let currentSchoolFilter = 'ALL';
        let showAllSchoolPins = false;

        function buildSchoolPopup(school) {
            const fullAddr = `${school.address}, ${school.village}, ${school.kecamatan}`;
            const gmapsUrl = `https://www.google.com/maps/search/?api=1&query=${encodeURIComponent(school.name + ', ' + fullAddr + ', Kabupaten Sampang, Jawa Timur')}`;
            return `<strong>${school.name}</strong><br>${school.bentuk} ${school.status} • NPSN ${school.npsn}<br>${fullAddr}<br><a href="${gmapsUrl}" target="_blank" rel="noopener noreferrer" style="color:#0284c7;font-weight:600;display:inline-block;margin-top:4px;">Buka di Google Maps &rarr;</a>`;
        }

        function getFilteredSchools() {
            const q = schoolSearchEl.value.trim().toLowerCase();
            return SCHOOLS.filter((s) => {
                if (currentSchoolFilter === 'SMA' && s.bentuk !== 'SMA') return false;
                if (currentSchoolFilter === 'SMK' && s.bentuk !== 'SMK') return false;
                if (currentSchoolFilter === 'NEGERI' && s.status !== 'NEGERI') return false;
                if (!q) return true;
                return (
                    s.name.toLowerCase().includes(q) ||
                    s.npsn.includes(q) ||
                    s.village.toLowerCase().includes(q) ||
                    s.kecamatan.toLowerCase().includes(q) ||
                    s.address.toLowerCase().includes(q)
                );
            });
        }

        function renderSchoolPins(items) {
            schoolPinLayer.clearLayers();
            if (!showAllSchoolPins) return;
            items.forEach((school) => {
                const isSmk = school.bentuk === 'SMK';
                L.circleMarker([school.lat, school.lng], {
                    radius: 6,
                    color: isSmk ? '#10b981' : '#38bdf8',
                    weight: 1.5,
                    fillColor: isSmk ? '#34d399' : '#7dd3fc',
                    fillOpacity: 0.85
                })
                    .bindPopup(buildSchoolPopup(school))
                    .addTo(schoolPinLayer);
            });
        }

        function renderSchools() {
            const filtered = getFilteredSchools();
            schoolListEl.innerHTML = '';

            if (filtered.length === 0) {
                schoolListEl.innerHTML = '<p class="stat-note">Tidak ada sekolah yang cocok dengan pencarian.</p>';
                renderSchoolPins(filtered);
                return;
            }

            filtered.forEach((school, index) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'dinas-btn';
                const badgeClass = school.bentuk === 'SMK' ? 'school-meta smk' : 'school-meta';
                btn.innerHTML = `<span class="dinas-name">${index + 1}. ${school.name}<span class="${badgeClass}">${school.bentuk} ${school.status}</span></span><span class="dinas-addr">${school.address}, ${school.village}, ${school.kecamatan} (NPSN: ${school.npsn})</span>`;

                btn.addEventListener('click', () => {
                    document.querySelectorAll('.dinas-btn.active').forEach((el) => el.classList.remove('active'));
                    btn.classList.add('active');

                    if (window.innerWidth < 768) {
                        setPanelOpen(false);
                    }

                    activeMarker
                        .setLatLng([school.lat, school.lng])
                        .bindPopup(buildSchoolPopup(school))
                        .openPopup();

                    map.flyTo([school.lat, school.lng], 15, { duration: 0.85 });
                });

                schoolListEl.appendChild(btn);
            });

            renderSchoolPins(filtered);
        }

        document.querySelectorAll('#schoolFilters .filter-pill[data-filter]').forEach((pill) => {
            pill.addEventListener('click', () => {
                document.querySelectorAll('#schoolFilters .filter-pill[data-filter]').forEach((p) => p.classList.remove('active'));
                pill.classList.add('active');
                currentSchoolFilter = pill.dataset.filter;
                renderSchools();
            });
        });

        toggleAllPinsBtn.addEventListener('click', () => {
            showAllSchoolPins = !showAllSchoolPins;
            toggleAllPinsBtn.classList.toggle('active', showAllSchoolPins);
            toggleAllPinsBtn.textContent = showAllSchoolPins ? 'Sembunyikan Pin' : 'Pin Semua di Peta';
            renderSchoolPins(getFilteredSchools());
        });

        schoolSearchEl.addEventListener('input', renderSchools);
        renderSchools();

        const CCTV_LOCATIONS = window.CCTV_LANTAS_DATA || [];
        const cctvListEl = document.getElementById('cctvList');
        const cctvPublikListEl = document.getElementById('cctvPublikList');
        let activeHls = null;

        function destroyActiveHls() {
            if (activeHls) {
                activeHls.destroy();
                activeHls = null;
            }
        }

        map.on('popupclose', destroyActiveHls);

        function playCctvStream(streamUrl, videoEl, statusEl) {
            destroyActiveHls();
            statusEl.className = 'cctv-status';
            statusEl.textContent = 'Menghubungkan...';

            if (window.Hls && Hls.isSupported()) {
                activeHls = new Hls({ enableWorker: true, lowLatencyMode: false });
                activeHls.loadSource(streamUrl);
                activeHls.attachMedia(videoEl);
                activeHls.on(Hls.Events.MANIFEST_PARSED, () => {
                    statusEl.className = 'cctv-status live';
                    statusEl.textContent = 'LIVE';
                    videoEl.play().catch(() => {});
                });
                activeHls.on(Hls.Events.ERROR, (_evt, data) => {
                    if (data.fatal) {
                        statusEl.className = 'cctv-status error';
                        statusEl.textContent = 'Offline';
                    }
                });
            } else if (videoEl.canPlayType('application/vnd.apple.mpegurl')) {
                videoEl.src = streamUrl;
                videoEl.addEventListener('loadedmetadata', () => {
                    statusEl.className = 'cctv-status live';
                    statusEl.textContent = 'LIVE';
                    videoEl.play().catch(() => {});
                }, { once: true });
            } else {
                statusEl.className = 'cctv-status error';
                statusEl.textContent = 'Tidak didukung';
            }
        }

        function createCctvPopupNode(cctv) {
            const wrap = document.createElement('div');
            wrap.className = 'cctv-popup';

            const head = document.createElement('div');
            head.className = 'cctv-popup-head';
            head.innerHTML = `<span class="cctv-popup-title">CCTV ${cctv.name}</span>`;
            const statusEl = document.createElement('span');
            statusEl.className = 'cctv-status';
            statusEl.textContent = 'Menghubungkan...';
            head.appendChild(statusEl);

            const locEl = document.createElement('div');
            locEl.className = 'cctv-popup-loc';
            locEl.textContent = cctv.location;

            const camsEl = document.createElement('div');
            camsEl.className = 'cctv-cams';

            const videoEl = document.createElement('video');
            videoEl.className = 'cctv-video';
            videoEl.playsInline = true;
            videoEl.muted = true;
            videoEl.controls = true;
            videoEl.autoplay = true;

            cctv.cameras.forEach((cam, idx) => {
                const camBtn = document.createElement('button');
                camBtn.type = 'button';
                camBtn.className = idx === 0 ? 'cctv-cam-btn active' : 'cctv-cam-btn';
                camBtn.textContent = cam.label;
                camBtn.addEventListener('click', () => {
                    camsEl.querySelectorAll('.cctv-cam-btn').forEach((b) => b.classList.remove('active'));
                    camBtn.classList.add('active');
                    playCctvStream(cam.url, videoEl, statusEl);
                });
                camsEl.appendChild(camBtn);
            });

            wrap.appendChild(head);
            wrap.appendChild(locEl);
            wrap.appendChild(camsEl);
            wrap.appendChild(videoEl);

            if (cctv.cameras.length > 0) {
                setTimeout(() => playCctvStream(cctv.cameras[0].url, videoEl, statusEl), 50);
            }

            return wrap;
        }

        function createCctvIcon(isPublik) {
            const cls = isPublik ? 'cctv-marker-icon publik' : 'cctv-marker-icon';
            return L.divIcon({
                className: '',
                iconSize: [32, 32],
                iconAnchor: [16, 16],
                popupAnchor: [0, -16],
                html: `<div class="${cls}" title="Klik untuk melihat video CCTV"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M16.5 10.5V6.75a2.25 2.25 0 0 0-2.25-2.25H4.5A2.25 2.25 0 0 0 2.25 6.75v10.5A2.25 2.25 0 0 0 4.5 19.5h9.75a2.25 2.25 0 0 0 2.25-2.25v-3.75l5.25 3.375V7.125L16.5 10.5Z"/></svg></div>`
            });
        }

        const cctvLantasIcon = createCctvIcon(false);
        const cctvPublikIcon = createCctvIcon(true);
        let lantasIdx = 0;
        let publikIdx = 0;

        CCTV_LOCATIONS.forEach((cctv) => {
            const isPublik = cctv.category === 'Area Publik';
            const marker = L.marker([cctv.lat, cctv.lng], {
                icon: isPublik ? cctvPublikIcon : cctvLantasIcon
            }).addTo(map);
            marker.bindPopup(() => createCctvPopupNode(cctv), { maxWidth: 340, minWidth: 300 });

            const num = isPublik ? ++publikIdx : ++lantasIdx;
            const badgeCls = isPublik ? 'school-meta' : 'school-meta smk';
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'dinas-btn';
            btn.innerHTML = `<span class="dinas-name">${num}. CCTV ${cctv.name} <span class="${badgeCls}">${cctv.cameras.length} Kamera</span></span><span class="dinas-addr">${cctv.location}</span>`;

            btn.addEventListener('click', () => {
                document.querySelectorAll('.dinas-btn.active').forEach((el) => el.classList.remove('active'));
                btn.classList.add('active');

                if (window.innerWidth < 768) {
                    setPanelOpen(false);
                }

                map.flyTo([cctv.lat, cctv.lng], 16, { duration: 0.85 });
                marker.openPopup();
            });

            (isPublik ? cctvPublikListEl : cctvListEl).appendChild(btn);
        });
    </script>
</body>
</html>
