<?php
require_once "config/database.php";

// Mengambil ringkasan data SPKLU dari MySQL
$queryStatistik = $pdo->query("
    SELECT
        COUNT(*) AS total_lokasi,
        COUNT(DISTINCT kabupaten_kota) AS total_wilayah,
        MAX(daya_maks_kw) AS daya_tertinggi
    FROM spklu
");

$statistik = $queryStatistik->fetch();

$totalLokasi = (int) $statistik['total_lokasi'];
$totalWilayah = (int) $statistik['total_wilayah'];
$dayaTertinggi = (float) $statistik['daya_tertinggi'];

// Mengambil jumlah SPKLU berdasarkan kabupaten/kota
$queryWilayah = $pdo->query("
    SELECT
        kabupaten_kota,
        COUNT(*) AS jumlah
    FROM spklu
    WHERE kabupaten_kota IS NOT NULL
    AND kabupaten_kota <> ''
    GROUP BY kabupaten_kota
    ORDER BY jumlah DESC
");

$sebaranWilayah = $queryWilayah->fetchAll();

$jumlahTerbanyak = 0;
foreach ($sebaranWilayah as $wilayah) {
    if ($wilayah['jumlah'] > $jumlahTerbanyak) {
        $jumlahTerbanyak = (int) $wilayah['jumlah'];
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>EV-CHARGE DIY | Persebaran SPKLU Yogyakarta</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS Lokal -->
    <link rel="stylesheet" href="assets/css/style.css">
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
                    <a class="nav-link active" href="index.php">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="map.php">Peta SPKLU</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="data.php">Data SPKLU</a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-green ms-lg-2" href="map.php">
                        Jelajahi Peta
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>


<!-- HERO SECTION -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">

            <div class="col-lg-7">

                <div class="hero-badge mb-3">
                    <i class="bi bi-geo-alt-fill me-2"></i>
                    WEBGIS INFRASTRUKTUR KENDARAAN LISTRIK DIY
                </div>

                <h1 class="hero-title">
                    Temukan Lokasi
                    <span>SPKLU</span>
                    di Yogyakarta.
                </h1>

                <p class="hero-description">
                    Jelajahi persebaran Stasiun Pengisian Kendaraan
                    Listrik Umum (SPKLU) di Daerah Istimewa Yogyakarta
                    melalui informasi geografis yang interaktif dan informatif.
                </p>

                <div class="d-flex flex-wrap gap-3 mt-4">
                    <a href="map.php" class="btn btn-green btn-lg">
                        <i class="bi bi-map me-2"></i>
                        Lihat Peta SPKLU
                    </a>

                    <a href="data.php" class="btn btn-outline-green btn-lg">
                        <i class="bi bi-table me-2"></i>
                        Lihat Data
                    </a>
                </div>

                <div class="hero-note mt-4">
                    <i class="bi bi-info-circle me-2"></i>
                    Informasi lokasi SPKLU di lima kabupaten/kota DIY.
                </div>

            </div>


            <!-- HERO VISUAL -->
            <div class="col-lg-5">

                <div class="hero-visual">
                    <div class="visual-decoration decoration-one"></div>
                    <div class="visual-decoration decoration-two"></div>

                    <div class="charging-card">

                        <div class="charging-icon">
                            <i class="bi bi-ev-station-fill"></i>
                        </div>

                        <div class="charging-status">
                            <span class="status-dot"></span>
                            INVENTARISASI SPKLU DIY
                        </div>

                        <h3>Electric Vehicle<br>Charging Network</h3>

                        <p>
                            Informasi persebaran fasilitas pengisian
                            kendaraan listrik.
                        </p>

                        <div class="charging-line">
                            <span></span>
                        </div>

                        <div class="charging-footer">
                            <span>
                                <i class="bi bi-geo-alt-fill me-1"></i>
                                Yogyakarta
                            </span>

                            <span>EV-CHARGE DIY</span>
                        </div>

                    </div>

                    <div class="floating-icon floating-one">
                        <i class="bi bi-lightning-charge-fill"></i>
                    </div>

                    <div class="floating-icon floating-two">
                        <i class="bi bi-geo-alt-fill"></i>
                    </div>

                </div>

            </div>

        </div>
    </div>
</section>


<!-- STATISTIK -->
<section class="statistics-section">
    <div class="container">

        <div class="section-heading">
            <span class="section-label">RINGKASAN DATA</span>
            <h2>SPKLU dalam Angka</h2>
            <p>
                Gambaran umum infrastruktur pengisian kendaraan
                listrik berdasarkan data yang dihimpun.
            </p>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon green-icon">
                        <i class="bi bi-ev-station"></i>
                    </div>

                    <div class="stat-number">
                        <?= number_format($totalLokasi, 0, ',', '.') ?>
                    </div>

                    <div class="stat-title">
                        Lokasi SPKLU Terdata
                    </div>

                    <div class="stat-description">
                        Jumlah lokasi dalam database
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon blue-icon">
                        <i class="bi bi-geo-alt"></i>
                    </div>

                    <div class="stat-number">
                        <?= $totalWilayah ?>
                    </div>

                    <div class="stat-title">
                        Kabupaten/Kota
                    </div>

                    <div class="stat-description">
                        Cakupan wilayah di DIY
                    </div>
                </div>
            </div>


            <div class="col-md-4">
                <div class="stat-card">
                    <div class="stat-icon orange-icon">
                        <i class="bi bi-lightning-charge"></i>
                    </div>

                    <div class="stat-number">
                        <?= number_format($dayaTertinggi, 0, ',', '.') ?>
                        <small>kW</small>
                    </div>

                    <div class="stat-title">
                        Daya Maksimum Terdata
                    </div>

                    <div class="stat-description">
                        Nilai tertinggi pada database
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- SEBARAN WILAYAH -->
<section class="distribution-section" id="sebaran">
    <div class="container">

        <div class="row align-items-start g-5">

            <div class="col-lg-5">
                <span class="section-label">CAKUPAN WILAYAH</span>

                <h2 class="distribution-title">
                    Persebaran SPKLU
                    di Seluruh DIY
                </h2>

                <p class="distribution-description">
                    Data lokasi SPKLU dihimpun dari berbagai sumber
                    dan dikelompokkan berdasarkan kabupaten/kota
                    untuk memberikan gambaran persebaran
                    infrastruktur pengisian kendaraan listrik.
                </p>

                <a href="map.php" class="btn btn-green mt-3">
                    Lihat Persebaran
                    <i class="bi bi-arrow-right ms-2"></i>
                </a>
            </div>


            <div class="col-lg-7">

                <div class="distribution-card">

                    <h5 class="fw-bold mb-4">
                        Jumlah Lokasi per Wilayah
                    </h5>

                    <?php foreach ($sebaranWilayah as $wilayah): ?>

                        <?php
                            $namaWilayah = htmlspecialchars(
                                $wilayah['kabupaten_kota'],
                                ENT_QUOTES,
                                'UTF-8'
                            );

                            $jumlah = (int) $wilayah['jumlah'];

                            $persentase = $jumlahTerbanyak > 0
                                ? ($jumlah / $jumlahTerbanyak) * 100
                                : 0;
                        ?>

                        <div class="region-item">

                            <div class="d-flex justify-content-between mb-2">
                                <span class="region-name">
                                    <?= $namaWilayah ?>
                                </span>

                                <span class="region-count">
                                    <?= $jumlah ?> lokasi
                                </span>
                            </div>

                            <div class="progress region-progress">
                                <div class="progress-bar"
                                     role="progressbar"
                                     style="width: <?= $persentase ?>%"
                                     aria-valuenow="<?= $jumlah ?>"
                                     aria-valuemin="0"
                                     aria-valuemax="<?= $jumlahTerbanyak ?>">
                                </div>
                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </div>
    </div>
</section>


<!-- TENTANG -->
<section class="about-section">
    <div class="container text-center">

        <span class="section-label">TENTANG EV-CHARGE DIY</span>

        <h2>Informasi Lokasi dalam Satu Peta</h2>

        <p class="about-description">
            EV-CHARGE DIY merupakan WebGIS tematik yang menyajikan
            informasi lokasi dan karakteristik Stasiun Pengisian
            Kendaraan Listrik Umum di Daerah Istimewa Yogyakarta.
            Informasi disajikan melalui peta interaktif dan tabel
            data untuk memudahkan pengguna dalam mengenali
            persebaran fasilitas pengisian kendaraan listrik.
        </p>

        <div class="row g-4 mt-4 text-start">

            <div class="col-md-4">
                <div class="about-card">
                    <i class="bi bi-map"></i>
                    <h5>Peta Interaktif</h5>
                    <p>
                        Menampilkan lokasi SPKLU secara geografis
                        menggunakan peta digital.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="about-card">
                    <i class="bi bi-database"></i>
                    <h5>Informasi Terdata</h5>
                    <p>
                        Menyajikan informasi nama lokasi, operator,
                        daya, dan karakteristik pengisian.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="about-card">
                    <i class="bi bi-bar-chart-line"></i>
                    <h5>Informasi Persebaran</h5>
                    <p>
                        Memberikan gambaran jumlah lokasi SPKLU
                        berdasarkan kabupaten/kota.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>


<!-- SUMBER DATA -->
<section class="source-section">
    <div class="container">
        <div class="source-box">

            <div>
                <h5>Sumber dan Keterangan Data</h5>
                <p>
                    Data dihimpun dari EVdata, Open Charge Map,
                    serta informasi pembanding dari PLN dan sumber
                    pendukung lainnya. Informasi merupakan data
                    inventarisasi, bukan pemantauan ketersediaan
                    charger secara real-time.
                </p>
            </div>

            <i class="bi bi-database-check"></i>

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


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
