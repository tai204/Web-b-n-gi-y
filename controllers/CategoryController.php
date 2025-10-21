<?php 
require_once './common/env.php';
require_once './common/function.php';
require_once './models/Category.php';

class CategoryController
{
    public function __construct()
    {
        if (!is_admin()) {
            header('Location: index.php?controller=home');
            exit;
        }
    }

    public function index() {
        $danhmucs = Category::all();
        require './view/admin/category/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            // Đúng key là 'tendm' theo form
            Category::create($_POST['tendm']);
            header("Location: index.php?controller=category");
            exit;
        }
        require './view/admin/category/create.php';
    }

    public function edit()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            die("Thiếu ID danh mục");
        }

        // Lấy thông tin danh mục từ DB
        $danhmuc = Category::find($id);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'tendm' => $_POST['tendm'] ?? ''
            ];
            Category::update($id, $data);
            header("Location: index.php?controller=category&action=index");
            exit;
        }

        require './view/admin/category/edit.php'; // Lúc này $danhmuc đã tồn tại
    }


    public function delete() {
        Category::delete($_GET['id']);
        header("Location: index.php?controller=category");
        exit;
    }
}
?>