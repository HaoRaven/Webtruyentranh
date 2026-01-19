<?php
require_once __DIR__ . '/../models/User.php';

class AuthController
{
    // ===== ĐĂNG NHẬP =====
    public function login()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $login    = $_POST['login'] ?? '';
            $password = $_POST['password'] ?? '';

            $userModel = new User();
            $user = $userModel->findByFullnameOrEmail($login);

            if ($user && password_verify($password, $user['password'])) {

                $_SESSION['user'] = [
                    'id'       => $user['id'],
                    'fullname' => $user['fullname'],
                    'email'    => $user['email'],
                    'role'     => $user['role']
                ];

                // PHÂN QUYỀN
                if ($user['role'] === 'admin') {
                    header('Location: index.php');
                } else {
                    header('Location: index.php');
                }
                exit;
            }

            $error = "Sai tài khoản hoặc mật khẩu";
        }

        require_once __DIR__ . '/../views/auth/login.php';
    }

    // ===== ĐĂNG KÝ =====
    public function register()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $fullname = $_POST['fullname'];
            $email    = $_POST['email'];
            $password = $_POST['password'];
            $confirm  = $_POST['confirm'];

            if ($password !== $confirm) {
                $error = "Mật khẩu xác nhận không khớp";
            } else {
                $userModel = new User();
                $userModel->create($fullname, $email, $password);
                header("Location: index.php?controller=auth&action=login");
                exit;
            }
        }

        require_once __DIR__ . '/../views/auth/register.php';
    }

    public function logout()
    {
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
