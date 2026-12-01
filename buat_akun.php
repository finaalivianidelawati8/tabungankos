
<?php
require_once 'config/koneksi.php';

$nama = "Fina";
$email = "admin@gmail.com";
$password = password_hash("admin123", PASSWORD_DEFAULT);
$role = "admin";

// Cek apakah email sudah terdaftar
$cek = $conn->prepare("SELECT id FROM users WHERE email = ?");
$cek->bind_param("s", $email);
$cek->execute();
$result = $cek->get_result();

if ($result->num_rows > 0) {
    echo "Akun admin sudah tersedia!";
} else {
    $stmt = $conn->prepare(
        "INSERT INTO users (nama, email, password, role)
         VALUES (?, ?, ?, ?)"
    );
    $stmt->bind_param("ssss", $nama, $email, $password, $role);

    if ($stmt->execute()) {
        echo "Akun admin berhasil dibuat!";
    } else {
        echo "Gagal membuat akun admin: " . $stmt->error;
    }
}
?>
