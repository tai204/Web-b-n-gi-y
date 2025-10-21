<?php
require_once './common/env.php';
require_once './common/function.php';
require_once './models/Product.php';
require_once './models/Category.php'; // Thêm dòng này

class ProductController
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
        $products = Product::all(); // Lấy danh sách sản phẩm, hàm này phải trả về mảng
        require './view/admin/product/index.php';
    }

    public function create()
    {
        $danhmucs = Category::all();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Product::create($_POST, $_FILES['hinh']);
            header("Location: index.php?controller=product");
            exit;
        }
        //  kiểm tra nếu chưa chọn danh mục
        if (empty($data['madm'])) {
            $error = "Vui lòng chọn danh mục!";
            require './view/admin/product/create.php';
            return;
        }
        require './view/admin/product/create.php';
    }

    public function edit()
    {
        $sp = Product::find($_GET['id']);
        $danhmucs = Category::all();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Product::update($_GET['id'], $_POST, $_FILES['hinh']);
            header("Location: index.php?controller=product");
            exit;
        }
        require './view/admin/product/edit.php';
    }

    public function delete()
    {
        Product::delete($_GET['id']);
        header("Location: index.php?controller=product");
        exit;
    }
}

?>