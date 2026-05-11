<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama']) || $_SESSION['nama'] !== 'admin' || !isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit;
}

$id = (int)$_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM users WHERE id = $id");
$user = mysqli_fetch_assoc($result);

if (!$user) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama_baru    = mysqli_real_escape_string($conn, $_POST['nama']);
    $password_baru = $_POST['password'];

    $hash = password_hash($password_baru, PASSWORD_DEFAULT);

    mysqli_query($conn, "UPDATE users SET nama='$nama_baru', password='$hash' WHERE id=$id");

    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Pengguna</title>
</head>
<body>
    <h2>Edit Data Pengguna</h2>

    <form method="post">
        <label>Nama Pengguna:</label><br>
        <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>"><br><br>

        <label>Password Baru:</label><br>
        <input type="password" name="password" placeholder="Masukkan password baru"><br><br>

        <button type="submit">Simpan Perubahan</button>
    </form>
    <br>
    <a href="dashboard.php"><button>Batal</button></a>
</body>
</html>