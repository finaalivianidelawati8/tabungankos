<?php

require_once __DIR__ . '/User.php';

class Admin extends User {

    public function tambahUser($conn, $nama) {
        $stmt = $conn->prepare(
            "INSERT INTO users (nama) VALUES (?)"
        );

        $stmt->bind_param("s", $nama);
        $stmt->execute();
    }
}