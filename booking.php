<?php
$conn = require __DIR__ . '/config/koneksi.php';
include 'header.php';
$destinasi = mysqli_query($conn, "SELECT * FROM destinasi ORDER BY nama ASC");
$paket = mysqli_query($conn, "SELECT * FROM paket_wisata ORDER BY nama ASC");
$selected_destinasi = isset($_GET['destinasi']) ? $_GET['destinasi'] : '';
$selected_paket = isset($_GET['paket']) ? $_GET['paket'] : '';
?>

<section class="page-header">
    <h1>Booking Tiket</h1>
    <p>Isi data pemesanan wisata Mentawai.</p>
</section>

<section class="booking">
    <div class="booking-text">
        <h2>Pesan Tiket Wisata dengan Mudah</h2>
        <p>Isi form pemesanan untuk memilih destinasi, tanggal kunjungan, jumlah pengunjung, dan paket wisata yang kamu inginkan.</p>
        <div class="booking-list">
            <div><i class="fa-solid fa-circle-check"></i> Proses cepat dan mudah</div>
            <div><i class="fa-solid fa-circle-check"></i> Pilihan destinasi lengkap</div>
            <div><i class="fa-solid fa-circle-check"></i> Cocok untuk individu, keluarga, dan rombongan</div>
        </div>
    </div>

    <form class="booking-form" method="POST" action="proses_booking.php">
        <?php if (isset($_GET['status']) && $_GET['status'] == 'success') : ?>
            <div class="alert success">Pemesanan berhasil dikirim. Admin akan menghubungi kamu melalui WhatsApp.</div>
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" placeholder="Masukkan nama" required>
            </div>
            <div class="form-group">
                <label>No. WhatsApp</label>
                <input type="tel" name="whatsapp" placeholder="08xxxxxxxxxx" required>
            </div>
            <div class="form-group">
                <label>Destinasi</label>
                <select name="destinasi" required>
                    <option value="">Pilih destinasi</option>
                    <?php while ($row = mysqli_fetch_assoc($destinasi)) : ?>
                        <option value="<?= htmlspecialchars($row['nama']) ?>" <?= $selected_destinasi == $row['nama'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($row['nama']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Tanggal Kunjungan</label>
                <input type="date" name="tanggal" required>
            </div>
            <div class="form-group">
                <label>Jumlah Pengunjung</label>
                <input type="number" name="jumlah_pengunjung" min="1" placeholder="Contoh: 2" required>
            </div>
            <div class="form-group">
                <label>Paket Wisata</label>
                <select name="paket" required>
                    <option value="">Pilih paket</option>
                    <?php while ($row = mysqli_fetch_assoc($paket)) : ?>
                        <option value="<?= htmlspecialchars($row['nama']) ?>" <?= $selected_paket == $row['nama'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($row['nama']) ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div class="form-group full">
                <label>Catatan Tambahan</label>
                <textarea name="catatan" placeholder="Tulis kebutuhan khusus atau pertanyaanmu"></textarea>
            </div>
        </div>
        <button type="submit" class="submit-btn">Kirim Pemesanan</button>
    </form>
</section>

<?php include 'footer.php'; ?>
