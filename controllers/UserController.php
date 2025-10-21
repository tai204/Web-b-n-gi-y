<?php
require_once './models/Member.php';

class UserController
{
    public function index()
    {
        // Ví dụ: chuyển hướng về login hoặc danh sách user
        header("Location: index.php?controller=user&action=login");
        exit;
    }
    public function login()
    {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = $_POST['email'] ?? '';
            $password = $_POST['matkhau'] ?? '';
            $user = Member::login($email, $password);
            if ($user) {
                $_SESSION['user'] = [
                    'id' => $user['id'],
                    'tentv' => $user['tentv'],
                    'role' => $user['role']
                ];
                header('Location: index.php?controller=home');
                exit;
            } else {
                $error = "Sai email hoặc mật khẩu!";
            }
        }
        require './view/user/login.php';
    }

    public function register()
    {
        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $tentv = $_POST['tentv'] ?? '';
            $email = $_POST['email'] ?? '';
            $matkhau = $_POST['matkhau'] ?? '';
            $matkhau2 = $_POST['matkhau2'] ?? '';
            $role = $_POST['role'] ?? 'user';
            if ($matkhau !== $matkhau2) {
                $error = "Mật khẩu nhập lại không khớp!";
            } else {
                $ok = Member::register($tentv, $email, $matkhau, $role);
                if ($ok) {
                    header('Location: index.php?controller=user&action=login');
                    exit;
                } else {
                    $error = "Đăng ký thất bại!";
                }
            }
        }
        require './view/user/register.php';
    }

    public function logout()
    {
        session_destroy();
        header('Location: index.php?controller=home');
        exit;
    }
}
