<?php
$conn = require __DIR__ . '/config/koneksi.php';
include 'header.php';
$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($conn, $_GET['keyword']) : '';
if ($keyword) {
    $destinasi = mysqli_query($conn, "SELECT * FROM destinasi WHERE nama LIKE '%$keyword%' OR kategori LIKE '%$keyword%' ORDER BY id DESC");
} else {
    $destinasi = mysqli_query($conn, "SELECT * FROM destinasi ORDER BY id DESC");
}
?>

<section class="page-header">
    <h1>Destinasi Wisata</h1>
    <p>Temukan tempat wisata terbaik di Kepulauan Mentawai.</p>
</section>

<section>
    <form class="search-box" method="GET">
        <input type="text" name="keyword" placeholder="Cari destinasi atau kategori..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit"><i class="fa-solid fa-search"></i> Cari</button>
    </form>

    <div class="destination-grid">
        <?php if (mysqli_num_rows($destinasi) > 0) : ?>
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
                            <a href="booking.php?destinasi=<?= urlencode($row['nama']) ?>" class="small-btn">Pesan</a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else : ?>
            <p class="empty-text">Destinasi tidak ditemukan.</p>
        <?php endif; ?>
    </div>
</section>

<?php include 'footer.php'; ?>
