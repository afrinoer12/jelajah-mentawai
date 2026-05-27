<?php
session_start();
$conn = require __DIR__ . '/../config/koneksi.php';

if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['hapus'])) {
    $id = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM booking WHERE id=$id");
    header('Location: dashboard.php');
    exit;
}

if (isset($_POST['ubah_status'])) {
    $id = (int) $_POST['id'];
    $status = mysqli_real_escape_string($conn, $_POST['status']);
    mysqli_query($conn, "UPDATE booking SET status='$status' WHERE id=$id");
    header('Location: dashboard.php');
    exit;
}

$booking = mysqli_query($conn, "SELECT * FROM booking ORDER BY created_at DESC");
$total_booking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM booking"))['total'];
$total_destinasi = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM destinasi"))['total'];
$total_pesan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM kontak"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Jelajah Mentawai</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="dashboard-body">
    <aside class="sidebar">
        <h2>Jelajah Mentawai</h2>
        <a href="dashboard.php"><i class="fa-solid fa-chart-line"></i> Dashboard</a>
        <a href="../index.php"><i class="fa-solid fa-globe"></i> Lihat Website</a>
        <a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
    </aside>

    <main class="dashboard-main">
        <div class="dashboard-header">
            <h1>Dashboard Admin</h1>
            <p>Kelola data booking wisata.</p>
        </div>

        <div class="dashboard-stats">
            <div><h3><?= $total_booking ?></h3><p>Total Booking</p></div>
            <div><h3><?= $total_destinasi ?></h3><p>Total Destinasi</p></div>
            <div><h3><?= $total_pesan ?></h3><p>Pesan Kontak</p></div>
        </div>

        <div class="table-card">
            <h2>Data Booking</h2>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>WhatsApp</th>
                            <th>Destinasi</th>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Paket</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($booking)) : ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= htmlspecialchars($row['nama']) ?></td>
                                <td><?= htmlspecialchars($row['whatsapp']) ?></td>
                                <td><?= htmlspecialchars($row['destinasi']) ?></td>
                                <td><?= date('d-m-Y', strtotime($row['tanggal'])) ?></td>
                                <td><?= $row['jumlah_pengunjung'] ?></td>
                                <td><?= htmlspecialchars($row['paket']) ?></td>
                                <td>
                                    <form method="POST" class="status-form">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <select name="status" onchange="this.form.submit()">
                                            <?php foreach (['Menunggu','Diproses','Selesai','Dibatalkan'] as $status) : ?>
                                                <option value="<?= $status ?>" <?= $row['status'] == $status ? 'selected' : '' ?>><?= $status ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                        <input type="hidden" name="ubah_status" value="1">
                                    </form>
                                </td>
                                <td>
                                    <a class="delete-btn" onclick="return confirm('Hapus data ini?')" href="dashboard.php?hapus=<?= $row['id'] ?>">Hapus</a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
