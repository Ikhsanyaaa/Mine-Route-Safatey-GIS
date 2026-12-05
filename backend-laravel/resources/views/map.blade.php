<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MineRoute Safety GIS — Satelit, Heatmap Elevasi &amp; Analisis Jurang</title>

    <!-- MapLibre GL JS CSS v5.24.1 via CDN unpkg -->
    <link
        href="https://unpkg.com/maplibre-gl@5.24.1/dist/maplibre-gl.css"
        rel="stylesheet"
    />

    <style>
        :root {
            --bg-panel: rgba(15, 23, 42, 0.9);
            --bg-card: rgba(30, 41, 59, 0.9);
            --bg-input: rgba(15, 23, 42, 0.92);
            --border-color: rgba(148, 163, 184, 0.28);
            --text-main: #f8fafc;
            --text-sub: #cbd5e1;
            --primary: #3b82f6;
            --primary-dark: #2563eb;
            --danger: #ef4444;
            --warning: #f97316;
            --success: #22c55e;
            --purple: #a855f7;
            --shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background: #020617;
            color: var(--text-main);
        }

        #map {
            position: absolute;
            inset: 0;
            width: 100vw;
            height: 100vh;
        }

        /* Toolbar mengambang di bagian atas */
        .top-toolbar {
            position: fixed;
            top: 10px;
            left: 10px;
            right: 52px;
            z-index: 1000;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            flex-wrap: wrap;
            background: var(--bg-panel);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            padding: 8px 12px;
            box-shadow: var(--shadow);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .brand-badge {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: linear-gradient(135deg, #2563eb, #06b6d4);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 13px;
            flex-shrink: 0;
        }

        .brand-title {
            font-size: 14px;
            font-weight: 700;
            line-height: 1.2;
        }

        .brand-subtitle {
            font-size: 10.5px;
            color: var(--text-sub);
        }

        .toolbar-actions {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-wrap: wrap;
        }

        .btn,
        .basemap-select {
            border: 1px solid var(--border-color);
            background: var(--bg-card);
            color: var(--text-main);
            border-radius: 8px;
            padding: 6px 9px;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: all 0.15s ease;
        }

        .btn:hover {
            background: rgba(51, 65, 85, 0.95);
        }

        .btn-primary {
            background: var(--primary);
            border-color: var(--primary);
            color: #ffffff;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        .btn-warning {
            background: var(--warning);
            border-color: var(--warning);
            color: #ffffff;
        }

        .btn-warning:hover {
            background: #ea580c;
        }

        .btn-success {
            background: var(--success);
            border-color: var(--success);
            color: #052e16;
        }

        .btn-success:hover {
            background: #16a34a;
            color: #ffffff;
        }

        .btn-purple {
            background: #7e22ce;
            border-color: #a855f7;
            color: #ffffff;
        }

        .btn-purple:hover {
            background: #6b21a8;
        }

        .btn-danger-outline {
            color: #fca5a5;
            border-color: rgba(239, 68, 68, 0.45);
            background: rgba(127, 29, 29, 0.35);
        }

        .btn-danger-outline:hover {
            background: rgba(185, 28, 28, 0.55);
        }

        .btn-sm {
            padding: 4px 7px;
            font-size: 11px;
            border-radius: 6px;
        }

        .btn.active {
            outline: 2px solid #38bdf8;
            outline-offset: 1px;
        }

        /* Sidebar kontrol kiri */
        .sidebar {
            position: fixed;
            top: 72px;
            left: 10px;
            bottom: 44px;
            width: 345px;
            max-width: calc(100vw - 20px);
            z-index: 999;
            background: var(--bg-panel);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            overflow: hidden;
            transition: transform 0.22s ease, opacity 0.22s ease;
        }

        .sidebar.collapsed {
            transform: translateX(calc(-100% - 24px));
            opacity: 0;
            pointer-events: none;
        }

        .sidebar-scroll {
            overflow-y: auto;
            padding: 12px;
            display: flex;
            flex-direction: column;
            gap: 11px;
            flex: 1;
        }

        .section-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 10px;
            padding: 10px;
        }

        .section-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #93c5fd;
            margin: 0 0 8px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
        }

        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 7px;
        }

        .kpi-box {
            background: var(--bg-input);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 7px 9px;
        }

        .kpi-value {
            font-size: 15.5px;
            font-weight: 800;
        }

        .kpi-label {
            font-size: 10.5px;
            color: var(--text-sub);
        }

        .input,
        .select,
        .textarea {
            width: 100%;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 6px 9px;
            font-size: 12px;
            font-family: inherit;
            background: var(--bg-input);
            color: var(--text-main);
        }

        .textarea {
            resize: vertical;
            min-height: 54px;
        }

        .form-group {
            margin-bottom: 8px;
        }

        .form-label {
            display: block;
            font-size: 11px;
            font-weight: 600;
            color: var(--text-sub);
            margin-bottom: 3px;
        }

        .filter-list {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .filter-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11.5px;
            cursor: pointer;
        }

        .filter-left {
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .count-pill {
            background: rgba(148, 163, 184, 0.2);
            color: #e2e8f0;
            font-size: 10.5px;
            font-weight: 700;
            padding: 1px 7px;
            border-radius: 999px;
        }

        /* Kartu jalur */
        .route-card {
            background: var(--bg-input);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 9px;
            margin-bottom: 8px;
        }

        .route-card:last-child {
            margin-bottom: 0;
        }

        .route-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 6px;
        }

        .route-name {
            font-size: 12.5px;
            font-weight: 700;
            cursor: pointer;
            color: #60a5fa;
        }

        .route-name:hover {
            text-decoration: underline;
        }

        .route-meta {
            font-size: 10.5px;
            color: var(--text-sub);
            margin-top: 2px;
        }

        .route-analysis-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 4px;
            margin-top: 6px;
        }

        .mini-badge {
            font-size: 10px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 5px;
            background: rgba(148, 163, 184, 0.16);
            color: #e2e8f0;
        }

        .hazard-mini-list {
            margin-top: 7px;
            padding-top: 6px;
            border-top: 1px dashed var(--border-color);
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .hazard-mini-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            font-size: 11px;
            padding: 4px 6px;
            border-radius: 6px;
            background: rgba(30, 41, 59, 0.65);
            cursor: pointer;
        }

        .hazard-mini-item:hover {
            background: rgba(59, 130, 246, 0.22);
        }

        .status-badge {
            font-size: 10px;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 999px;
            white-space: nowrap;
        }

        .status-pending {
            background: rgba(239, 68, 68, 0.25);
            color: #fca5a5;
        }

        .status-in_progress {
            background: rgba(234, 179, 8, 0.25);
            color: #fde047;
        }

        .status-resolved {
            background: rgba(34, 197, 94, 0.25);
            color: #86efac;
        }

        /* Grafik Profil Elevasi & Risiko Jurang */
        .profile-panel {
            position: fixed;
            bottom: 12px;
            left: 368px;
            right: 325px;
            z-index: 998;
            background: var(--bg-panel);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: var(--shadow);
            padding: 9px 12px;
            display: none;
        }

        .profile-panel.visible {
            display: block;
        }

        .profile-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 11.5px;
            font-weight: 700;
            margin-bottom: 4px;
            color: #93c5fd;
        }

        #profile-svg {
            width: 100%;
            height: 82px;
            display: block;
        }

        /* Panel Legenda Lengkap di pojok kanan bawah */
        .legend-panel {
            position: fixed;
            bottom: 12px;
            right: 10px;
            z-index: 1000;
            background: var(--bg-panel);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-color);
            border-radius: 12px;
            box-shadow: var(--shadow);
            width: 305px;
            max-width: calc(100vw - 20px);
            font-size: 11.5px;
            overflow: hidden;
        }

        .legend-header {
            padding: 8px 12px;
            background: rgba(30, 41, 59, 0.92);
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-weight: 700;
            font-size: 12px;
        }

        .legend-body {
            padding: 10px 12px;
            display: flex;
            flex-direction: column;
            gap: 9px;
            max-height: 58vh;
            overflow-y: auto;
        }

        .legend-panel.collapsed .legend-body {
            display: none;
        }

        .legend-group-title {
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #93c5fd;
            margin-bottom: 4px;
        }

        .legend-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
        }

        .legend-row:last-child {
            margin-bottom: 0;
        }

        .legend-desc {
            font-size: 10.5px;
            color: var(--text-sub);
            display: block;
        }

        .elev-gradient-bar {
            height: 10px;
            border-radius: 999px;
            background: linear-gradient(90deg, #1d4ed8 0%, #06b6d4 25%, #22c55e 50%, #eab308 75%, #ef4444 100%);
            border: 1px solid rgba(255, 255, 255, 0.25);
            margin-bottom: 3px;
        }

        .elev-scale-labels {
            display: flex;
            justify-content: space-between;
            font-size: 10px;
            color: var(--text-sub);
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
        }

        .risk-bar-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 4px;
            margin-top: 3px;
        }

        .risk-chip {
            text-align: center;
            font-size: 9.5px;
            font-weight: 700;
            padding: 3px 2px;
            border-radius: 4px;
            color: #0f172a;
        }

        .sym-dot {
            width: 13px;
            height: 13px;
            border-radius: 50%;
            border: 2px solid #ffffff;
            flex-shrink: 0;
        }

        .sym-line-draft {
            width: 20px;
            height: 0;
            border-top: 3px dashed #4ade80;
            flex-shrink: 0;
        }

        .coord-bar {
            position: fixed;
            bottom: 10px;
            left: 10px;
            z-index: 998;
            background: var(--bg-panel);
            border: 1px solid var(--border-color);
            color: var(--text-main);
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: 11px;
            padding: 5px 9px;
            border-radius: 7px;
            pointer-events: none;
        }

        .mode-banner {
            position: fixed;
            top: 66px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1001;
            background: #1d4ed8;
            color: #ffffff;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            box-shadow: var(--shadow);
            display: none;
        }

        .mode-banner.visible {
            display: block;
        }

        .toast {
            position: fixed;
            top: 72px;
            right: 60px;
            z-index: 1100;
            background: #0f172a;
            border: 1px solid var(--border-color);
            color: #ffffff;
            padding: 9px 14px;
            border-radius: 9px;
            font-size: 12px;
            font-weight: 600;
            opacity: 0;
            pointer-events: none;
            transition: all 0.2s ease;
            box-shadow: var(--shadow);
        }

        .toast.show {
            opacity: 1;
        }

        .toast.error {
            background: #991b1b;
        }

        .maplibregl-popup-content {
            background: #0f172a;
            color: #f8fafc;
            border: 1px solid rgba(148, 163, 184, 0.35);
            border-radius: 10px;
            padding: 11px;
            box-shadow: var(--shadow);
        }

        .maplibregl-popup-tip {
            border-top-color: #0f172a !important;
            border-bottom-color: #0f172a !important;
        }

        .maplibregl-popup-close-button {
            color: #cbd5e1;
            font-size: 16px;
            padding: 4px 7px;
        }

        .maplibregl-ctrl-top-right {
            top: 66px;
        }

        .maplibregl-ctrl-bottom-left {
            bottom: 40px;
            left: 10px;
        }

        .popup-actions {
            display: flex;
            gap: 5px;
            flex-wrap: wrap;
            margin-top: 7px;
        }

        .empty-state {
            text-align: center;
            padding: 10px 6px;
            color: var(--text-sub);
            font-size: 11.5px;
        }

        @media (max-width: 1024px) {
            .profile-panel {
                display: none !important;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                top: 118px;
                width: calc(100vw - 20px);
            }
            .legend-panel {
                width: 250px;
                bottom: 42px;
            }
        }
    </style>
</head>
<body>
    <!-- Peta Satelit & Heatmap 3D -->
    <div id="map"></div>

    <!-- Toolbar atas -->
    <header class="top-toolbar">
        <div class="brand">
            <div class="brand-badge">GIS</div>
            <div>
                <div class="brand-title">MineRoute Safety GIS</div>
                <div class="brand-subtitle">Digitasi Jalan Citra Satelit, Heatmap Elevasi &amp; Deteksi Jurang</div>
            </div>
        </div>
        <div class="toolbar-actions">
            <button type="button" class="btn" id="btn-toggle-sidebar">Panel Data</button>
            <select id="select-basemap" class="basemap-select" title="Pilih Lapisan Citra Peta">
                <option value="google_sat">Google Satelit Murni (Zoom 21)</option>
                <option value="google_hybrid">Google Satelit + Label</option>
                <option value="esri_sat">Esri World Imagery</option>
                <option value="topo">Topografi &amp; Kontur</option>
                <option value="osm">Peta Jalan (OSM)</option>
            </select>
            <button type="button" class="btn active" id="btn-toggle-elev-heat">Heatmap Ketinggian: ON</button>
            <button type="button" class="btn active" id="btn-toggle-risk-heat">Heatmap Bahaya Jalan: ON</button>
            <button type="button" class="btn" id="btn-toggle-3d">Mode 3D: OFF</button>
            <button type="button" class="btn btn-primary" id="btn-mode-route">+ Digitasi Jalan</button>
            <button type="button" class="btn btn-warning" id="btn-mode-hazard">+ Lapor Bahaya</button>
            <button type="button" class="btn btn-purple" id="btn-test-coord">Uji Coba (-2.00957, 116.00603)</button>
        </div>
    </header>

    <div class="mode-banner" id="mode-banner"></div>

    <!-- Sidebar Kiri -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-scroll">
            <!-- Form Digitasi Jalan dari Citra Satelit -->
            <section class="section-card" id="panel-draw-route" style="display: none;">
                <div class="section-title">
                    <span>Digitasi Jalan dari Citra Satelit</span>
                    <button type="button" class="btn btn-sm" id="btn-cancel-route">Batal</button>
                </div>
                <p style="font-size: 11px; color: var(--text-sub); margin: 0 0 8px 0;">
                    Zoom ke jalan tambang pada citra Google Satelit, lalu klik berurutan mengikuti badan jalan.
                </p>
                <p style="font-size: 11px; color: var(--text-sub); margin: 0 0 8px 0;">
                    Saat digitasi, peta dikunci ke citra satelit murni dan overlay disembunyikan. Titik jalan tetap dipilih manual; deteksi otomatis dari piksel citra belum tersedia.
                </p>
                <div class="form-group">
                    <label class="form-label" for="input-route-name">Nama Jalur Angkut</label>
                    <input type="text" id="input-route-name" class="input" placeholder="Contoh: Haul Road Pit Selatan">
                </div>
                <div style="font-size: 11px; margin-bottom: 8px; line-height: 1.5;">
                    Titik: <strong id="draft-point-count">0</strong> |
                    Panjang: <strong id="draft-distance">0 m</strong><br>
                    Elevasi Titik Terakhir: <strong id="draft-last-elev">-</strong>
                </div>
                <label class="filter-item" style="margin-bottom: 8px;">
                    <span class="filter-left">
                        <input type="checkbox" id="chk-auto-detect-save" checked>
                        Otomatis simpan titik bahaya terdeteksi (tikungan/lereng/jurang)
                    </span>
                </label>
                <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                    <button type="button" class="btn btn-sm" id="btn-undo-route">Undo</button>
                    <button type="button" class="btn btn-sm" id="btn-clear-route">Reset</button>
                    <button type="button" class="btn btn-sm btn-success" id="btn-save-route">Simpan &amp; Analisis</button>
                </div>
            </section>

            <!-- Form Lapor Titik Bahaya -->
            <section class="section-card" id="panel-add-hazard" style="display: none;">
                <div class="section-title">
                    <span>Lapor Titik Bahaya Baru</span>
                    <button type="button" class="btn btn-sm" id="btn-cancel-hazard">Batal</button>
                </div>
                <p style="font-size: 11px; color: var(--text-sub); margin: 0 0 8px 0;">
                    Klik titik lokasi bahaya pada peta satelit.
                </p>
                <div class="form-group">
                    <label class="form-label">Koordinat Terpilih [Lng, Lat]</label>
                    <input type="text" id="input-hazard-coords" class="input" readonly placeholder="Klik peta...">
                </div>
                <div class="form-group">
                    <label class="form-label" for="input-hazard-route">Jalur Angkut Terkait</label>
                    <select id="input-hazard-route" class="select"></select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="input-hazard-type">Jenis Bahaya</label>
                    <select id="input-hazard-type" class="select">
                        <option value="blind_curve">Tikungan Buta / Tajam (Merah)</option>
                        <option value="slope">Tanjakan / Turunan Curam (Oranye)</option>
                        <option value="cliff">Tepi Jurang / Beda Tinggi Ekstrem (Ungu)</option>
                        <option value="flooding">Genangan Air (Biru)</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="input-hazard-desc">Deskripsi Kondisi</label>
                    <textarea id="input-hazard-desc" class="textarea" placeholder="Jelaskan kondisi bahaya..."></textarea>
                </div>
                <div class="form-group">
                    <label class="form-label" for="input-hazard-photo">URL Foto (Opsional)</label>
                    <input type="url" id="input-hazard-photo" class="input" placeholder="https://...">
                </div>
                <button type="button" class="btn btn-sm btn-success" id="btn-save-hazard" style="width: 100%; justify-content: center;">
                    Simpan Titik Bahaya
                </button>
            </section>

            <!-- Ringkasan Keselamatan -->
            <section class="section-card">
                <div class="section-title">
                    <span>Ringkasan Keselamatan</span>
                    <button type="button" class="btn btn-sm" id="btn-recalibrate-elev" title="Kalibrasi skala warna ketinggian dengan area peta saat ini">Kalibrasi Elevasi</button>
                </div>
                <div class="kpi-grid">
                    <div class="kpi-box">
                        <div class="kpi-value" id="kpi-routes">0</div>
                        <div class="kpi-label">Jalur Angkut</div>
                    </div>
                    <div class="kpi-box">
                        <div class="kpi-value" id="kpi-length">0 km</div>
                        <div class="kpi-label">Total Panjang</div>
                    </div>
                    <div class="kpi-box">
                        <div class="kpi-value" id="kpi-active-hazards" style="color: #f87171;">0</div>
                        <div class="kpi-label">Bahaya Tersimpan</div>
                    </div>
                    <div class="kpi-box">
                        <div class="kpi-value" id="kpi-cliff-segments" style="color: #c084fc;">0</div>
                        <div class="kpi-label">Titik Risiko Jurang</div>
                    </div>
                </div>
            </section>

            <!-- Filter & Pencarian -->
            <section class="section-card">
                <div class="section-title"><span>Filter &amp; Pencarian</span></div>
                <div class="form-group">
                    <input type="search" id="input-search" class="input" placeholder="Cari nama jalur atau deskripsi bahaya...">
                </div>
                <div class="filter-list" style="margin-bottom: 8px;">
                    <label class="filter-item">
                        <span class="filter-left">
                            <input type="checkbox" class="filter-type" value="blind_curve" checked>
                            <span class="sym-dot" style="width: 11px; height: 11px; background: #dc2626;"></span>
                            Tikungan Buta / Tajam
                        </span>
                        <span class="count-pill" id="count-type-blind_curve">0</span>
                    </label>
                    <label class="filter-item">
                        <span class="filter-left">
                            <input type="checkbox" class="filter-type" value="slope" checked>
                            <span class="sym-dot" style="width: 11px; height: 11px; background: #f97316;"></span>
                            Tanjakan Curam
                        </span>
                        <span class="count-pill" id="count-type-slope">0</span>
                    </label>
                    <label class="filter-item">
                        <span class="filter-left">
                            <input type="checkbox" class="filter-type" value="cliff" checked>
                            <span class="sym-dot" style="width: 11px; height: 11px; background: #a855f7;"></span>
                            Tepi Jurang
                        </span>
                        <span class="count-pill" id="count-type-cliff">0</span>
                    </label>
                    <label class="filter-item">
                        <span class="filter-left">
                            <input type="checkbox" class="filter-type" value="flooding" checked>
                            <span class="sym-dot" style="width: 11px; height: 11px; background: #2563eb;"></span>
                            Genangan Air
                        </span>
                        <span class="count-pill" id="count-type-flooding">0</span>
                    </label>
                </div>
                <div class="filter-list" style="padding-top: 7px; border-top: 1px dashed var(--border-color);">
                    <label class="filter-item">
                        <span class="filter-left"><input type="checkbox" class="filter-status" value="pending" checked> Status: Menunggu</span>
                        <span class="count-pill" id="count-status-pending">0</span>
                    </label>
                    <label class="filter-item">
                        <span class="filter-left"><input type="checkbox" class="filter-status" value="in_progress" checked> Status: Ditangani</span>
                        <span class="count-pill" id="count-status-in_progress">0</span>
                    </label>
                    <label class="filter-item">
                        <span class="filter-left"><input type="checkbox" class="filter-status" value="resolved" checked> Status: Selesai</span>
                        <span class="count-pill" id="count-status-resolved">0</span>
                    </label>
                </div>
            </section>

            <!-- Daftar Jalur & Analisis -->
            <section class="section-card">
                <div class="section-title">
                    <span>Daftar Jalur &amp; Analisis Medan</span>
                    <button type="button" class="btn btn-sm" id="btn-fit-all">Fit Semua</button>
                </div>
                <div id="route-list-container"></div>
            </section>
        </div>
    </aside>

    <!-- Panel Grafik Profil Elevasi & Risiko Jurang -->
    <section class="profile-panel" id="profile-panel">
        <div class="profile-header">
            <span id="profile-title">Profil Elevasi Jalan &amp; Risiko Jurang</span>
            <button type="button" class="btn btn-sm" id="btn-close-profile">&times;</button>
        </div>
        <svg id="profile-svg" viewBox="0 0 600 90" preserveAspectRatio="none"></svg>
    </section>

    <!-- Panel Legenda Lengkap -->
    <section class="legend-panel" id="legend-panel" aria-label="Legenda Peta Lengkap">
        <div class="legend-header">
            <span>Legenda Peta &amp; Analisis Bahaya</span>
            <button type="button" class="btn btn-sm" id="btn-toggle-legend" title="Lipat / Buka Legenda">−</button>
        </div>
        <div class="legend-body">
            <div>
                <div class="legend-group-title">1. Heatmap Ketinggian (DEM Terrarium)</div>
                <div class="elev-gradient-bar"></div>
                <div class="elev-scale-labels">
                    <span id="legend-elev-min">Rendah (0 m)</span>
                    <span id="legend-elev-mid">Sedang</span>
                    <span id="legend-elev-max">Tinggi (200 m)</span>
                </div>
                <span class="legend-desc">Area biru = lembah/jurang rendah; merah = tebing/puncak tinggi.</span>
            </div>

            <div>
                <div class="legend-group-title">2. Tingkat Bahaya Jalan (Tikungan + Slope + Jurang)</div>
                <div class="risk-bar-grid">
                    <div class="risk-chip" style="background: #22c55e;">Aman &lt;30</div>
                    <div class="risk-chip" style="background: #eab308;">Waspada 30-54</div>
                    <div class="risk-chip" style="background: #f97316;">Tinggi 55-74</div>
                    <div class="risk-chip" style="background: #ef4444; color: #fff;">Kritis &ge;75</div>
                </div>
                <div class="legend-row" style="margin-top: 6px;">
                    <span class="sym-dot" style="background: #a855f7; border-color: #fef08a;"></span>
                    <div>
                        <strong>Indikator Tepi Jurang</strong>
                        <span class="legend-desc">Muncul di sisi kiri/kanan jalan bila beda tinggi &ge; 6 m (jarak 25–45 m)</span>
                    </div>
                </div>
                <div class="legend-row">
                    <span class="sym-line-draft"></span>
                    <div>
                        <strong>Pratinjau Digitasi Jalan</strong>
                        <span class="legend-desc">Jalur yang sedang digambar di atas citra satelit</span>
                    </div>
                </div>
            </div>

            <div>
                <div class="legend-group-title">3. Marker Bahaya &amp; Status Penanganan</div>
                <div class="legend-row">
                    <span class="sym-dot" style="background: #dc2626;"></span>
                    <span>Tikungan Buta/Tajam (<code>blind_curve</code>)</span>
                </div>
                <div class="legend-row">
                    <span class="sym-dot" style="background: #f97316;"></span>
                    <span>Tanjakan Curam (<code>slope</code>)</span>
                </div>
                <div class="legend-row">
                    <span class="sym-dot" style="background: #a855f7;"></span>
                    <span>Tepi Jurang Ekstrem (<code>cliff</code>)</span>
                </div>
                <div class="legend-row">
                    <span class="sym-dot" style="background: #2563eb;"></span>
                    <span>Genangan Air (<code>flooding</code>)</span>
                </div>
                <div class="legend-desc" style="margin-top: 4px;">
                    <strong>Cincin marker:</strong> Putih = Menunggu &bull; Kuning = Ditangani &bull; Hijau redup = Selesai
                </div>
            </div>
        </div>
    </section>

    <!-- Pembaca koordinat, elevasi, dan sudut kemiringan kursor -->
    <div class="coord-bar" id="coord-bar">Lat: -2.00957, Lng: 116.00603 | Elev: - m | Pitch: 0°</div>

    <div class="toast" id="toast"></div>

    <!-- MapLibre GL JS v5.24.1 UMD via CDN unpkg -->
    <script src="https://unpkg.com/maplibre-gl@5.24.1/dist/maplibre-gl.js"></script>

    <script>
        // =========================================================================
        // 1. MESIN DECODER DEM TERRARIUM (UNTUK ELEVASI, HEATMAP, & DETEKSI JURANG)
        // =========================================================================
        const TEST_CENTER = [116.00603, -2.00957]; // Koordinat uji coba pengguna
        const DEM_ZOOM = 15; // Resolusi ~4.8m per piksel di ekuator

        const demState = {
            minElev: 20,
            maxElev: 180,
            tilePromises: new Map(), // key: "z/x/y" -> Promise<{ data: Uint8ClampedArray, width: 256, height: 256 } | null>
            showElevHeatmap: true,
            showRiskHeatmap: true,
        };

        function lngLatToTileFrac(lng, lat, z) {
            const n = Math.pow(2, z);
            const fx = ((lng + 180) / 360) * n;
            const latRad = (lat * Math.PI) / 180;
            const fy = ((1 - Math.log(Math.tan(latRad) + 1 / Math.cos(latRad)) / Math.PI) / 2) * n;
            return { fx, fy };
        }

        function decodeTerrariumPixel(r, g, b) {
            return r * 256 + g + b / 256 - 32768;
        }

        function loadDemTile(z, x, y) {
            const key = `${z}/${x}/${y}`;
            if (demState.tilePromises.has(key)) {
                return demState.tilePromises.get(key);
            }

            const promise = new Promise((resolve) => {
                const img = new Image();
                img.crossOrigin = 'anonymous';
                img.onload = () => {
                    try {
                        const canvas = document.createElement('canvas');
                        canvas.width = 256;
                        canvas.height = 256;
                        const ctx = canvas.getContext('2d');
                        ctx.drawImage(img, 0, 0);
                        const imageData = ctx.getImageData(0, 0, 256, 256);
                        resolve(imageData);
                    } catch (err) {
                        resolve(null);
                    }
                };
                img.onerror = () => resolve(null);
                img.src = `https://s3.amazonaws.com/elevation-tiles-prod/terrarium/${z}/${x}/${y}.png`;
            });

            demState.tilePromises.set(key, promise);
            return promise;
        }

        // Ambil elevasi (meter dpl) dengan interpolasi bilinear dari tile Terrarium
        async function getElevationAt(lng, lat, z = DEM_ZOOM) {
            const { fx, fy } = lngLatToTileFrac(lng, lat, z);
            const tx = Math.floor(fx);
            const ty = Math.floor(fy);
            const tile = await loadDemTile(z, tx, ty);
            if (!tile) return null;

            const px = Math.min(254.999, Math.max(0, (fx - tx) * 256));
            const py = Math.min(254.999, Math.max(0, (fy - ty) * 256));
            const x0 = Math.floor(px);
            const y0 = Math.floor(py);
            const dx = px - x0;
            const dy = py - y0;

            const sample = (ix, iy) => {
                const idx = (iy * 256 + ix) * 4;
                return decodeTerrariumPixel(tile.data[idx], tile.data[idx + 1], tile.data[idx + 2]);
            };

            const e00 = sample(x0, y0);
            const e10 = sample(x0 + 1, y0);
            const e01 = sample(x0, y0 + 1);
            const e11 = sample(x0 + 1, y0 + 1);

            const top = e00 * (1 - dx) + e10 * dx;
            const bottom = e01 * (1 - dx) + e11 * dx;
            return top * (1 - dy) + bottom * dy;
        }

        // Pemetaan warna hypsometric untuk heatmap ketinggian
        function elevationToRgba(elev) {
            const span = Math.max(5, demState.maxElev - demState.minElev);
            const t = Math.min(1, Math.max(0, (elev - demState.minElev) / span));

            // 5 stop warna: Biru -> Cyan -> Hijau -> Kuning -> Merah
            const stops = [
                [0.0, 29, 78, 216],
                [0.25, 6, 182, 212],
                [0.5, 34, 197, 94],
                [0.75, 234, 179, 8],
                [1.0, 239, 68, 68],
            ];

            for (let i = 1; i < stops.length; i++) {
                if (t <= stops[i][0]) {
                    const [t0, r0, g0, b0] = stops[i - 1];
                    const [t1, r1, g1, b1] = stops[i];
                    const f = (t - t0) / (t1 - t0);
                    return [
                        Math.round(r0 + (r1 - r0) * f),
                        Math.round(g0 + (g1 - g0) * f),
                        Math.round(b0 + (b1 - b0) * f),
                        165,
                    ];
                }
            }
            return [239, 68, 68, 165];
        }

        // Protokol custom tile MapLibre untuk me-render Heatmap Ketinggian langsung dari DEM
        maplibregl.addProtocol('elev-heatmap', async (params) => {
            const parts = params.url.replace('elev-heatmap://', '').split('/');
            const z = Number(parts[0]);
            const x = Number(parts[1]);
            const y = Number(parts[2]);

            const demZ = Math.min(z, DEM_ZOOM);
            const scale = Math.pow(2, z - demZ);
            const demX = Math.floor(x / scale);
            const demY = Math.floor(y / scale);

            const tile = await loadDemTile(demZ, demX, demY);
            const outSize = 64;
            const canvas = document.createElement('canvas');
            canvas.width = outSize;
            canvas.height = outSize;
            const ctx = canvas.getContext('2d');

            if (tile) {
                const subSize = 256 / scale;
                const sx = (x - demX * scale) * subSize;
                const sy = (y - demY * scale) * subSize;

                // Gambar sub-area DEM ke canvas 64x64 dengan interpolasi halus
                const srcCanvas = document.createElement('canvas');
                srcCanvas.width = 256;
                srcCanvas.height = 256;
                srcCanvas.getContext('2d').putImageData(tile, 0, 0);

                const tmpCanvas = document.createElement('canvas');
                tmpCanvas.width = outSize;
                tmpCanvas.height = outSize;
                const tmpCtx = tmpCanvas.getContext('2d');
                tmpCtx.imageSmoothingEnabled = true;
                tmpCtx.drawImage(srcCanvas, sx, sy, subSize, subSize, 0, 0, outSize, outSize);

                const raw = tmpCtx.getImageData(0, 0, outSize, outSize);
                const out = ctx.createImageData(outSize, outSize);
                for (let i = 0; i < raw.data.length; i += 4) {
                    const elev = decodeTerrariumPixel(raw.data[i], raw.data[i + 1], raw.data[i + 2]);
                    const [r, g, b, a] = elevationToRgba(elev);
                    out.data[i] = r;
                    out.data[i + 1] = g;
                    out.data[i + 2] = b;
                    out.data[i + 3] = a;
                }
                ctx.putImageData(out, 0, 0);
            }

            const bitmap = await createImageBitmap(canvas);
            return { data: bitmap };
        });

        // Kalibrasi rentang min-max ketinggian berdasarkan area peta yang sedang dilihat
        async function calibrateElevationScaleForBounds() {
            const bounds = map.getBounds();
            const west = bounds.getWest();
            const east = bounds.getEast();
            const south = bounds.getSouth();
            const north = bounds.getNorth();

            const samples = [];
            const steps = 6;
            const jobs = [];
            for (let ix = 0; ix <= steps; ix++) {
                for (let iy = 0; iy <= steps; iy++) {
                    const lng = west + ((east - west) * ix) / steps;
                    const lat = south + ((north - south) * iy) / steps;
                    jobs.push(
                        getElevationAt(lng, lat).then((e) => {
                            if (e !== null && Number.isFinite(e)) samples.push(e);
                        })
                    );
                }
            }
            await Promise.all(jobs);

            if (samples.length > 0) {
                const minE = Math.floor(Math.min(...samples));
                const maxE = Math.ceil(Math.max(...samples));
                demState.minElev = minE;
                demState.maxElev = Math.max(minE + 10, maxE);

                document.getElementById('legend-elev-min').textContent = `${demState.minElev} m`;
                document.getElementById('legend-elev-mid').textContent = `${Math.round((demState.minElev + demState.maxElev) / 2)} m`;
                document.getElementById('legend-elev-max').textContent = `${demState.maxElev} m`;

                refreshElevationHeatmapTiles();
            }
        }

        function refreshElevationHeatmapTiles() {
            if (!state.mapLoaded) return;
            const src = map.getSource('elev_heatmap_src');
            if (src && typeof src.setTiles === 'function') {
                src.setTiles([`elev-heatmap://{z}/{x}/{y}?v=${Date.now()}`]);
            }
        }

        // =========================================================================
        // 2. INISIALISASI PETA GOOGLE SATELIT + TERRAIN DEM
        // =========================================================================
        const emptyCollection = { type: 'FeatureCollection', features: [] };

        const map = new maplibregl.Map({
            container: 'map',
            center: TEST_CENTER,
            zoom: 16,
            pitch: 0,
            bearing: 0,
            maxPitch: 85,
            maxZoom: 21,
            style: {
                version: 8,
                sources: {
                    // Google Satellite murni tanpa label jalan Google Maps — cocok untuk digitasi jalan tambang
                    google_sat: {
                        type: 'raster',
                        tiles: ['https://mt1.google.com/vt/lyrs=s&x={x}&y={y}&z={z}'],
                        tileSize: 256,
                        maxzoom: 21,
                        attribution: 'Satellite &copy; Google',
                    },
                    google_hybrid: {
                        type: 'raster',
                        tiles: ['https://mt1.google.com/vt/lyrs=y&x={x}&y={y}&z={z}'],
                        tileSize: 256,
                        maxzoom: 21,
                        attribution: 'Hybrid &copy; Google',
                    },
                    esri_sat: {
                        type: 'raster',
                        tiles: ['https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}'],
                        tileSize: 256,
                        maxzoom: 19,
                        attribution: 'Imagery &copy; Esri',
                    },
                    topo: {
                        type: 'raster',
                        tiles: ['https://tile.opentopomap.org/{z}/{x}/{y}.png'],
                        tileSize: 256,
                        maxzoom: 17,
                        attribution: '&copy; OpenTopoMap',
                    },
                    osm: {
                        type: 'raster',
                        tiles: ['https://tile.openstreetmap.org/{z}/{x}/{y}.png'],
                        tileSize: 256,
                        maxzoom: 19,
                        attribution: '&copy; OpenStreetMap',
                    },
                    elev_heatmap_src: {
                        type: 'raster',
                        tiles: ['elev-heatmap://{z}/{x}/{y}'],
                        tileSize: 256,
                        maxzoom: 21,
                    },
                    terrainSource: {
                        type: 'raster-dem',
                        tiles: ['https://s3.amazonaws.com/elevation-tiles-prod/terrarium/{z}/{x}/{y}.png'],
                        tileSize: 256,
                        encoding: 'terrarium',
                        maxzoom: 15,
                        attribution: '&copy; AWS Terrain',
                    },
                },
                layers: [
                    { id: 'basemap-google_sat', type: 'raster', source: 'google_sat', layout: { visibility: 'visible' } },
                    { id: 'basemap-google_hybrid', type: 'raster', source: 'google_hybrid', layout: { visibility: 'none' } },
                    { id: 'basemap-esri_sat', type: 'raster', source: 'esri_sat', layout: { visibility: 'none' } },
                    { id: 'basemap-topo', type: 'raster', source: 'topo', layout: { visibility: 'none' } },
                    { id: 'basemap-osm', type: 'raster', source: 'osm', layout: { visibility: 'none' } },
                    {
                        id: 'elev-heatmap-layer',
                        type: 'raster',
                        source: 'elev_heatmap_src',
                        layout: { visibility: 'visible' },
                        paint: { 'raster-opacity': 0.42 },
                    },
                ],
            },
        });

        map.addControl(new maplibregl.NavigationControl({ visualizePitch: true }), 'top-right');
        map.addControl(new maplibregl.ScaleControl({ unit: 'metric' }), 'bottom-left');

        // =========================================================================
        // 3. STATE & KONFIGURASI BAHAYA
        // =========================================================================
        const hazardTypeConfig = {
            blind_curve: { color: '#dc2626', label: 'Tikungan Buta/Tajam' },
            slope: { color: '#f97316', label: 'Tanjakan Curam' },
            cliff: { color: '#a855f7', label: 'Tepi Jurang' },
            flooding: { color: '#2563eb', label: 'Genangan Air' },
        };

        const statusConfig = {
            pending: { label: 'Menunggu' },
            in_progress: { label: 'Ditangani' },
            resolved: { label: 'Selesai' },
        };

        const state = {
            routes: [],
            routeAnalyses: new Map(), // routeId -> hasil analisis segmen, tikungan, & jurang
            mode: 'view',
            is3D: false,
            mapLoaded: false,
            draftRouteCoords: [],
            draftHazardCoord: null,
            routeDigitizingView: null,
            activePopup: null,
            selectedRouteId: null,
        };

        // =========================================================================
        // 4. UTILITAS GEOMETRI & ANALISIS TIKUNGAN + TANJAKAN + TEPI JURANG
        // =========================================================================
        function escapeHtml(text) {
            const div = document.createElement('div');
            div.textContent = text ?? '';
            return div.innerHTML;
        }

        function sanitizeHttpUrl(url) {
            if (!url || typeof url !== 'string') return null;
            const trimmed = url.trim();
            return /^https?:\/\//i.test(trimmed) ? trimmed : null;
        }

        function formatLength(meters) {
            const m = Number(meters || 0);
            return m >= 1000 ? `${(m / 1000).toFixed(2)} km` : `${Math.round(m)} m`;
        }

        function haversineMeters(c1, c2) {
            const R = 6371000;
            const toRad = (d) => (d * Math.PI) / 180;
            const dLat = toRad(c2[1] - c1[1]);
            const dLng = toRad(c2[0] - c1[0]);
            const a =
                Math.sin(dLat / 2) ** 2 +
                Math.cos(toRad(c1[1])) * Math.cos(toRad(c2[1])) * Math.sin(dLng / 2) ** 2;
            return 2 * R * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
        }

        // Bearing (derajat 0..360) dari c1 ke c2
        function bearingDeg(c1, c2) {
            const toRad = (d) => (d * Math.PI) / 180;
            const toDeg = (r) => (r * 180) / Math.PI;
            const lat1 = toRad(c1[1]);
            const lat2 = toRad(c2[1]);
            const dLng = toRad(c2[0] - c1[0]);
            const y = Math.sin(dLng) * Math.cos(lat2);
            const x = Math.cos(lat1) * Math.sin(lat2) - Math.sin(lat1) * Math.cos(lat2) * Math.cos(dLng);
            return (toDeg(Math.atan2(y, x)) + 360) % 360;
        }

        // Geser koordinat [lng, lat] sejauh distanceMeters pada arah bearingDegrees
        function offsetCoord(coord, distanceMeters, bearingDegrees) {
            const R = 6371000;
            const brng = (bearingDegrees * Math.PI) / 180;
            const lat1 = (coord[1] * Math.PI) / 180;
            const lng1 = (coord[0] * Math.PI) / 180;
            const dR = distanceMeters / R;

            const lat2 = Math.asin(Math.sin(lat1) * Math.cos(dR) + Math.cos(lat1) * Math.sin(dR) * Math.cos(brng));
            const lng2 =
                lng1 +
                Math.atan2(
                    Math.sin(brng) * Math.sin(dR) * Math.cos(lat1),
                    Math.cos(dR) - Math.sin(lat1) * Math.sin(lat2)
                );

            return [Number(((lng2 * 180) / Math.PI).toFixed(6)), Number(((lat2 * 180) / Math.PI).toFixed(6))];
        }

        // Resample polyline agar jarak titik seragam (misal tiap 18 meter) untuk analisis kontinu
        function resamplePolyline(coords, stepMeters = 18) {
            if (coords.length < 2) return coords.slice();
            const out = [coords[0]];
            let cumDist = 0;

            for (let i = 1; i < coords.length; i++) {
                const p0 = coords[i - 1];
                const p1 = coords[i];
                const segLen = haversineMeters(p0, p1);
                if (segLen < 0.5) continue;

                const steps = Math.max(1, Math.floor(segLen / stepMeters));
                for (let s = 1; s <= steps; s++) {
                    const t = s / steps;
                    out.push([
                        Number((p0[0] + (p1[0] - p0[0]) * t).toFixed(6)),
                        Number((p0[1] + (p1[1] - p0[1]) * t).toFixed(6)),
                    ]);
                }
                cumDist += segLen;
            }
            return out;
        }

        /**
         * Analisis lengkap rute:
         * 1. Sudut tikungan (turnAngle)
         * 2. Kemiringan memanjang jalan (gradePct)
         * 3. Beda tinggi tepi kiri & kanan pada offset 25m & 45m (cliffDrop) untuk mendeteksi jurang!
         */
        async function analyzeRouteTerrain(coords) {
            const pts = resamplePolyline(coords, 18);
            const samples = [];
            let distAccum = 0;

            for (let i = 0; i < pts.length; i++) {
                if (i > 0) distAccum += haversineMeters(pts[i - 1], pts[i]);

                const prevIdx = Math.max(0, i - 2);
                const nextIdx = Math.min(pts.length - 1, i + 2);
                const roadBearing = bearingDeg(pts[prevIdx], pts[nextIdx]);
                const leftBearing = (roadBearing - 90 + 360) % 360;
                const rightBearing = (roadBearing + 90) % 360;

                // Sudut belokan antara segmen sebelum dan sesudah titik i
                let turnAngle = 0;
                if (i >= 2 && i <= pts.length - 3) {
                    const bIn = bearingDeg(pts[i - 2], pts[i]);
                    const bOut = bearingDeg(pts[i], pts[i + 2]);
                    turnAngle = Math.abs(((bOut - bIn + 540) % 360) - 180);
                }

                const left25 = offsetCoord(pts[i], 25, leftBearing);
                const left45 = offsetCoord(pts[i], 45, leftBearing);
                const right25 = offsetCoord(pts[i], 25, rightBearing);
                const right45 = offsetCoord(pts[i], 45, rightBearing);

                const [eC, eL25, eL45, eR25, eR45] = await Promise.all([
                    getElevationAt(pts[i][0], pts[i][1]),
                    getElevationAt(left25[0], left25[1]),
                    getElevationAt(left45[0], left45[1]),
                    getElevationAt(right25[0], right25[1]),
                    getElevationAt(right45[0], right45[1]),
                ]);

                const elev = eC ?? 0;
                const dropLeft = Math.max(eL25 !== null ? elev - eL25 : 0, eL45 !== null ? elev - eL45 : 0);
                const dropRight = Math.max(eR25 !== null ? elev - eR25 : 0, eR45 !== null ? elev - eR45 : 0);
                const cliffDrop = Math.max(0, dropLeft, dropRight);
                const cliffSide = dropLeft >= dropRight ? 'Kiri' : 'Kanan';
                const cliffCoord = dropLeft >= dropRight ? left25 : right25;

                samples.push({
                    coord: pts[i],
                    distMeters: distAccum,
                    elev,
                    turnAngle,
                    gradePct: 0,
                    dropLeft,
                    dropRight,
                    cliffDrop,
                    cliffSide,
                    cliffCoord,
                    riskScore: 0,
                });
            }

            // Hitung grade % dan skor risiko gabungan (0-100)
            let maxRisk = 0;
            let maxCliff = 0;
            let maxAngle = 0;
            let maxGrade = 0;

            for (let i = 0; i < samples.length; i++) {
                const i0 = Math.max(0, i - 1);
                const i1 = Math.min(samples.length - 1, i + 1);
                const dDist = Math.max(1, samples[i1].distMeters - samples[i0].distMeters);
                const dElev = Math.abs(samples[i1].elev - samples[i0].elev);
                const gradePct = (dElev / dDist) * 100;

                const s = samples[i];
                s.gradePct = gradePct;

                const curveScore = Math.min(40, (s.turnAngle / 70) * 40);
                const gradeScore = Math.min(30, (s.gradePct / 13) * 30);
                const cliffScore = Math.min(30, (s.cliffDrop / 10) * 30);
                s.riskScore = Math.round(Math.min(100, curveScore + gradeScore + cliffScore));

                maxRisk = Math.max(maxRisk, s.riskScore);
                maxCliff = Math.max(maxCliff, s.cliffDrop);
                maxAngle = Math.max(maxAngle, s.turnAngle);
                maxGrade = Math.max(maxGrade, s.gradePct);
            }

            return {
                samples,
                summary: {
                    maxRisk,
                    maxCliff: Number(maxCliff.toFixed(1)),
                    maxAngle: Math.round(maxAngle),
                    maxGrade: Number(maxGrade.toFixed(1)),
                    cliffAlertCount: samples.filter((s) => s.cliffDrop >= 6).length,
                },
            };
        }

        function riskColor(score) {
            if (score >= 75) return '#ef4444';
            if (score >= 55) return '#f97316';
            if (score >= 30) return '#eab308';
            return '#22c55e';
        }

        function showToast(message, isError = false) {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = isError ? 'toast error show' : 'toast show';
            clearTimeout(showToast._timer);
            showToast._timer = setTimeout(() => toast.classList.remove('show'), 3600);
        }

        // =========================================================================
        // 5. REGISTRASI LAYER PETA & HEATMAP BAHAYA
        // =========================================================================
        map.on('load', () => {
            // Rename source id agar cocok dengan refreshElevationHeatmapTiles
            map.addSource('elev-heatmap-src', {
                type: 'raster',
                tiles: ['elev-heatmap://{z}/{x}/{y}'],
                tileSize: 256,
                maxzoom: 21,
            });
            map.removeLayer('elev-heatmap-layer');
            map.addLayer({
                id: 'elev-heatmap-layer',
                type: 'raster',
                source: 'elev-heatmap-src',
                layout: { visibility: demState.showElevHeatmap ? 'visible' : 'none' },
                paint: { 'raster-opacity': 0.42 },
            });

            map.addSource('haul-routes-src', { type: 'geojson', data: emptyCollection });
            map.addSource('route-risk-segments-src', { type: 'geojson', data: emptyCollection });
            map.addSource('road-hazard-heatmap-src', { type: 'geojson', data: emptyCollection });
            map.addSource('cliff-edge-src', { type: 'geojson', data: emptyCollection });
            map.addSource('hazard-points-src', { type: 'geojson', data: emptyCollection });
            map.addSource('draft-route-src', { type: 'geojson', data: emptyCollection });
            map.addSource('draft-hazard-src', { type: 'geojson', data: emptyCollection });

            // Heatmap pendaran bahaya jalan (tikungan + tanjakan + jurang)
            map.addLayer({
                id: 'road-hazard-heatmap-layer',
                type: 'heatmap',
                source: 'road-hazard-heatmap-src',
                layout: { visibility: demState.showRiskHeatmap ? 'visible' : 'none' },
                paint: {
                    'heatmap-weight': ['interpolate', ['linear'], ['get', 'risk'], 0, 0, 100, 1],
                    'heatmap-intensity': ['interpolate', ['linear'], ['zoom'], 11, 0.8, 17, 1.5],
                    'heatmap-color': [
                        'interpolate',
                        ['linear'],
                        ['heatmap-density'],
                        0, 'rgba(34, 197, 94, 0)',
                        0.25, 'rgba(234, 179, 8, 0.55)',
                        0.55, 'rgba(249, 115, 22, 0.78)',
                        0.85, 'rgba(239, 68, 68, 0.92)',
                    ],
                    'heatmap-radius': ['interpolate', ['linear'], ['zoom'], 12, 16, 17, 32],
                    'heatmap-opacity': 0.75,
                },
            });

            // Outline jalan putih
            map.addLayer({
                id: 'haul-routes-casing',
                type: 'line',
                source: 'haul-routes-src',
                layout: { 'line-cap': 'round', 'line-join': 'round' },
                paint: { 'line-color': '#0f172a', 'line-width': 8, 'line-opacity': 0.85 },
            });

            // Garis segmen jalan berwarna berdasarkan tingkat risiko
            map.addLayer({
                id: 'route-risk-segments-layer',
                type: 'line',
                source: 'route-risk-segments-src',
                layout: { 'line-cap': 'round', 'line-join': 'round' },
                paint: {
                    'line-color': ['get', 'color'],
                    'line-width': 5,
                },
            });

            // Indikator tepi jurang di sisi kiri/kanan jalan
            map.addLayer({
                id: 'cliff-edge-layer',
                type: 'circle',
                source: 'cliff-edge-src',
                layout: { visibility: demState.showRiskHeatmap ? 'visible' : 'none' },
                paint: {
                    'circle-radius': 6,
                    'circle-color': '#a855f7',
                    'circle-stroke-color': '#fef08a',
                    'circle-stroke-width': 2,
                },
            });

            // Pratinjau digitasi jalur
            map.addLayer({
                id: 'draft-route-line',
                type: 'line',
                source: 'draft-route-src',
                filter: ['==', ['geometry-type'], 'LineString'],
                paint: { 'line-color': '#4ade80', 'line-width': 4, 'line-dasharray': [2, 1.5] },
            });

            map.addLayer({
                id: 'draft-route-vertices',
                type: 'circle',
                source: 'draft-route-src',
                filter: ['==', ['geometry-type'], 'Point'],
                paint: {
                    'circle-radius': 5.5,
                    'circle-color': '#ffffff',
                    'circle-stroke-color': '#16a34a',
                    'circle-stroke-width': 2.5,
                },
            });

            // Marker titik bahaya tersimpan di database
            map.addLayer({
                id: 'hazard-points-circle',
                type: 'circle',
                source: 'hazard-points-src',
                paint: {
                    'circle-radius': ['match', ['get', 'status'], 'resolved', 7, 9.5],
                    'circle-color': [
                        'match',
                        ['get', 'type'],
                        'blind_curve', '#dc2626',
                        'slope', '#f97316',
                        'cliff', '#a855f7',
                        'flooding', '#2563eb',
                        '#64748b',
                    ],
                    'circle-opacity': ['match', ['get', 'status'], 'resolved', 0.48, 0.95],
                    'circle-stroke-width': 3,
                    'circle-stroke-color': [
                        'match',
                        ['get', 'status'],
                        'in_progress', '#facc15',
                        'resolved', '#22c55e',
                        '#ffffff',
                    ],
                },
            });

            map.addLayer({
                id: 'draft-hazard-circle',
                type: 'circle',
                source: 'draft-hazard-src',
                paint: {
                    'circle-radius': 9,
                    'circle-color': '#facc15',
                    'circle-stroke-color': '#0f172a',
                    'circle-stroke-width': 2.5,
                },
            });

            // Hover & klik interaktif
            ['hazard-points-circle', 'route-risk-segments-layer', 'cliff-edge-layer'].forEach((id) => {
                map.on('mouseenter', id, () => {
                    if (state.mode === 'view') map.getCanvas().style.cursor = 'pointer';
                });
                map.on('mouseleave', id, () => {
                    map.getCanvas().style.cursor = state.mode === 'view' ? '' : 'crosshair';
                });
            });

            map.on('click', 'hazard-points-circle', (e) => {
                if (state.mode !== 'view' || !e.features?.length) return;
                e.originalEvent.stopPropagation();
                openHazardPopup(e.features[0].properties, e.features[0].geometry.coordinates);
            });

            map.on('click', 'cliff-edge-layer', (e) => {
                if (state.mode !== 'view' || !e.features?.length) return;
                e.originalEvent.stopPropagation();
                const p = e.features[0].properties;
                openSegmentAnalysisPopup(p, e.features[0].geometry.coordinates, true);
            });

            map.on('click', 'route-risk-segments-layer', (e) => {
                if (state.mode !== 'view' || !e.features?.length) return;
                const hit = map.queryRenderedFeatures(e.point, { layers: ['hazard-points-circle', 'cliff-edge-layer'] });
                if (hit.length > 0) return;
                openSegmentAnalysisPopup(e.features[0].properties, [e.lngLat.lng, e.lngLat.lat], false);
            });

            state.mapLoaded = true;
            calibrateElevationScaleForBounds();
            fetchRoutes(false);
        });

        // =========================================================================
        // 6. FETCH DATA & JALANKAN ANALISIS MEDAN UNTUK SEMUA JALUR
        // =========================================================================
        async function fetchRoutes(shouldFit = false) {
            try {
                const response = await fetch('/api/haul-routes', { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                const geojson = await response.json();
                state.routes = Array.isArray(geojson.features) ? geojson.features : [];

                // Analisis elevasi, tikungan, dan tepi jurang untuk setiap jalur
                await Promise.all(
                    state.routes.map(async (r) => {
                        const id = r.properties?.id;
                        if (id && r.geometry?.type === 'LineString') {
                            const analysis = await analyzeRouteTerrain(r.geometry.coordinates);
                            state.routeAnalyses.set(id, analysis);
                        }
                    })
                );

                renderAll(shouldFit);
            } catch (error) {
                console.error('Gagal mengambil data jalur:', error);
                showToast('Gagal memuat data jalur dari server.', true);
            }
        }

        function getActiveFilters() {
            const search = document.getElementById('input-search').value.trim().toLowerCase();
            const allowedTypes = new Set(Array.from(document.querySelectorAll('.filter-type:checked')).map((el) => el.value));
            const allowedStatuses = new Set(Array.from(document.querySelectorAll('.filter-status:checked')).map((el) => el.value));
            return { search, allowedTypes, allowedStatuses };
        }

        function renderAll(shouldFit = false) {
            const { search, allowedTypes, allowedStatuses } = getActiveFilters();

            let totalLengthMeters = 0;
            let activeHazards = 0;
            let totalCliffAlerts = 0;
            const typeCounts = { blind_curve: 0, slope: 0, cliff: 0, flooding: 0 };
            const statusCounts = { pending: 0, in_progress: 0, resolved: 0 };

            state.routes.forEach((routeFeature) => {
                const props = routeFeature.properties || {};
                totalLengthMeters += Number(props.length_meters || 0);
                const analysis = state.routeAnalyses.get(props.id);
                if (analysis) totalCliffAlerts += analysis.summary.cliffAlertCount;

                const hazards = Array.isArray(props.hazard_points) ? props.hazard_points : [];
                hazards.forEach((h) => {
                    const hp = h.properties || {};
                    if (typeCounts[hp.type] !== undefined) typeCounts[hp.type]++;
                    if (statusCounts[hp.status] !== undefined) statusCounts[hp.status]++;
                    if (hp.status !== 'resolved') activeHazards++;
                });
            });

            document.getElementById('kpi-routes').textContent = state.routes.length;
            document.getElementById('kpi-length').textContent = `${(totalLengthMeters / 1000).toFixed(2)} km`;
            document.getElementById('kpi-active-hazards').textContent = activeHazards;
            document.getElementById('kpi-cliff-segments').textContent = totalCliffAlerts;

            Object.entries(typeCounts).forEach(([k, v]) => {
                const el = document.getElementById(`count-type-${k}`);
                if (el) el.textContent = v;
            });
            Object.entries(statusCounts).forEach(([k, v]) => {
                const el = document.getElementById(`count-status-${k}`);
                if (el) el.textContent = v;
            });

            populateHazardRouteSelect();

            const visibleRouteFeatures = [];
            const visibleSegmentFeatures = [];
            const visibleHeatmapFeatures = [];
            const visibleCliffFeatures = [];
            const visibleHazardFeatures = [];
            const listContainer = document.getElementById('route-list-container');
            listContainer.innerHTML = '';

            if (state.routes.length === 0) {
                listContainer.innerHTML =
                    '<div class="empty-state">Belum ada jalur. Klik <strong>+ Digitasi Jalan</strong> di atas citra satelit atau klik <strong>Uji Coba (-2.00957, 116.00603)</strong>.</div>';
            }

            state.routes.forEach((routeFeature) => {
                const props = routeFeature.properties || {};
                const routeName = props.name || 'Jalur Angkut';
                const allHazards = Array.isArray(props.hazard_points) ? props.hazard_points : [];
                const analysis = state.routeAnalyses.get(props.id);

                const filteredHazards = allHazards.filter((h) => {
                    const hp = h.properties || {};
                    return (
                        allowedTypes.has(hp.type) &&
                        allowedStatuses.has(hp.status) &&
                        (!search || routeName.toLowerCase().includes(search) || (hp.description || '').toLowerCase().includes(search))
                    );
                });

                const routeMatchesSearch = !search || routeName.toLowerCase().includes(search) || filteredHazards.length > 0;
                if (!routeMatchesSearch) return;

                visibleRouteFeatures.push({
                    type: 'Feature',
                    geometry: routeFeature.geometry,
                    properties: { id: props.id, name: routeName },
                });

                if (analysis?.samples?.length >= 2) {
                    const samples = analysis.samples;
                    for (let i = 1; i < samples.length; i++) {
                        const s0 = samples[i - 1];
                        const s1 = samples[i];
                        const segRisk = Math.max(s0.riskScore, s1.riskScore);
                        visibleSegmentFeatures.push({
                            type: 'Feature',
                            geometry: { type: 'LineString', coordinates: [s0.coord, s1.coord] },
                            properties: {
                                route_id: props.id,
                                route_name: routeName,
                                risk: segRisk,
                                color: riskColor(segRisk),
                                elev: Math.round(s1.elev),
                                angle: Math.round(s1.turnAngle),
                                grade: Number(s1.gradePct.toFixed(1)),
                                cliff_drop: Number(s1.cliffDrop.toFixed(1)),
                                cliff_side: s1.cliffSide,
                            },
                        });
                    }

                    samples.forEach((s) => {
                        if (s.riskScore >= 18) {
                            visibleHeatmapFeatures.push({
                                type: 'Feature',
                                geometry: { type: 'Point', coordinates: s.coord },
                                properties: { risk: s.riskScore },
                            });
                        }
                        if (s.cliffDrop >= 6) {
                            visibleCliffFeatures.push({
                                type: 'Feature',
                                geometry: { type: 'Point', coordinates: s.cliffCoord },
                                properties: {
                                    route_id: props.id,
                                    route_name: routeName,
                                    risk: s.riskScore,
                                    elev: Math.round(s.elev),
                                    angle: Math.round(s.turnAngle),
                                    grade: Number(s.gradePct.toFixed(1)),
                                    cliff_drop: Number(s.cliffDrop.toFixed(1)),
                                    cliff_side: s.cliffSide,
                                },
                            });
                        }
                    });
                }

                filteredHazards.forEach((h) => {
                    visibleHazardFeatures.push({
                        type: 'Feature',
                        geometry: h.geometry,
                        properties: { ...h.properties, route_name: routeName },
                    });
                });

                // Render kartu jalur di sidebar
                const summary = analysis?.summary;
                const card = document.createElement('div');
                card.className = 'route-card';
                card.innerHTML = `
                    <div class="route-header">
                        <div>
                            <div class="route-name" data-focus-route="${props.id}">${escapeHtml(routeName)}</div>
                            <div class="route-meta">Panjang: ${formatLength(props.length_meters)} &bull; ${filteredHazards.length} bahaya tersimpan</div>
                        </div>
                        <button type="button" class="btn btn-sm btn-danger-outline" data-delete-route="${props.id}" title="Hapus jalur">&times;</button>
                    </div>
                    ${
                        summary
                            ? `<div class="route-analysis-badges">
                                <span class="mini-badge">Risiko Maks: ${summary.maxRisk}/100</span>
                                <span class="mini-badge">Tikungan: ${summary.maxAngle}&deg;</span>
                                <span class="mini-badge">Grade: ${summary.maxGrade}%</span>
                                <span class="mini-badge" style="color:#e9d5ff;">Jurang: -${summary.maxCliff} m</span>
                               </div>`
                            : ''
                    }
                    <div style="display:flex;gap:5px;margin-top:7px;flex-wrap:wrap;">
                        <button type="button" class="btn btn-sm" data-show-profile="${props.id}">Profil Elevasi</button>
                        <button type="button" class="btn btn-sm btn-warning" data-auto-save-hazards="${props.id}">Simpan Titik Bahaya</button>
                    </div>
                `;

                if (filteredHazards.length > 0) {
                    const miniList = document.createElement('div');
                    miniList.className = 'hazard-mini-list';
                    filteredHazards.forEach((h) => {
                        const hp = h.properties || {};
                        const tCfg = hazardTypeConfig[hp.type] || { color: '#64748b', label: hp.type };
                        const sCfg = statusConfig[hp.status] || statusConfig.pending;
                        const item = document.createElement('div');
                        item.className = 'hazard-mini-item';
                        item.innerHTML = `
                            <span style="display:flex;align-items:center;gap:6px;min-width:0;">
                                <span class="sym-dot" style="width:10px;height:10px;background:${tCfg.color};"></span>
                                <span style="overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">${escapeHtml(hp.description)}</span>
                            </span>
                            <span class="status-badge status-${escapeHtml(hp.status)}">${escapeHtml(sCfg.label)}</span>
                        `;
                        item.addEventListener('click', () => focusHazard(hp, h.geometry.coordinates, routeName));
                        miniList.appendChild(item);
                    });
                    card.appendChild(miniList);
                }

                card.querySelector('[data-focus-route]').addEventListener('click', () => focusRoute(routeFeature));
                card.querySelector('[data-delete-route]').addEventListener('click', () => deleteRoute(props.id, routeName));
                card.querySelector('[data-show-profile]').addEventListener('click', () => renderElevationProfile(props.id, routeName));
                card.querySelector('[data-auto-save-hazards]').addEventListener('click', () => autoSaveDetectedHazards(props.id));
                listContainer.appendChild(card);
            });

            if (state.mapLoaded) {
                map.getSource('haul-routes-src').setData({ type: 'FeatureCollection', features: visibleRouteFeatures });
                map.getSource('route-risk-segments-src').setData({ type: 'FeatureCollection', features: visibleSegmentFeatures });
                map.getSource('road-hazard-heatmap-src').setData({ type: 'FeatureCollection', features: visibleHeatmapFeatures });
                map.getSource('cliff-edge-src').setData({ type: 'FeatureCollection', features: visibleCliffFeatures });
                map.getSource('hazard-points-src').setData({ type: 'FeatureCollection', features: visibleHazardFeatures });
            }

            if (shouldFit && visibleRouteFeatures.length > 0) {
                fitAllVisibleRoutes(visibleRouteFeatures);
            }

            if (state.selectedRouteId && state.routeAnalyses.has(state.selectedRouteId)) {
                const r = state.routes.find((x) => x.properties?.id === state.selectedRouteId);
                if (r) renderElevationProfile(state.selectedRouteId, r.properties.name);
            }
        }

        // Render grafik profil elevasi + zona bahaya SVG
        function renderElevationProfile(routeId, routeName) {
            const analysis = state.routeAnalyses.get(routeId);
            if (!analysis || analysis.samples.length < 2) return;

            state.selectedRouteId = routeId;
            const panel = document.getElementById('profile-panel');
            const svg = document.getElementById('profile-svg');
            document.getElementById('profile-title').textContent =
                `Profil Elevasi & Jurang: ${routeName} (Maks Jurang -${analysis.summary.maxCliff} m | Tikungan ${analysis.summary.maxAngle}°)`;

            const samples = analysis.samples;
            const W = 600;
            const H = 90;
            const pad = 10;
            const maxDist = Math.max(1, samples[samples.length - 1].distMeters);
            const elevs = samples.map((s) => s.elev);
            const minE = Math.min(...elevs) - 3;
            const maxE = Math.max(...elevs) + 3;
            const spanE = Math.max(5, maxE - minE);

            const toX = (d) => pad + ((W - pad * 2) * d) / maxDist;
            const toY = (e) => H - pad - ((H - pad * 2) * (e - minE)) / spanE;

            const ptsAttr = samples.map((s) => `${toX(s.distMeters).toFixed(1)},${toY(s.elev).toFixed(1)}`).join(' ');
            const areaAttr = `${toX(0)},${H - pad} ${ptsAttr} ${toX(maxDist)},${H - pad}`;

            let riskDots = '';
            samples.forEach((s) => {
                if (s.riskScore >= 45 || s.cliffDrop >= 6) {
                    const cx = toX(s.distMeters).toFixed(1);
                    const cy = toY(s.elev).toFixed(1);
                    const col = s.cliffDrop >= 6 ? '#a855f7' : riskColor(s.riskScore);
                    riskDots += `<circle cx="${cx}" cy="${cy}" r="3.2" fill="${col}" stroke="#ffffff" stroke-width="1"/>`;
                }
            });

            svg.innerHTML = `
                <polygon points="${areaAttr}" fill="rgba(56, 189, 248, 0.18)"/>
                <polyline points="${ptsAttr}" fill="none" stroke="#38bdf8" stroke-width="2.2"/>
                ${riskDots}
                <text x="12" y="14" fill="#cbd5e1" font-size="10">${Math.round(maxE)} m</text>
                <text x="12" y="${H - 4}" fill="#cbd5e1" font-size="10">${Math.round(minE)} m &rarr; ${formatLength(maxDist)}</text>
            `;
            panel.classList.add('visible');
        }

        function fitAllVisibleRoutes(features) {
            const bounds = new maplibregl.LngLatBounds();
            let hasCoords = false;
            features.forEach((f) => {
                if (f.geometry?.type === 'LineString') {
                    f.geometry.coordinates.forEach((c) => {
                        bounds.extend(c);
                        hasCoords = true;
                    });
                }
            });
            if (hasCoords) {
                map.fitBounds(bounds, { padding: 80, duration: 850 });
            }
        }

        // =========================================================================
        // 7. POPUP ANALISIS SEGMEN, JURANG, DAN MARKER
        // =========================================================================
        function closeActivePopup() {
            if (state.activePopup) {
                state.activePopup.remove();
                state.activePopup = null;
            }
        }

        function openSegmentAnalysisPopup(p, coords, isCliffIndicator) {
            closeActivePopup();
            const col = riskColor(Number(p.risk || 0));
            const cliffNote =
                Number(p.cliff_drop) >= 6
                    ? `<div style="margin-top:4px;padding:4px 6px;border-radius:6px;background:rgba(168,85,247,0.25);color:#f3e8ff;">
                        <strong>Peringatan Jurang (${escapeHtml(p.cliff_side)}):</strong> Beda tinggi tepi jalan mencapai <strong>-${escapeHtml(String(p.cliff_drop))} m</strong>!
                       </div>`
                    : '';

            const div = document.createElement('div');
            div.style.minWidth = '230px';
            div.innerHTML = `
                <strong style="font-size:13px;color:${isCliffIndicator ? '#d8b4fe' : '#93c5fd'};">
                    ${isCliffIndicator ? 'Indikator Tepi Jurang' : escapeHtml(p.route_name || 'Segmen Jalur')}
                </strong>
                <div style="font-size:12px;color:#e2e8f0;margin-top:4px;line-height:1.45;">
                    Skor Bahaya: <strong style="color:${col};">${escapeHtml(String(p.risk))}/100</strong><br>
                    Elevasi Jalan: <strong>${escapeHtml(String(p.elev))} m dpl</strong><br>
                    Sudut Tikungan: <strong>${escapeHtml(String(p.angle))}&deg;</strong><br>
                    Kemiringan (Grade): <strong>${escapeHtml(String(p.grade))}%</strong><br>
                    Drop Tepi (${escapeHtml(p.cliff_side)}): <strong>-${escapeHtml(String(p.cliff_drop))} m</strong>
                </div>
                ${cliffNote}
                <div class="popup-actions">
                    <button type="button" class="btn btn-sm btn-warning" data-seg-report>+ Lapor Bahaya di Sini</button>
                </div>
            `;

            div.querySelector('[data-seg-report]').addEventListener('click', () => {
                closeActivePopup();
                setMode('add_hazard');
                document.getElementById('input-hazard-route').value = String(p.route_id);
                state.draftHazardCoord = [Number(coords[0].toFixed(6)), Number(coords[1].toFixed(6))];
                updateDraftSources();
                document.getElementById('input-hazard-coords').value = `[${state.draftHazardCoord[0]}, ${state.draftHazardCoord[1]}]`;
                if (Number(p.cliff_drop) >= 6) {
                    document.getElementById('input-hazard-type').value = 'cliff';
                    document.getElementById('input-hazard-desc').value =
                        `Tepi jurang sisi ${p.cliff_side} (-${p.cliff_drop} m), sudut tikungan ${p.angle}°, grade ${p.grade}%.`;
                }
            });

            state.activePopup = new maplibregl.Popup({ maxWidth: '300px' }).setLngLat(coords).setDOMContent(div).addTo(map);
        }

        function openHazardPopup(hp, coords) {
            closeActivePopup();
            const [lng, lat] = coords;
            const tCfg = hazardTypeConfig[hp.type] || { color: '#94a3b8', label: hp.type };
            const sCfg = statusConfig[hp.status] || statusConfig.pending;
            const safeUrl = sanitizeHttpUrl(hp.photo_url);
            const photoHtml = safeUrl
                ? `<div style="margin-top:4px;"><a href="${escapeHtml(safeUrl)}" target="_blank" rel="noopener noreferrer" style="color:#60a5fa;">Lihat Foto Lapangan</a></div>`
                : '';

            const container = document.createElement('div');
            container.style.minWidth = '240px';
            container.innerHTML = `
                <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;margin-bottom:4px;">
                    <strong style="color:${tCfg.color};font-size:13px;">${escapeHtml(tCfg.label)}</strong>
                    <span class="status-badge status-${escapeHtml(hp.status)}">${escapeHtml(sCfg.label)}</span>
                </div>
                <div style="font-size:12px;color:#e2e8f0;line-height:1.45;">
                    <strong>Jalur:</strong> ${escapeHtml(hp.route_name || '-')}<br>
                    <strong>Deskripsi:</strong> ${escapeHtml(hp.description)}<br>
                    <strong>Koordinat:</strong> ${Number(lat).toFixed(5)}, ${Number(lng).toFixed(5)}
                </div>
                ${photoHtml}
                <div style="margin-top:8px;padding-top:6px;border-top:1px dashed rgba(148,163,184,0.35);">
                    <div style="font-size:11px;font-weight:700;color:#cbd5e1;margin-bottom:4px;">Ubah Status Penanganan:</div>
                    <div class="popup-actions" style="margin-top:0;">
                        <button type="button" class="btn btn-sm ${hp.status === 'pending' ? 'btn-primary' : ''}" data-set-status="pending">Menunggu</button>
                        <button type="button" class="btn btn-sm ${hp.status === 'in_progress' ? 'btn-warning' : ''}" data-set-status="in_progress">Ditangani</button>
                        <button type="button" class="btn btn-sm ${hp.status === 'resolved' ? 'btn-success' : ''}" data-set-status="resolved">Selesai</button>
                        <button type="button" class="btn btn-sm btn-danger-outline" data-delete-hazard>Hapus</button>
                    </div>
                </div>
            `;

            container.querySelectorAll('[data-set-status]').forEach((btn) => {
                btn.addEventListener('click', () => updateHazardStatus(hp.id, btn.getAttribute('data-set-status'), coords, hp.route_name));
            });
            container.querySelector('[data-delete-hazard]').addEventListener('click', () => {
                closeActivePopup();
                deleteHazardPoint(hp.id);
            });

            state.activePopup = new maplibregl.Popup({ maxWidth: '320px' }).setLngLat([lng, lat]).setDOMContent(container).addTo(map);
        }

        function focusRoute(routeFeature) {
            if (!routeFeature.geometry?.coordinates?.length) return;
            const bounds = new maplibregl.LngLatBounds();
            routeFeature.geometry.coordinates.forEach((c) => bounds.extend(c));
            map.fitBounds(bounds, { padding: 80, duration: 850 });
            renderElevationProfile(routeFeature.properties.id, routeFeature.properties.name);
        }

        function focusHazard(hp, coords, routeName) {
            map.flyTo({ center: coords, zoom: Math.max(map.getZoom(), 17), duration: 800 });
            openHazardPopup({ ...hp, route_name: routeName }, coords);
        }

        // =========================================================================
        // 8. MODE DIGITASI JALAN & LAPOR BAHAYA
        // =========================================================================
        const digitizingOverlayLayers = [
            'elev-heatmap-layer',
            'road-hazard-heatmap-layer',
            'cliff-edge-layer',
            'haul-routes-casing',
            'route-risk-segments-layer',
            'hazard-points-circle',
            'draft-hazard-circle',
        ];

        function setBasemap(selected) {
            ['google_sat', 'google_hybrid', 'esri_sat', 'topo', 'osm'].forEach((id) => {
                map.setLayoutProperty(`basemap-${id}`, 'visibility', id === selected ? 'visible' : 'none');
            });
            document.getElementById('select-basemap').value = selected;
        }

        function beginRouteDigitizingView() {
            const basemapSelect = document.getElementById('select-basemap');
            state.routeDigitizingView = {
                basemap: basemapSelect.value,
                pitch: map.getPitch(),
                bearing: map.getBearing(),
                is3D: state.is3D,
                layerVisibility: Object.fromEntries(
                    digitizingOverlayLayers.map((id) => [id, map.getLayoutProperty(id, 'visibility') || 'visible'])
                ),
            };

            setBasemap('google_sat');
            digitizingOverlayLayers.forEach((id) => map.setLayoutProperty(id, 'visibility', 'none'));
            if (state.activePopup) {
                state.activePopup.remove();
                state.activePopup = null;
            }

            map.setTerrain(null);
            map.easeTo({ pitch: 0, bearing: 0, duration: 350 });
            state.is3D = false;
            const terrainButton = document.getElementById('btn-toggle-3d');
            terrainButton.textContent = 'Mode 3D: OFF';
            terrainButton.classList.remove('active');

            ['select-basemap', 'btn-toggle-elev-heat', 'btn-toggle-risk-heat', 'btn-toggle-3d'].forEach((id) => {
                document.getElementById(id).disabled = true;
            });
        }

        function endRouteDigitizingView() {
            const snapshot = state.routeDigitizingView;
            if (!snapshot) return;

            setBasemap(snapshot.basemap);
            Object.entries(snapshot.layerVisibility).forEach(([id, visibility]) => {
                map.setLayoutProperty(id, 'visibility', visibility);
            });
            state.is3D = snapshot.is3D;
            map.setTerrain(state.is3D ? { source: 'terrainSource', exaggeration: 1.8 } : null);
            map.easeTo({ pitch: snapshot.pitch, bearing: snapshot.bearing, duration: 350 });

            const terrainButton = document.getElementById('btn-toggle-3d');
            terrainButton.textContent = `Mode 3D: ${state.is3D ? 'ON' : 'OFF'}`;
            terrainButton.classList.toggle('active', state.is3D);
            ['select-basemap', 'btn-toggle-elev-heat', 'btn-toggle-risk-heat', 'btn-toggle-3d'].forEach((id) => {
                document.getElementById(id).disabled = false;
            });
            state.routeDigitizingView = null;
        }

        function setMode(nextMode) {
            if (nextMode === 'draw_route' && state.mode !== 'draw_route' && !state.mapLoaded) {
                showToast('Peta masih dimuat. Coba mulai digitasi lagi sebentar.', true);
                return;
            }

            if (state.mode === 'draw_route' && nextMode !== 'draw_route') {
                endRouteDigitizingView();
            } else if (state.mode !== 'draw_route' && nextMode === 'draw_route') {
                beginRouteDigitizingView();
            }

            state.mode = nextMode;
            const banner = document.getElementById('mode-banner');
            const panelRoute = document.getElementById('panel-draw-route');
            const panelHazard = document.getElementById('panel-add-hazard');
            const btnRoute = document.getElementById('btn-mode-route');
            const btnHazard = document.getElementById('btn-mode-hazard');

            panelRoute.style.display = 'none';
            panelHazard.style.display = 'none';
            btnRoute.classList.remove('active');
            btnHazard.classList.remove('active');
            banner.classList.remove('visible');
            map.getCanvas().style.cursor = '';
            state.draftRouteCoords = [];
            state.draftHazardCoord = null;
            updateDraftSources();

            if (nextMode === 'draw_route') {
                document.getElementById('sidebar').classList.remove('collapsed');
                panelRoute.style.display = 'block';
                btnRoute.classList.add('active');
                map.getCanvas().style.cursor = 'crosshair';
                banner.textContent = 'Mode Digitasi Jalan: Klik titik berurutan mengikuti badan jalan yang terlihat pada citra satelit murni';
                banner.classList.add('visible');
                updateDraftRouteStats();
            } else if (nextMode === 'add_hazard') {
                if (state.routes.length === 0) {
                    showToast('Buat minimal 1 jalur angkut terlebih dahulu.', true);
                    state.mode = 'view';
                    return;
                }
                document.getElementById('sidebar').classList.remove('collapsed');
                panelHazard.style.display = 'block';
                btnHazard.classList.add('active');
                map.getCanvas().style.cursor = 'crosshair';
                banner.textContent = 'Mode Lapor Bahaya: Klik lokasi bahaya pada peta';
                banner.classList.add('visible');
                document.getElementById('input-hazard-coords').value = '';
            }
        }

        function updateDraftSources() {
            if (!state.mapLoaded) return;
            const routeFeatures = [];
            if (state.draftRouteCoords.length >= 2) {
                routeFeatures.push({
                    type: 'Feature',
                    geometry: { type: 'LineString', coordinates: state.draftRouteCoords },
                    properties: {},
                });
            }
            state.draftRouteCoords.forEach((coord) => {
                routeFeatures.push({ type: 'Feature', geometry: { type: 'Point', coordinates: coord }, properties: {} });
            });
            map.getSource('draft-route-src').setData({ type: 'FeatureCollection', features: routeFeatures });

            const hazardFeatures = state.draftHazardCoord
                ? [{ type: 'Feature', geometry: { type: 'Point', coordinates: state.draftHazardCoord }, properties: {} }]
                : [];
            map.getSource('draft-hazard-src').setData({ type: 'FeatureCollection', features: hazardFeatures });
        }

        async function updateDraftRouteStats() {
            const pts = state.draftRouteCoords;
            document.getElementById('draft-point-count').textContent = pts.length;
            let total = 0;
            for (let i = 1; i < pts.length; i++) total += haversineMeters(pts[i - 1], pts[i]);
            document.getElementById('draft-distance').textContent = formatLength(total);

            if (pts.length > 0) {
                const last = pts[pts.length - 1];
                const elev = await getElevationAt(last[0], last[1]);
                document.getElementById('draft-last-elev').textContent = elev !== null ? `${Math.round(elev)} m dpl` : '-';
            } else {
                document.getElementById('draft-last-elev').textContent = '-';
            }
        }

        function populateHazardRouteSelect() {
            const select = document.getElementById('input-hazard-route');
            const currentVal = select.value;
            select.innerHTML = '';
            state.routes.forEach((r) => {
                const props = r.properties || {};
                const opt = document.createElement('option');
                opt.value = String(props.id);
                opt.textContent = `${props.name} (#${props.id})`;
                select.appendChild(opt);
            });
            if (currentVal && Array.from(select.options).some((o) => o.value === currentVal)) {
                select.value = currentVal;
            }
        }

        map.on('click', (e) => {
            const coord = [Number(e.lngLat.lng.toFixed(6)), Number(e.lngLat.lat.toFixed(6))];
            if (state.mode === 'draw_route') {
                state.draftRouteCoords.push(coord);
                updateDraftSources();
                updateDraftRouteStats();
            } else if (state.mode === 'add_hazard') {
                state.draftHazardCoord = coord;
                updateDraftSources();
                document.getElementById('input-hazard-coords').value = `[${coord[0]}, ${coord[1]}]`;
            }
        });

        // Tampilkan koordinat + elevasi DEM real-time saat kursor bergerak
        let elevHoverTimer = null;
        let lastHoverElev = '-';
        map.on('mousemove', (e) => {
            const lat = e.lngLat.lat;
            const lng = e.lngLat.lng;
            const pitch = Math.round(map.getPitch());
            document.getElementById('coord-bar').textContent =
                `Lat: ${lat.toFixed(5)}, Lng: ${lng.toFixed(5)} | Elev: ${lastHoverElev} | Pitch: ${pitch}°`;

            clearTimeout(elevHoverTimer);
            elevHoverTimer = setTimeout(async () => {
                const elev = await getElevationAt(lng, lat);
                lastHoverElev = elev !== null ? `${Math.round(elev)} m` : '-';
                document.getElementById('coord-bar').textContent =
                    `Lat: ${lat.toFixed(5)}, Lng: ${lng.toFixed(5)} | Elev: ${lastHoverElev} | Pitch: ${Math.round(map.getPitch())}°`;
            }, 60);
        });

        // =========================================================================
        // 9. SIMPAN JALUR, AUTO-DETEKSI BAHAYA, & UJI COBA KOORDINAT TARGET
        // =========================================================================
        async function extractAndSaveHazardsFromAnalysis(routeId, analysis) {
            if (!analysis?.samples?.length) return 0;

            // Pilih puncak bahaya yang terpisah minimal 60 m agar tidak menumpuk
            const candidates = [];
            for (const s of analysis.samples) {
                let type = null;
                let desc = '';

                if (s.cliffDrop >= 6) {
                    type = 'cliff';
                    desc = `Tepi jurang sisi ${s.cliffSide} (beda tinggi -${s.cliffDrop.toFixed(1)} m), sudut ${Math.round(s.turnAngle)}°, grade ${s.gradePct.toFixed(1)}%.`;
                } else if (s.turnAngle >= 40) {
                    type = 'blind_curve';
                    desc = `Tikungan tajam sudut ${Math.round(s.turnAngle)}° pada elevasi ${Math.round(s.elev)} m dpl.`;
                } else if (s.gradePct >= 8) {
                    type = 'slope';
                    desc = `Tanjakan/turunan curam grade ${s.gradePct.toFixed(1)}% pada elevasi ${Math.round(s.elev)} m dpl.`;
                }

                if (type) {
                    const tooClose = candidates.some((c) => haversineMeters(c.coord, s.coord) < 60);
                    if (!tooClose) {
                        candidates.push({ type, desc, coord: s.coord, score: s.riskScore });
                    }
                }
            }

            candidates.sort((a, b) => b.score - a.score);
            const top = candidates.slice(0, 5);

            for (const item of top) {
                await fetch('/api/hazard-points', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                    body: JSON.stringify({
                        haul_route_id: routeId,
                        type: item.type,
                        description: item.desc,
                        location: item.coord,
                    }),
                });
            }
            return top.length;
        }

        async function autoSaveDetectedHazards(routeId) {
            const analysis = state.routeAnalyses.get(routeId);
            if (!analysis) {
                showToast('Analisis medan belum tersedia untuk jalur ini.', true);
                return;
            }
            const count = await extractAndSaveHazardsFromAnalysis(routeId, analysis);
            if (count > 0) {
                showToast(`${count} titik bahaya otomatis berhasil disimpan dari analisis tikungan/jurang!`);
                await fetchRoutes(false);
            } else {
                showToast('Tidak ditemukan segmen kritis (tikungan >=40°, grade >=8%, atau jurang >=6m).');
            }
        }

        async function saveDraftRoute() {
            const name = document.getElementById('input-route-name').value.trim();
            if (!name) {
                showToast('Nama jalur angkut wajib diisi.', true);
                return;
            }
            if (state.draftRouteCoords.length < 2) {
                showToast('Klik minimal 2 titik pada peta.', true);
                return;
            }

            try {
                const coords = state.draftRouteCoords.slice();
                const autoSave = document.getElementById('chk-auto-detect-save').checked;

                const response = await fetch('/api/haul-routes', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                    body: JSON.stringify({ name, path: coords }),
                });
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || `HTTP ${response.status}`);

                const routeId = data.properties.id;
                let savedCount = 0;
                if (autoSave) {
                    const analysis = await analyzeRouteTerrain(coords);
                    savedCount = await extractAndSaveHazardsFromAnalysis(routeId, analysis);
                }

                document.getElementById('input-route-name').value = '';
                setMode('view');
                showToast(
                    savedCount > 0
                        ? `Jalur "${name}" disimpan dengan ${savedCount} titik bahaya otomatis!`
                        : `Jalur "${name}" berhasil disimpan!`
                );
                await fetchRoutes(false);
                renderElevationProfile(routeId, name);
            } catch (error) {
                showToast(`Gagal menyimpan jalur: ${error.message}`, true);
            }
        }

        async function saveDraftHazard() {
            if (!state.draftHazardCoord) {
                showToast('Klik lokasi titik bahaya di peta terlebih dahulu.', true);
                return;
            }
            const haulRouteId = Number(document.getElementById('input-hazard-route').value);
            const type = document.getElementById('input-hazard-type').value;
            const description = document.getElementById('input-hazard-desc').value.trim();
            const photoUrl = document.getElementById('input-hazard-photo').value.trim() || null;

            if (!haulRouteId || !description) {
                showToast('Pilih jalur angkut dan isi deskripsi kondisi.', true);
                return;
            }

            try {
                const response = await fetch('/api/hazard-points', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                    body: JSON.stringify({
                        haul_route_id: haulRouteId,
                        type,
                        description,
                        location: state.draftHazardCoord,
                        photo_url: photoUrl,
                    }),
                });
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || `HTTP ${response.status}`);

                document.getElementById('input-hazard-desc').value = '';
                document.getElementById('input-hazard-photo').value = '';
                setMode('view');
                showToast('Titik bahaya berhasil dilaporkan!');
                await fetchRoutes(false);
            } catch (error) {
                showToast(`Gagal menyimpan titik bahaya: ${error.message}`, true);
            }
        }

        async function updateHazardStatus(hazardId, newStatus, coords, routeName) {
            try {
                const response = await fetch(`/api/hazard-points/${hazardId}/status`, {
                    method: 'PATCH',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                    body: JSON.stringify({ status: newStatus }),
                });
                const data = await response.json();
                if (!response.ok) throw new Error(data.message || `HTTP ${response.status}`);

                showToast(`Status diperbarui menjadi "${statusConfig[newStatus]?.label || newStatus}".`);
                await fetchRoutes(false);
                if (data.properties) openHazardPopup({ ...data.properties, route_name: routeName }, coords);
            } catch (error) {
                showToast(`Gagal memperbarui status: ${error.message}`, true);
            }
        }

        async function deleteRoute(routeId, routeName) {
            if (!confirm(`Hapus jalur "${routeName}" beserta seluruh titik bahayanya?`)) return;
            try {
                const response = await fetch(`/api/haul-routes/${routeId}`, { method: 'DELETE', headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                state.routeAnalyses.delete(routeId);
                if (state.selectedRouteId === routeId) {
                    state.selectedRouteId = null;
                    document.getElementById('profile-panel').classList.remove('visible');
                }
                showToast(`Jalur "${routeName}" dihapus.`);
                await fetchRoutes(false);
            } catch (error) {
                showToast(`Gagal menghapus jalur: ${error.message}`, true);
            }
        }

        async function deleteHazardPoint(hazardId) {
            if (!confirm(`Hapus titik bahaya #${hazardId}?`)) return;
            try {
                const response = await fetch(`/api/hazard-points/${hazardId}`, { method: 'DELETE', headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                showToast('Titik bahaya dihapus.');
                await fetchRoutes(false);
            } catch (error) {
                showToast(`Gagal menghapus titik bahaya: ${error.message}`, true);
            }
        }

        // Uji coba di koordinat yang diminta pengguna: Lat -2.00957, Lng 116.00603
        async function runCoordinateTrial() {
            map.flyTo({ center: TEST_CENTER, zoom: 16.5, duration: 900 });
            setTimeout(() => calibrateElevationScaleForBounds(), 1000);

            const trialName = 'Uji Coba Koridor (-2.00957, 116.00603)';
            const existing = state.routes.find((r) => r.properties?.name === trialName);
            if (existing) {
                focusRoute(existing);
                showToast('Menampilkan jalur uji coba pada koordinat -2.00957, 116.00603.');
                return;
            }

            // Rute uji coba berbelok melintasi koordinat -2.00957, 116.00603 untuk menguji tikungan + DEM + jurang
            const trialPath = [
                [116.0022, -2.0114],
                [116.0041, -2.0108],
                [116.00603, -2.00957],
                [116.00655, -2.0078],
                [116.0086, -2.0084],
                [116.0098, -2.0069],
            ];

            try {
                const res = await fetch('/api/haul-routes', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
                    body: JSON.stringify({ name: trialName, path: trialPath }),
                });
                const created = await res.json();
                if (!res.ok) throw new Error(created.message || 'Gagal membuat jalur uji coba');

                const routeId = created.properties.id;
                const analysis = await analyzeRouteTerrain(trialPath);
                const savedCount = await extractAndSaveHazardsFromAnalysis(routeId, analysis);

                await fetchRoutes(false);
                renderElevationProfile(routeId, trialName);
                showToast(`Uji coba aktif di (-2.00957, 116.00603): ${savedCount} titik bahaya dianalisis dari DEM!`);
            } catch (err) {
                showToast(`Gagal menjalankan uji coba: ${err.message}`, true);
            }
        }

        // =========================================================================
        // 10. EVENT LISTENERS TOOLBAR & KONTROL
        // =========================================================================
        document.getElementById('select-basemap').addEventListener('change', (e) => {
            setBasemap(e.target.value);
        });

        document.getElementById('btn-toggle-elev-heat').addEventListener('click', (e) => {
            demState.showElevHeatmap = !demState.showElevHeatmap;
            map.setLayoutProperty('elev-heatmap-layer', 'visibility', demState.showElevHeatmap ? 'visible' : 'none');
            e.target.textContent = `Heatmap Ketinggian: ${demState.showElevHeatmap ? 'ON' : 'OFF'}`;
            e.target.classList.toggle('active', demState.showElevHeatmap);
        });

        document.getElementById('btn-toggle-risk-heat').addEventListener('click', (e) => {
            demState.showRiskHeatmap = !demState.showRiskHeatmap;
            const vis = demState.showRiskHeatmap ? 'visible' : 'none';
            map.setLayoutProperty('road-hazard-heatmap-layer', 'visibility', vis);
            map.setLayoutProperty('cliff-edge-layer', 'visibility', vis);
            e.target.textContent = `Heatmap Bahaya Jalan: ${demState.showRiskHeatmap ? 'ON' : 'OFF'}`;
            e.target.classList.toggle('active', demState.showRiskHeatmap);
        });

        document.getElementById('btn-toggle-3d').addEventListener('click', (e) => {
            state.is3D = !state.is3D;
            map.setTerrain(state.is3D ? { source: 'terrainSource', exaggeration: 1.8 } : null);
            map.easeTo({ pitch: state.is3D ? 55 : 0, bearing: state.is3D ? -15 : 0, duration: 700 });
            e.target.textContent = `Mode 3D: ${state.is3D ? 'ON' : 'OFF'}`;
            e.target.classList.toggle('active', state.is3D);
        });

        document.getElementById('btn-toggle-sidebar').addEventListener('click', () => {
            document.getElementById('sidebar').classList.toggle('collapsed');
        });

        document.getElementById('btn-toggle-legend').addEventListener('click', (e) => {
            const legend = document.getElementById('legend-panel');
            legend.classList.toggle('collapsed');
            e.target.textContent = legend.classList.contains('collapsed') ? '+' : '−';
        });

        document.getElementById('btn-close-profile').addEventListener('click', () => {
            state.selectedRouteId = null;
            document.getElementById('profile-panel').classList.remove('visible');
        });

        document.getElementById('btn-mode-route').addEventListener('click', () => {
            setMode(state.mode === 'draw_route' ? 'view' : 'draw_route');
        });
        document.getElementById('btn-mode-hazard').addEventListener('click', () => {
            setMode(state.mode === 'add_hazard' ? 'view' : 'add_hazard');
        });
        document.getElementById('btn-cancel-route').addEventListener('click', () => setMode('view'));
        document.getElementById('btn-cancel-hazard').addEventListener('click', () => setMode('view'));

        document.getElementById('btn-undo-route').addEventListener('click', () => {
            state.draftRouteCoords.pop();
            updateDraftSources();
            updateDraftRouteStats();
        });
        document.getElementById('btn-clear-route').addEventListener('click', () => {
            state.draftRouteCoords = [];
            updateDraftSources();
            updateDraftRouteStats();
        });

        document.getElementById('btn-save-route').addEventListener('click', saveDraftRoute);
        document.getElementById('btn-save-hazard').addEventListener('click', saveDraftHazard);
        document.getElementById('btn-test-coord').addEventListener('click', runCoordinateTrial);
        document.getElementById('btn-recalibrate-elev').addEventListener('click', calibrateElevationScaleForBounds);

        document.getElementById('btn-fit-all').addEventListener('click', () => {
            if (state.routes.length > 0) fitAllVisibleRoutes(state.routes);
            else map.flyTo({ center: TEST_CENTER, zoom: 16 });
        });

        document.getElementById('input-search').addEventListener('input', () => renderAll(false));
        document.querySelectorAll('.filter-type, .filter-status').forEach((el) => {
            el.addEventListener('change', () => renderAll(false));
        });
    </script>
</body>
</html>
