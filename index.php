
<?php

session_start();

require_once 'config/koneksi.php';
require_once 'classes/User.php';
require_once 'classes/Admin.php';
require_once 'classes/Transaksi.php';
require_once 'classes/Auth.php';
require_once 'classes/Authorization.php';

$authorization = new Authorization();
$authorization->requireLogin();

$transaksi = new Transaksi();

$isAdmin = $authorization->isAdmin();

if (isset($_POST['simpan'])) {

    $authorization->requireAdmin();

    $transaksi->tambah(
        $conn,
        $_POST['user_id'],
        $_POST['jenis'],
        $_POST['jumlah']
    );

    header("Location: index.php");
    exit;
}

if (isset($_POST['edit'])) {

    $authorization->requireAdmin();

    $transaksi->edit(
        $conn,
        $_POST['id'],
        $_POST['jenis'],
        $_POST['jumlah']
    );

    header("Location: index.php");
    exit;
}

if (isset($_GET['hapus'])) {

    $authorization->requireAdmin();

    $transaksi->hapus($conn, $_GET['hapus']);

    header("Location: index.php");
    exit;
}

$users = $conn->query("SELECT * FROM users");
$data = $transaksi->tampil($conn);

$editData = null;

if (isset($_GET['ubah']) && $isAdmin) {
    $editData = $transaksi->ambil($conn, $_GET['ubah']);
}

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tabungan Kos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

    <div class="header">
        <h1>Tabungan Kos</h1>

        <p>
            Selamat datang,
            <?php echo htmlspecialchars($_SESSION['nama']); ?>
        </p>

        <p>
            Role:
            <?php echo htmlspecialchars($_SESSION['role']); ?>
        </p>

        <a href="logout.php">Logout</a>
    </div>

    <?php if ($isAdmin) { ?>

    <div class="card">
        <h2>Tambah Transaksi</h2>

        <form method="POST">

            <div class="form-group">
                <label>Nama</label>

                <select name="user_id" required>
                    <?php while ($u = $users->fetch_assoc()) { ?>
                        <option value="<?php echo $u['id']; ?>">
                            <?php echo htmlspecialchars($u['nama']); ?>
                        </option>
                    <?php } ?>
                </select>
            </div>

            <div class="form-group">
                <label>Jenis Transaksi</label>

                <select name="jenis" required>
                    <option value="Pemasukan">Pemasukan</option>
                    <option value="Pengeluaran">Pengeluaran</option>
                </select>
            </div>

            <div class="form-group">
                <label>Jumlah (Rp)</label>

                <input type="number" name="jumlah" min="1" required>
            </div>

            <button type="submit" name="simpan">
                Simpan Transaksi
            </button>

        </form>
    </div>

    <?php } ?>

    <?php if ($editData && $isAdmin) { ?>

    <div class="card">
        <h2>Edit Transaksi</h2>

        <form method="POST">

            <input type="hidden" name="id"
                   value="<?php echo $editData['id']; ?>">

            <div class="form-group">
                <label>Jenis Transaksi</label>

                <select name="jenis" required>

                    <option value="Pemasukan"
                    <?php if ($editData['jenis'] == 'Pemasukan') echo 'selected'; ?>>
                        Pemasukan
                    </option>

                    <option value="Pengeluaran"
                    <?php if ($editData['jenis'] == 'Pengeluaran') echo 'selected'; ?>>
                        Pengeluaran
                    </option>

                </select>
            </div>

            <div class="form-group">
                <label>Jumlah (Rp)</label>

                <input type="number" name="jumlah" min="1"
                       value="<?php echo $editData['jumlah']; ?>"
                       required>
            </div>

            <button type="submit" name="edit">
                Simpan Perubahan
            </button>

        </form>
    </div>

    <?php } ?>

    <div class="card">
        <h2>Riwayat Transaksi</h2>

        <div class="table-wrapper">

            <table>
                <tr>
                    <th>Nama</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>

                    <?php if ($isAdmin) { ?>
                        <th>Aksi</th>
                    <?php } ?>
                </tr>

                <?php while ($row = $data->fetch_assoc()) { ?>

                <tr>
                    <td><?php echo htmlspecialchars($row['nama']); ?></td>

                    <td><?php echo htmlspecialchars($row['jenis']); ?></td>

                    <td>
                        Rp <?php echo number_format((int)$row['jumlah'], 0, ',', '.'); ?>
                    </td>

                    <?php if ($isAdmin) { ?>
                    <td>
                        <a class="action-edit"
                           href="?ubah=<?php echo $row['id']; ?>">
                            Edit
                        </a>

                        <a class="action-delete"
                           href="?hapus=<?php echo $row['id']; ?>"
                           onclick="return confirm('Hapus data ini?')">
                            Hapus
                        </a>
                    </td>
                    <?php } ?>

                </tr>

                <?php } ?>

            </table>

        </div>
    </div>

</div>

</body>
</html>