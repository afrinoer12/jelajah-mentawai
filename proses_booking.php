<?php
$conn = require __DIR__ . '/config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $whatsapp = mysqli_real_escape_string($conn, $_POST['whatsapp']);
    $destinasi = mysqli_real_escape_string($conn, $_POST['destinasi']);
    $tanggal = mysqli_real_escape_string($conn, $_POST['tanggal']);
    $jumlah_pengunjung = (int) $_POST['jumlah_pengunjung'];
    $paket = mysqli_real_escape_string($conn, $_POST['paket']);
    $catatan = mysqli_real_escape_string($conn, $_POST['catatan']);

    $query = "INSERT INTO booking (nama, whatsapp, destinasi, tanggal, jumlah_pengunjung, paket, catatan)
              VALUES ('$nama', '$whatsapp', '$destinasi', '$tanggal', '$jumlah_pengunjung', '$paket', '$catatan')";

    if (mysqli_query($conn, $query)) {
        header('Location: booking.php?status=success');
        exit;
    } else {
        echo "Gagal menyimpan booking: " . mysqli_error($conn);
    }
} else {
    header('Location: booking.php');
    exit;
}
?>
