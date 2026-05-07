<?php
require_once 'Inventaris.php';
$inv = new Inventaris();

if (isset($_POST['jual'])) {
    $pesan = $inv->kurangiStok($_POST['id'], $_POST['jumlah']);
    echo "<script>alert('$pesan'); window.location='index.php';</script>";
}

$produk = $inv->tampilkanStok();
$rekap = $inv->rekapTransaksi();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Inventaris Dewa</title>
    <style>
        .warning { color: red; font-weight: bold; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <h1>Sistem Inventaris Toko Retail</h1>

    <h2>Data Stok Produk</h2>
    <table>
        <tr>
            <th>Produk</th>
            <th>Kategori</th>
            <th>Stok</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
        <?php while($row = $produk->fetch_assoc()): ?>
        <tr>
            <td><?= $row['nama_produk'] ?></td>
            <td><?= $row['kategori'] ?></td>
            <td><?= $row['stok'] ?></td>
            <td>
                <?= ($row['stok'] < 5) ? "<span class='warning'>Stok Menipis!</span>" : "Aman" ?>
            </td>
            <td>
                <form method="POST" style="display:inline;">
                    <input type="hidden" name="id" value="<?= $row['id'] ?>">
                    <input type="number" name="jumlah" placeholder="Jml" required>
                    <button type="submit" name="jual">Kurangi</button>
                </form>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>

    <h2>Rekap Transaksi</h2>
    <table>
        <tr>
            <th>Waktu</th>
            <th>Nama Produk</th>
            <th>Jumlah Keluar</th>
        </tr>
        <?php while($t = $rekap->fetch_assoc()): ?>
        <tr>
            <td><?= $t['tanggal'] ?></td>
            <td><?= $t['nama_produk'] ?></td>
            <td><?= $t['jumlah_keluar'] ?></td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>