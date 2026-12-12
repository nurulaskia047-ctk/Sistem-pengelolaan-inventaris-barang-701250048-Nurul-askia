<?php

class Barang {

    private $conn;

    // Constructor
    public function __construct($db) {
        $this->conn = $db;
    }

    // Menampilkan semua barang
    public function tampilkanBarang() {
        $query = "SELECT * FROM barang ORDER BY id_barang DESC";
        return mysqli_query($this->conn, $query);
    }

    // Mengambil satu data barang berdasarkan ID
    public function ambilBarang($id) {

        if (!is_numeric($id) || $id <= 0) {
            return false;
        }

        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT * FROM barang WHERE id_barang = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $hasil = mysqli_stmt_get_result($stmt);

        return mysqli_fetch_assoc($hasil);
    }

    // Menambahkan barang
    public function tambahBarang($kode, $nama, $kategori, $jumlah, $satuan, $kondisi, $lokasi) {

        if (
            empty($kode) ||
            empty($nama) ||
            empty($kategori) ||
            empty($satuan) ||
            empty($kondisi) ||
            empty($lokasi)
        ) {
            return false;
        }

        // Validasi panjang kode maksimal 20 karakter
        if (strlen($kode) > 20) {
            return false;
        }

        // Validasi jumlah barang
        if (!is_numeric($jumlah) || $jumlah < 0) {
            return false;
        }

        $query = "INSERT INTO barang
        (kode_barang, nama_barang, kategori, jumlah, satuan, kondisi, lokasi)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = mysqli_prepare($this->conn, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "sssisss",
            $kode,
            $nama,
            $kategori,
            $jumlah,
            $satuan,
            $kondisi,
            $lokasi
        );

        return mysqli_stmt_execute($stmt);
    }

    // Mengubah data barang
    public function ubahBarang($id, $kode, $nama, $kategori, $jumlah, $satuan, $kondisi, $lokasi) {

        if (
            !is_numeric($id) || $id <= 0 ||
            empty($kode) ||
            empty($nama) ||
            empty($kategori) ||
            empty($satuan) ||
            empty($kondisi) ||
            empty($lokasi)
        ) {
            return false;
        }

        // Validasi panjang kode maksimal 20 karakter
        if (strlen($kode) > 20) {
            return false;
        }

        // Validasi jumlah barang
        if (!is_numeric($jumlah) || $jumlah < 0) {
            return false;
        }

        $query = "UPDATE barang SET
            kode_barang = ?,
            nama_barang = ?,
            kategori = ?,
            jumlah = ?,
            satuan = ?,
            kondisi = ?,
            lokasi = ?
            WHERE id_barang = ?";

        $stmt = mysqli_prepare($this->conn, $query);

        mysqli_stmt_bind_param(
            $stmt,
            "sssisssi",
            $kode,
            $nama,
            $kategori,
            $jumlah,
            $satuan,
            $kondisi,
            $lokasi,
            $id
        );

        return mysqli_stmt_execute($stmt);
    }

    // Menghapus barang
    public function hapusBarang($id) {

        if (!is_numeric($id) || $id <= 0) {
            return false;
        }

        $stmt = mysqli_prepare(
            $this->conn,
            "DELETE FROM barang WHERE id_barang = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $id);

        return mysqli_stmt_execute($stmt);
    }

    // Menghitung jumlah jenis barang
    public function hitungBarang() {

        $query = "SELECT COUNT(*) AS total FROM barang";
        $hasil = mysqli_query($this->conn, $query);
        $data = mysqli_fetch_assoc($hasil);

        return $data['total'];
    }

}

?>