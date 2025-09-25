<?php
class AttendanceModel {
    private $conn;
    private $table_attendance = "absen_siswa";
    private $table_students = "siswa";
    private $table_subjects = "matapelajaran";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all attendance records
    public function getAllAttendance() {
        $query = "SELECT a.*, s.fullname, m.nama_pelajaran 
                  FROM " . $this->table_attendance . " a 
                  JOIN " . $this->table_students . " s ON a.id_siswa = s.id_siswa 
                  JOIN " . $this->table_subjects . " m ON a.id_mapel = m.id_mapel 
                  ORDER BY a.date_absen DESC, a.id_absen DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get attendance by ID
    public function getAttendanceById($id) {
        $query = "SELECT a.*, s.fullname, m.nama_pelajaran 
                  FROM " . $this->table_attendance . " a 
                  JOIN " . $this->table_students . " s ON a.id_siswa = s.id_siswa 
                  JOIN " . $this->table_subjects . " m ON a.id_mapel = m.id_mapel 
                  WHERE a.id_absen = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create new attendance record
    public function createAttendance($data) {
        $query = "INSERT INTO " . $this->table_attendance . " 
                  (id_mapel, id_siswa, date_absen, status, ket) 
                  VALUES (:id_mapel, :id_siswa, :date_absen, :status, :ket)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_mapel', $data['id_mapel']);
        $stmt->bindParam(':id_siswa', $data['id_siswa']);
        $stmt->bindParam(':date_absen', $data['date_absen']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':ket', $data['ket']);
        
        return $stmt->execute();
    }

    // Update attendance record
    public function updateAttendance($id, $data) {
        $query = "UPDATE " . $this->table_attendance . " 
                  SET id_mapel = :id_mapel, id_siswa = :id_siswa, 
                      date_absen = :date_absen, status = :status, ket = :ket 
                  WHERE id_absen = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_mapel', $data['id_mapel']);
        $stmt->bindParam(':id_siswa', $data['id_siswa']);
        $stmt->bindParam(':date_absen', $data['date_absen']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':ket', $data['ket']);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    // Delete attendance record
    public function deleteAttendance($id) {
        $query = "DELETE FROM " . $this->table_attendance . " WHERE id_absen = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    // Get students for dropdown
    public function getStudents() {
        $query = "SELECT id_siswa, fullname FROM " . $this->table_students . " ORDER BY fullname";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get subjects for dropdown
    public function getSubjects() {
        $query = "SELECT id_mapel, nama_pelajaran FROM " . $this->table_subjects . " ORDER BY nama_pelajaran";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>
