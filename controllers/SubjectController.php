<?php
// session_start();
require_once 'models/SubjectModel.php';
require_once 'config/database.php';

class SubjectController {
    private $subjectModel;
    
    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->subjectModel = new SubjectModel($db);
        
        $this->checkAuthentication();
    }
    
    private function checkAuthentication() {
        if(!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
            header("Location: index.php?action=login");
            exit;
        }
    }
    
    public function index() {
        $subjects = $this->subjectModel->getAllSubjects();
        require_once 'views/subjects.php';
    }
    
    public function create() {
        if($_POST) {
            $data = [
                'nama_pelajaran' => $_POST['nama_pelajaran'],
                'kelas' => $_POST['kelas'],
                'ket' => $_POST['ket']
            ];
            
            if($this->subjectModel->createSubject($data)) {
                $_SESSION['success'] = "Data mata pelajaran berhasil ditambahkan!";
                header("Location: index.php?action=subjects");
                exit;
            } else {
                $error = "Gagal menambahkan data mata pelajaran!";
            }
        }
        require_once 'views/subject_form.php';
    }
    
    public function edit($id) {
        $subject = $this->subjectModel->getSubjectById($id);
        
        if(!$subject) {
            $_SESSION['error'] = "Data mata pelajaran tidak ditemukan!";
            header("Location: index.php?action=subjects");
            exit;
        }
        
        if($_POST) {
            $data = [
                'nama_pelajaran' => $_POST['nama_pelajaran'],
                'kelas' => $_POST['kelas'],
                'ket' => $_POST['ket']
            ];
            
            if($this->subjectModel->updateSubject($id, $data)) {
                $_SESSION['success'] = "Data mata pelajaran berhasil diperbarui!";
                header("Location: index.php?action=subjects");
                exit;
            } else {
                $error = "Gagal memperbarui data mata pelajaran!";
            }
        }
        
        require_once 'views/subject_form.php';
    }
    
    public function delete($id) {
        if($this->subjectModel->deleteSubject($id)) {
            $_SESSION['success'] = "Data mata pelajaran berhasil dihapus!";
        } else {
            $_SESSION['error'] = "Gagal menghapus data mata pelajaran!";
        }
        
        header("Location: index.php?action=subjects");
        exit;
    }
}
?>
