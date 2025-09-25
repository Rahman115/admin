<?php
// session_start();
require_once 'models/AttendanceModel.php';
require_once 'config/database.php';

class AttendanceController {
    private $attendanceModel;
    
    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->attendanceModel = new AttendanceModel($db);
        
        $this->checkAuthentication();
    }
    
    private function checkAuthentication() {
        if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            header("Location: index.php?action=login");
            exit;
        }
    }
    
    public function index() {
        $attendance = $this->attendanceModel->getAllAttendance();
        $students = $this->attendanceModel->getStudents();
        $subjects = $this->attendanceModel->getSubjects();
        require_once 'views/attendance.php';
    }
    
    public function create() {
        $students = $this->attendanceModel->getStudents();
        $subjects = $this->attendanceModel->getSubjects();
        
        if($_POST) {
            $data = [
                'id_mapel' => $_POST['id_mapel'],
                'id_siswa' => $_POST['id_siswa'],
                'date_absen' => $_POST['date_absen'],
                'status' => $_POST['status'],
                'ket' => $_POST['ket']
            ];
            
            if($this->attendanceModel->createAttendance($data)) {
                $_SESSION['success'] = "Data absensi berhasil ditambahkan!";
                header("Location: index.php?action=attendance");
                exit;
            } else {
                $error = "Gagal menambahkan data absensi!";
            }
        }
        require_once 'views/attendance_form.php';
    }
    
    public function edit($id) {
        $attendance = $this->attendanceModel->getAttendanceById($id);
        $students = $this->attendanceModel->getStudents();
        $subjects = $this->attendanceModel->getSubjects();
        
        if(!$attendance) {
            $_SESSION['error'] = "Data absensi tidak ditemukan!";
            header("Location: index.php?action=attendance");
            exit;
        }
        
        if($_POST) {
            $data = [
                'id_mapel' => $_POST['id_mapel'],
                'id_siswa' => $_POST['id_siswa'],
                'date_absen' => $_POST['date_absen'],
                'status' => $_POST['status'],
                'ket' => $_POST['ket']
            ];
            
            if($this->attendanceModel->updateAttendance($id, $data)) {
                $_SESSION['success'] = "Data absensi berhasil diperbarui!";
                header("Location: index.php?action=attendance");
                exit;
            } else {
                $error = "Gagal memperbarui data absensi!";
            }
        }
        
        require_once 'views/attendance_form.php';
    }
    
    public function delete($id) {
        if($this->attendanceModel->deleteAttendance($id)) {
            $_SESSION['success'] = "Data absensi berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus data absensi!";
        }
        
        header("Location: index.php?action=attendance");
        exit;
    }
}
?>
