<?php
class SubjectModel {
    private $conn;
    private $table_name = "matapelajaran";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all subjects
    public function getAllSubjects() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY nama_pelajaran";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get subject by ID
    public function getSubjectById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_mapel = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create new subject
    public function createSubject($data) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (nama_pelajaran, kelas, ket) 
                  VALUES (:nama_pelajaran, :kelas, :ket)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama_pelajaran', $data['nama_pelajaran']);
        $stmt->bindParam(':kelas', $data['kelas']);
        $stmt->bindParam(':ket', $data['ket']);
        
        return $stmt->execute();
    }

    // Update subject
    public function updateSubject($id, $data) {
        $query = "UPDATE " . $this->table_name . " 
                  SET nama_pelajaran = :nama_pelajaran, kelas = :kelas, ket = :ket 
                  WHERE id_mapel = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':nama_pelajaran', $data['nama_pelajaran']);
        $stmt->bindParam(':kelas', $data['kelas']);
        $stmt->bindParam(':ket', $data['ket']);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }

    // Delete subject
    public function deleteSubject($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_mapel = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        
        return $stmt->execute();
    }
}
?>
