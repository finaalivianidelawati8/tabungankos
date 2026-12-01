<?php

class Transaksi {

    public function tambah($conn, $user, $jenis, $jumlah) {
        $stmt = $conn->prepare(
            "INSERT INTO transaksi
            (user_id, jenis, jumlah)
            VALUES (?, ?, ?)"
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
        $stmt = $conn->prepare(
            "SELECT * FROM transaksi WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function edit($conn, $id, $jenis, $jumlah) {
        $stmt = $conn->prepare(
            "UPDATE transaksi
            SET jenis = ?, jumlah = ?
            WHERE id = ?"
        );

        $stmt->bind_param("sii", $jenis, $jumlah, $id);
        $stmt->execute();
    }

    public function hapus($conn, $id) {
        $stmt = $conn->prepare(
            "DELETE FROM transaksi WHERE id = ?"
        );

        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
}