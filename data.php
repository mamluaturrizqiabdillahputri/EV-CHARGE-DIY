<?php
require_once "config/database.php";

// Mengambil kata pencarian dari pengguna
$cari = trim($_GET['cari'] ?? '');

// Mengambil data SPKLU dari MySQL
if ($cari !== '') {

    $query = $pdo->prepare("
        SELECT *
        FROM spklu
        WHERE nama_spklu LIKE :cari
        OR alamat LIKE :cari
        OR kabupaten_kota LIKE :cari
        OR operator LIKE :cari
        ORDER BY nama_spklu
    ");

    $query->execute([
        'cari' => "%$cari%"
    ]);

} else {

    $query = $pdo->query("
        SELECT *
        FROM spklu
        ORDER BY nama_spklu
    ");

}

// Menyimpan hasil query
$dataSPKLU = $query->fetchAll();
$totalData = count($dataSPKLU);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Data SPKLU | EV-CHARGE DIY</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- CSS Website -->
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
                    <a class="nav-link" href="index.php">Beranda</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="map.php">Peta SPKLU</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link active" href="data.php">Data SPKLU</a>
                </li>

                <li class="nav-item">
                    <a class="btn btn-green ms-lg-2" href="map.php">
                        Lihat Peta
                    </a>
                </li>

            </ul>
        </div>
    </div>
</nav>


<!-- HALAMAN DATA -->
<section class="data-page">
    <div class="container">

        <div class="map-heading">

            <span class="section-label">DATABASE EV-CHARGE DIY</span>

            <h1>Data Lokasi SPKLU</h1>

            <p>
                Daftar informasi Stasiun Pengisian Kendaraan Listrik Umum
                di Daerah Istimewa Yogyakarta.
            </p>

            <div class="map-total">
                <i class="bi bi-database me-2"></i>
                <?= $totalData ?> data ditemukan
            </div>

        </div>


        <!-- PENCARIAN DATA -->
        <div class="map-card p-3 mb-4">

            <form method="GET" action="data.php" class="row g-2">

                <div class="col-md-10">
                    <input
                        type="text"
                        name="cari"
                        class="form-control"
                        placeholder="Cari nama, alamat, kabupaten/kota, atau operator..."
                        value="<?= htmlspecialchars($cari, ENT_QUOTES, 'UTF-8') ?>"
                    >
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-green w-100">
                        <i class="bi bi-search me-1"></i>
                        Cari
                    </button>
                </div>

            </form>

        </div>


        <!-- TABEL DATA -->
        <div class="map-card">

            <div class="map-card-header">

                <div>
                    <h5>Daftar SPKLU</h5>
                    <p class="mb-0">
                        Informasi lokasi dan karakteristik SPKLU.
                    </p>
                </div>

                <a href="data.php" class="btn btn-outline-green btn-sm">
                    <i class="bi bi-arrow-clockwise me-1"></i>
                    Reset
                </a>

            </div>


            <div class="table-responsive">

                <table class="table table-hover table-striped table-evcharge align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama SPKLU</th>
                            <th>Kabupaten/Kota</th>
                            <th>Operator</th>
                            <th>Daya Maksimum</th>
                            <th>Jenis Arus</th>
                            <th>Konektor</th>
                            <th>Alamat</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php if ($totalData > 0): ?>

                            <?php $nomor = 1; ?>

                            <?php foreach ($dataSPKLU as $data): ?>

                                <tr>

                                    <td><?= $nomor++ ?></td>

                                    <td>
                                        <strong>
                                            <?= htmlspecialchars(
                                                $data['nama_spklu'] ?? '-',
                                                ENT_QUOTES,
                                                'UTF-8'
                                            ) ?>
                                        </strong>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $data['kabupaten_kota'] ?? '-',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $data['operator'] ?? '-',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?php if (
                                            $data['daya_maks_kw'] !== null &&
                                            $data['daya_maks_kw'] !== ''
                                        ): ?>

                                            <?= number_format(
                                                (float) $data['daya_maks_kw'],
                                                0,
                                                ',',
                                                '.'
                                            ) ?> kW

                                        <?php else: ?>

                                            -

                                        <?php endif; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $data['jenis_arus'] ?? '-',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $data['konektor'] ?? '-',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars(
                                            $data['alamat'] ?? '-',
                                            ENT_QUOTES,
                                            'UTF-8'
                                        ) ?>
                                    </td>

                                </tr>

                            <?php endforeach; ?>

                        <?php else: ?>

                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    Data SPKLU tidak ditemukan.
                                </td>
                            </tr>

                        <?php endif; ?>

                    </tbody>

                </table>

            </div>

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