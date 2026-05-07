<?php
require_once 'Database.php';

class Inventaris extends Database {
    
    public function tampilkanStok() {
        $sql = "SELECT * FROM produk";
        return $this->conn->query($sql);
    }

    public function kurangiStok($id, $jumlah) {
        // Validasi Input (CPMK093): Menolak nilai negatif
        if ($jumlah <= 0) {
            return "Error: Jumlah harus lebih dari 0!";
        }

        // Cek stok saat ini
        $res = $this->conn->query("SELECT stok FROM produk WHERE id = $id");
        $data = $res->fetch_assoc();

        if ($data['stok'] < $jumlah) {
            return "Error: Stok tidak mencukupi!";
        }

        // Update Stok & Catat Transaksi (CPMK102)
        $newStok = $data['stok'] - $jumlah;
        $this->conn->query("UPDATE produk SET stok = $newStok WHERE id = $id");
        $this->conn->query("INSERT INTO transaksi (produk_id, jumlah_keluar) VALUES ($id, $jumlah)");
        
        return "Transaksi Berhasil!";
    }

    public function rekapTransaksi() {
        $sql = "SELECT t.*, p.nama_produk FROM transaksi t 
                JOIN produk p ON t.produk_id = p.id ORDER BY t.tanggal DESC";
        return $this->conn->query($sql);
    }
}
?>