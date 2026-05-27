<?php
$conn = require __DIR__ . '/config/koneksi.php';
include 'header.php';
$paket = mysqli_query($conn, "SELECT * FROM paket_wisata ORDER BY harga ASC");
?>

<section class="page-header">
    <h1>Paket Wisata</h1>
    <p>Pilih paket yang sesuai dengan gaya liburanmu.</p>
</section>

<section class="packages package-page">
    <div class="package-grid">
        <?php while ($row = mysqli_fetch_assoc($paket)) : ?>
            <div class="package-card">
                <div class="package-icon"><i class="fa-solid <?= htmlspecialchars($row['icon']) ?>"></i></div>
                <h3><?= htmlspecialchars($row['nama']) ?></h3>
                <p><?= htmlspecialchars($row['deskripsi']) ?></p>
                <p><strong>Durasi:</strong> <?= htmlspecialchars($row['durasi']) ?></p>
                <ul>
                    <?php foreach (explode(',', $row['fasilitas']) as $fasilitas) : ?>
                        <li><i class="fa-solid fa-check"></i> <?= htmlspecialchars(trim($fasilitas)) ?></li>
                    <?php endforeach; ?>
                </ul>
                <a href="booking.php?paket=<?= urlencode($row['nama']) ?>" class="btn-primary">Rp<?= number_format($row['harga'], 0, ',', '.') ?></a>
            </div>
        <?php endwhile; ?>
    </div>
</section>

<?php include 'footer.php'; ?>
