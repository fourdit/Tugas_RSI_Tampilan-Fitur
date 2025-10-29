<?php
/**
 * ZENERGY - Catatan Model
 * Model untuk mengelola data catatan listrik
 */

require_once __DIR__ . '/../config/database.php';

class CatatanModel {
    private $conn;
    private $table = "catatan_listrik";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    /**
     * Mendapatkan semua catatan berdasarkan range tanggal
     */
    public function getAllByRange($startDate, $endDate) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE tanggal BETWEEN :start AND :end 
                  ORDER BY tanggal DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":start", $startDate);
        $stmt->bindParam(":end", $endDate);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Mendapatkan catatan berdasarkan bulan dan tahun
     */
    public function getByMonth($month, $year) {
        $query = "SELECT * FROM " . $this->table . " 
                  WHERE MONTH(tanggal) = :month AND YEAR(tanggal) = :year
                  ORDER BY tanggal DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":month", $month);
        $stmt->bindParam(":year", $year);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }

    /**
     * Mendapatkan catatan berdasarkan ID
     */
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        
        return $stmt->fetch();
    }

    /**
     * Membuat catatan baru
     */
    public function create($data) {
        $query = "INSERT INTO " . $this->table . " 
                  (tanggal, harga_per_kwh, daya_rumah, total_biaya_harian) 
                  VALUES (:tanggal, :harga_per_kwh, :daya_rumah, :total_biaya_harian)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(":tanggal", $data['tanggal']);
        $stmt->bindParam(":harga_per_kwh", $data['harga_per_kwh']);
        $stmt->bindParam(":daya_rumah", $data['daya_rumah']);
        $stmt->bindParam(":total_biaya_harian", $data['total_biaya_harian']);
        
        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        
        return false;
    }

    /**
     * Update total biaya harian
     */
    public function updateTotalBiaya($id, $totalBiaya) {
        $query = "UPDATE " . $this->table . " 
                  SET total_biaya_harian = :total 
                  WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":total", $totalBiaya);
        $stmt->bindParam(":id", $id);
        
        return $stmt->execute();
    }

    /**
     * Hapus catatan berdasarkan ID
     */
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        
        return $stmt->execute();
    }

    /**
     * Mendapatkan total biaya per bulan
     */
    public function getTotalBiayaByMonth($month, $year) {
        $query = "SELECT SUM(total_biaya_harian) as total 
                  FROM " . $this->table . " 
                  WHERE MONTH(tanggal) = :month AND YEAR(tanggal) = :year";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":month", $month);
        $stmt->bindParam(":year", $year);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return $result ? $result['total'] : 0;
    }
}