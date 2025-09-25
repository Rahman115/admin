<?php
//session_start();
require_once 'config/database.php';

class DashboardController {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
        
        $this->checkAuthentication();
    }
    
    private function checkAuthentication() {
        if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            header("Location: index.php?action=login");
            exit;
        }
    }
    
    public function dashboard() {
        // Hitung jumlah siswa
        $query = "SELECT COUNT(*) as total FROM siswa";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $totalStudents = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Hitung jumlah mata pelajaran
        $query = "SELECT COUNT(*) as total FROM matapelajaran";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $totalSubjects = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Ambil data absensi terbaru
        $query = "SELECT a.*, s.fullname, m.nama_pelajaran 
                  FROM absen_siswa a 
                  JOIN siswa s ON a.id_siswa = s.id_siswa 
                  JOIN matapelajaran m ON a.id_mapel = m.id_mapel 
                  ORDER BY a.date_absen DESC 
                  LIMIT 10";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $recentAttendance = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        require_once 'views/dashboard.php';
    }
    
    public function students() {
        $query = "SELECT s.*, ds.nis, ds.nisn, ds.jenis_kelamin, ds.alamat_lengkap 
                  FROM siswa s 
                  LEFT JOIN data_siswa ds ON s.uuid_siswa = ds.uuid 
                  ORDER BY s.id_siswa";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        require_once 'views/students.php';
    }
    
    public function attendance() {
        $query = "SELECT a.*, s.fullname, m.nama_pelajaran 
                  FROM absen_siswa a 
                  JOIN siswa s ON a.id_siswa = s.id_siswa 
                  JOIN matapelajaran m ON a.id_mapel = m.id_mapel 
                  ORDER BY a.date_absen DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $attendance = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        require_once 'views/attendance.php';
    }
}
?>