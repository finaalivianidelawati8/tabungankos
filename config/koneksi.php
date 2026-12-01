
<?php

$conn = new mysqli(
    "localhost",
    "root",
    "",
    "tabungankos"
);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

?>
