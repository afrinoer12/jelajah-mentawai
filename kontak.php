<?php
$conn = require __DIR__ . '/config/koneksi.php';
include 'header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $pesan = mysqli_real_escape_string($conn, $_POST['pesan']);

    mysqli_query($conn, "INSERT INTO kontak (nama, email, pesan) VALUES ('$nama', '$email', '$pesan')");
    $success = true;
}
?>

<section class="page-header">
    <h1>Kontak Kami</h1>
    <p>Hubungi kami untuk informasi wisata dan pemesanan.</p>
</section>

<section class="contact-section">
    <div class="contact-box">
        <div class="contact-card"><i class="fa-brands fa-whatsapp"></i><h3>WhatsApp</h3><p>+62 812-3456-7890</p></div>
        <div class="contact-card"><i class="fa-solid fa-envelope"></i><h3>Email</h3><p>info@jelajahmentawai.id</p></div>
        <div class="contact-card"><i class="fa-solid fa-location-dot"></i><h3>Lokasi</h3><p>Kepulauan Mentawai, Sumatera Barat</p></div>
    </div>

    <form class="booking-form contact-form" method="POST">
        <?php if (isset($success)) : ?>
            <div class="alert success">Pesan berhasil dikirim.</div>
        <?php endif; ?>
        <div class="form-grid">
            <div class="form-group">
                <label>Nama</label>
                <input type="text" name="nama" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group full">
                <label>Pesan</label>
                <textarea name="pesan" required></textarea>
            </div>
        </div>
        <button class="submit-btn" type="submit">Kirim Pesan</button>
    </form>
</section>

<?php include 'footer.php'; ?>
