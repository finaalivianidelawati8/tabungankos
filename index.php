
<?php
$conn = new mysqli("localhost", "root", "", "uang_kos");

// Class User
class User {
    public $nama;
    protected $email;
    private $password;

    public function __construct($nama) {
        $this->nama = $nama;
    }

    public function getNama() {
        return $this->nama;
    }
}

// Class Admin
class Admin extends User {
    public function tambahUser($conn, $nama) {
        $stmt = $conn->prepare("INSERT INTO users (nama) VALUES (?)");
        $stmt->bind_param("s", $nama);
        $stmt->execute();
    }
}

// Class Transaksi
class Transaksi {

    public function tambah($conn, $user, $jenis, $jumlah) {
        $stmt = $conn->prepare(
            "INSERT INTO transaksi (user_id, jenis, jumlah) VALUES (?, ?, ?)"
        );
        $stmt->bind_param("isi", $user, $jenis, $jumlah);
        $stmt->execute();
    }

    public function tampil($conn) {
        return $conn->query(
            "SELECT transaksi.*, users.nama
            FROM transaksi
            JOIN users ON transaksi.user_id = users.id"
        );
    }

    public function ambil($conn, $id) {
        $stmt = $conn->prepare("SELECT * FROM transaksi WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function edit($conn, $id, $jenis, $jumlah) {
        $stmt = $conn->prepare(
            "UPDATE transaksi SET jenis = ?, jumlah = ? WHERE id = ?"
        );
        $stmt->bind_param("sii", $jenis, $jumlah, $id);
        $stmt->execute();
    }

    public function hapus($conn, $id) {
        $stmt = $conn->prepare("DELETE FROM transaksi WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}

$admin = new Admin("Fina");
$transaksi = new Transaksi();

// Simpan
if (isset($_POST['simpan'])) {
    $transaksi->tambah(
        $conn,
        $_POST['user_id'],
        $_POST['jenis'],
        $_POST['jumlah']
    );
    header("Location: index.php");
    exit;
}

// Edit
if (isset($_POST['edit'])) {
    $transaksi->edit(
        $conn,
        $_POST['id'],
        $_POST['jenis'],
        $_POST['jumlah']
    );
    header("Location: index.php");
    exit;
}

// Hapus
if (isset($_GET['hapus'])) {
    $transaksi->hapus($conn, $_GET['hapus']);
    header("Location: index.php");
    exit;
}

$users = $conn->query("SELECT * FROM users");
$data = $transaksi->tampil($conn);

$editData = null;
if (isset($_GET['ubah'])) {
    $editData = $transaksi->ambil($conn, $_GET['ubah']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Uang Kos</title>
</head>
<body>

<h2>Sistem Uang Kos</h2>
<p>Selamat datang, <?php echo $admin->getNama(); ?></p>

<h3>Tambah Transaksi</h3>

<form method="POST">
    Nama:
    <select name="user_id" required>
        <?php while ($u = $users->fetch_assoc()) { ?>
            <option value="<?php echo $u['id']; ?>">
                <?php echo $u['nama']; ?>
            </option>
        <?php } ?>
    </select>
    <br><br>

    Jenis:
    <select name="jenis">
        <option value="Pemasukan">Pemasukan</option>
        <option value="Pengeluaran">Pengeluaran</option>
    </select>
    <br><br>

    Jumlah:
    <input type="number" name="jumlah" required>
    <button name="simpan">Simpan</button>
</form>

<?php if ($editData) { ?>
<h3>Edit Transaksi</h3>

<form method="POST">
    <input type="hidden" name="id"
    value="<?php echo $editData['id']; ?>">

    <select name="jenis">
        <option value="Pemasukan">Pemasukan</option>
        <option value="Pengeluaran">Pengeluaran</option>
    </select>

    <input type="number" name="jumlah"
    value="<?php echo $editData['jumlah']; ?>">

    <button name="edit">Ubah</button>
</form>
<?php } ?>

<h3>Riwayat Transaksi</h3>

<table border="1" cellpadding="8">
    <tr>
        <th>Nama</th>
        <th>Jenis</th>
        <th>Jumlah</th>
        <th>Aksi</th>
    </tr>

    <?php while ($row = $data->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['nama']; ?></td>
        <td><?php echo $row['jenis']; ?></td>
        <td><?php echo $row['jumlah']; ?></td>
        <td>
            <a href="?ubah=<?php echo $row['id']; ?>">Edit</a>
            |
            <a href="?hapus=<?php echo $row['id']; ?>"
            onclick="return confirm('Hapus data ini?')">Hapus</a>
        </td>
    </tr>
    <?php } ?>
</table>

</body>
</html>
