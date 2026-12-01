
<?php
session_start();

require_once 'config/koneksi.php';
require_once 'classes/Auth.php';

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$auth = new Auth();
$error = "";

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($auth->login($conn, $email, $password)) {
        header("Location: index.php");
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Tabungan Kos</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="login-container">
    <h2>Login Tabungan Kos</h2>
    <p>Silakan masuk ke akun Anda</p>

    <?php if ($error != ""): ?>
        <p style="color:red;">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php endif; ?>

    <form method="POST">
        <label>Email</label>
        <input type="email" name="email"
               placeholder="Masukkan email" required>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Masukkan password" required>

        <button type="submit" name="login">
            Login
        </button>
    </form>
</div>

</body>
</html>
