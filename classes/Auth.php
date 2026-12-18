<?php
require_once __DIR__ . '/Database.php';

class Auth
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function register($nama, $username, $password)
    {
        if ($this->db->ambilData('users', ['username' => $username])) {
            return "Username sudah digunakan.";
        }
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $ok = $this->db->tambahData('users', [
            'nama' => $nama, 'username' => $username, 'password' => $hash
        ]);
        return $ok ? true : "Registrasi gagal.";
    }

    public function login($username, $password)
    {
        $user = $this->db->ambilData('users', ['username' => $username]);
        if ($user && password_verify($password, $user['password'])) {
            session_regenerate_id(true);
            $_SESSION['user_id']  = $user['id'];
            $_SESSION['nama']     = $user['nama'];
            $_SESSION['username'] = $user['username'];
            return true;
        }
        return false;
    }

    public static function sudahLogin()
    {
        return isset($_SESSION['user_id']);
    }

    public static function wajibLogin()
    {
        if (!self::sudahLogin()) {
            header("Location: login.php");
            exit;
        }
    }

    public static function logout()
    {
        $_SESSION = [];
        session_destroy();
    }
}
