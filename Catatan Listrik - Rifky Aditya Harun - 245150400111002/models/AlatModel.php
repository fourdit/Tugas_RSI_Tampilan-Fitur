<?php
/**
 * ZENERGY - Alat Model
 * Model untuk mengelola data alat listrik
 */

require_once __DIR__ . '/../config/database.php';

class AlatModel {
    private $conn;
    private $table = "alat_listrik";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Mendapatkan semua alat berdasarkan catatan_id
     */
    public function getByCatatanId($catatanId) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE catatan_id = :catatan_id 
                  ORDER BY id ASC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":catatan_id", $catatanId);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Membuat data alat baru
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (catatan_id, nama_alat, daya_watt, jumlah, durasi_jam, durasi_menit, biaya) 
                  VALUES (:catatan_id, :nama_alat, :daya_watt, :jumlah, :durasi_jam, :durasi_menit, :biaya)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":catatan_id", $data['catatan_id']);
        $stmt->bindParam(":nama_alat", $data['nama_alat']);
        $stmt->bindParam(":daya_watt", $data['daya_watt']);
        $stmt->bindParam(":jumlah", $data['jumlah']);
        $stmt->bindParam(":durasi_jam", $data['durasi_jam']);
        $stmt->bindParam(":durasi_menit", $data['durasi_menit']);
        $stmt->bindParam(":biaya", $data['biaya']);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }

    /**
     * Menghitung biaya alat
     * Rumus: (daya_watt × jumlah × total_jam) / 1000 × harga_per_kwh
     */
    public static function hitungBiaya($daya, $jumlah, $jam, $menit, $hargaKwh) {
        $totalJam = $jam + ($menit / 60);
        $kwh = ($daya * $jumlah * $totalJam) / 1000;
        return $kwh * $hargaKwh;
    }

    /**
     * Mendapatkan total biaya semua alat berdasarkan catatan_id
     */
    public function getTotalBiayaByCatatanId($catatanId) {
        $query = "SELECT SUM(biaya) as total FROM " . $this->table . " 
                  WHERE catatan_id = :catatan_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":catatan_id", $catatanId);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return $result ? $result['total'] : 0;
    }

    /**
     * Hapus alat berdasarkan ID
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        
        return $stmt->execute();
    }

    /**
     * Hapus semua alat berdasarkan catatan_id
     */
    public function deleteByCatatanId($catatanId) {
        $query = "DELETE FROM " . $this->table . " WHERE catatan_id = :catatan_id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":catatan_id", $catatanId);
        
        return $stmt->execute();
    }
}
?>