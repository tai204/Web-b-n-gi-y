<?php
require_once './models/Comment.php';

class CommentController
{
    // Hiển thị tất cả bình luận
    public function index()
    {
        $comments = Comment::all();
        require './view/comment/index.php';
    }

    // Xoá bình luận
    public function delete()
    {
        $id = $_GET['id'];
        Comment::delete($id);
        header("Location: index.php?controller=comment&action=index");
    }

    // Sửa bình luận
    public function edit()
    {
        $id = $_GET['id'];
        $comment = Comment::find($id);

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            Comment::update($id, $_POST);
            header("Location: index.php?controller=comment&action=index");
            exit;
        }

        require './view/comment/edit.php';
    }

    // Khách hàng gửi bình luận
    public function store()
    {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $data = [
                'binhluan' => $_POST['binhluan'],
                'makh' => $_SESSION['user']['id'] ?? 0,
                'masp' => $_POST['masp']
            ];
            Comment::create($data);
            header("Location: index.php?controller=home&action=detail&id=" . $_POST['masp']);
            exit;
        }
    }

    public function byProduct()
    {
        $masp = $_GET['masp'] ?? null;
        if ($masp) {
            $comments = Comment::findByProduct($masp);
            require './view/comment/byProduct.php';
        } else {
            echo "Không tìm thấy sản phẩm!";
        }
    }

    public function create()
    {
        if (!isset($_SESSION['user'])) {
            header('Location: index.php?controller=user&action=login');
            exit;
        }
        $product_id = $_GET['product_id'] ?? 0;
        $noidung = $_POST['noidung'] ?? '';
        if ($product_id && $noidung) {
            Comment::create([
                'masp' => $product_id,
                'matv' => $_SESSION['user']['id'],
                'noidung' => $noidung,
                'ngaybinhluan' => date('Y-m-d H:i:s')
            ]);
        }
        header("Location: index.php?controller=home&action=detail&id=$product_id");
        exit;
    }
}
