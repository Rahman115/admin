<?php
// session_start();
require_once 'models/StudentModel.php';
require_once 'config/database.php';

class StudentController {
    private $studentModel;
    
    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->studentModel = new StudentModel($db);
        
        $this->checkAuthentication();
    }
    
    private function checkAuthentication() {
        if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            header("Location: index.php?action=login");
            exit;
        }
    }
    
    public function index() {
        $students = $this->studentModel->getAllStudents();
        require_once 'views/students.php';
    }
    
    public function create() {
        if($_POST) {
            $data = [
                'fullname' => $_POST['fullname'],
                'username' => $_POST['username'],
                'password' => $_POST['password'],
                'room_class' => $_POST['room_class'],
                'nis' => $_POST['nis'],
                'nisn' => $_POST['nisn'],
                'tempat_lahir' => $_POST['tempat_lahir'],
                'tanggal_lahir' => $_POST['tanggal_lahir'],
                'jenis_kelamin' => $_POST['jenis_kelamin'],
                'agama' => $_POST['agama'],
                'alamat_lengkap' => $_POST['alamat_lengkap'],
                'tahun_ajaran_masuk' => $_POST['tahun_ajaran_masuk']
            ];
            
            if($this->studentModel->createStudent($data)) {
                $_SESSION['success'] = "Data siswa berhasil ditambahkan!";
                header("Location: index.php?action=students");
                exit;
            } else {
                $error = "Gagal menambahkan data siswa!";
            }
        }
        require_once 'views/student_form.php';
    }
    
    public function edit($id) {
        $student = $this->studentModel->getStudentById($id);
        
        if(!$student) {
            $_SESSION['error'] = "Data siswa tidak ditemukan!";
            header("Location: index.php?action=students");
            exit;
        }
        
        if($_POST) {
            $data = [
                'fullname' => $_POST['fullname'],
                'username' => $_POST['username'],
                'room_class' => $_POST['room_class'],
                'nis' => $_POST['nis'],
                'nisn' => $_POST['nisn'],
                'tempat_lahir' => $_POST['tempat_lahir'],
                'tanggal_lahir' => $_POST['tanggal_lahir'],
                'jenis_kelamin' => $_POST['jenis_kelamin'],
                'agama' => $_POST['agama'],
                'alamat_lengkap' => $_POST['alamat_lengkap'],
                'tahun_ajaran_masuk' => $_POST['tahun_ajaran_masuk']
            ];
            
            if($this->studentModel->updateStudent($id, $data)) {
                $_SESSION['success'] = "Data siswa berhasil diperbarui!";
                header("Location: index.php?action=students");
                exit;
            } else {
                $error = "Gagal memperbarui data siswa!";
            }
        }
        
        require_once 'views/student_form.php';
    }
    
    public function delete($id) {
        if($this->studentModel->deleteStudent($id)) {
            $_SESSION['success'] = "Data siswa berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus data siswa!";
        }
        
        header("Location: index.php?action=students");
        exit;
    }
}
?>
