<?php
$conn = require __DIR__ . '/config/koneksi.php';
include 'header.php';
$destinasi = mysqli_query($conn, "SELECT * FROM destinasi ORDER BY id DESC LIMIT 3");
$paket = mysqli_query($conn, "SELECT * FROM paket_wisata ORDER BY id ASC LIMIT 3");
?>

<section class="hero" id="home">
    <div class="hero-content">
        <div class="badge"><i class="fa-solid fa-location-dot"></i> Wisata Alam & Budaya Mentawai</div>
        <h1>Temukan Surga Tropis di <span>Mentawai</span></h1>
        <p>Jelajahi keindahan pantai, ombak kelas dunia, budaya lokal, dan petualangan alam yang tak terlupakan bersama Jelajah Mentawai.</p>
        <div class="hero-actions">
            <a href="destinasi.php" class="btn-primary"><i class="fa-solid fa-compass"></i> Mulai Jelajah</a>
            <a href="booking.php" class="btn-secondary"><i class="fa-solid fa-ticket"></i> Booking Sekarang</a>
        </div>
    </div>

    <div class="hero-card">
        <img src="https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=900&q=80" alt="Pantai Mentawai">
        <div class="hero-card-info">
            <div>
                <h3>Pantai Eksotis</h3>
                <p>Nikmati pasir putih, laut biru, dan sunset yang menawan.</p>
            </div>
            <div class="rating"><i class="fa-solid fa-star"></i> 4.9</div>
        </div>
    </div>
</section>

<section class="stats">
    <div class="stat-card"><i class="fa-solid fa-map-location-dot"></i><h3>25+</h3><p>Destinasi Wisata</p></div>
    <div class="stat-card"><i class="fa-solid fa-users"></i><h3>3K+</h3><p>Pengunjung Puas</p></div>
    <div class="stat-card"><i class="fa-solid fa-umbrella-beach"></i><h3>12+</h3><p>Pantai Populer</p></div>
    <div class="stat-card"><i class="fa-solid fa-star"></i><h3>4.8</h3><p>Rating Wisata</p></div>
</section>

<section>
    <div class="section-head">
        <span class="label">Destinasi Unggulan</span>
        <h2>Pilihan Tempat Wisata Terbaik</h2>
        <p>Pilih destinasi favoritmu dan rasakan pengalaman wisata alam, pantai, budaya, serta petualangan khas Mentawai.</p>
    </div>

    <div class="destination-grid">
        <?php while ($row = mysqli_fetch_assoc($destinasi)) : ?>
            <div class="destination-card">
                <div class="destination-img">
                    <img src="<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama']) ?>">
                    <span class="tag"><?= htmlspecialchars($row['kategori']) ?></span>
                </div>
                <div class="destination-body">
                    <h3><?= htmlspecialchars($row['nama']) ?></h3>
                    <p><?= htmlspecialchars($row['deskripsi']) ?></p>
                    <div class="card-bottom">
                        <span class="price">Rp<?= number_format($row['harga'], 0, ',', '.') ?></span>
                        <a href="booking.php" class="small-btn">Pesan</a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<section class="packages">
    <div class="section-head">
        <span class="label">Paket Wisata</span>
        <h2>Pilih Paket Sesuai Gaya Liburanmu</h2>
        <p>Dari liburan santai sampai petualangan seru, semua bisa kamu rencanakan dengan mudah.</p>
    </div>

    <div class="package-grid">
        <?php while ($row = mysqli_fetch_assoc($paket)) : ?>
            <div class="package-card">
                <div class="package-icon"><i class="fa-solid <?= htmlspecialchars($row['icon']) ?>"></i></div>
                <h3><?= htmlspecialchars($row['nama']) ?></h3>
                <p><?= htmlspecialchars($row['deskripsi']) ?></p>
                <ul>
                    <?php foreach (explode(',', $row['fasilitas']) as $fasilitas) : ?>
                        <li><i class="fa-solid fa-check"></i> <?= htmlspecialchars(trim($fasilitas)) ?></li>
                    <?php endforeach; ?>
                </ul>
                <a href="booking.php" class="btn-primary">Mulai Rp<?= number_format($row['harga'], 0, ',', '.') ?></a>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<section id="galeri">
    <div class="section-head">
        <span class="label">Galeri Wisata</span>
        <h2>Keindahan Mentawai dalam Gambar</h2>
        <p>Lihat sekilas suasana pantai, laut, budaya, dan petualangan yang bisa kamu nikmati.</p>
    </div>
    <div class="gallery-grid">
        <img src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=80" alt="Pantai">
        <img src="https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&w=900&q=80" alt="Laut">
        <img src="https://images.unsplash.com/photo-1502680390469-be75c86b636f?auto=format&fit=crop&w=900&q=80" alt="Surfing">
        <img src="https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=900&q=80" alt="Pulau">
    </div>
</section>

<?php include 'footer.php'; ?>
