<?php
class Auth {
    private $db;
    public function __construct($db_conn) {
        $this->db = $db_conn;
    }

    public function login($username, $password) {
        // Kita ambil user berdasarkan username saja dulu
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = :u");
        $stmt->execute(['u' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Debug: Cek apakah user ketemu dan password cocok
        if ($user && trim($password) == trim($user['password'])) {
            if (session_status() === PHP_SESSION_NONE) { session_start(); }
            $_SESSION['username'] = $user['username'];
            $_SESSION['level'] = (int)$user['level']; // Paksa jadi angka
            return $_SESSION['level'];
        }
        return false;
    }
}
?>