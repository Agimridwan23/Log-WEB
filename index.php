<?php
session_start();
include "service/database.php";

$sql = "SELECT * FROM layanan LIMIT 3";
$result = $db->query($sql);

// Simpan ke array
$services = [];
while($row = $result->fetch_assoc()){
    $services[] = $row;
}

$go_link = isset($_SESSION["is_login"]) ? "dashboard.php" : "auth.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SINGSPOT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
:root {
    --pink-neon: #ff4fd8;
    --purple-neon: #9b4dff;
    --dark-bg: #0d0d0d;
}

/* Layout dasar */
body, html {
    height: 100%;
    margin: 0;
    overflow: hidden;
    font-family: 'Segoe UI', sans-serif;
    background: var(--dark-bg);
    color: white;
}

.navbar {
    background: transparent !important;
    z-index: 10;
}

.navbar-brand {
    color: var(--pink-neon) !important;
    font-size: 1.7rem;
}

.navbar-brand span {
    color: var(--purple-neon);
}

/* Hero layout */
.hero-container {
    height: 100vh;
    padding: 80px 40px 20px 40px;
    display: flex;
    gap: 20px;
}

.text-panel {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.main-heading {
    font-size: 5rem;
    font-weight: 800;
    line-height: 1;
    margin-bottom: 40px;
    margin-top: -40px;
    color: var(--pink-neon);
    text-shadow: 0 0 15px rgba(255,79,216,0.6);
}

/* Card style */
.service-card {
    flex: 1;
    border-radius: 40px;
    position: relative;
    overflow: hidden;
    transition: flex 0.5s cubic-bezier(0.25,1,0.5,1);
    cursor: pointer;
    box-shadow: 0 0 25px rgba(255,79,216,0.25);
}

.service-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    filter: brightness(0.65);
}

/* Vertical text */
.vertical-text {
    writing-mode: vertical-rl;
    transform: rotate(180deg);
    position: absolute;
    top: 30px;
    left: 20px;
    font-size: 1.5rem;
    font-weight: bold;
    color: rgba(255,255,255,0.6);
    letter-spacing: 2px;
    opacity: 1;
    transition: opacity .3s;
}

/* Title saat card besar */
.service-info {
    position: absolute;
    bottom: 30px;
    left: 30px;
    right: 30px;
    color: white;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.4s ease 0.1s;
}

.service-info h3 {
    font-size: 1.8rem;
    text-shadow: 0 0 10px rgba(155,77,255,0.6);
}

/* Logika interaksi */
.service-card:first-of-type {
    flex: 2;
}

.service-card:first-of-type .service-info {
    opacity: 1;
    transform: translateY(0);
}

.service-card:first-of-type .vertical-text {
    opacity: 0;
}

.hero-container:hover .service-card:first-of-type {
    flex: 1;
}

.hero-container:hover .service-card:first-of-type .service-info {
    opacity: 0;
    transform: translateY(20px);
}

.hero-container:hover .service-card:first-of-type .vertical-text {
    opacity: 1;
}

.service-card:hover {
    flex: 2 !important;
}

.service-card:hover .service-info {
    opacity: 1 !important;
    transform: translateY(0) !important;
}

.service-card:hover .vertical-text {
    opacity: 0 !important;
}

/* Button GO */
.action-box {
    background: rgba(255,79,216,0.15);
    border: 2px solid rgba(255,79,216,0.35);
    padding: 20px;
    border-radius: 20px;
    width: 80%;
    backdrop-filter: blur(5px);
}

.btn-go {
    background: var(--pink-neon);
    color: white;
    width: 100%;
    height: 60px;
    border-radius: 15px;
    border: none;
    font-weight: bold;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: transform .2s, box-shadow .2s;
    text-decoration: none;
}

.btn-go:hover {
    transform: scale(1.1);
    box-shadow: 0 0 20px rgba(255,79,216,0.7);
}
</style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light fixed-top">
    <div class="container-fluid px-5">
        <a class="navbar-brand fw-bold" href="#">SING<span>SPOT</span></a>
        <div class="ms-auto">
            <?php if(isset($_SESSION['is_login'])): ?>
                <a href="dashboard.php" class="btn btn-dark rounded-pill px-4">Dashboard</a>
            <?php else: ?>
                <a href="auth.php" class="btn btn-dark rounded-pill px-4">Login / Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<div class="hero-container">

    <div class="text-panel">
        <h1 class="main-heading">Sing.<br>Chill.<br>Repeat.</h1>

        <div class="action-box">
            <a href="<?= $go_link ?>" class="btn-go">Go</a>
        </div>
    </div>

    <?php foreach($services as $service): ?>
        <div class="service-card">
            <img src="<?= $service['gambar'] ?>" class="service-img">

            <div class="vertical-text">
                <?= strtoupper(explode(' ', $service['nama_layanan'])[0]) ?>
            </div>

            <div class="service-info">
                <h3 class="fw-bold mb-0"><?= $service['nama_layanan'] ?></h3>
            </div>
        </div>
    <?php endforeach; ?>

    <?php if(count($services) < 3): ?>
        <div class="service-card d-flex align-items-center justify-content-center" style="background:#444;">
            <h3 class="text-white">Coming Soon</h3>
        </div>
    <?php endif; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
