<?php
// session_start();
require_once 'models/UserModel.php';
require_once 'config/database.php';

class AuthController {
    private $userModel;
    
    public function __construct() {
        $database = new Database();
        $db = $database->getConnection();
        $this->userModel = new UserModel($db);
    }
    
    public function login() {
        // Cek jika user sudah login
        if(isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true) {
            header("Location: index.php?action=dashboard");
            exit;
        }
        
        if($_POST) {
            $username = isset($_POST['username']) ? trim($_POST['username']) : '';
            $password = isset($_POST['password']) ? $_POST['password'] : '';
            
            if(empty($username) || empty($password)) {
                $error = "Username dan password harus diisi!";
                require_once 'views/login.php';
                return;
            }
            
            $user = $this->userModel->login($username, $password);
            
            if($user) {
                $_SESSION['user_id'] = $user['id_admin'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['fullname'] = $user['nama_lengkap'];
                $_SESSION['email'] = $user['mail'];
                $_SESSION['logged_in'] = true;
                
                header("Location: index.php?action=dashboard");
                exit;
            } else {
                $error = "Username atau password salah!";
                require_once 'views/login.php';
            }
        } else {
            require_once 'views/login.php';
        }
    }
    
    public function logout() {
        $_SESSION = array();
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }
}
?>