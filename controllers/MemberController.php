<?php
require_once './common/env.php';
require_once './common/function.php';
require_once './models/Member.php';

class MemberController
{
    public function __construct()
    {
        if (!is_admin()) {
            header('Location: index.php?controller=home');
            exit;
        }
    }

    public function index()
    {
        $members = Member::all();
        require './view/admin/member/index.php';
    }

    public function create()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'tentv' => $_POST['tentv'] ?? '',
                'email' => $_POST['email'] ?? '',
                'matkhau' => password_hash($_POST['matkhau'], PASSWORD_DEFAULT),
                'role' => $_POST['role'] ?? 'user'
            ];
            Member::create($data);
            header('Location: index.php?controller=member');
            exit;
        }
        require './view/admin/member/create.php';
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: index.php?controller=member');
            exit;
        }
        $member = Member::find($id);
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'tentv' => $_POST['tentv'] ?? '',
                'email' => $_POST['email'] ?? '',
                'role' => $_POST['role'] ?? 'user'
            ];
            Member::update($id, $data);
            header('Location: index.php?controller=member');
            exit;
        }
        require './view/admin/member/edit.php';
    }

    public function delete()
    {
        $id = $_GET['id'] ?? null;
        if ($id) {
            Member::delete($id);
        }
        header('Location: index.php?controller=member');
        exit;
    }
}
require './view/admin/member/index.php';