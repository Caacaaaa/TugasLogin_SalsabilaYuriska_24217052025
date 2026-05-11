<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit;
}

$nama = $_SESSION['nama'];

if ($nama === 'admin' && isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    mysqli_query($conn, "DELETE FROM users WHERE id = $id");
    header("Location: dashboard.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Selamat Datang, <?= htmlspecialchars($nama) ?>!</h2>
    <a href="logout.php"><button>Logout</button></a>
    <hr>

    <?php if ($nama === 'admin'): ?>
        <h3>Menu Admin: Kelola Pengguna</h3>
        <table border="1" cellpadding="5">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
            <?php
            $result = mysqli_query($conn, "SELECT id, nama FROM users ORDER BY id DESC");
            while ($row = mysqli_fetch_assoc($result)):
            ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= htmlspecialchars($row['nama']) ?></td>
                <td>
                    <a href="edit.php?id=<?= $row['id'] ?>"><button>Edit</button></a>
                    <a href="dashboard.php?hapus=<?= $row['id'] ?>"
                       onclick="return confirm('Yakin hapus pengguna ini?')">
                        <button>Hapus</button>
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>
</body>
</html>