<?php
// Koneksi MySQL
$conn = new mysqli("localhost", "root", "", "laundry_sepatu");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Menambah pesanan baru
if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $jenis = $_POST['jenis'];
    $layanan = $_POST['layanan'];
    $tgl = $_POST['tanggal'];
    $status = "Proses";

    $conn->query("INSERT INTO pesanan (nama_pelanggan, jenis_sepatu, layanan, tanggal_masuk, status)
                  VALUES ('$nama', '$jenis', '$layanan', '$tgl', '$status')");
}

// Ambil semua data pesanan
$data = $conn->query("SELECT * FROM pesanan ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laundry Sepatu Sederhana</title>
    <style>
        body { font-family: Arial; margin: 30px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #555; padding: 10px; }
        th { background: #eee; }
    </style>
</head>
<body>

<h2>Form Input Pesanan Laundry Sepatu</h2>

<form method="POST">
    <label>Nama Pelanggan:</label><br>
    <input type="text" name="nama" required><br><br>

    <label>Jenis Sepatu:</label><br>
    <input type="text" name="jenis" required><br><br>

    <label>Layanan:</label><br>
    <select name="layanan" required>
        <option>Fast Cleaning</option>
        <option>Deep Cleaning</option>
        <option>Unyellowing</option>
    </select><br><br>

    <label>Tanggal Masuk:</label><br>
    <input type="date" name="tanggal" required><br><br>

    <button type="submit" name="submit">Simpan Pesanan</button>
</form>

<h2>Daftar Pesanan</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Pelanggan</th>
        <th>Jenis Sepatu</th>
        <th>Layanan</th>
        <th>Tanggal Masuk</th>
        <th>Status</th>
    </tr>

    <?php while ($row = $data->fetch_assoc()) { ?>
    <tr>
        <td><?= $row['id'] ?></td>
        <td><?= $row['nama_pelanggan'] ?></td>
        <td><?= $row['jenis_sepatu'] ?></td>
        <td><?= $row['layanan'] ?></td>
        <td><?= $row['tanggal_masuk'] ?></td>
        <td><?= $row['status'] ?></td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
