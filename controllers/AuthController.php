<?php
require_once __DIR__ . '/../models/UserModel.php';

class AuthController {
    private $userModel;

    public function __construct($db) {
        $this->userModel = new UserModel($db)
    

    public function __login() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'];
            $password = $_POST['password'];
            $user = $this->userModel->findByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'nama' => $user['nama'],
                    'email' => $user['email'],
                    'role' => $user['role']
                ];
                header("Location: index.php?page=" . ($user['role'] === 'admin' ? 'admin_dashboard' : 'home'));
                exit;
            } else {
                $error = "Email atau password salah!";
            }
        }
        require __DIR__ . '/../views/auth/login.php';
    }

    public function register() {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nama = $_POST['nama'];
            $email = $_POST['email'];
            $password = $_POST['password'];

            if ($this->userModel->findByEmail($email)) {
                $error = "Email sudah terdaftar!";
            } else {
                $this->userModel->register($nama, $email, $password);
                header("Location: index.php?page=login&registered=1");
                exit;
            }
        }
        require __DIR__ . '/../views/auth/register.php';
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?page=login");
        exit;
    }
}
}
?>