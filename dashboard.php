<?php
    session_start();
    include "service/database.php";
    
    if (!isset($_SESSION["is_login"])) {
        header("location: auth.php");
        exit();
    }

    if (isset($_POST["logout"])) {
        session_unset();
        session_destroy();
        header("location: index.php");
        exit();
    }

    $sql = "SELECT * FROM layanan";
    $result = $db->query($sql);

    $services = $result->fetch_all(MYSQLI_ASSOC);
    $service_slides = array_chunk($services, 3);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Member - SingSpot</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            background: #0d0d14;
            font-family: 'Segoe UI', sans-serif;
            color: #fff;
        }

        .navbar {
            background: #15151f;
            box-shadow: 0 2px 15px rgba(255,0,205,0.2);
        }

        .navbar-brand {
            color: #ff33cc !important;
        }

        .section-title {
            font-weight: 800;
            color: #fff;
            margin-bottom: 30px;
            position: relative;
        }
        .section-title::after {
            content: '';
            display: block;
            width: 50%;
            height: 4px;
            background: linear-gradient(90deg, #ff33cc, #6633ff);
            margin-top: 5px;
            border-radius: 3px;
        }

        .service-card {
            border-radius: 15px;
            overflow: hidden;
            transition: 0.3s;
            background: #1a1a26;
            color: #fff;
            min-height: 430px;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(255,0,205,0.15);
        }

        .service-img {
            height: 200px;
            object-fit: cover;
        }

        .carousel-control-prev-icon,
        .carousel-control-next-icon {
            background-color: #ff33cc;
            border-radius: 50%;
        }

        .info-box {
            background: #1a1a26;
            padding: 30px;
            border-radius: 20px;
            color: #ccc;
            box-shadow: 0 5px 15px rgba(255,0,205,0.1);
        }

        .btn-dark {
            background: linear-gradient(90deg, #ff33cc, #6633ff) !important;
            border: none;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container px-5">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-microphone-lines me-2"></i>SingSpot
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item me-3">
                        <span class="fw-bold text-light">Halo, <?= $_SESSION["username"] ?>!</span>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="">
                            <button type="submit" name="logout" class="btn btn-outline-danger btn-sm rounded-pill px-4">Logout</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-top: 100px;">
        <div class="p-5 rounded-4 mb-5 d-flex align-items-center justify-content-between"
            style="background: #1a1a26;">
            <div>
                <h1 class="fw-bold text-white">Selamat Datang di SingSpot</h1>
                <p class="text-muted mb-0">Booking ruang karaoke aesthetic ala Korea dengan mudah & cepat.</p>
            </div>

            <i class="fas fa-music text-primary opacity-25 d-none d-md-block" style="font-size: 5rem;"></i>
        </div>

        <div class="mb-5">
            <h3 class="section-title">Room Karaoke</h3>

            <div id="serviceCarousel" class="carousel slide" data-bs-ride="false">
                <div class="carousel-inner">

                    <?php if (empty($service_slides)): ?>
                        <p class="text-center">Belum ada data layanan.</p>
                    <?php else: ?>
                        <?php foreach ($service_slides as $i => $slide): ?>
                            <div class="carousel-item <?= $i == 0 ? 'active' : '' ?>">
                                <div class="row g-4">

                                    <?php foreach ($slide as $service): ?>
                                        <div class="col-md-4">
                                            <div class="service-card">
                                                <img src="<?= $service['gambar'] ?>" class="service-img w-100" alt="<?= $service['nama_layanan'] ?>">

                                                <div class="card-body p-4">
                                                    <h5 class="fw-bold text-white"><?= $service['nama_layanan'] ?></h5>
                                                    <p class="small text-light"><?= $service['deskripsi'] ?></p>
                                                </div>

                                                <div class="card-footer bg-transparent border-0 p-4 pt-0">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <h5 class="fw-bold mb-0" style="color:#ff33cc;">
                                                            Rp <?= number_format($service['harga'], 0, ',', '.') ?>
                                                        </h5>
                                                        <button class="btn btn-sm btn-dark rounded-pill px-3">
                                                            Booking
                                                        </button>
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    <?php endforeach; ?>

                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>

                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#serviceCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#serviceCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>

            </div>
        </div>

        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <div class="info-box">
                    <h3 class="section-title">Tentang SingSpot</h3>
                    <p>
                        SingSpot hadir untuk kamu yang ingin ngerasain vibes karaoke ala Korea.
                        Ruangan nyaman, lampu neon aesthetic, dan sound system yang mantap 
                        bikin pengalaman karaoke kamu makin seru.  
                        Booking cepat, harga jelas, dan cocok buat hangout bareng teman-teman.
                    </p>
                </div>
            </div>

            <div class="col-md-6">
                <div class="info-box">
                    <h3 class="section-title">Lokasi Kami</h3>
                    <div class="map-container">
                        <iframe 
                            src="https://maps.google.com/maps?q=Jakarta&t=&z=13&ie=UTF8&iwloc=&output=embed">
                        </iframe>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
