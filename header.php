<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jelajah Mentawai - Wisata Alam & Budaya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<nav class="navbar">
    <a href="index.php" class="logo">
        <span><i class="fa-solid fa-water"></i></span>
        Jelajah Mentawai
    </a>

    <ul class="nav-menu" id="navMenu">
        <li><a class="<?= $current_page == 'index.php' ? 'active' : '' ?>" href="index.php">Home</a></li>
        <li><a class="<?= $current_page == 'destinasi.php' ? 'active' : '' ?>" href="destinasi.php">Destinasi</a></li>
        <li><a class="<?= $current_page == 'paket.php' ? 'active' : '' ?>" href="paket.php">Paket</a></li>
        <li><a class="<?= $current_page == 'booking.php' ? 'active' : '' ?>" href="booking.php">Booking</a></li>
        <li><a class="<?= $current_page == 'kontak.php' ? 'active' : '' ?>" href="kontak.php">Kontak</a></li>
    </ul>

    <a href="booking.php" class="nav-btn">Pesan Tiket</a>
    <div class="menu-toggle" id="menuToggle"><i class="fa-solid fa-bars"></i></div>
</nav>
