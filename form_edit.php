<?php
$conn = new mysqli("localhost", "root", "", "db_klinik_hewan");

$id = $_GET['id'];
$sql = "SELECT * FROM produk WHERE Id=$id";
$result = $conn->query($sql);
$data = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $harga = $_POST['harga'];
    $deskripsi = $_POST['deskripsi'];
    $gambar = $_POST['gambar'];

    $update = "UPDATE produk SET 
                nama='$nama', 
                harga='$harga', 
                deskripsi='$deskripsi', 
                gambar='$gambar'
               WHERE Id=$id";
    if ($conn->query($update) === TRUE) {
        header("Location: dashboard_admin.php");
        exit();
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Produk</title>
</head>
<body>
    <h2>Edit Produk</h2>
    <form method="POST">
        <label>Nama Produk:</label><br>
        <input type="text" name="nama" value="<?= $data['nama'] ?>" required><br><br>

        <label>Harga:</label><br>
        <input type="number" name="harga" value="<?= $data['harga'] ?>" required><br><br>

        <label>Deskripsi:</label><br>
        <textarea name="deskripsi" required><?= $data['deskripsi'] ?></textarea><br><br>

        <label>URL Gambar:</label><br>
        <input type="text" name="gambar" value="<?= $data['gambar'] ?>" required><br><br>

        <button type="submit">Update</button>
    </form>
    <br>
    <a href="dashboard_admin.php">Kembali ke Dashboard</a>
</body>
</html>
