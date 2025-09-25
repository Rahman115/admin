<?php
class UserModel {
    private $conn;
    private $table_name = "master";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function login($username, $password) {
        $query = "SELECT id_admin, nama_lengkap, username, password, mail 
                  FROM " . $this->table_name . " 
                  WHERE username = :username";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        if($stmt->rowCount() == 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // Verifikasi password di PHP
            if(md5($password) === $user['password']) {
                return $user;
            }
        }
        
        return false;
    }
}
?>