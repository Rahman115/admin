<?php
class StudentModel {
    private $conn;
    private $table_siswa = "siswa";
    private $table_data_siswa = "data_siswa";

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all students
    public function getAllStudents() {
        $query = "SELECT s.*, ds.nis, ds.nisn, ds.jenis_kelamin, ds.tanggal_lahir, ds.alamat_lengkap 
                  FROM " . $this->table_siswa . " s 
                  LEFT JOIN " . $this->table_data_siswa . " ds ON s.uuid_siswa = ds.uuid 
                  ORDER BY s.id_siswa";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get student by ID
    public function getStudentById($id) {
        $query = "SELECT s.*, ds.* 
                  FROM " . $this->table_siswa . " s 
                  LEFT JOIN " . $this->table_data_siswa . " ds ON s.uuid_siswa = ds.uuid 
                  WHERE s.id_siswa = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create new student
    public function createStudent($data) {
        // Generate UUID
        $uuid = $this->generateUUID();
        
        // Insert into siswa table
        $query1 = "INSERT INTO " . $this->table_siswa . " 
                  (fullname, username, password, room_class, uuid_siswa) 
                  VALUES (:fullname, :username, :password, :room_class, :uuid_siswa)";
        
        $stmt1 = $this->conn->prepare($query1);
        $stmt1->bindParam(':fullname', $data['fullname']);
        $stmt1->bindParam(':username', $data['username']);
        $stmt1->bindParam(':password', md5($data['password']));
        $stmt1->bindParam(':room_class', $data['room_class']);
        $stmt1->bindParam(':uuid_siswa', $uuid);
        
        if($stmt1->execute()) {
            // Insert into data_siswa table
            $query2 = "INSERT INTO " . $this->table_data_siswa . " 
                      (uuid, nis, nisn, nama_lengkap, tempat_lahir, tanggal_lahir, jenis_kelamin, agama, alamat_lengkap, tahun_ajaran_masuk, kelas_sekarang) 
                      VALUES (:uuid, :nis, :nisn, :nama_lengkap, :tempat_lahir, :tanggal_lahir, :jenis_kelamin, :agama, :alamat_lengkap, :tahun_ajaran_masuk, :kelas_sekarang)";
            
            $stmt2 = $this->conn->prepare($query2);
            $stmt2->bindParam(':uuid', $uuid);
            $stmt2->bindParam(':nis', $data['nis']);
            $stmt2->bindParam(':nisn', $data['nisn']);
            $stmt2->bindParam(':nama_lengkap', $data['fullname']);
            $stmt2->bindParam(':tempat_lahir', $data['tempat_lahir']);
            $stmt2->bindParam(':tanggal_lahir', $data['tanggal_lahir']);
            $stmt2->bindParam(':jenis_kelamin', $data['jenis_kelamin']);
            $stmt2->bindParam(':agama', $data['agama']);
            $stmt2->bindParam(':alamat_lengkap', $data['alamat_lengkap']);
            $stmt2->bindParam(':tahun_ajaran_masuk', $data['tahun_ajaran_masuk']);
            $stmt2->bindParam(':kelas_sekarang', $data['room_class']);
            
            return $stmt2->execute();
        }
        
        return false;
    }

    // Update student
    public function updateStudent($id, $data) {
        $student = $this->getStudentById($id);
        $uuid = $student['uuid_siswa'];
        
        // Update siswa table
        $query1 = "UPDATE " . $this->table_siswa . " 
                  SET fullname = :fullname, username = :username, room_class = :room_class 
                  WHERE id_siswa = :id";
        
        $stmt1 = $this->conn->prepare($query1);
        $stmt1->bindParam(':fullname', $data['fullname']);
        $stmt1->bindParam(':username', $data['username']);
        $stmt1->bindParam(':room_class', $data['room_class']);
        $stmt1->bindParam(':id', $id);
        
        if($stmt1->execute()) {
            // Update data_siswa table
            $query2 = "UPDATE " . $this->table_data_siswa . " 
                      SET nis = :nis, nisn = :nisn, nama_lengkap = :nama_lengkap, 
                          tempat_lahir = :tempat_lahir, tanggal_lahir = :tanggal_lahir, 
                          jenis_kelamin = :jenis_kelamin, agama = :agama, 
                          alamat_lengkap = :alamat_lengkap, tahun_ajaran_masuk = :tahun_ajaran_masuk, 
                          kelas_sekarang = :kelas_sekarang 
                      WHERE uuid = :uuid";
            
            $stmt2 = $this->conn->prepare($query2);
            $stmt2->bindParam(':nis', $data['nis']);
            $stmt2->bindParam(':nisn', $data['nisn']);
            $stmt2->bindParam(':nama_lengkap', $data['fullname']);
            $stmt2->bindParam(':tempat_lahir', $data['tempat_lahir']);
            $stmt2->bindParam(':tanggal_lahir', $data['tanggal_lahir']);
            $stmt2->bindParam(':jenis_kelamin', $data['jenis_kelamin']);
            $stmt2->bindParam(':agama', $data['agama']);
            $stmt2->bindParam(':alamat_lengkap', $data['alamat_lengkap']);
            $stmt2->bindParam(':tahun_ajaran_masuk', $data['tahun_ajaran_masuk']);
            $stmt2->bindParam(':kelas_sekarang', $data['room_class']);
            $stmt2->bindParam(':uuid', $uuid);
            
            return $stmt2->execute();
        }
        
        return false;
    }

    // Delete student
    public function deleteStudent($id) {
        $student = $this->getStudentById($id);
        $uuid = $student['uuid_siswa'];
        
        // Delete from data_siswa first (because of foreign key constraint)
        $query1 = "DELETE FROM " . $this->table_data_siswa . " WHERE uuid = :uuid";
        $stmt1 = $this->conn->prepare($query1);
        $stmt1->bindParam(':uuid', $uuid);
        $stmt1->execute();
        
        // Delete from siswa
        $query2 = "DELETE FROM " . $this->table_siswa . " WHERE id_siswa = :id";
        $stmt2 = $this->conn->prepare($query2);
        $stmt2->bindParam(':id', $id);
        
        return $stmt2->execute();
    }

    private function generateUUID() {
        return sprintf('%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff), mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff), mt_rand(0, 0xffff), mt_rand(0, 0xffff)
        );
    }
}
?>
