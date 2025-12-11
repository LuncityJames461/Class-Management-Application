<?php
require_once 'config/config.php';
require_once 'config/database.php';

class Auth {
    private $db;
    private $user;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function login($username, $password) {
        $query = "SELECT id, username, password, role, first_name, last_name FROM users WHERE username = :username";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        if ($stmt->rowCount() == 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['first_name'] = $user['first_name'];
                $_SESSION['last_name'] = $user['last_name'];
                return true;
            }
        }
        return false;
    }

    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    public function redirectIfNotLoggedIn() {
        if (!$this->isLoggedIn()) {
            header("Location: ../auth/login.php");
            exit;
        }
    }

    public function requireRole($role) {
        if (!$this->isLoggedIn() || $_SESSION['role'] !== $role) {
            header("Location: ../auth/unauthorized.php");
            exit;
        }
    }

    public function logout() {
        session_destroy();
        header("Location: ../auth/login.php");
        exit;
    }
}
?>