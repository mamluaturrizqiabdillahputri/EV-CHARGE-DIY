<?php
require_once "config/database.php";

// Mengambil data SPKLU dari MySQL
$query = $pdo->query("
    SELECT
        id,
        nama_spklu,
        alamat,
        kabupaten_kota,
        operator,
        daya_maks_kw,
        jenis_arus,
        konektor,
        akses,
        latitude,
        longitude
    FROM spklu
    WHERE latitude IS NOT NULL
    AND longitude IS NOT NULL
    ORDER BY nama_spklu
");

$dataSPKLU = $query->fetchAll();

// Mengubah data PHP menjadi JSON agar dapat dibaca JavaScript
$jsonSPKLU = json_encode(
    $dataSPKLU,
    JSON_UNESCAPED_UNICODE |
    JSON_HEX_TAG |
    JSON_HEX_APOS |
    JSON_HEX_AMP |
    JSON_HEX_QUOT
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Peta SPKLU | EV-CHARGE DIY</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- Leaflet CSS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css">

    <!-- Leaflet MarkerCluster CSS -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/MarkerCluster.css">
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css">

    <!-- CSS Website -->
    <link rel="stylesheet" href="assets/css/style.css?v=6">

    <!-- CSS khusus halaman peta -->
    <style>
        .map-page {
            padding: 45px 0 65px;
            background: #F7FAF8;
            min-height: 80vh;
        }
        .map-heading {
            margin-bottom: 25px;
        }
        .map-heading h1 {
            color: #174B35;
            font-weight: 750;
            font-size: 34px;
            margin-top: 10px;
        }
        .map-heading p {
            color: #718078;
            margin-bottom: 12px;
        }
        .map-total {
            display: inline-block;
            background: #E8F5EC;
            color: #24865A;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }
        .map-card {
            background: #FFFFFF;
            border: 1px solid #E4EDE6;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(20, 60, 40, 0.06);
        }
        .map-card-header {
            padding: 20px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }
        .map-card-header h5 {
            color: #174B35;
            font-weight: 700;
            margin-bottom: 4px;
        }
        .map-card-header p {
            color: #718078;
            font-size: 13px;
        }
        .map-status {
            color: #24865A;
            background: #E8F5EC;
            padding: 7px 12px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }
        .map-status span {
            display: inline-block;
            width: 7px;
            height: 7px;
            background: #24865A;
            border-radius: 50%;
            margin-right: 5px;
        }
        #map {
            width: 100%;
            height: 600px;
            z-index: 1;
        }
        .map-information {
            margin-top: 18px;
            padding: 15px;
            background: #EAF4ED;
            color: #55715F;
            border-radius: 10px;
            font-size: 13px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        /* MARKER PIN RAPI (24x24 px) */
        .spklu-marker-wrap {
            background: transparent;
            border: none;
        }
        .spklu-pin {
            width: 24px;
            height: 24px;
            border-radius: 50% 50% 50% 0;
            transform: rotate(-45deg);
            border: 2px solid #FFFFFF;
            box-shadow: 0 2px 7px rgba(0, 0, 0, 0.28);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .spklu-pin i {
            transform: rotate(45deg);
            color: #FFFFFF;
            font-size: 11px;
            line-height: 1;
        }
        .spklu-pin:hover {
            transform: rotate(-45deg) scale(1.22);
            box-shadow: 0 5px 12px rgba(0, 0, 0, 0.35);
        }

        /* WARNA CLUSTER NETRAL (HIJAU TUA TEMA) */
        .marker-cluster-small,
        .marker-cluster-medium,
        .marker-cluster-large {
            background-color: rgba(23, 75, 53, 0.25);
        }
        .marker-cluster-small div,
        .marker-cluster-medium div,
        .marker-cluster-large div {
            background-color: #174B35;
            color: #FFFFFF;
            font-weight: 700;
            font-size: 12px;
        }

        /* POPUP & LEGENDA */
        .spklu-popup h6 {
            color: #174B35;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .spklu-popup p {
            font-size: 12px;
            margin-bottom: 5px;
            color: #56645B;
        }
        .map-legend {
            background: #FFFFFF;
            padding: 13px 16px;
            border-radius: 9px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
            line-height: 1.8;
            font-size: 12px;
        }
        .map-legend strong {
            display: block;
            margin-bottom: 6px;
            color: #174B35;
        }
        .legend-dot {
            display: inline-block;
            width: 11px;
            height: 11px;
            border-radius: 50%;
            margin-right: 7px;
            vertical-align: middle;
        }
        @media (max-width: 576px) {
            .map-heading h1 { font-size: 27px; }
            .map-card-header { flex-direction: column; align-items: flex-start; }
            #map { height: 500px; }
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-light bg-white sticky-top">
    <div class="container">

        <a class="navbar-brand fw-bold" href="index.php">
            <span class="brand-icon">
                <i class="bi bi-lightning-charge-fill"></i>
            </span>
            EV-CHARGE <span class="brand-highlight">DIY</span>
        </a>

        <button class="navbar-toggler" type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarMenu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-3">

                <li class="nav-item">
                    <a class="nav-link" href="index.php">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="map.php">Peta SPKLU</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="data.php">Data SPKLU</a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-green ms-lg-2" href="index.php">
                        Halaman Utama
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>


<!-- JUDUL HALAMAN -->
<section class="map-page">
    <div class="container">

        <div class="map-heading">
            <span class="section-label">WEBGIS EV-CHARGE DIY</span>

            <h1>Persebaran Lokasi SPKLU</h1>

            <p>
                Jelajahi lokasi Stasiun Pengisian Kendaraan Listrik Umum
                di Daerah Istimewa Yogyakarta melalui peta interaktif.
            </p>

            <div class="map-total">
                <i class="bi bi-geo-alt-fill"></i>
                <?= count($dataSPKLU) ?> lokasi SPKLU terdata
            </div>
        </div>


        <!-- PETA -->
        <div class="map-card">

            <div class="map-card-header">
                <div>
                    <h5>Peta Interaktif SPKLU DIY</h5>
                    <p class="mb-0">
                        Gunakan kontrol layer di kanan atas untuk menyaring daya pengisian atau mengganti basemap.
                    </p>
                </div>

                <span class="map-status">
                    <span></span>
                    Data terhubung
                </span>
            </div>

            <div id="map"></div>

        </div>


        <!-- KETERANGAN -->
        <div class="map-information">
            <i class="bi bi-info-circle"></i>
            <span>
                Data peta merupakan inventarisasi lokasi SPKLU
                berdasarkan sumber data yang telah dihimpun dan diverifikasi.
            </span>
        </div>

    </div>
</section>


<!-- FOOTER -->
<footer class="footer">
    <div class="container">

        <div class="d-flex flex-column flex-md-row
                    justify-content-between align-items-center gap-3">

            <div>
                <strong>EV-CHARGE DIY</strong>
                <p class="mb-0">
                    WebGIS Persebaran SPKLU di Daerah Istimewa Yogyakarta
                </p>
            </div>

            <div class="footer-copy">
                &copy; <?= date('Y') ?> EV-CHARGE DIY
            </div>

        </div>

    </div>
</footer>


<!-- DATA MYSQL UNTUK LEAFLET -->
<script>
    const dataSPKLU = <?= $jsonSPKLU ?: '[]' ?>;
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Leaflet JS -->
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Leaflet MarkerCluster JS -->
<script src="https://cdn.jsdelivr.net/npm/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>

<!-- Script Peta Interaktif -->
<script>
    // Membuat peta
    const map = L.map('map').setView([-7.8, 110.37], 10);

    // 1. Pilihan Basemap
    const osm = L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution: '&copy; OpenStreetMap contributors'
        }
    ).addTo(map);

    const googleStreets = L.tileLayer(
        'https://mt1.google.com/vt/lyrs=m&x={x}&y={y}&z={z}',
        {
            attribution: '&copy; Google Maps'
        }
    );

    const esriImagery = L.tileLayer(
        'https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}',
        {
            attribution: 'Tiles &copy; Esri'
        }
    );

    // 2. Grup Cluster Utama (menampung marker dari kelas yang sedang dicentang)
    const clusterGroup = L.markerClusterGroup({
        maxClusterRadius: 40,
        disableClusteringAtZoom: 13
    }).addTo(map);

    // 3. Layer Filter per Kelas Daya (untuk checkbox di Control Panel)
    const layerKelas1 = L.layerGroup().addTo(map); // <= 22 kW
    const layerKelas2 = L.layerGroup().addTo(map); // > 22 - 60 kW
    const layerKelas3 = L.layerGroup().addTo(map); // > 60 - 120 kW
    const layerKelas4 = L.layerGroup().addTo(map); // > 120 kW

    const markerPerKelas = {
        kelas1: [],
        kelas2: [],
        kelas3: [],
        kelas4: []
    };

    // 4. Layer WMS GeoServer (opsional, tidak dicentang di awal agar tidak dobel)
    const layerWMS = L.tileLayer.wms(
        'http://localhost:8080/geoserver/evcharge_diy/wms',
        {
            layers: 'evcharge_diy:vw_spklu_diy',
            format: 'image/png',
            transparent: true,
            version: '1.1.1'
        }
    );

    // Kontrol Basemap & Filter Layer
    const baseMaps = {
        "OpenStreetMap": osm,
        "Google Streets": googleStreets,
        "Esri Satelit": esriImagery
    };

    const overlayMaps = {
        "≤ 22 kW (Biru)": layerKelas1,
        "> 22–60 kW (Hijau)": layerKelas2,
        "> 60–120 kW (Kuning)": layerKelas3,
        "> 120 kW (Merah)": layerKelas4,
        "SPKLU WMS (GeoServer)": layerWMS
    };

    L.control.layers(baseMaps, overlayMaps, { collapsed: false }).addTo(map);

    // Warna berdasarkan daya maksimum
    function warnaMarker(daya) {
        if (daya <= 22) return '#4A90E2';
        if (daya <= 60) return '#27AE60';
        if (daya <= 120) return '#F2C94C';
        return '#E65353';
    }

    // Membuat ikon pin petir (24x24 px)
    function buatIkonSPKLU(daya) {
        const warna = warnaMarker(daya);
        return L.divIcon({
            className: 'spklu-marker-wrap',
            html: `<div class="spklu-pin" style="background:${warna};"><i class="bi bi-lightning-charge-fill"></i></div>`,
            iconSize: [24, 24],
            iconAnchor: [12, 24],
            popupAnchor: [0, -22]
        });
    }

    // Amankan teks popup
    function escapeHTML(teks) {
        return String(teks ?? '-').replace(/[&<>"']/g, function (karakter) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[karakter];
        });
    }

    // Isi popup
    function buatPopup(props) {
        return `
            <div class="spklu-popup">
                <h6>${escapeHTML(props.nama_spklu)}</h6>
                <p><b>Alamat:</b> ${escapeHTML(props.alamat)}</p>
                <p><b>Kabupaten/Kota:</b> ${escapeHTML(props.kabupaten_kota)}</p>
                <p><b>Operator:</b> ${escapeHTML(props.operator)}</p>
                <p><b>Daya Maksimum:</b> ${escapeHTML(props.daya_maks_kw)} kW</p>
                <p><b>Jenis Arus:</b> ${escapeHTML(props.jenis_arus)}</p>
                <p><b>Konektor:</b> ${escapeHTML(props.konektor)}</p>
                <p><b>Akses:</b> ${escapeHTML(props.akses)}</p>
            </div>
        `;
    }

    // Mengelompokkan marker ke masing-masing kelas daya
    const posisi = [];

    dataSPKLU.forEach(function (spklu) {
        const lat = Number(spklu.latitude);
        const lng = Number(spklu.longitude);
        if (!Number.isFinite(lat) || !Number.isFinite(lng)) return;

        const daya = Number(spklu.daya_maks_kw);

        const marker = L.marker([lat, lng], {
            icon: buatIkonSPKLU(daya),
            title: spklu.nama_spklu || 'SPKLU'
        });

        marker.bindPopup(buatPopup(spklu));

        if (daya <= 22) {
            markerPerKelas.kelas1.push(marker);
        } else if (daya <= 60) {
            markerPerKelas.kelas2.push(marker);
        } else if (daya <= 120) {
            markerPerKelas.kelas3.push(marker);
        } else {
            markerPerKelas.kelas4.push(marker);
        }

        posisi.push([lat, lng]);
    });

    // Fungsi memperbarui cluster saat checkbox kelas dicentang / dihapus centangnya
    function perbaruiCluster() {
        clusterGroup.clearLayers();
        if (map.hasLayer(layerKelas1)) clusterGroup.addLayers(markerPerKelas.kelas1);
        if (map.hasLayer(layerKelas2)) clusterGroup.addLayers(markerPerKelas.kelas2);
        if (map.hasLayer(layerKelas3)) clusterGroup.addLayers(markerPerKelas.kelas3);
        if (map.hasLayer(layerKelas4)) clusterGroup.addLayers(markerPerKelas.kelas4);
    }

    perbaruiCluster();
    map.on('overlayadd overlayremove', perbaruiCluster);

    if (posisi.length > 0) {
        map.fitBounds(posisi, { padding: [30, 30] });
    }

    // Legenda daya maksimum pengisian
    const legend = L.control({ position: 'bottomright' });

    legend.onAdd = function () {
        const div = L.DomUtil.create('div', 'map-legend');
        div.innerHTML = `
            <strong>Daya Maksimum Pengisian</strong>
            <div><span class="legend-dot" style="background:#4A90E2;"></span>≤ 22 kW</div>
            <div><span class="legend-dot" style="background:#27AE60;"></span>&gt; 22–60 kW</div>
            <div><span class="legend-dot" style="background:#F2C94C;"></span>&gt; 60–120 kW</div>
            <div><span class="legend-dot" style="background:#E65353;"></span>&gt; 120 kW</div>
            <div style="margin-top:4px; padding-top:4px; border-top:1px solid #eee;">
                <span class="legend-dot" style="background:#174B35;"></span>Kelompok titik (Cluster)
            </div>
        `;
        return div;
    };

    legend.addTo(map);
</script>

</body>
</html>